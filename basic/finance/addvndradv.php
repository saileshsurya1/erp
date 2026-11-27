<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['vadvncsbmt'])) // Add query
  {   
    $accntid = $_GET['accid'];
    $vendornm = mysqli_real_escape_string($con, $_POST['vendornm']);
    $gstrt = mysqli_real_escape_string($con, $_POST['gstrt']);
    $splysrc = mysqli_real_escape_string($con, $_POST['splysrc']);
    $destsply = mysqli_real_escape_string($con, $_POST['destsply']);
    $splydesc = mysqli_real_escape_string($con, $_POST['splydesc']);
    $vadvamt = mysqli_real_escape_string($con, $_POST['vadvamt']);
    $rvch = mysqli_real_escape_string($con, $_POST['revcharge']);

    if ($rvch == "Yes") {
      $revcharge = "Yes";
    }
    else {
      $revcharge = "No";
    }
    $vadvdt = mysqli_real_escape_string($con, $_POST['vadvdt']);
    $vadvrfrnc = mysqli_real_escape_string($con, $_POST['vadvrfrnc']);
    $paidvia = mysqli_real_escape_string($con, $_POST['paidvia']);
    $vadvdesc = mysqli_real_escape_string($con, $_POST['vadvdesc']);
    $transac_code = "TXN".rand(100,999)."VA".rand(100,999);
    $empid = $_SESSION['ERP_SESS_ID'];

    $created_on = date('Y-m-d H:i:s');

    $insqry = mysqli_query($con, "INSERT INTO `fin_mo_vendor_advance` (`transac_code` ,`bnkaccid`, `vendornm`, `gstrt`, `splysrc`, `destsply`, `splydesc`, `vadvamt`, `revcharge`, `vadvdt`, `vadvrfrnc`, `paidvia`, `vadvdesc`, `created_by`, `created_on`,`status`) VALUES ('$transac_code', '$accntid', '$vendornm', '$gstrt', '$splysrc', '$destsply', '$splydesc', '$vadvamt', '$revcharge', '$vadvdt', '$vadvrfrnc', '$paidvia', '$vadvdesc', '$empid', '$created_on', '1')");

    if ($insqry) {

      // Amount Update Against The Respected Bank Account/ID
        $amtqr = mysqli_query($con, "SELECT `update_amt` FROM `fin_bankaccount` WHERE `status`='1' AND `id`='$accntid'");
        $gtamt = mysqli_fetch_object($amtqr);

        $bnkamt = $gtamt->update_amt;
        $updamt = $bnkamt - $vadvamt;

        $updamtqr = mysqli_query($con, "UPDATE `fin_bankaccount` SET `update_amt`='$updamt' WHERE `id`='$accntid'");
      // End of Amount Update

      // Transaction Record Insertion
        $transqr = mysqli_query($con, "INSERT INTO `fin_banking_transaction` (`txn_code`, `bnkacc_id`, `transac_type`, `form_type`, `transac_dt`, `transac_amt`, `final_amt`, `created_by`, `created_on`, `status`) VALUES ('$transac_code' ,'$accntid', 'Money Out', 'Vendor Advance', '$vadvdt', '$vadvamt', '$updamt', '$empid', '$created_on', '1')");
      // End of Transaction Record Insertion

      $msg = "<p style='color:#1578a5;'><strong>Vendor Advance Details added successfully</strong></p>";
    }
  }
?>

<?php 
  if(isset($_POST['upvadvncsbmt'])) // Update query
  {
    $bnkaccid = $_GET['accid'];
    $transac_code = $_GET['txn'];
    $vendornm = mysqli_real_escape_string($con, $_POST['vendornm']);
    $gstrt = mysqli_real_escape_string($con, $_POST['gstrt']);
    $splysrc = mysqli_real_escape_string($con, $_POST['splysrc']);
    $destsply = mysqli_real_escape_string($con, $_POST['destsply']);
    $splydesc = mysqli_real_escape_string($con, $_POST['splydesc']);
    $vadvamt = mysqli_real_escape_string($con, $_POST['vadvamt']);
    $rvch = mysqli_real_escape_string($con, $_POST['revcharge']);

    if ($rvch == "Yes") {
      $revcharge = "Yes";
    }
    else {
      $revcharge = "No";
    }
    $vadvdt = mysqli_real_escape_string($con, $_POST['vadvdt']);
    $vadvrfrnc = mysqli_real_escape_string($con, $_POST['vadvrfrnc']);
    $paidvia = mysqli_real_escape_string($con, $_POST['paidvia']);
    $vadvdesc = mysqli_real_escape_string($con, $_POST['vadvdesc']);

    $up = mysqli_query($con, "UPDATE `fin_mo_vendor_advance` SET `vendornm`='$vendornm', `gstrt`='$gstrt', `splysrc`='$splysrc', `destsply`='$destsply', `splydesc`='$splydesc', `vadvamt`='$vadvamt', `revcharge`='$revcharge', `vadvdt`='$vadvdt', `vadvrfrnc`='$vadvrfrnc', `paidvia`='$paidvia', `vadvdesc`='$vadvdesc' WHERE `bnkaccid`='$bnkaccid' AND `transac_code`='$transac_code'");

    if ($up) {
      $msg = "Vendor Advance Details Updated Successfully";
    }
  }
?>

<?php
  if(isset($_GET['accid']) && isset($_GET['txn'])) // Fetch query w.r.t `id` 
  {
    $acntid = $_GET['accid'];
    $txncode = $_GET['txn'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_mo_vendor_advance` WHERE `bnkaccid`='$acntid' AND `transac_code`='$txncode'");
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "Update Vendor Advance"; } else { echo "Add Vendor Advance" ;} ?> : Suryam Group</title>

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
	
  $("#vadvncsbmt").click(function(){
    
    var vendornm = $("#vendornm").val();
    var gstrt = $("#gstrt").val();
    var splysrc = $("#splysrc").val();
    var destsply = $("#destsply").val();
    var vadvamt = $("#vadvamt").val();
    var vadvdt = $("#vadvdt").val();
    var paidvia = $("#paidvia").val();

    // Checking for Blank Fields
    var numbers = /^[0-9]+\.?[0-9]*$/;

    if(vendornm ==''){
      $('#vendornm').css("border","2px solid #ec1313");
      alert("Pick The Vendor Name");
      $('#vendornm').focus();
      return false;
    }

    else if (gstrt == '') {
      $('#vendornm').css("border","1px solid #D3D3D3");

      $('#gstrt').css("border","2px solid #ec1313");
      alert("Pick The GST Treatment");
      $('#gstrt').focus();
      return false;
    }

    else if (splysrc == '') {
      $('#vendornm, #gstrt').css("border","1px solid #D3D3D3");

      $('#splysrc').css("border","2px solid #ec1313");
      alert("Mention The Source Of Supply");
      $('#splysrc').focus();
      return false;
    }

    else if (destsply == '') {
      $('#vendornm, #gstrt, #splysrc').css("border","1px solid #D3D3D3");

      $('#destsply').css("border","2px solid #ec1313");
      alert("Mention The Destination Of Supply");
      $('#destsply').focus();
      return false;
    }

    else if (vadvamt == '') {
      $('#vendornm, #gstrt, #splysrc, #destsply').css("border","1px solid #D3D3D3");

      $('#vadvamt').css("border","2px solid #ec1313");
      alert("Provide The Vendor Advance Amount");
      $('#vadvamt').focus();
      return false;
    }

    else if (!vadvamt.match(numbers)) {
      $('#vadvamt').css("border","2px solid #ec1313");
      alert("Provide Vendor Advance Amount In Number Or Decimal Format");
      $('#vadvamt').focus();
      return false;
    }

    else if (vadvdt == '') {
      $('#vendornm, #gstrt, #splysrc, #destsply, #vadvamt').css("border","1px solid #D3D3D3");

      $('#vadvdt').css("border","2px solid #ec1313");
      alert("Pick The Vendor Advance Date");
      $('#vadvdt').focus();
      return false;
    }

    else if (paidvia == '') {
      $('#vendornm, #gstrt, #splysrc, #destsply, #vadvamt, #vadvdt').css("border","1px solid #D3D3D3");

      $('#paidvia').css("border","2px solid #ec1313");
      alert("Pick The Vendor Advance Paid Via");
      $('#paidvia').focus();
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
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "Update Vendor Advance"; } else { echo "Add Vendor Advance" ;} ?></h3>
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
				  <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
          <fieldset>
            <legend><h5><b style="color: #752c2c;">Details:</b></h5></legend>  
            <div class="row">
              <div class="col-lg-3 col-md-6">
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
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="gstrt">GST Treatment</label><br>
                  <select class="form-control" name="gstrt" id="gstrt">
                    <?php
                      if (isset($_GET['accid']) && isset($_GET['txn'])) {
                        echo "<option value='".$row->gstrt."'>".$row->gstrt."</option>";
                      }
                    ?>
                    <option value="">--- Select ---</option>
                    <option value="Registered Business - Regular">Registered Business - Regular</option>
                    <option value="Registered Business - Composition">Registered Business - Composition</option>
                    <option value="Unregistered Business">Unregistered Business</option>
                    <option value="Consumer">Consumer</option>
                    <option value="Overseas">Overseas</option>
                    <option value="Special Economic Zone">Special Economic Zone</option>
                    <option value="Deemed Export">Deemed Export</option>
                  </select>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="splysrc">Source Of Supply</label>
                  <select class="form-control" name="splysrc" id="splysrc">
                    <?php
                      if (isset($_GET['accid']) && isset($_GET['txn'])) {
                        $stid = $row->splysrc;
                        $plcqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
                        $ftst = mysqli_fetch_object($plcqr);

                        echo "<option value = '".$ftst->id."'>".$ftst->sname."</option>";
                      }
                    ?>
                    <option value="">--- Select ---</option>
                    <?php
                      $stqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");
                      while ($fthst = mysqli_fetch_object($stqr)) {
                        echo "<option value='".$fthst->id."'>".$fthst->sname."</option>";
                      }
                    ?>
                  </select>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="destsply">Destination Of Supply</label>
                  <select class="form-control" name="destsply" id="destsply">
                    <?php
                      if (isset($_GET['accid']) && isset($_GET['txn'])) {
                        $stid = $row->destsply;
                        $plcqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
                        $ftst = mysqli_fetch_object($plcqr);

                        echo "<option value = '".$ftst->id."'>".$ftst->sname."</option>";
                      }
                    ?>
                    <option value="">--- Select ---</option>
                    <?php
                      $stqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");
                      while ($fthst = mysqli_fetch_object($stqr)) {
                        echo "<option value='".$fthst->id."'>".$fthst->sname."</option>";
                      }
                    ?>
                  </select>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="splydesc">Description Of Supply</label>
                  <textarea name="splydesc" id="splydesc" class="form-control" rows="3" placeholder="Provide description for goods or services that you are going to supply" autocomplete="off" style="resize: none;"><?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->splydesc; } ?></textarea>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="vadvamt">Amount</label>
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" name="vadvamt" id="vadvamt" class="form-control" placeholder="9699.99" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->vadvamt; } ?>" autocomplete="off" <?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo "readonly"; } ?>>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="revcharge">Reverse Charge</label><br>
                  <input type="checkbox" name="revcharge" id="revcharge" value="Yes"
                  <?php
                    if (isset($_GET['accid']) && isset($_GET['txn'])) {
                      if ($row->revcharge == "Yes") {
                        echo "checked";
                      }
                    }
                  ?>
                  > This transaction is applicable for reverse charge
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="vadvdt">Date</label>
                  <div class='input-group date' id='datetimepicker1'>
                    <input type="text" name="vadvdt" id="vadvdt" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->vadvdt; } ?>" autocomplete="off">
                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="vadvrfrnc">Reference#</label>
                  <input type="text" name="vadvrfrnc" id="vadvrfrnc" class="form-control" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->vadvrfrnc; } ?>" placeholder="Reference of The Vendor Advance" autocomplete="off">
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="paidvia">Paid Via</label>
                  <select class="form-control" name="paidvia" id="paidvia">
                    <?php
                      if (isset($_GET['accid']) && isset($_GET['txn'])) {
                        $rcvid = $row->paidvia;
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
              <div class="col-lg-6">
                <div class="form-group">
                  <label for="vadvdesc">Description</label>
                  <textarea name="vadvdesc" id="vadvdesc" class="form-control" rows="2" placeholder="Describe Briefly" autocomplete="off" style="resize: none;"><?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->vadvdesc; } ?></textarea>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-12">
                <div class="form-group">
                  <input type="submit" name="<?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "upvadvncsbmt"; } else { echo "vadvncsbmt" ;} ?>" id="vadvncsbmt" value="<?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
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
