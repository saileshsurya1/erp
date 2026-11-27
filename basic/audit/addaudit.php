<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['adtsbmt'])) // Add query
  {   
    $deptnm = mysqli_real_escape_string($con, $_POST['deptnm']);
    $resperson = mysqli_real_escape_string($con, $_POST['resperson']);
    $auditarea = mysqli_real_escape_string($con, $_POST['auditarea']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $empid = $_SESSION['ERP_SESS_ID'];
    $unique_code = "AU".rand(10,99)."DI".rand(10,99)."T".rand(10,99);

    $created_on = date('Y-m-d H:i:s');

    $query="INSERT INTO `adt_audit` (`unique_code`, `deptnm`, `resperson`, `auditarea`, `description`, `created_by`, `updated_by`, `created_on`, `status`) VALUES ('$unique_code','$deptnm', '$resperson', '$auditarea', '$description', '$empid', '0', '$created_on', '1')";

    $sql = mysqli_query($con , $query);
    if($sql) {
      $msg="Audit Details Added Successfully.";
    }
  }
?>

<?php 
  if(isset($_POST['upadtsbmt'])) // Update query
  {
    $id = $_GET['id'];
    $auditarea = mysqli_real_escape_string($con, $_POST['auditarea']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $updempid = $_SESSION['ERP_SESS_ID'];

    $up="UPDATE `adt_audit` SET `auditarea`='$auditarea', `description`='$description', `updated_by`='$updempid' WHERE `id`=".$id;

    $upsql = mysqli_query($con, $up);
    
    if($upsql) { $msg="Audit Details Updated Successfully."; }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `adt_audit` WHERE `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php if(isset($_GET['id'])) { echo "Update Audit"; } else { echo "Add Audit" ;} ?> : Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <!-- <script src="../js/bootstrap.min.js"></script> -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- DATETIMEPICKER CDNs -->
		
		<link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
  <script>
    $(document).ready(function() { 
      startclock ();
    })
  </script>


<script>
// Form Validation
$(document).ready(function(){
	
  $("#adtsbmt").click(function(){
    	
    var deptnm = $("#deptnm").val();
    var resperson = $("#resperson").val();
    var auditarea = $("#auditarea").val();
    var description = $("#description").val();

    // Checking for Blank Fields.

    if(deptnm ==''){
      $('#deptnm').css("border","2px solid #ec1313");
      alert("Select The Department");
      $('#deptnm').focus();
      return false;
    }

    else if (resperson == '') {
      $('#deptnm').css("border","1px solid #D3D3D3");

      $('#resperson').css("border","2px solid #ec1313");
      alert("Select Responsible Person Name");
      $('#resperson').focus();
      return false;
    }

    else if (auditarea == '') {
      $('#deptnm, #resperson').css("border","1px solid #D3D3D3");

      $('#auditarea').css("border","2px solid #ec1313");
      alert("Mention The Key Areas For Audit");
      $('#auditarea').focus();
      return false;
    }

    else if (description == '') {
      $('#deptnm, #resperson, #auditarea').css("border","1px solid #D3D3D3");

      $('#description').css("border","2px solid #ec1313");
      alert("Briefly Describe About The Audit");
      $('#description').focus();
      return false;
    }

    else {
    	return true;
    }
  });
});

</script>

<!-- Script for DateTimepickers -->
<script>
  //  $(function () {
  //   $('#datetimepicker1,#datetimepicker2').datetimepicker({
  //     format:'YYYY-MM-DD',
  //   });
  // });
</script>
<!-- End of Script for DateTimepickers -->

  </head>
    <body>
      <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">

			  <?php require_once('../header.php'); // include Header Portion ?>

			  <?php require_once('../menu.php'); // include Menu Portion ?>
              
        </nav>

        <div id="page-wrapper">
				  <div class="row">
            <div class="col-lg-12">
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['id'])) { echo "Update Audit"; } else { echo "Add Audit";} ?></h3>
            </div>
            <!-- /.col-lg-12 -->
          </div>
			   
          <!-- /.row -->
          <div class="row" style="margin: auto;">
          <!-- Body Starts Here -->
				  <span style="float:right;">
            <button onClick='javascript:location.href="mngaudit.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				  </span>
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
				  <form name="form" method="post" class="forms-sample">
				    <fieldset>
              <legend><h5><b style="color: #752c2c;">Details:</b></h5></legend>	 
			        <div class="row">
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="deptnm">Department Name</label>
                    <select class="form-control" name="deptnm" id="deptnm" <?php if (isset($_GET['id'])) {echo "disabled";} ?>>
                      <?php
                        if (isset($_GET['id'])) {
                          $dept = $row->deptnm;
                          $gtdept = mysqli_query($con, "SELECT * FROM `hr_department` WHERE `id`='$dept'");
                          $fthdept = mysqli_fetch_object($gtdept);
                          echo "<option value='".$fthdept->id."'>".$fthdept->dept_name."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <?php
                        $dptqry = mysqli_query($con, "SELECT * FROM `hr_department` WHERE `status`='1'");
                        while ($fthdpt = mysqli_fetch_object($dptqry)) {
                          echo "<option value='".$fthdpt->id."'>".$fthdpt->dept_name."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="resperson">Responsible Person</label>
                    <select class="form-control" name="resperson" id="resperson" <?php if (isset($_GET['id'])) {echo "disabled";} ?>>
                      <?php
                        if (isset($_GET['id'])) {
                          $resper = $row->resperson;
                          $gtprsn = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$resper'");
                          $fthprsn = mysqli_fetch_object($gtprsn);
                          echo "<option value='".$fthprsn->id."'>".$fthprsn->fullname."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <?php
                        $adtbyqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                        while ($adtbyid = mysqli_fetch_object($adtbyqr)) {
                          echo "<option value='".$adtbyid->id."'>".$adtbyid->fullname."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>

                <div class="col-lg-5">
                  <div class="form-group">
                    <label for="auditarea">Key Area For Audit</label>
                    <input type="text" class="form-control" name="auditarea" id="auditarea" value="<?php if (isset($_GET['id'])) { echo $row->auditarea; } ?>" placeholder="Mention in one line" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-7">
                  <div class="form-group">
                    <label for="description">Description</label>
                    <textarea class="form-control" name="description" id="description" rows="3" placeholder="Brifly describe about the audit" autocomplete="off" style="resize: none;"><?php if (isset($_GET['id'])){ echo $row->description; } ?></textarea>
                  </div>
                </div>
              </div>
              <div class="row">
      					<div class="col-lg-12">	
                  <div class="form-group">
      						  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upadtsbmt"; } else { echo "adtsbmt" ;} ?>" id="adtsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
      				    </div>
                </div>
				      </div>
				    </fieldset>
					</form>
				<p style="padding-top:20px;">&nbsp;</p>

				<!-- //Body Ends Here -->    	
        </div>
        <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
      <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->

      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>

      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>

    </body>
</html>
