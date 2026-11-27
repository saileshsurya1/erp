<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['expnssbmt'])) // Add query
  {   
    $accntid = $_GET['accid'];
    $expnsacc = mysqli_real_escape_string($con, $_POST['expnsacc']);
    $exptyp = mysqli_real_escape_string($con, $_POST['exptyp']);
    $expnsdt = mysqli_real_escape_string($con, $_POST['expnsdt']);
    $hsnsac = mysqli_real_escape_string($con, $_POST['hsnsac']);
    $expamt = mysqli_real_escape_string($con, $_POST['expamt']);
    $vndrnm = mysqli_real_escape_string($con, $_POST['vndrnm']);
    $gsttreat = mysqli_real_escape_string($con, $_POST['gsttreat']);
    $destplace = mysqli_real_escape_string($con, $_POST['destplace']);
    $rvch = mysqli_real_escape_string($con, $_POST['revchrg']);

    if ($rvch == "Yes") {
      $revchrg = "Yes";
    }
    else {
      $revchrg = "No";
    }
    $exptax = mysqli_real_escape_string($con, $_POST['exptax']);
    $expinvoice = mysqli_real_escape_string($con, $_POST['expinvoice']);
    $expdesc = mysqli_real_escape_string($con, $_POST['expdesc']);
    $epxcstmr = mysqli_real_escape_string($con, $_POST['epxcstmr']);
    $transac_code = "TXN".rand(100,999)."EXP".rand(100,999);
    $empid = $_SESSION['ERP_SESS_ID'];

    $created_on = date('Y-m-d H:i:s');

    if ($_FILES['expattach']['name'] != '') {
      $edoc = pathinfo($_FILES['expattach']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $docext = pathinfo($_FILES['expattach']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $expattach = $edoc.'-'.time().'.'.$docext;
      move_uploaded_file($_FILES["expattach"]["tmp_name"], 'uploads/expensedoc/'.$expattach);
    }

    else {
      $expattach = '';
    }

    $insqry = mysqli_query($con, "INSERT INTO `fin_mo_expense` (`transac_code`, `bnkaccid`, `expnsacc`, `exptyp`, `expnsdt`, `hsnsac`, `expamt`, `vndrnm`, `gsttreat`, `destplace`, `revchrg`, `exptax`, `expinvoice`, `expdesc`, `expattach`, `epxcstmr`, `created_by`, `created_on`,`status`) VALUES ('$transac_code', '$accntid', '$expnsacc', '$exptyp', '$expnsdt', '$hsnsac', '$expamt', '$vndrnm', '$gsttreat', '$destplace', '$revchrg', '$exptax', '$expinvoice', '$expdesc', '$expattach', '$epxcstmr', '$empid', '$created_on', '1')");

    if ($insqry) {

      // Amount Update Against The Respected Bank Account/ID
        $amtqr = mysqli_query($con, "SELECT `update_amt` FROM `fin_bankaccount` WHERE `status`='1' AND `id`='$accntid'");
        $gtamt = mysqli_fetch_object($amtqr);

        $bnkamt = $gtamt->update_amt;
        $updamt = $bnkamt - $expamt;

        $updamtqr = mysqli_query($con, "UPDATE `fin_bankaccount` SET `update_amt`='$updamt' WHERE `id`='$accntid'");
      // End of Amount Update

      // Transaction Record Insertion
        $transqr = mysqli_query($con, "INSERT INTO `fin_banking_transaction` (`txn_code`, `bnkacc_id`, `transac_type`, `form_type`, `transac_dt`, `transac_amt`, `final_amt`, `created_by`, `created_on`, `status`) VALUES ('$transac_code' ,'$accntid', 'Money Out', 'Expense', '$expnsdt', '$expamt', '$updamt', '$empid', '$created_on', '1')");
      // End of Transaction Record Insertion

      // Ledger Insertion
        $ledqr = mysqli_query($con, "INSERT INTO `fin_ledger` (`ledger_type`, `person_id`, `transac_code`, `transac_type`, `transac_dt`, `transac_amt`, `created_by`, `created_on`, `status`) VALUES ('Vendor', '$vndrnm', '$transac_code', 'Credit', '$expnsdt', '$expamt', '$empid', '$created_on', '1')");

      $msg = "<p style='color:#1578a5;'><strong>Expense Details has been added successfully</strong></p>";
    }
  }
?>

<?php 
  if(isset($_POST['upexpnssbmt'])) // Update query
  {
    $bnkaccid = $_GET['accid'];
    $transac_code = $_GET['txn'];
    $expnsacc = mysqli_real_escape_string($con, $_POST['expnsacc']);
    $exptyp = mysqli_real_escape_string($con, $_POST['exptyp']);
    $expnsdt = mysqli_real_escape_string($con, $_POST['expnsdt']);
    $hsnsac = mysqli_real_escape_string($con, $_POST['hsnsac']);
    $expamt = mysqli_real_escape_string($con, $_POST['expamt']);
    $vndrnm = mysqli_real_escape_string($con, $_POST['vndrnm']);
    $gsttreat = mysqli_real_escape_string($con, $_POST['gsttreat']);
    $destplace = mysqli_real_escape_string($con, $_POST['destplace']);
    $rvch = mysqli_real_escape_string($con, $_POST['revchrg']);

    if ($rvch == "Yes") {
      $revchrg = "Yes";
    }
    else {
      $revchrg = "No";
    }
    $exptax = mysqli_real_escape_string($con, $_POST['exptax']);
    $expinvoice = mysqli_real_escape_string($con, $_POST['expinvoice']);
    $expdesc = mysqli_real_escape_string($con, $_POST['expdesc']);
    $epxcstmr = mysqli_real_escape_string($con, $_POST['epxcstmr']);

    if(isset($_POST['oldexpattach'])!='' && $_FILES['expattach']['name']== FALSE) { // Old file will kept remain
      $expattach = $_POST['oldexpattach']; // old value
    }
    
    else if($_FILES['expattach']['name']== TRUE) {

      $fexpd = pathinfo($_FILES['expattach']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $expdext = pathinfo($_FILES['expattach']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $expattach = $fexpd.'-'.time().'.'.$expdext;
      move_uploaded_file($_FILES["expattach"]["tmp_name"], 'uploads/expensedoc/'.$expattach);
    }

    else {
      $expattach = '';
    }

    $up = mysqli_query($con, "UPDATE `fin_mo_expense` SET `expnsacc`='$expnsacc', `exptyp`='$exptyp', `expnsdt`='$expnsdt', `hsnsac`='$hsnsac', `expamt`='$expamt', `vndrnm`='$vndrnm', `gsttreat`='$gsttreat', `destplace`='$destplace', `revchrg`='$revchrg', `exptax`='$exptax', `expinvoice`='$expinvoice', `expdesc`='$expdesc', `expattach`='$expattach', `epxcstmr`='$epxcstmr' WHERE `bnkaccid`='$bnkaccid' AND `transac_code`='$transac_code'");

    if ($up) {
      $msg = "Expense Details Updated Successfully";
    }
  }
?>

<?php
  if(isset($_GET['accid']) && isset($_GET['txn'])) // Fetch query w.r.t `id` 
  {
    $acntid = $_GET['accid'];
    $txncode = $_GET['txn'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_mo_expense` WHERE `bnkaccid`='$acntid' AND `transac_code`='$txncode'");
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "Update Expense"; } else { echo "Add Expense" ;} ?> : Suryam Group</title>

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
      	
        $("#expnssbmt").click(function(){
          
          var expnsacc = $("#expnsacc").val();
          var expnsdt = $("#expnsdt").val();
          var expamt = $("#expamt").val();
          var gsttreat = $("#gsttreat").val();
          var destplace = $("#destplace").val();

          // Checking for Blank Fields
          var numbers = /^[0-9]+\.?[0-9]*$/;

          if(expnsacc ==''){
            $('#expnsacc').css("border","2px solid #ec1313");
            alert("Select The Expense Account");
            $('#expnsacc').focus();
            return false;
          }

          else if (expnsdt == '') {
            $('#expnsacc').css("border","1px solid #D3D3D3");

            $('#expnsdt').css("border","2px solid #ec1313");
            alert("Pick The Expense Date");
            $('#expnsdt').focus();
            return false;
          }

          else if (expamt == '') {
            $('#expnsacc, #expnsdt').css("border","1px solid #D3D3D3");

            $('#expamt').css("border","2px solid #ec1313");
            alert("Mention The Expense Amount");
            $('#expamt').focus();
            return false;
          }

          else if (!expamt.match(numbers)) {
            $('#expamt').css("border","2px solid #ec1313");
            alert("Provide Expense Amount In Number Or Decimal Format");
            $('#expamt').focus();
            return false;
          }

          else if (gsttreat == '') {
            $('#expnsacc, #expnsdt, #expamt').css("border","1px solid #D3D3D3");

            $('#gsttreat').css("border","2px solid #ec1313");
            alert("Pick The GST Treatment");
            $('#gsttreat').focus();
            return false;
          }

          else if (destplace == '') {
            $('#expnsacc, #expnsdt, #expamt, #gsttreat').css("border","1px solid #D3D3D3");

            $('#destplace').css("border","2px solid #ec1313");
            alert("Provide The Destination Of Supply");
            $('#destplace').focus();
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
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "Update Expense"; } else { echo "Add Expense";} ?></h3>
            </div>
            <!-- /.col-lg-12 -->
          </div>
			   
          <!-- /.row -->
          <div class="row" style="margin: auto;">
          <!-- Body Starts Here -->
				  <span style="float:right;">
            <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				  </span>
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
				  <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
          <fieldset>
            <legend><h5><b style="color: #752c2c;">Details:</b></h5></legend>  
            <div class="row">
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="expnsacc">Expense Account</label>
                  <select class="form-control" name="expnsacc" id="expnsacc">
                    <?php
                      if (isset($_GET['accid']) && isset($_GET['txn'])) {
                        echo "<option value='".$row->expnsacc."'>".$row->expnsacc."</option>";
                      }
                    ?>
                    <option value="">-- Select --</option>
                    <?php
                      $accntqr = mysqli_query($con, "SELECT * FROM `fin_account` WHERE `status`='1'");
                      while ($fthaccnt = mysqli_fetch_object($accntqr)) { 
                    ?>
                      <optgroup label="<?php echo $fthaccnt->accntyp; ?>">
                      <?php
                        $uncd = $fthaccnt->unique_code;
                        $actnm = mysqli_query($con, "SELECT * FROM `fin_account_name` WHERE `unq_code`='$uncd'");
                        while ($fhnm = mysqli_fetch_object($actnm)) {
                      ?>
                        <option value="<?php echo $fhnm->accntnm; ?>"><?php echo $fhnm->accntnm; ?></option>
                      <?php } ?>
                      </optgroup>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="exptyp">Expense Type</label><br>
                  <input type="radio" name="exptyp" id="exptyp" value="Goods"
                  <?php
                    if (isset($_GET['accid']) && isset($_GET['txn'])) {
                      if ($row->exptyp == "Goods") {
                        echo "checked";
                      }
                    }
                  ?>
                  > Goods
                  <input type="radio" name="exptyp" id="exptyp" value="Services"
                  <?php
                    if (isset($_GET['accid']) && isset($_GET['txn'])) {
                      if ($row->exptyp == "Services") {
                        echo "checked";
                      }
                    }
                    else {
                      echo "checked";
                    }
                  ?>
                  > Services
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="expnsdt">Date</label>
                  <div class='input-group date' id='datetimepicker1'>
                    <input type="text" name="expnsdt" id="expnsdt" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->expnsdt; } ?>" autocomplete="off">
                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="hsnsac">HSN Code/SAC</label>
                  <input type="text" name="hsnsac" id="hsnsac" class="form-control" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->hsnsac; } ?>" placeholder="Provide HSN Code for Goods or SAC for Services" autocomplete="off">
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="expamt">Amount</label>
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" name="expamt" id="expamt" class="form-control" placeholder="9699.99" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->expamt; } ?>" autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="vndrnm">Vendor</label>
                  <select class="form-control" name="vndrnm" id="vndrnm">
                    <?php
                      if (isset($_GET['accid']) && isset($_GET['txn'])) {
                        $vndrid = $row->vndrnm;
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
                  <label for="gsttreat">GST Treatment</label><br>
                  <select class="form-control" name="gsttreat" id="gsttreat">
                    <?php
                      if (isset($_GET['accid']) && isset($_GET['txn'])) {
                        echo "<option value='".$row->gsttreat."'>".$row->gsttreat."</option>";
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
                    <option value="Non-GST Supply">Non-GST Supply</option>
                    <option value="Out Of Scope">Out Of Scope</option>
                  </select>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="destplace">Destination Of Supply</label>
                  <select class="form-control" name="destplace" id="destplace">
                  <?php
                    if (isset($_GET['accid']) && isset($_GET['txn'])) {
                      $stid = $row->destplace;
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
                  <label for="revchrg">Reverse Charge</label><br>
                  <input type="checkbox" name="revchrg" id="revchrg" value="Yes"
                  <?php
                    if (isset($_GET['accid']) && isset($_GET['txn'])) {
                      if ($row->revchrg == "Yes") {
                        echo "checked";
                      }
                    }
                  ?>
                  > This transaction is applicable for reverse charge
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="exptax">TAX</label><br>
                  <select class="form-control" name="exptax" id="exptax">
                    <?php
                      if (isset($_GET['accid']) && isset($_GET['txn'])) {
                        echo "<option value='".$row->exptax."'>".$row->exptax."</option>";
                      }
                    ?>
                    <option value="">--- Select ---</option>
                    <option value="IGST0 [0%]">IGST0 [0%]</option>
                    <option value="IGST5 [5%]">IGST5 [5%]</option>
                    <option value="IGST12 [12%]">IGST12 [12%]</option>
                    <option value="IGST18 [18%]">IGST18 [18%]</option>
                    <option value="IGST28 [28%]">IGST28 [28%]</option>
                  </select>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="expinvoice">Invoice#</label>
                  <input type="text" name="expinvoice" id="expinvoice" class="form-control" placeholder="Invoice Code/Number" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->expinvoice; } ?>" autocomplete="off">
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="expdesc">Description</label>
                  <textarea name="expdesc" id="expdesc" class="form-control" rows="3" placeholder="Describe Briefly" autocomplete="off" style="resize: none;"><?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->expdesc; } ?></textarea>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="expattach">Attach Receipt</label>
                  <?php if (isset($_GET['accid']) && isset($_GET['txn']) && ($row->expattach) != '') {?>
                    <input type="text" class="form-control" name="oldexpattach" id="oldexpattach" value="<?php echo $row->expattach; ?>" readonly>
                  <?php } ?>
                  <input type="file" class="form-control" name="expattach" id="expattach">
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="epxcstmr">Customer</label>
                  <select class="form-control" name="epxcstmr" id="epxcstmr">
                    <?php
                      if (isset($_GET['accid']) && isset($_GET['txn'])) {
                        $csid = $row->epxcstmr;
                        $csqr = mysqli_query($con, "SELECT * FROM `fin_customers` WHERE `id`='$csid'");
                        $fthcs = mysqli_fetch_object($csqr);
                        echo "<option value='$fthcs->id'>".$fthcs->prmcontnm."</option>";
                      }
                    ?>
                    <option value="">--- Select ---</option>
                    <?php
                      $cusqr = mysqli_query($con, "SELECT * FROM `fin_customers` WHERE `status`='1' ORDER BY `prmcontnm` ASC");
                      while ($fthcusnm = mysqli_fetch_object($cusqr)) {
                        echo "<option value='".$fthcusnm->id."'>".$fthcusnm->prmcontnm."</option>";
                      }
                    ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-12">
                <div class="form-group">
                  <input type="submit" name="<?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "upexpnssbmt"; } else { echo "expnssbmt" ;} ?>" id="expnssbmt" value="<?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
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
