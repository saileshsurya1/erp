<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['bnksbmt'])) // Add query
  {   
    $descrptn = mysqli_real_escape_string($con, $_POST['descrptn']);
    $orgname = mysqli_real_escape_string($con, $_POST['orgname']);
    $trnsctndt = mysqli_real_escape_string($con, $_POST['trnsctndt']);
    $month = mysqli_real_escape_string($con, $_POST['month']);
    $valuedt = mysqli_real_escape_string($con, $_POST['valuedt']);
    $dscrptn = mysqli_real_escape_string($con, $_POST['dscrptn']);
    $refno = mysqli_real_escape_string($con, $_POST['refno']);
    $branchcd = mysqli_real_escape_string($con, $_POST['branchcd']);
    $trnsctn = mysqli_real_escape_string($con, $_POST['trnsctn']);
    $amount = mysqli_real_escape_string($con, $_POST['amount']);
    $balance = mysqli_real_escape_string($con, $_POST['balance']);
    $costcntr = mysqli_real_escape_string($con, $_POST['costcntr']);
    $concern = mysqli_real_escape_string($con, $_POST['concern']);
    $remarks = mysqli_real_escape_string($con, $_POST['remarks']);
    $empid = $_SESSION['ERP_SESS_ID'];

    $created_on = date('Y-m-d H:i:s');

    $query="INSERT INTO `fin_bankdtls` (`descrptn`, `orgname`, `trnsctndt`, `month`, `valuedt`, `dscrptn`, `refno`, `branchcd`, `trnsctn`, `amount`, `balance`, `costcntr`, `concern`, `remarks`, `created_by`, `created_on`, `status`) VALUES ('$descrptn', '$orgname', '$trnsctndt', '$month', '$valuedt', '$dscrptn', '$refno', '$branchcd', '$trnsctn', '$amount', '$balance', '$costcntr', '$concern', '$remarks', '$empid', '$created_on', '1')";

    $sql = mysqli_query($con , $query);
    if($sql) {
      $msg="Bank Details Added Successfully."; 
    }
  }
?>

<?php 
  if(isset($_POST['upbnksbmt'])) // Update query
  {
    $id = $_GET['id'];
    $descrptn = mysqli_real_escape_string($con, $_POST['descrptn']);
    $orgname = mysqli_real_escape_string($con, $_POST['orgname']);
    $trnsctndt = mysqli_real_escape_string($con, $_POST['trnsctndt']);
    $month = mysqli_real_escape_string($con, $_POST['month']);
    $valuedt = mysqli_real_escape_string($con, $_POST['valuedt']);
    $dscrptn = mysqli_real_escape_string($con, $_POST['dscrptn']);
    $refno = mysqli_real_escape_string($con, $_POST['refno']);
    $branchcd = mysqli_real_escape_string($con, $_POST['branchcd']);
    $trnsctn = mysqli_real_escape_string($con, $_POST['trnsctn']);
    $amount = mysqli_real_escape_string($con, $_POST['amount']);
    $balance = mysqli_real_escape_string($con, $_POST['balance']);
    $costcntr = mysqli_real_escape_string($con, $_POST['costcntr']);
    $concern = mysqli_real_escape_string($con, $_POST['concern']);
    $remarks = mysqli_real_escape_string($con, $_POST['remarks']);

    $up="UPDATE `fin_bankdtls` SET `descrptn`='$descrptn', `orgname`='$orgname', `trnsctndt`='$trnsctndt', `month`='$month', `valuedt`='$valuedt', `dscrptn`='$dscrptn', `refno`='$refno', `branchcd`='$branchcd', `trnsctn`='$trnsctn', `amount`='$amount', `balance`='$balance', `costcntr`='$costcntr', `concern`='$concern', `remarks`='$remarks' WHERE `id`=".$id;

    $upsql = mysqli_query($con , $up);
    
    if($upsql) { $msg="Bank Details Updated Successfully."; }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_bankdtls` WHERE `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['id'])) { echo "Update Bank Details"; } else { echo "Add Bank Details" ;} ?> : Suryam Group</title>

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
	
  $("#bnksbmt").click(function(){
    	
    var descrptn = $("#descrptn").val();
    var orgname = $("#orgname").val();
    var trnsctndt = $("#trnsctndt").val();
    var refno = $("#refno").val();
    var branchcd = $("#branchcd").val();
    var trnsctn = $("#trnsctn").val();
    var amount = $("#amount").val();
    var balance = $("#balance").val();
    var costcntr = $("#costcntr").val();
    var concern = $("#concern").val();

    // Checking for Blank Fields.

    if(descrptn ==''){
      $('#descrptn').css("border","2px solid #ec1313");
      alert("Provide The Description About This Banking Details");
      $('#descrptn').focus();
      return false;
    }

    else if (orgname == '') {
      $('#descrptn').css("border","1px solid #D3D3D3");

      $('#orgname').css("border","2px solid #ec1313");
      alert("Pick The Organisation Name");
      $('#orgname').focus();
      return false;
    }

    else if (trnsctndt == '') {
      $('#descrptn, #orgname').css("border","1px solid #D3D3D3");

      $('#trnsctndt').css("border","2px solid #ec1313");
      alert("Pick The Transaction Date");
      $('#trnsctndt').focus();
      return false;
    }

    else if (refno == '') {
      $('#descrptn, #orgname, #trnsctndt').css("border","1px solid #D3D3D3");

      $('#refno').css("border","2px solid #ec1313");
      alert("Mention The Reference Or Cheque Number");
      $('#refno').focus();
      return false;
    }

    else if (branchcd == '') {
      $('#descrptn, #orgname, #trnsctndt, #refno').css("border","1px solid #D3D3D3");

      $('#branchcd').css("border","2px solid #ec1313");
      alert("Mention The Branch Code");
      $('#branchcd').focus();
      return false;
    }

    else if (trnsctn == '') {
      $('#descrptn, #orgname, #trnsctndt, #refno, #branchcd').css("border","1px solid #D3D3D3");

      $('#trnsctn').css("border","2px solid #ec1313");
      alert("Pick The Transaction Type");
      $('#trnsctn').focus();
      return false;
    }

    else if (amount == '') {
      $('#descrptn, #orgname, #trnsctndt, #refno, #branchcd, #trnsctn').css("border","1px solid #D3D3D3");

      $('#amount').css("border","2px solid #ec1313");
      alert("Enter The Amount You Want To Debit/Credit");
      $('#amount').focus();
      return false;
    }

    else if (balance == '') {
      $('#descrptn, #orgname, #trnsctndt, #refno, #branchcd, #trnsctn, #amount').css("border","1px solid #D3D3D3");

      $('#balance').css("border","2px solid #ec1313");
      alert("Enter The Total Net Balance");
      $('#balance').focus();
      return false;
    }

    else if (costcntr == '') {
      $('#descrptn, #orgname, #trnsctndt, #refno, #branchcd, #trnsctn, #amount, #balance').css("border","1px solid #D3D3D3");

      $('#costcntr').css("border","2px solid #ec1313");
      alert("Pick The Cost Center");
      $('#costcntr').focus();
      return false;
    }

    else if (concern == '') {
      $('#descrptn, #orgname, #trnsctndt, #refno, #branchcd, #trnsctn, #amount, #balance, #costcntr').css("border","1px solid #D3D3D3");

      $('#concern').css("border","2px solid #ec1313");
      alert("Mention The Concerned Person");
      $('#concern').focus();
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
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['id'])) { echo "Update Bank Details"; } else { echo "Add Bank Details" ;} ?></h3>
            </div>
            <!-- /.col-lg-12 -->
          </div>
			   
          <!-- /.row -->
          <div class="row" style="margin: auto;">
          <!-- Body Starts Here -->
				  <span style="float:right;">
            <button onClick='javascript:location.href="mngbankdtls.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				  </span>					
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
				  <form name="form" method="post" class="forms-sample">
				    <fieldset>
              <legend><h5><b style="color: #752c2c;">Details:</b></h5></legend>	 
			        <div class="row">
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="descrptn">Description</label>
                    <input type="text" class="form-control" name="descrptn" id="descrptn" placeholder="Description About The Bank Details" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->descrptn; } ?>">
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="orgname">Organisation Name</label>
                    <select class="form-control" name="orgname" id="orgname">
                      <?php
                        if (isset($_GET['id'])) {
                          $org = $row->orgname;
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
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="trnsctndt">Transaction Date</label>
                    <div class='input-group date' id='datetimepicker1'>
                      <input type="text" name="trnsctndt" id="trnsctndt" class="form-control" placeholder="yyyy-mm-dd" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->trnsctndt; } ?>">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="month">Month</label>
                    <select class="form-control" name="month" id="month">
                      <?php
                        if (isset($_GET['id'])) {
                          echo "<option value='".$row->month."'>".$row->month."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <option value="January">January</option>
                      <option value="February">February</option>
                      <option value="March">March</option>
                      <option value="April">April</option>
                      <option value="May">May</option>
                      <option value="June">June</option>
                      <option value="July">July</option>
                      <option value="August">August</option>
                      <option value="September">September</option>
                      <option value="October">October</option>
                      <option value="November">November</option>
                      <option value="December">December</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="valuedt">Value Date</label>
                    <div class='input-group date' id='datetimepicker2'>
                      <input type="text" name="valuedt" id="valuedt" class="form-control" placeholder="yyyy-mm-dd" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->valuedt; } ?>">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="dscrptn">Description In Brief</label>
                    <textarea class="form-control" name="dscrptn" id="dscrptn" autocomplete="off" placeholder="Brief Description About The Bank Details" rows="2" style="resize: none;"><?php if(isset($_GET['id'])) { echo $row->dscrptn; } ?></textarea>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="refno">Ref No./Cheque No.</label>
                    <input type="text" class="form-control" name="refno" id="refno" value="<?php if(isset($_GET['id'])) { echo $row->refno; } ?>" placeholder="Cheque Or Reference No." autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="branchcd">Branch Code</label>
                    <input type="text" class="form-control" name="branchcd" id="branchcd" value="<?php if(isset($_GET['id'])) { echo $row->branchcd; } ?>" placeholder="Mention Branch Code" autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="trnsctn">Transaction Type</label>
                    <select class="form-control" name="trnsctn" id="trnsctn">
                      <?php
                        if (isset($_GET['id'])) {
                          echo "<option value='".$row->trnsctn."'>".$row->trnsctn."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <option value="Debit">Debit</option>
                      <option value="Credit">Credit</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="amount">Amount</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="amount" id="amount" class="form-control" placeholder="9699.99" value="<?php if(isset($_GET['id'])) { echo $row->amount; } ?>" autocomplete="off">
                    </div>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="balance">Total Balance</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="balance" id="balance" class="form-control" placeholder="9699.99" value="<?php if(isset($_GET['id'])) { echo $row->balance; } ?>" autocomplete="off">
                    </div>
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
                    <label for="concern">Concerned Person</label>
                    <input type="text" class="form-control" name="concern" id="concern" value="<?php if(isset($_GET['id'])) { echo $row->concern; } ?>" placeholder="Mention The Concerned Person" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="remarks">Remarks</label>
                    <textarea class="form-control" name="remarks" id="remarks" autocomplete="off" placeholder="Any Kind of Remarks You Want To Provide" rows="2" style="resize: none;"><?php if(isset($_GET['id'])) { echo $row->remarks; } ?></textarea>
                  </div>
                </div>
      					<div class="col-lg-12">	
                  <div class="form-group">
      						  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upbnksbmt"; } else { echo "bnksbmt" ;} ?>" id="bnksbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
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
