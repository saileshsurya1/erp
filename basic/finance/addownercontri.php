<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['ocsbmt'])) // Add query
  {
    $accntid = $_GET['accid'];
    $acntfrm = mysqli_real_escape_string($con, $_POST['acntfrm']);
    $condt = mysqli_real_escape_string($con, $_POST['condt']);
    $amount = mysqli_real_escape_string($con, $_POST['amount']);
    $rcvdvia = mysqli_real_escape_string($con, $_POST['rcvdvia']);
    $reference = mysqli_real_escape_string($con, $_POST['reference']);
    $descrptn = mysqli_real_escape_string($con, $_POST['descrptn']);
    $unique_code = "C".rand(10,99)."N".rand(10,99)."T".rand(10,99);
    $transac_code = "TXN".rand(100,999)."OC".rand(100,999);
    $empid = $_SESSION['ERP_SESS_ID'];

    $created_on = date('Y-m-d H:i:s');

    $insqry = mysqli_query($con, "INSERT INTO `fin_mi_ownercontri` (`transac_code`, `unique_code`, `bnkaccid`, `acntfrm`, `condt`, `amount`, `rcvdvia`, `reference`, `descrptn`, `created_by`, `created_on`, `status`) VALUES ('$transac_code', '$unique_code', '$accntid', '$acntfrm', '$condt', '$amount', '$rcvdvia', '$reference', '$descrptn', '$empid', '$created_on', '1')");

    if ($insqry) {

      // Attach Files Append Insertion

      $cnt = count($_FILES['ocdoc']['name']);

      for($j = 0; $j < $cnt; $j++) {
        if (isset($_FILES['ocdoc']['name'][0]) && $_FILES['ocdoc']['name'][0]!= '') {
          if($_FILES['ocdoc']['name'][$j]!='') {
            $flnm = pathinfo($_FILES['ocdoc']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
            $extn = pathinfo($_FILES['ocdoc']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
            $docs = $flnm.'-'.date("dmY").$j.'.'.$extn;
          
            $movefl = move_uploaded_file($_FILES["ocdoc"]["tmp_name"][$j], 'uploads/ocdoc/'.$docs);
          }

          else {
            $docs = '';
          }
            
          $insrtn = mysqli_query($con, "INSERT INTO `fin_mi_ownercontri_attachments` (`unq_code`, `ocdoc`, `status`) VALUES ('$unique_code', '$docs', '1')");            
        }
      }

      // End of Attach Files Append Insertion

      // Amount Update Against The Respected Bank Account/ID
        $amtqr = mysqli_query($con, "SELECT `update_amt` FROM `fin_bankaccount` WHERE `status`='1' AND `id`='$accntid'");
        $gtamt = mysqli_fetch_object($amtqr);

        $bnkamt = $gtamt->update_amt;
        $updamt = $bnkamt + $amount;

        $updamtqr = mysqli_query($con, "UPDATE `fin_bankaccount` SET `update_amt`='$updamt' WHERE `id`='$accntid'");
      // End of Amount Update

      // Transaction Record Insertion
        $transqr = mysqli_query($con, "INSERT INTO `fin_banking_transaction` (`txn_code`, `bnkacc_id`, `transac_type`, `form_type`, `transac_dt`, `transac_amt`, `final_amt`, `created_by`, `created_on`, `status`) VALUES ('$transac_code' ,'$accntid', 'Money In', 'Owner\'s Contribution', '$condt', '$amount', '$updamt', '$empid', '$created_on', '1')");
      // End of Transaction Record Insertion

      $msg="Owner's Contribution Credited Successfully";
    }
  }
?>

<?php 
  if(isset($_POST['upocsbmt'])) // Update query
  {
    $bnkaccid = $_GET['accid'];
    $transac_code = $_GET['txn'];
    $acntfrm = mysqli_real_escape_string($con, $_POST['acntfrm']);
    $condt = mysqli_real_escape_string($con, $_POST['condt']);
    $amount = mysqli_real_escape_string($con, $_POST['amount']);
    $rcvdvia = mysqli_real_escape_string($con, $_POST['rcvdvia']);
    $reference = mysqli_real_escape_string($con, $_POST['reference']);
    $descrptn = mysqli_real_escape_string($con, $_POST['descrptn']);

    $up = mysqli_query($con, "UPDATE `fin_mi_ownercontri` SET `acntfrm`='$acntfrm', `condt`='$condt', `amount`='$amount', `rcvdvia`='$rcvdvia', `reference`='$reference', `descrptn`='$descrptn' WHERE `bnkaccid`='$bnkaccid' AND `transac_code`='$transac_code'");

    if ($up) {
      // Update of Attachments Append

      $dltdocs = mysqli_query($con , "DELETE FROM `fin_mi_ownercontri_attachments` WHERE `unq_code`='$_POST[unique_code]'"); // First Delete all the records from the database before any action

      $cntt = count($_FILES['ocdoc']['name']);

      for($i = 0; $i < $cntt; $i++) {
        $uc = $_POST['unique_code'];
        if(isset($_POST['ocdoc_u'][$i])!='' && $_FILES['ocdoc']['name'][$i]== FALSE) //For File update with existing value
        {
          $docs = $_POST['ocdoc_u'][$i]; // hidden value
        }
        
        else{

          if($_FILES['ocdoc']['name'][$i]!='') { // for new file insert with previous data exist
            $flnm = pathinfo($_FILES['ocdoc']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
            $extn = pathinfo($_FILES['ocdoc']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
            $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          
            $movefl = move_uploaded_file($_FILES["ocdoc"]["tmp_name"][$i], 'uploads/ocdoc/'.$docs);
          }

          else {
            $docs = '';
          }
        }
         
        $insrtn = mysqli_query($con, "INSERT INTO `fin_mi_ownercontri_attachments` (`unq_code`, `ocdoc`, `status`) VALUES ('$uc', '$docs', '1')");
      }

      // End of Update of Attachments Append
    }

    if ($up) {
      $msg = "Owner's Contribution Updated Successfully";
    }
  }
?>

<?php
  if(isset($_GET['accid']) && isset($_GET['txn'])) // Fetch query w.r.t `id`
  {
    $acntid = $_GET['accid'];
    $txncode = $_GET['txn'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_mi_ownercontri` WHERE `bnkaccid`='$acntid' AND `transac_code`='$txncode'");
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "Update Owner's Contribution"; } else { echo "Add Owner's Contribution" ;} ?> : Suryam Group</title>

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
	
  $("#ocsbmt").click(function(){
    	
    var acntfrm = $("#acntfrm").val();
    var condt = $("#condt").val();
    var amount = $("#amount").val();
    var rcvdvia = $("#rcvdvia").val();

    // Checking for Blank Fields.
    var numbers = /^[0-9]+\.?[0-9]*$/;

    if(acntfrm ==''){
      $('#acntfrm').css("border","2px solid #ec1313");
      alert("Select The From Account");
      $('#acntfrm').focus();
      return false;
    }

    else if (condt == '') {
      $('#acntfrm').css("border","1px solid #D3D3D3");

      $('#condt').css("border","2px solid #ec1313");
      alert("Pick The Contribution Date");
      $('#condt').focus();
      return false;
    }

    else if (amount == '') {
      $('#acntfrm, #condt').css("border","1px solid #D3D3D3");

      $('#amount').css("border","2px solid #ec1313");
      alert("Mention The Amount");
      $('#amount').focus();
      return false;
    }

    else if (!amount.match(numbers)) {
      $('#amount').css("border","2px solid #ec1313");
      alert("Provide Owner's Contribution Amount In Number Or Decimal Format");
      $('#amount').focus();
      return false;
    }

    else if (rcvdvia == '') {
      $('#acntfrm, #condt, #amount').css("border","1px solid #D3D3D3");

      $('#rcvdvia').css("border","2px solid #ec1313");
      alert("Pick The Received Via");
      $('#rcvdvia').focus();
      return false;
    }

    else {
    	return true;
    }
  });
});

</script>


<!-- Append of Upload Documents -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 5; //Maximum input boxes allowed
    var wrapper         = $(".addAttach"); //Fields wrapper
    var add_button      = $("#AddD"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-10"><div class="form-group"><input type="file" name="ocdoc[]" id="ocdoc" class="form-control" autocomplete="off" required></div> </div><button class="btn btn-danger" id="remove_attach" style="margin-left: 15px;">X</button></div>');
      }
    });

    $(wrapper).on("click","#remove_attach", function(e){ //user click on remove text
      e.preventDefault();
      $(this).parent('#append').remove(); x--;
    });
  });
</script>
<!-- End of Append of Upload Documents -->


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
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "Update Owner's Contribution"; } else { echo "Add Owner's Contribution";} ?></h3>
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
                    <label for="acntfrm">From Account</label>
                    <select class="form-control" name="acntfrm" id="acntfrm">
                      <?php
                        if (isset($_GET['accid']) && isset($_GET['txn'])) {
                          echo "<option value='".$row->acntfrm."'>".$row->acntfrm."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <option value="Capital Stock">Capital Stock</option>
                      <option value="Distributions">Distributions</option>
                      <option value="Dividends Paid">Dividends Paid</option>
                      <option value="Drawings">Drawings</option>
                      <option value="Investments">Investments</option>
                      <option value="Opening Balance Offset">Opening Balance Offset</option>
                      <option value="Owner's Equity">Owner's Equity</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="condt">Date</label>
                    <div class='input-group date' id='datetimepicker1'>
                      <input type="text" name="condt" id="condt" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->condt; } ?>" autocomplete="off">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="amount">Amount</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="amount" id="amount" class="form-control" placeholder="9699.99" value="<?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->amount; } ?>" autocomplete="off" <?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo "readonly"; } ?>>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="rcvdvia">Received Via</label>
                    <select class="form-control" name="rcvdvia" id="rcvdvia">
                      <?php
                        if (isset($_GET['accid']) && isset($_GET['txn'])) {
                          $rcvid = $row->rcvdvia;
                          $rcqr = mysqli_query($con, "SELECT * FROM `fin_paymode` WHERE `id`='$rcvid'");
                          $fthpmode = mysqli_fetch_object($rcqr);
                          echo "<option value='".$fthpmode->id."'>".$fthpmode->paymode."</option>";
                        }
                      ?>
                      <option value="">-- Select --</option>
                      <?php
                        $rcvqr = mysqli_query($con, "SELECT * FROM `fin_paymode` WHERE `status`='1'");
                        while ($fthrcv = mysqli_fetch_object($rcvqr)) {
                          echo "<option value='".$fthrcv->id."'>$fthrcv->paymode</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="reference">Reference#</label>
                    <input type="text" name="reference" id="reference" class="form-control" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->reference; } ?>" placeholder="Mention The Reference" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-4 col-md-12">
                  <div class="form-group">
                    <label for="descrptn">Description</label>
                    <textarea name="descrptn" id="descrptn" class="form-control" rows="3" placeholder="Describe Briefly" autocomplete="off" style="resize: none;"><?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->descrptn; } ?></textarea>
                  </div>
                </div>
                <div class="col-lg-5 col-md-6">
                  <div class="row" style="border: 3px double #1f5d4b; border-radius: 10px;">
                    <div class="addAttach" style="margin-top: 10px; margin-bottom: 20px;">
                      <div class="col-lg-12">
                        <div class="col-lg-10 col-md-8">
                          <div class="form-group">
                            <label for="ocdoc">Attach Files</label>
                          <?php if(!(isset($_GET['accid']) && isset($_GET['txn']))) { ?>
                            <input type="file" name="ocdoc[]" id="ocdoc" class="form-control" autocomplete="off">
                          <?php } ?>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-4">
                          <div class="form-group">
                            <label>Add</label>
                            <div id="AddD">
                              <button class="btn btn-primary" id="AddD"><strong>+</strong></button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Division for EDIT -->
                      <?php 
                        if (isset($_GET['accid']) && isset($_GET['txn'])) {
                          $aid = $_GET['accid'];
                          $tcd = $_GET['txn'];
                          $docqry = mysqli_query($con, "SELECT x.*,y.* FROM `fin_mi_ownercontri` x, `fin_mi_ownercontri_attachments` y WHERE x.`unique_code` = y.`unq_code` AND x.`bnkaccid`='$aid' AND x.`transac_code`='$tcd'");
                          $count_doc = mysqli_num_rows($docqry);
                        
                          if($count_doc > 0) {
                            $k = 1;
                            while($gtdoc = mysqli_fetch_object($docqry)) {
                      ?>
                      <div id="append" class="col-lg-12">
                        <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                        <div class="col-lg-10 ">
                          <div class="form-group">
                          <?php
                          if (isset($_GET['accid']) && isset($_GET['txn'])) {
                            if($gtdoc->ocdoc !='') { 
                        ?>
                          <input type="text" class="form-control" value="<?php echo $gtdoc->ocdoc; ?>" readonly>
                          <input type="hidden" name="ocdoc_u[]" value="<?php echo $gtdoc->ocdoc; ?>" class= "form-control">
                        <?php } else { ?>
                          <input type="hidden" name="ocdoc_u[]" value="" class= "form-control">
                        <?php } } ?>
                          <input type="file" class="form-control" name="ocdoc[]" id="ocdoc">
                          </div>
                        </div>
                      <?php if($k > 1) { ?>
                        <button class="btn btn-danger" id="remove_attach" style="margin-left: 15px;"><strong>X</strong></button>
                      <?php } ?>
                      </div>
                      <!-- // -->
                    <?php $k++; } } else { ?>
                      <div id="append" class="col-lg-12">
                        <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                        <div class="col-lg-10 ">
                          <div class="form-group">
                            <input type="file" class="form-control" name="ocdoc[]" id="ocdoc">
                          </div>
                        </div>
                      </div>
                    <?php } } ?>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
      					<div class="col-lg-12">
                  <div class="form-group">
      						  <input type="submit" name="<?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "upocsbmt"; } else { echo "ocsbmt" ;} ?>" id="ocsbmt" value="<?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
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
