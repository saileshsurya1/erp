<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['rentsbmt'])) // Add query
  {   
    $orgnm = mysqli_real_escape_string($con, $_POST['orgnm']);
    $costcntr = mysqli_real_escape_string($con, $_POST['costcntr']);
    $roomtype = mysqli_real_escape_string($con, $_POST['roomtype']);
    $owner = mysqli_real_escape_string($con, $_POST['owner']);
    $rentpm = mysqli_real_escape_string($con, $_POST['rentpm']);
    $duedt = mysqli_real_escape_string($con, $_POST['duedt']);
    $paydt = mysqli_real_escape_string($con, $_POST['paydt']);
    $inaccount = mysqli_real_escape_string($con, $_POST['inaccount']);
    $acntnum = mysqli_real_escape_string($con, $_POST['acntnum']);
    $banknm = mysqli_real_escape_string($con, $_POST['banknm']);
    $empid = $_SESSION['ERP_SESS_ID'];

    $created_on = date('Y-m-d H:i:s');

    $query="INSERT INTO `fin_rents` (`orgnm`, `costcntr`, `roomtype`, `owner`, `rentpm`, `duedt`, `paydt`, `inaccount`, `acntnum`, `banknm`, `created_by`, `created_on`, `status`) VALUES ('$orgnm', '$costcntr', '$roomtype', '$owner', '$rentpm', '$duedt', '$paydt', '$inaccount', '$acntnum', '$banknm', '$empid', '$created_on', '1')";

    $sql = mysqli_query($con , $query);
    if($sql) {
      $msg="Rent Details Added Successfully.";
    }
  }
?>

<?php 
  if(isset($_POST['uprentsbmt'])) // Update query
  {
    $id = $_GET['id'];
    $orgnm = mysqli_real_escape_string($con, $_POST['orgnm']);
    $costcntr = mysqli_real_escape_string($con, $_POST['costcntr']);
    $roomtype = mysqli_real_escape_string($con, $_POST['roomtype']);
    $owner = mysqli_real_escape_string($con, $_POST['owner']);
    $rentpm = mysqli_real_escape_string($con, $_POST['rentpm']);
    $duedt = mysqli_real_escape_string($con, $_POST['duedt']);
    $paydt = mysqli_real_escape_string($con, $_POST['paydt']);
    $inaccount = mysqli_real_escape_string($con, $_POST['inaccount']);
    $acntnum = mysqli_real_escape_string($con, $_POST['acntnum']);
    $banknm = mysqli_real_escape_string($con, $_POST['banknm']);

    $up="UPDATE `fin_rents` SET `orgnm`='$orgnm', `costcntr`='$costcntr', `roomtype`='$roomtype', `owner`='$owner', `rentpm`='$rentpm', `duedt`='$duedt', `paydt`='$paydt', `inaccount`='$inaccount', `acntnum`='$acntnum', `banknm`='$banknm' WHERE `id`=".$id;

    $upsql = mysqli_query($con , $up);
    
    if($upsql) { $msg="Rent Details Updated Successfully."; }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_rents` WHERE `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['id'])) { echo "Update Rent"; } else { echo "Add Rent" ;} ?> : Suryam Group</title>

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
	
  $("#rentsbmt").click(function(){
    	
    var orgnm = $("#orgnm").val();
    var costcntr = $("#costcntr").val();
    var roomtype = $("#roomtype").val();
    var owner = $("#owner").val();
    var rentpm = $("#rentpm").val();
    var duedt = $("#duedt").val();
    var paydt = $("#paydt").val();
    var inaccount = $("#inaccount").val();
    var acntnum = $("#acntnum").val();
    var banknm = $("#banknm").val();

    // Checking for Blank Fields.

    if(orgnm ==''){
      $('#orgnm').css("border","2px solid #ec1313");
      alert("Pick The Name of The Organisation");
      $('#orgnm').focus();
      return false;
    }

    else if (costcntr == '') {
      $('#orgnm').css("border","1px solid #D3D3D3");

      $('#costcntr').css("border","2px solid #ec1313");
      alert("Pick The Cost Center");
      $('#costcntr').focus();
      return false;
    }

    else if (roomtype == '') {
      $('#orgnm, #costcntr').css("border","1px solid #D3D3D3");

      $('#roomtype').css("border","2px solid #ec1313");
      alert("Select The Type of Room That Has Given On Rent");
      $('#roomtype').focus();
      return false;
    }

    else if (owner == '') {
      $('#orgnm, #costcntr, #roomtype').css("border","1px solid #D3D3D3");

      $('#owner').css("border","2px solid #ec1313");
      alert("Mention The Owner's Name");
      $('#owner').focus();
      return false;
    }

    else if (rentpm == '') {
      $('#orgnm, #costcntr, #roomtype, #owner').css("border","1px solid #D3D3D3");

      $('#rentpm').css("border","2px solid #ec1313");
      alert("Provide The Total Rent Amount Per Month");
      $('#rentpm').focus();
      return false;
    }

    else if (duedt == '') {
      $('#orgnm, #costcntr, #roomtype, #owner, #rentpm').css("border","1px solid #D3D3D3");

      $('#duedt').css("border","2px solid #ec1313");
      alert("Pick The Due Date");
      $('#duedt').focus();
      return false;
    }

    else if (paydt == '') {
      $('#orgnm, #costcntr, #roomtype, #owner, #rentpm, #duedt').css("border","1px solid #D3D3D3");

      $('#paydt').css("border","2px solid #ec1313");
      alert("Pick The Payment Date");
      $('#paydt').focus();
      return false;
    }

    else if (inaccount == '') {
      $('#orgnm, #costcntr, #roomtype, #owner, #rentpm, #duedt, #paydt').css("border","1px solid #D3D3D3");

      $('#inaccount').css("border","2px solid #ec1313");
      alert("Mention The Bank Account Name of Person of Whom The Rent Amount Will Be Credited");
      $('#inaccount').focus();
      return false;
    }

    else if (acntnum == '') {
      $('#orgnm, #costcntr, #roomtype, #owner, #rentpm, #duedt, #paydt, #balance').css("border","1px solid #D3D3D3");

      $('#acntnum').css("border","2px solid #ec1313");
      alert("Provide The Account Number of The Person");
      $('#acntnum').focus();
      return false;
    }

    else if (banknm == '') {
      $('#orgnm, #costcntr, #roomtype, #owner, #rentpm, #duedt, #paydt, #balance, #acntnum').css("border","1px solid #D3D3D3");

      $('#banknm').css("border","2px solid #ec1313");
      alert("Mention The Name of The Bank");
      $('#banknm').focus();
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
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['id'])) { echo "Update Rent"; } else { echo "Add Rent" ;} ?></h3>
            </div>
            <!-- /.col-lg-12 -->
          </div>
			   
          <!-- /.row -->
          <div class="row">
          <!-- Body Starts Here -->
				  <span style="float:right;">
            <button onClick='javascript:location.href="mngrentrpt.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				  </span>
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
				  <form name="form" method="post" class="forms-sample">
				    <fieldset>
              <legend><h5><b style="color: #752c2c;">Details:</b></h5></legend>	 
			        <div class="row">
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="orgnm">Organisation Name</label>
                    <select class="form-control" name="orgnm" id="orgnm">
                      <?php
                        if (isset($_GET['id'])) {
                          $org = $row->orgnm;
                          $gtorg = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$org'");
                          $fchorg = mysqli_fetch_object($gtorg);
                          echo "<option value='".$fchorg->id."'>".$fchorg->organisation."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <?php
                        $getorgs = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1'");
                        while ($fthorg = mysqli_fetch_object($getorgs)) {
                          echo "<option value='".$fthorg->id."'>".$fthorg->organisation."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="costcntr">Cost Center</label>
                    <select class="form-control" name="costcntr" id="costcntr">
                      <?php
                        if (isset($_GET['id'])) {
                          $cstcen = $row->costcntr;
                          $gtcc = mysqli_query($con, "SELECT * FROM `fin_costcenter` WHERE `id`='$cstcen'");
                          $fchcc = mysqli_fetch_object($gtcc);
                          echo "<option value='".$fchcc->id."'>".$fchcc->ccname."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <?php
                        $getccs = mysqli_query($con, "SELECT * FROM `fin_costcenter` WHERE `status`='1'");
                        while ($fthcc = mysqli_fetch_object($getccs)) {
                          echo "<option value='".$fthcc->id."'>".$fthcc->ccname."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="roomtype">Room Type</label>
                    <select class="form-control" name="roomtype" id="roomtype">
                      <?php
                        if (isset($_GET['id'])) {
                          echo "<option value='".$row->roomtype."'>".$row->roomtype."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <option value="Rented Room">Rented Room</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="owner">Owner Name</label>
                    <input type="text" class="form-control" name="owner" id="owner" placeholder="Name of The Bank Owner" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->owner; } ?>">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="rentpm">Rent Per Month</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="rentpm" id="rentpm" class="form-control" placeholder="9699.99" value="<?php if(isset($_GET['id'])) { echo $row->rentpm; } ?>" autocomplete="off">
                    </div>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="duedt">Due Date</label>
                    <div class='input-group date' id='datetimepicker1'>
                      <input type="text" name="duedt" id="duedt" class="form-control" placeholder="yyyy-mm-dd" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->duedt; } ?>">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="paydt">Payment Date</label>
                    <div class='input-group date' id='datetimepicker2'>
                      <input type="text" name="paydt" id="paydt" class="form-control" placeholder="yyyy-mm-dd" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->paydt; } ?>">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="inaccount">In The Account</label>
                    <input type="text" class="form-control" name="inaccount" id="inaccount" placeholder="In The Account of Whom?" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->inaccount; } ?>">
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="acntnum">Account Number</label>
                    <input type="text" class="form-control" name="acntnum" id="acntnum" placeholder="Account Number" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->acntnum; } ?>">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="banknm">Bank Name</label>
                    <input type="text" class="form-control" name="banknm" id="banknm" placeholder="Name of The Bank" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->banknm; } ?>">
                  </div>
                </div>
      					<div class="col-lg-12">	
                  <div class="form-group">
      						  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "uprentsbmt"; } else { echo "rentsbmt" ;} ?>" id="rentsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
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
