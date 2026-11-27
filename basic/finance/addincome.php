<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['incsbmt'])) // Add query
  {   
    $accntid = $_GET['accid'];
    $frmaccnt = mysqli_real_escape_string($con, $_POST['frmaccnt']);
    $incomedt = mysqli_real_escape_string($con, $_POST['incomedt']);
    $incamt = mysqli_real_escape_string($con, $_POST['incamt']);
    $rcvdvia = mysqli_real_escape_string($con, $_POST['rcvdvia']);
    $refernc = mysqli_real_escape_string($con, $_POST['refernc']);
    $descriptn = mysqli_real_escape_string($con, $_POST['descriptn']);
    $unique_code = "IN".rand(10,99)."CO".rand(10,99)."ME".rand(10,99);
    $transac_code = "TXN".rand(100,999)."OI".rand(100,999);
    $empid = $_SESSION['ERP_SESS_ID'];

    $created_on = date('Y-m-d H:i:s');

    $insqry = mysqli_query($con, "INSERT INTO `fin_mi_income` (`transac_code`, `unique_code`, `bnkaccid`, `frmaccnt`, `incomedt`, `incamt`, `rcvdvia`, `refernc`, `descriptn`, `created_by`, `created_on`,`status`) VALUES ('$transac_code', '$unique_code', '$accntid', '$frmaccnt', '$incomedt', '$incamt', '$rcvdvia', '$refernc', '$descriptn', '$empid', '$created_on', '1')");

    if ($insqry) {
      // Attach Files Append Insertion

      $cnt = count($_FILES['incattach']['name']);

      for($j = 0; $j < $cnt; $j++) {
        if (isset($_FILES['incattach']['name'][0]) && $_FILES['incattach']['name'][0]!= '') {
          if($_FILES['incattach']['name'][$j]!='') {
            $flnm = pathinfo($_FILES['incattach']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
            $extn = pathinfo($_FILES['incattach']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
            $docs = $flnm.'-'.date("dmY").$j.'.'.$extn;
          
            $movefl = move_uploaded_file($_FILES["incattach"]["tmp_name"][$j], 'uploads/incomedoc/'.$docs);
          }

          else {
            $docs = '';
          }
            
          $insrtn = mysqli_query($con, "INSERT INTO `fin_mi_income_attachments` (`unq_code`, `incattach`, `status`) VALUES ('$unique_code', '$docs', '1')");            
        }
      }

      // End of Attach Files Append Insertion

      // Amount Update Against The Respected Bank Account/ID
        $amtqr = mysqli_query($con, "SELECT `update_amt` FROM `fin_bankaccount` WHERE `status`='1' AND `id`='$accntid'");
        $gtamt = mysqli_fetch_object($amtqr);

        $bnkamt = $gtamt->update_amt;
        $updamt = $bnkamt + $incamt;

        $updamtqr = mysqli_query($con, "UPDATE `fin_bankaccount` SET `update_amt`='$updamt' WHERE `id`='$accntid'");
      // End of Amount Update

      // Transaction Record Insertion
        $transqr = mysqli_query($con, "INSERT INTO `fin_banking_transaction` (`txn_code`, `bnkacc_id`, `transac_type`, `form_type`, `transac_dt`, `transac_amt`, `final_amt`, `created_by`, `created_on`, `status`) VALUES ('$transac_code' ,'$accntid', 'Money In', 'Other Income', '$incomedt', '$incamt', '$updamt', '$empid', '$created_on', '1')");
      // End of Transaction Record Insertion

      $msg = "<p style='color:#1578a5;'><strong>Other Income has been added successfully</strong></p>";
    }
  }
?>

<?php 
  if(isset($_POST['upincsbmt'])) // Update query
  {
    $bnkaccid = $_GET['accid'];
    $transac_code = $_GET['txn'];
    $frmaccnt = mysqli_real_escape_string($con, $_POST['frmaccnt']);
    $incomedt = mysqli_real_escape_string($con, $_POST['incomedt']);
    $incamt = mysqli_real_escape_string($con, $_POST['incamt']);
    $rcvdvia = mysqli_real_escape_string($con, $_POST['rcvdvia']);
    $refernc = mysqli_real_escape_string($con, $_POST['refernc']);
    $descriptn = mysqli_real_escape_string($con, $_POST['descriptn']);

    $up = mysqli_query($con, "UPDATE `fin_mi_income` SET `frmaccnt`='$frmaccnt', `incomedt`='$incomedt', `incamt`='$incamt', `rcvdvia`='$rcvdvia', `refernc`='$refernc', `descriptn`='$descriptn' WHERE `bnkaccid`='$bnkaccid' AND `transac_code`='$transac_code'");

    if ($up) {

      // Update of Material Details Append

      $dltdocs = mysqli_query($con , "DELETE FROM `fin_mi_income_attachments` WHERE `unq_code`='$_POST[unique_code]'"); // First Delete all the records from the database before any action

      $cntt = count($_FILES['incattach']['name']);

      for($i = 0; $i < $cntt; $i++) {
        $uc = $_POST['unique_code'];
        if(isset($_POST['incattach_u'][$i])!='' && $_FILES['incattach']['name'][$i]== FALSE) //For File update with existing value
        {
          $docs = $_POST['incattach_u'][$i]; // hidden value
        }
        
        else{

          if($_FILES['incattach']['name'][$i]!='') { // for new file insert with previous data exist
            $flnm = pathinfo($_FILES['incattach']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
            $extn = pathinfo($_FILES['incattach']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
            $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          
            $movefl = move_uploaded_file($_FILES["incattach"]["tmp_name"][$i], 'uploads/incomedoc/'.$docs);
          }

          else {
            $docs = '';
          }
        }
         
        $insrtn = mysqli_query($con, "INSERT INTO `fin_mi_income_attachments` (`unq_code`, `incattach`, `status`) VALUES ('$uc', '$docs', '1')");
      }

      // End of Update of Material Details Append
    }

    if ($up) {
      $msg = "Other Income Updated Successfully";
    }
  }
?>

<?php
  if(isset($_GET['accid']) && isset($_GET['txn'])) // Fetch query w.r.t `id` 
  {
    $acntid = $_GET['accid'];
    $txncode = $_GET['txn'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_mi_income` WHERE `bnkaccid`='$acntid' AND `transac_code`='$txncode'");
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "Update Other Income"; } else { echo "Add Other Income" ;} ?> : Suryam Group</title>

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
      	
        $("#incsbmt").click(function(){
          	
          var frmaccnt = $("#frmaccnt").val();
          var incomedt = $("#incomedt").val();
          var incamt = $("#incamt").val();
          var rcvdvia = $("#rcvdvia").val();

          // Checking for Blank Fields.
          var numbers = /^[0-9]+\.?[0-9]*$/;

          if(frmaccnt ==''){
            $('#frmaccnt').css("border","2px solid #ec1313");
            alert("Pick The From Account");
            $('#frmaccnt').focus();
            return false;
          }

          else if (incomedt == '') {
            $('#frmaccnt').css("border","1px solid #D3D3D3");

            $('#incomedt').css("border","2px solid #ec1313");
            alert("Pick The Income Date");
            $('#incomedt').focus();
            return false;
          }

          else if (incamt == '') {
            $('#frmaccnt, #incomedt').css("border","1px solid #D3D3D3");

            $('#incamt').css("border","2px solid #ec1313");
            alert("Enter The Other Income Amount");
            $('#incamt').focus();
            return false;
          }

          else if (!incamt.match(numbers)) {
            $('#incamt').css("border","2px solid #ec1313");
            alert("Provide Other Income Amount In Number Or Decimal Format");
            $('#incamt').focus();
            return false;
          }

          else if (rcvdvia == '') {
            $('#frmaccnt, #incomedt, #incamt').css("border","1px solid #D3D3D3");

            $('#rcvdvia').css("border","2px solid #ec1313");
            alert("Pick Money Received Via");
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
        
            $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-10"><div class="form-group"><input type="file" name="incattach[]" id="incattach" class="form-control" autocomplete="off" required></div> </div><button class="btn btn-danger" id="remove_attach" style="margin-left: 15px;">X</button></div>');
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
            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "Update Other Income"; } else { echo "Add Other Income" ;} ?></h3>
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
                  <label for="frmaccnt">From Account</label>
                  <select class="form-control" name="frmaccnt" id="frmaccnt">
                    <?php
                      if (isset($_GET['accid']) && isset($_GET['txn'])) {
                        echo "<option value='".$row->frmaccnt."'>".$row->frmaccnt."</option>";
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
                  <label for="incomedt">Date</label>
                  <div class='input-group date' id='datetimepicker1'>
                    <input type="text" name="incomedt" id="incomedt" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->incomedt; } ?>" autocomplete="off">
                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="incamt">Amount</label>
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" name="incamt" id="incamt" class="form-control" placeholder="9699.99" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->incamt; } ?>" autocomplete="off" <?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo "readonly"; } ?>>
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
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="refernc">Reference#</label>
                  <input type="text" name="refernc" id="refernc" class="form-control" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->refernc; } ?>" placeholder="Mention The Reference" autocomplete="off">
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="descriptn">Description</label>
                  <textarea name="descriptn" id="descriptn" class="form-control" rows="3" placeholder="Describe Briefly" autocomplete="off" style="resize: none;"><?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->descriptn; } ?></textarea>
                </div>
              </div>
              <div class="col-lg-5 col-md-12">
                <div class="row" style="border: 3px double #1f5d4b; border-radius: 10px;">
                  <div class="addAttach" style="margin-top: 10px; margin-bottom: 20px;">
                    <div class="col-lg-12">
                      <div class="col-lg-10 col-md-8">
                        <div class="form-group">
                          <label for="incattach">Attach Files</label>
                        <?php if(!(isset($_GET['accid']) && isset($_GET['txn']))) { ?>
                          <input type="file" name="incattach[]" id="incattach" class="form-control" autocomplete="off">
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
                        $docqry=mysqli_query($con, "SELECT x.*,y.* FROM `fin_mi_income` x, `fin_mi_income_attachments` y WHERE x.`unique_code` = y.`unq_code` AND x.`bnkaccid`='$aid' AND x.`transac_code`='$tcd'");
                      
                        $count_doc = mysqli_num_rows($docqry);
                      
                        if($count_doc > 0) {
                          $k = 1;
                          while($gtdoc = mysqli_fetch_object($docqry)) {
                    ?>
                  <div id="append" class="col-lg-12">
                    <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                    <div class="col-lg-10">
                      <div class="form-group">
                      <?php
                        if (isset($_GET['accid']) && isset($_GET['txn'])) {
                          if($gtdoc->incattach !='') { 
                      ?>
                        <input type="text" class="form-control" value="<?php echo $gtdoc->incattach; ?>" readonly>
                        <input type="hidden" name="incattach_u[]" value="<?php echo $gtdoc->incattach; ?>" class= "form-control">
                      <?php } else { ?>
                        <input type="hidden" name="incattach_u[]" value="" class= "form-control">
                      <?php } } ?>
                        <input type="file" class="form-control" name="incattach[]" id="incattach">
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
                        <input type="file" class="form-control" name="incattach[]" id="incattach">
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
  						  <input type="submit" name="<?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "upincsbmt"; } else { echo "incsbmt" ;} ?>" id="incsbmt" value="<?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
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
