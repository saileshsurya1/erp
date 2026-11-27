<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['imprstsbmt'])) // Add query
  {   
    $rcvdt = mysqli_real_escape_string($con, $_POST['rcvdt']);
    $byname = mysqli_real_escape_string($con, $_POST['byname']);
    $cstcntr = mysqli_real_escape_string($con, $_POST['cstcntr']);
    $debtbal = mysqli_real_escape_string($con, $_POST['debtbal']);
    $creditbal = mysqli_real_escape_string($con, $_POST['creditbal']);
    $holdamt = mysqli_real_escape_string($con, $_POST['holdamt']);
    $lastentdt = mysqli_real_escape_string($con, $_POST['lastentdt']);
    $exprcvamt = mysqli_real_escape_string($con, $_POST['exprcvamt']);
    $empid = $_SESSION['ERP_SESS_ID'];

    $created_on = date('Y-m-d H:i:s');

    $query="INSERT INTO `fin_imprest` (`rcvdt`, `byname`, `cstcntr`, `debtbal`, `creditbal`, `holdamt`, `lastentdt`, `exprcvamt`, `created_by`, `created_on`, `status`) VALUES ('$rcvdt', '$byname', '$cstcntr', '$debtbal', '$creditbal', '$holdamt', '$lastentdt', '$exprcvamt', '$empid', '$created_on', '1')";

    $sql = mysqli_query($con , $query);
    if($sql) {
      $msg="Imprest Details Added Successfully.";
    }
  }
?>

<?php 
  if(isset($_POST['upimprstsbmt'])) // Update query
  {
    $id = $_GET['id'];
    $rcvdt = mysqli_real_escape_string($con, $_POST['rcvdt']);
    $byname = mysqli_real_escape_string($con, $_POST['byname']);
    $cstcntr = mysqli_real_escape_string($con, $_POST['cstcntr']);
    $debtbal = mysqli_real_escape_string($con, $_POST['debtbal']);
    $creditbal = mysqli_real_escape_string($con, $_POST['creditbal']);
    $holdamt = mysqli_real_escape_string($con, $_POST['holdamt']);
    $lastentdt = mysqli_real_escape_string($con, $_POST['lastentdt']);
    $exprcvamt = mysqli_real_escape_string($con, $_POST['exprcvamt']);

    $up="UPDATE `fin_imprest` SET `rcvdt`='$rcvdt', `byname`='$byname', `cstcntr`='$cstcntr', `debtbal`='$debtbal', `creditbal`='$creditbal', `holdamt`='$holdamt', `lastentdt`='$lastentdt', `exprcvamt`='$exprcvamt' WHERE `id`=".$id;

    $upsql = mysqli_query($con , $up);
    
    if($upsql) { $msg="Imprest Details Updated Successfully."; }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_imprest` WHERE `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['id'])) { echo "Update Imprest"; } else { echo "Add Imprest" ;} ?> : Suryam Group</title>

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
	
  $("#imprstsbmt").click(function(){
    	
    var rcvdt = $("#rcvdt").val();
    var byname = $("#byname").val();
    var cstcntr = $("#cstcntr").val();
    var debtbal = $("#debtbal").val();
    var creditbal = $("#creditbal").val();
    var holdamt = $("#holdamt").val();
    var lastentdt = $("#lastentdt").val();
    var exprcvamt = $("#exprcvamt").val();

    // Checking for Blank Fields.

    if(rcvdt ==''){
      $('#rcvdt').css("border","2px solid #ec1313");
      alert("Select The Received Date");
      $('#rcvdt').focus();
      return false;
    }

    else if (byname == '') {
      $('#rcvdt').css("border","1px solid #D3D3D3");

      $('#byname').css("border","2px solid #ec1313");
      alert("Mention The Name");
      $('#byname').focus();
      return false;
    }

    else if (cstcntr == '') {
      $('#rcvdt, #byname').css("border","1px solid #D3D3D3");

      $('#cstcntr').css("border","2px solid #ec1313");
      alert("Select The Cost Center");
      $('#cstcntr').focus();
      return false;
    }

    else if (debtbal == '') {
      $('#rcvdt, #byname, #cstcntr').css("border","1px solid #D3D3D3");

      $('#debtbal').css("border","2px solid #ec1313");
      alert("Mention The Debit Balance");
      $('#debtbal').focus();
      return false;
    }

    else if (creditbal == '') {
      $('#rcvdt, #byname, #cstcntr, #debtbal').css("border","1px solid #D3D3D3");

      $('#creditbal').css("border","2px solid #ec1313");
      alert("Mention The Credit Balance");
      $('#creditbal').focus();
      return false;
    }

    else if (holdamt == '') {
      $('#rcvdt, #byname, #cstcntr, #debtbal, #creditbal').css("border","1px solid #D3D3D3");

      $('#holdamt').css("border","2px solid #ec1313");
      alert("Mention The Hold Amount");
      $('#holdamt').focus();
      return false;
    }

    else if (lastentdt == '') {
      $('#rcvdt, #byname, #cstcntr, #debtbal, #creditbal, #holdamt').css("border","1px solid #D3D3D3");

      $('#lastentdt').css("border","2px solid #ec1313");
      alert("Pick The Last Entry Date");
      $('#lastentdt').focus();
      return false;
    }

    else if (exprcvamt == '') {
      $('#rcvdt, #byname, #cstcntr, #debtbal, #creditbal, #holdamt, #lastentdt').css("border","1px solid #D3D3D3");

      $('#exprcvamt').css("border","2px solid #ec1313");
      alert("Mention The Expenses Received Amount");
      $('#exprcvamt').focus();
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
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['id'])) { echo "Update Imprest"; } else { echo "Add Imprest" ;} ?></h3>
            </div>
            <!-- /.col-lg-12 -->
          </div>
			   
          <!-- /.row -->
          <div class="row" style="margin: auto;">
          <!-- Body Starts Here -->
				  <span style="float:right;">
            <button onClick='javascript:location.href="mngimprest.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				  </span>
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
				  <form name="form" method="post" class="forms-sample">
				    <fieldset>
              <legend><h5><b style="color: #752c2c;">Details:</b></h5></legend>	 
			        <div class="row">
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="rcvdt">Received Date</label>
                    <div class='input-group date' id='datetimepicker1'>
                      <input type="text" name="rcvdt" id="rcvdt" class="form-control" placeholder="yyyy-mm-dd" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->rcvdt; } ?>">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="byname">Name</label>
                    <input type="text" class="form-control" name="byname" id="byname" placeholder="Name of The Person" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->byname; } ?>">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="cstcntr">Cost Center</label>
                    <select class="form-control" name="cstcntr" id="cstcntr">
                      <?php
                        if (isset($_GET['id'])) {
                          $cstcen = $row->cstcntr;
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
                    <label for="debtbal">Debit Balance</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="debtbal" id="debtbal" class="form-control" placeholder="9699.99" value="<?php if(isset($_GET['id'])) { echo $row->debtbal; } ?>" autocomplete="off">
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="creditbal">Credit Balance</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="creditbal" id="creditbal" class="form-control" placeholder="9699.99" value="<?php if(isset($_GET['id'])) { echo $row->creditbal; } ?>" autocomplete="off">
                    </div>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="holdamt">Hold Amount</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="holdamt" id="holdamt" class="form-control" placeholder="9699.99" value="<?php if(isset($_GET['id'])) { echo $row->holdamt; } ?>" autocomplete="off">
                    </div>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="lastentdt">Last Date Entry</label>
                    <div class='input-group date' id='datetimepicker2'>
                      <input type="text" name="lastentdt" id="lastentdt" class="form-control" placeholder="yyyy-mm-dd" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->lastentdt; } ?>">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="exprcvamt">Expenses Received Amount</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="exprcvamt" id="exprcvamt" class="form-control" placeholder="9699.99" value="<?php if(isset($_GET['id'])) { echo $row->exprcvamt; } ?>" autocomplete="off">
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
      					<div class="col-lg-12">	
                  <div class="form-group">
      						  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upimprstsbmt"; } else { echo "imprstsbmt" ;} ?>" id="imprstsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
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
