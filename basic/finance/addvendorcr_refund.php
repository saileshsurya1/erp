<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['vcrsbmt'])) // Add query
  {   
    $accntid = $_GET['accid'];
    $vendornm = mysqli_real_escape_string($con, $_POST['vendornm']);
    $rfndcrdt = mysqli_real_escape_string($con, $_POST['rfndcrdt']);
    $rfrnc = mysqli_real_escape_string($con, $_POST['rfrnc']);
    $rcvia = mysqli_real_escape_string($con, $_POST['rcvia']);
    $dscrptn = mysqli_real_escape_string($con, $_POST['dscrptn']);
    $transac_code = "TXN".rand(100,999)."VCR".rand(100,999);
    $empid = $_SESSION['ERP_SESS_ID'];

    $created_on = date('Y-m-d H:i:s');

    $insqry = mysqli_query($con, "INSERT INTO `fin_mi_vndrcrrefund` (`transac_code`, `bnkaccid`, `vendornm`, `rfndcrdt`, `rcvia`, `rfrnc`, `dscrptn`, `created_by`, `created_on`,`status`) VALUES ('$transac_code', '$accntid', '$vendornm', '$rfndcrdt', '$rcvia', '$rfrnc', '$dscrptn', '$empid', '$created_on', '1')");

    if ($insqry) {

      // Amount Update Against The Respected Bank Account/ID
        $amtqr = mysqli_query($con, "SELECT `update_amt` FROM `fin_bankaccount` WHERE `status`='1' AND `id`='$accntid'");
        $gtamt = mysqli_fetch_object($amtqr);

        $updamt = $gtamt->update_amt;
      // End of Amount Update

      // Transaction Record Insertion
        $transqr = mysqli_query($con, "INSERT INTO `fin_banking_transaction` (`txn_code`, `bnkacc_id`, `transac_type`, `form_type`, `transac_dt`, `transac_amt`, `final_amt`, `created_by`, `created_on`, `status`) VALUES ('$transac_code' ,'$accntid', 'Money In', 'Vendor Credit Refund', '$rfndcrdt', '0', '$updamt', '$empid', '$created_on', '1')");
      // End of Transaction Record Insertion

      $msg="Vendor Credit Refund Added Successfully";
    }
  }
?>

<?php 
  if(isset($_POST['upvcrsbmt'])) // Update query
  {
    $bnkaccid = $_GET['accid'];
    $transac_code = $_GET['txn'];
    $vendornm = mysqli_real_escape_string($con, $_POST['vendornm']);
    $rfndcrdt = mysqli_real_escape_string($con, $_POST['rfndcrdt']);
    $rfrnc = mysqli_real_escape_string($con, $_POST['rfrnc']);
    $rcvia = mysqli_real_escape_string($con, $_POST['rcvia']);
    $dscrptn = mysqli_real_escape_string($con, $_POST['dscrptn']);

    $up = mysqli_query($con, "UPDATE `fin_mi_vndrcrrefund` SET `vendornm`='$vendornm', `rfndcrdt`='$rfndcrdt', `rfrnc`='$rfrnc', `rcvia`='$rcvia', `dscrptn`='$dscrptn' WHERE `bnkaccid`='$bnkaccid' AND `transac_code`='$transac_code'");

    if ($up) {
      $msg = "Vendor Credit Refund Updated Successfully";
    }
  }
?>

<?php
  if(isset($_GET['accid']) && isset($_GET['txn'])) // Fetch query w.r.t `id` 
  {
    $acntid = $_GET['accid'];
    $txncode = $_GET['txn'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_mi_vndrcrrefund` WHERE `bnkaccid`='$acntid' AND `transac_code`='$txncode'");
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "Update Vendor Credit Refund"; } else { echo "Add Vendor Credit Refund" ;} ?> : Suryam Group</title>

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
	
  $("#vcrsbmt").click(function(){
    	
    var vendornm = $("#vendornm").val();
    var rfndcrdt = $("#rfndcrdt").val();
    var rcvia = $("#rcvia").val();

    // Checking for Blank Fields.

    if(vendornm ==''){
      $('#vendornm').css("border","2px solid #ec1313");
      alert("Select The vendor Name");
      $('#vendornm').focus();
      return false;
    }

    else if (rfndcrdt == '') {
      $('#vendornm').css("border","1px solid #D3D3D3");

      $('#rfndcrdt').css("border","2px solid #ec1313");
      alert("Pick The Refund Date");
      $('#rfndcrdt').focus();
      return false;
    }

    else if (rcvia == '') {
      $('#vendornm, #rfndcrdt').css("border","1px solid #D3D3D3");

      $('#rcvia').css("border","2px solid #ec1313");
      alert("Select The Payment Received Method");
      $('#rcvia').focus();
      return false;
    }

    else {
    	return true;
    }
  });
});

</script>

<script>
   $(function () {
    $('#datetimepicker1').datetimepicker({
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
				  <div class="row">
            <div class="col-lg-12">
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "Update Vendor Credit Refund"; } else { echo "Add Vendor Credit Refund" ;} ?></h3>
            </div>
            <!-- /.col-lg-12 -->
          </div>
			   
          <!-- /.row -->
          <div class="row" style="margin: auto;">
          <!-- Body Starts Here -->
				  <span style="float:right;">
            <button onClick='<?php if(isset($msg)) { echo 'javascript:history.go(-2)';} else{ echo 'javascript:history.go(-1)';}?>' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				  </span>
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
				  <form name="form" method="post" class="forms-sample">
				    <fieldset>
              <legend><h5><b style="color: #752c2c;">Details:</b></h5></legend>	 
			        <div class="row">
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="vendornm">Vendor</label>
                    <select class="form-control" name="vendornm" id="vendornm">
                      <?php
                        if (isset($_GET['accid']) && isset($_GET['txn'])) {
                          $vndrid = $row->vendornm;
                          $vndr = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `id`='$vndrid' AND `status`='1'");
                          $vname = mysqli_fetch_object($vndr);

                          echo "<option value='".$vname->id."'>".$vname->vendor_name."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <?php
                        $vqr = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `status`='1' ORDER BY `vendor_name` ASC");
                        while ($fthvqr = mysqli_fetch_object($vqr)) {
                          echo "<option value='".$fthvqr->id."'>".$fthvqr->vendor_name."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="rfndcrdt">Credit Refund Date</label>
                    <div class='input-group date' id='datetimepicker1'>
                      <input type="text" name="rfndcrdt" id="rfndcrdt" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->rfndcrdt; } ?>" autocomplete="off">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="rcvia">Received Via</label>
                    <select class="form-control" name="rcvia" id="rcvia">
                      <?php
                        if (isset($_GET['accid']) && isset($_GET['txn'])) {
                          $rcvid = $row->rcvia;
                          $gtrcv = mysqli_query($con, "SELECT * FROM `fin_paymode` WHERE `id`='$rcvid'");
                          $fchrcv = mysqli_fetch_object($gtrcv);
                          echo "<option value='".$fchrcv->id."'>".$fchrcv->paymode."</option>";
                        }
                      ?>
                      <option value="">-- Select --</option>
                      <?php
                        $rcvqr = mysqli_query($con, "SELECT * FROM `fin_paymode` WHERE `status`='1'");
                        while ($fthrv = mysqli_fetch_object($rcvqr)) {
                          echo "<option value='".$fthrv->id."'>".$fthrv->paymode."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="rfrnc">Reference#</label>
                    <input type="text" name="rfrnc" id="rfrnc" class="form-control" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->rfrnc; } ?>" placeholder="Mention The rfrnc" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="dscrptn">Description</label>
                    <textarea name="dscrptn" id="dscrptn" class="form-control" rows="2" placeholder="Describe Briefly" autocomplete="off" style="resize: none;"><?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->dscrptn; } ?></textarea>
                  </div>
                </div>
              </div>
              <div class="row">
      					<div class="col-lg-12">
                  <div class="form-group">
      						  <input type="submit" name="<?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "upvcrsbmt"; } else { echo "vcrsbmt" ;} ?>" id="vcrsbmt" value="<?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
      				    </div>
                </div>
				      </div>
				    </fieldset>
					</form>
				<!-- <p style="padding-top:20px;">&nbsp;</p> -->
							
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
