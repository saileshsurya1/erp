<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['ncsbmt'])) // Add query
  {   
    $ncbydept = mysqli_real_escape_string($con, $_POST['ncbydept']);
    $ncbyperson = mysqli_real_escape_string($con, $_POST['ncbyperson']);
    $nctodept = mysqli_real_escape_string($con, $_POST['nctodept']);
    $nctoperson = mysqli_real_escape_string($con, $_POST['nctoperson']);
    $nctopmail = mysqli_real_escape_string($con, $_POST['nctopmail']);
    $ncdetails = mysqli_real_escape_string($con, $_POST['ncdetails']);
    $costimpact = mysqli_real_escape_string($con, $_POST['costimpact']);
    $suggestion = mysqli_real_escape_string($con, $_POST['suggestion']);
    $empid = $_SESSION['ERP_SESS_ID'];
    $unique_code = "N".rand(100,999)."C".rand(100,999);

    $created_on = date('Y-m-d H:i:s');

    $query="INSERT INTO `nc_noncompliance` (`unique_code`, `ncbydept`, `ncbyperson`, `nctodept`, `nctoperson`, `nctopmail`, `ncdetails`, `costimpact`, `suggestion`, `created_by`, `created_on`, `status`) VALUES ('$unique_code','$ncbydept', '$ncbyperson', '$nctodept', '$nctoperson', '$nctopmail', '$ncdetails', '$costimpact', '$suggestion', '$empid', '$created_on', '1')";

    $sql = mysqli_query($con , $query);
    if($sql) {
      $msg="Non-Compliance Details Added Successfully.";
    }
  }
?>

<?php 
  if(isset($_POST['upncsbmt'])) // Update query
  {
    $id = $_GET['id'];
    // $ncbydept = mysqli_real_escape_string($con, $_POST['ncbydept']);
    // $ncbyperson = mysqli_real_escape_string($con, $_POST['ncbyperson']);
    // $nctodept = mysqli_real_escape_string($con, $_POST['nctodept']);
    // $nctoperson = mysqli_real_escape_string($con, $_POST['nctoperson']);
    // $nctopmail = mysqli_real_escape_string($con, $_POST['nctopmail']);
    $ncdetails = mysqli_real_escape_string($con, $_POST['ncdetails']);
    $costimpact = mysqli_real_escape_string($con, $_POST['costimpact']);
    $suggestion = mysqli_real_escape_string($con, $_POST['suggestion']);

    $up="UPDATE `nc_noncompliance` SET `ncdetails`='$ncdetails', `costimpact`='$costimpact', `suggestion`='$suggestion' WHERE `id`=".$id;

    $upsql = mysqli_query($con, $up);
    
    if($upsql) { $msg="Non-Compliance Details Updated Successfully."; }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `nc_noncompliance` WHERE `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php if(isset($_GET['id'])) { echo "Update Non-Compliance"; } else { echo "Add Non-Compliance" ;} ?> : Suryam Group</title>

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
	
  $("#ncsbmt").click(function(){
    	
    var ncbydept = $("#ncbydept").val();
    var ncbyperson = $("#ncbyperson").val();
    var nctodept = $("#nctodept").val();
    var nctoperson = $("#nctoperson").val();
    var nctopmail = $("#nctopmail").val();
    var ncdetails = $("#ncdetails").val();
    var costimpact = $("#costimpact").val();
    var suggestion = $("#suggestion").val();

    // Checking for Blank Fields.

    if(ncbydept ==''){
      $('#ncbydept').css("border","2px solid #ec1313");
      alert("Select Non-Compliance Issued By Department");
      $('#ncbydept').focus();
      return false;
    }

    else if (ncbyperson == '') {
      $('#ncbydept').css("border","1px solid #D3D3D3");

      $('#ncbyperson').css("border","2px solid #ec1313");
      alert("Select NC Issued By Person Name");
      $('#ncbyperson').focus();
      return false;
    }

    else if (nctodept == '') {
      $('#ncbydept, #ncbyperson').css("border","1px solid #D3D3D3");

      $('#nctodept').css("border","2px solid #ec1313");
      alert("Select Non-Compliance Issued To Department");
      $('#nctodept').focus();
      return false;
    }

    else if (nctoperson == '') {
      $('#ncbydept, #ncbyperson, #nctodept').css("border","1px solid #D3D3D3");

      $('#nctoperson').css("border","2px solid #ec1313");
      alert("Select NC Issued To Person Name");
      $('#nctoperson').focus();
      return false;
    }

    else if (nctopmail == '') {
      $('#ncbydept, #ncbyperson, #nctodept, #nctoperson').css("border","1px solid #D3D3D3");

      $('#nctopmail').css("border","2px solid #ec1313");
      alert("Provide NC Issued To Person Email-ID");
      $('#nctopmail').focus();
      return false;
    }

    else if (ncdetails == '') {
      $('#ncbydept, #ncbyperson, #nctodept, #nctoperson, #nctopmail').css("border","1px solid #D3D3D3");

      $('#ncdetails').css("border","2px solid #ec1313");
      alert("Provide NC Details");
      $('#ncdetails').focus();
      return false;
    }

    else if (costimpact == '') {
      $('#ncbydept, #ncbyperson, #nctodept, #nctoperson, #nctopmail, #ncdetails').css("border","1px solid #D3D3D3");

      $('#costimpact').css("border","2px solid #ec1313");
      alert("Mention The Total Cost Impact");
      $('#costimpact').focus();
      return false;
    }

    else if (suggestion == '') {
      $('#ncbydept, #ncbyperson, #nctodept, #nctoperson, #nctopmail, #ncdetails, #costimpact').css("border","1px solid #D3D3D3");

      $('#suggestion').css("border","2px solid #ec1313");
      alert("Provide The Future Suggestion");
      $('#suggestion').focus();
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
   $(function () {
    $('#datetimepicker1,#datetimepicker2').datetimepicker({
      format:'YYYY-MM-DD',
    });
  });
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
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['id'])) { echo "Update Non-Compliance"; } else { echo "Add Non-Compliance" ;} ?></h3>
            </div>
            <!-- /.col-lg-12 -->
          </div>
			   
          <!-- /.row -->
          <div class="row" style="margin: auto;">
          <!-- Body Starts Here -->
				  <span style="float:right;">
            <button onClick='javascript:location.href="mngnoncompliance.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				  </span>
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
				  <form name="form" method="post" class="forms-sample">
				    <fieldset>
              <legend><h5><b style="color: #752c2c;">Non-Compliance Issued By:</b></h5></legend>	 
			        <div class="row">
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="ncbydept">NC Issued By Department</label>
                    <select class="form-control" name="ncbydept" id="ncbydept" <?php if (isset($_GET['id'])) {echo "disabled";} ?>>
                      <?php
                        if (isset($_GET['id'])) {
                          $deptby = $row->ncbydept;
                          $gtdept = mysqli_query($con, "SELECT * FROM `hr_department` WHERE `id`='$deptby'");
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
                    <label for="ncbyperson">NC Issued By Person</label>
                    <select class="form-control" name="ncbyperson" id="ncbyperson" <?php if (isset($_GET['id'])) {echo "disabled";} ?>>
                      <?php
                        if (isset($_GET['id'])) {
                          $ncby = $row->ncbyperson;
                          $gtncby = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$ncby'");
                          $fthncby = mysqli_fetch_object($gtncby);
                          echo "<option value='".$fthncby->id."'>".$fthncby->fullname."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <?php
                        $ncbyqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                        while ($ncbyid = mysqli_fetch_object($ncbyqr)) {
                          echo "<option value='".$ncbyid->id."'>".$ncbyid->fullname."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
              </div>
              
              <legend><h5><b style="color: #752c2c;">Non-Compliance Issued To:</b></h5></legend>
              <div class="row">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="nctodept">NC Issued To Department</label>
                    <select class="form-control" name="nctodept" id="nctodept" <?php if (isset($_GET['id'])) {echo "disabled";} ?>>
                      <?php
                        if (isset($_GET['id'])) {
                          $deptto = $row->nctodept;
                          $gtdepto = mysqli_query($con, "SELECT * FROM `hr_department` WHERE `id`='$deptto'");
                          $fthdeptto = mysqli_fetch_object($gtdepto);
                          echo "<option value='".$fthdeptto->id."'>".$fthdeptto->dept_name."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <?php
                        $dptqr = mysqli_query($con, "SELECT * FROM `hr_department` WHERE `status`='1'");
                        while ($fchdpt = mysqli_fetch_object($dptqr)) {
                          echo "<option value='.$fchdpt->id.'>".$fchdpt->dept_name."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="nctoperson">NC Issued To Person</label>
                    <select class="form-control" name="nctoperson" id="nctoperson" <?php if (isset($_GET['id'])) {echo "disabled";} ?>>
                      <?php
                        if (isset($_GET['id'])) {
                          $ncto = $row->nctoperson;
                          $gtncto = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$ncto'");
                          $fthncto = mysqli_fetch_object($gtncto);
                          echo "<option value='".$fthncto->id."'>".$fthncto->fullname."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <?php
                        $nctoqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                        while ($nctoid = mysqli_fetch_object($nctoqr)) {
                          echo "<option value='".$nctoid->id."'>".$nctoid->fullname."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="nctopmail">NC Issued To Person Mail ID</label>
                    <input type="email" class="form-control" name="nctopmail" id="nctopmail" value="<?php if (isset($_GET['id'])){ echo $row->nctopmail; } ?>" placeholder="example@mail.com" autocomplete="off" <?php if (isset($_GET['id'])) {echo "readonly";} ?>>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="ncdetails">NC Details</label>
                    <textarea class="form-control" name="ncdetails" id="ncdetails" rows="3" placeholder="Non-Compliance Details" autocomplete="off" style="resize: none;"><?php if (isset($_GET['id'])){ echo $row->ncdetails; } ?></textarea>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="costimpact">Cost Impact</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" class="form-control" name="costimpact" id="costimpact" value="<?php if (isset($_GET['id'])){ echo $row->costimpact; } ?>" placeholder="9999.99" autocomplete="off">
                    </div>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="suggestion">Future Suggestion</label>
                    <textarea class="form-control" name="suggestion" id="suggestion" rows="3" placeholder="Suggestions for Future" autocomplete="off" style="resize: none;"><?php if (isset($_GET['id'])){ echo $row->suggestion; } ?></textarea>
                  </div>
                </div>
              </div>
              <div class="row">
      					<div class="col-lg-12">	
                  <div class="form-group">
      						  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upncsbmt"; } else { echo "ncsbmt" ;} ?>" id="ncsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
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
