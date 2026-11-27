<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['cpaysbmt'])) // Add query
  {   
    $accntid = $_GET['accid'];
    $paidto = mysqli_real_escape_string($con, $_POST['paidto']);
    $cpaydt = mysqli_real_escape_string($con, $_POST['cpaydt']);
    $cpayamt = mysqli_real_escape_string($con, $_POST['cpayamt']);
    $cpayref = mysqli_real_escape_string($con, $_POST['cpayref']);
    $cpaydesc = mysqli_real_escape_string($con, $_POST['cpaydesc']);
    $unique_code = "P".rand(10,99)."A".rand(10,99)."Y".rand(10,99);
    $transac_code = "TXN".rand(100,999)."CDP".rand(100,999);
    $empid = $_SESSION['ERP_SESS_ID'];

    $created_on = date('Y-m-d H:i:s');

    $insqry = mysqli_query($con, "INSERT INTO `fin_mo_cardpay` (`transac_code`, `unique_code`, `bnkaccid`, `paidto`, `cpaydt`, `cpayamt`, `cpayref`, `cpaydesc`, `created_by`, `created_on`,`status`) VALUES ('$transac_code', '$unique_code', '$accntid', '$paidto', '$cpaydt', '$cpayamt', '$cpayref', '$cpaydesc', '$empid', '$created_on', '1')");

    if ($insqry) {
      // Attach Files Append Insertion

      $cnt = count($_FILES['paydoc']['name']);

      for($j = 0; $j < $cnt; $j++) {
        if (isset($_FILES['paydoc']['name'][0]) && $_FILES['paydoc']['name'][0]!= '') {
          if($_FILES['paydoc']['name'][$j]!='') {
            $flnm = pathinfo($_FILES['paydoc']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
            $extn = pathinfo($_FILES['paydoc']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
            $docs = $flnm.'-'.date("dmY").$j.'.'.$extn;
          
            $movefl = move_uploaded_file($_FILES["paydoc"]["tmp_name"][$j], 'uploads/cardpaydoc/'.$docs);
          }

          else {
            $docs = '';
          }
            
          $insrtn = mysqli_query($con, "INSERT INTO `fin_mo_cardpay_attachments` (`unq_code`, `paydoc`, `status`) VALUES ('$unique_code', '$docs', '1')");            
        }
      }

      // End of Attach Files Append Insertion

      // Amount Update Against The Respected Bank Account/ID
        $amtqr = mysqli_query($con, "SELECT `update_amt` FROM `fin_bankaccount` WHERE `status`='1' AND `id`='$accntid'");
        $gtamt = mysqli_fetch_object($amtqr);

        $bnkamt = $gtamt->update_amt;
        $updamt = $bnkamt - $cpayamt;

        $updamtqr = mysqli_query($con, "UPDATE `fin_bankaccount` SET `update_amt`='$updamt' WHERE `id`='$accntid'");
      // End of Amount Update

      // Transaction Record Insertion
        $transqr = mysqli_query($con, "INSERT INTO `fin_banking_transaction` (`txn_code`, `bnkacc_id`, `transac_type`, `form_type`, `transac_dt`, `transac_amt`, `final_amt`, `created_by`, `created_on`, `status`) VALUES ('$transac_code' ,'$accntid', 'Money Out', 'Card Payment', '$cpaydt', '$cpayamt', '$updamt', '$empid', '$created_on', '1')");
      // End of Transaction Record Insertion

      $msg = "<p style='color:#1578a5;'><strong>Card Payment Has Been Added Successfully</strong></p>";
    }
  }
?>

<?php 
  if(isset($_POST['upcpaysbmt'])) // Update query
  {
    $bnkaccid = $_GET['accid'];
    $transac_code = $_GET['txn'];
    $paidto = mysqli_real_escape_string($con, $_POST['paidto']);
    $cpaydt = mysqli_real_escape_string($con, $_POST['cpaydt']);
    $cpayamt = mysqli_real_escape_string($con, $_POST['cpayamt']);
    $cpayref = mysqli_real_escape_string($con, $_POST['cpayref']);
    $cpaydesc = mysqli_real_escape_string($con, $_POST['cpaydesc']);

    $up = mysqli_query($con, "UPDATE `fin_mo_cardpay` SET `paidto`='$paidto', `cpaydt`='$cpaydt', `cpayamt`='$cpayamt', `cpayref`='$cpayref', `cpaydesc`='$cpaydesc' WHERE `bnkaccid`='$bnkaccid' AND `transac_code`='$transac_code'");

    if ($up) {

      // Update of Material Details Append

      $dltdocs = mysqli_query($con , "DELETE FROM `fin_mo_cardpay_attachments` WHERE `unq_code`='$_POST[unique_code]'"); // First Delete all the records from the database before any action

      $cntt = count($_FILES['paydoc']['name']);

      for($i = 0; $i < $cntt; $i++) {
        $uc = $_POST['unique_code'];
        if(isset($_POST['paydoc_u'][$i])!='' && $_FILES['paydoc']['name'][$i]== FALSE) //For File update with existing value
        {
          $docs = $_POST['paydoc_u'][$i]; // hidden value
        }
        
        else{

          if($_FILES['paydoc']['name'][$i]!='') { // for new file insert with previous data exist
            $flnm = pathinfo($_FILES['paydoc']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
            $extn = pathinfo($_FILES['paydoc']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
            $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          
            $movefl = move_uploaded_file($_FILES["paydoc"]["tmp_name"][$i], 'uploads/cardpaydoc/'.$docs);
          }

          else {
            $docs = '';
          }
        }
         
        $insrtn = mysqli_query($con, "INSERT INTO `fin_mo_cardpay_attachments` (`unq_code`, `paydoc`, `status`) VALUES ('$uc', '$docs', '1')");
      }
      // End of Update of Material Details Append
    }

    if ($up) {
      $msg = "Card Payment Updated Successfully";
    }
  }
?>

<?php
  if(isset($_GET['accid']) && isset($_GET['txn'])) // Fetch query w.r.t `id` 
  {
    $acntid = $_GET['accid'];
    $txncode = $_GET['txn'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_mo_cardpay` WHERE `bnkaccid`='$acntid' AND `transac_code`='$txncode'");
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "Update Card Payment"; } else { echo "Add Card Payment" ;} ?> : Suryam Group</title>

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
	
  $("#cpaysbmt").click(function(){
    
    var paidto = $("#paidto").val();
    var cpaydt = $("#cpaydt").val();
    var cpayamt = $("#cpayamt").val();

    // Checking for Blank Fields
    var numbers = /^[0-9]+\.?[0-9]*$/;

    if(paidto ==''){
      $('#paidto').css("border","2px solid #ec1313");
      alert("Mention The Name To Whom Card Payment Has Been Done");
      $('#paidto').focus();
      return false;
    }

    else if (cpaydt == '') {
      $('#paidto').css("border","1px solid #D3D3D3");

      $('#cpaydt').css("border","2px solid #ec1313");
      alert("Pick The Card Payment Date");
      $('#cpaydt').focus();
      return false;
    }

    else if (cpayamt == '') {
      $('#paidto, #cpaydt').css("border","1px solid #D3D3D3");

      $('#cpayamt').css("border","2px solid #ec1313");
      alert("Mention The Card Payment Amount");
      $('#cpayamt').focus();
      return false;
    }

    else if (!cpayamt.match(numbers)) {
      $('#cpayamt').css("border","2px solid #ec1313");
      alert("Provide Card Payment Amount In Number Or Decimal Format");
      $('#cpayamt').focus();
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
    
        $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-10"><div class="form-group"><input type="file" name="paydoc[]" id="paydoc" class="form-control" autocomplete="off" required></div> </div><button class="btn btn-danger" id="remove_attach" style="margin-left: 15px;">X</button></div>');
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
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "Update Card Payment"; } else { echo "Add Card Payment" ;} ?></h3>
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
                  <label for="paidto">Paid To</label>
                  <input type="text" class="form-control" name="paidto" id="paidto" placeholder="Mention The Name" autocomplete="off" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->paidto; } ?>">
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="cpaydt">Date</label>
                  <div class='input-group date' id='datetimepicker1'>
                    <input type="text" name="cpaydt" id="cpaydt" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->cpaydt; } ?>" autocomplete="off">
                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="cpayamt">Amount</label>
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" name="cpayamt" id="cpayamt" class="form-control" placeholder="9699.99" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->cpayamt; } ?>" autocomplete="off" <?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo "readonly"; } ?>>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="cpayref">Reference#</label>
                  <input type="text" name="cpayref" id="cpayref" class="form-control" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->cpayref; } ?>" placeholder="Reference of The Card Payment" autocomplete="off">
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-5">
                <div class="form-group">
                  <label for="cpaydesc">Description</label>
                  <textarea name="cpaydesc" id="cpaydesc" class="form-control" rows="2" placeholder="Describe Briefly" autocomplete="off" style="resize: none;"><?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->cpaydesc; } ?></textarea>
                </div>
              </div>
              <div class="col-lg-5 col-md-12">
                <div class="row" style="border: 3px double #1f5d4b; border-radius: 10px;">
                  <div class="addAttach" style="margin-top: 10px; margin-bottom: 20px;">
                    <div class="col-lg-12">
                      <div class="col-lg-10 col-md-8">
                        <div class="form-group">
                          <label for="paydoc">Attach Files</label>
                        <?php if(!(isset($_GET['accid']) && isset($_GET['txn']))) { ?>
                          <input type="file" name="paydoc[]" id="paydoc" class="form-control" autocomplete="off">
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
                        $docqry = mysqli_query($con, "SELECT x.*,y.* FROM `fin_mo_cardpay` x, `fin_mo_cardpay_attachments` y WHERE x.`unique_code` = y.`unq_code` AND x.`bnkaccid`='$aid' AND x.`transac_code`='$tcd'");
                      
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
                          if($gtdoc->paydoc !='') { 
                      ?>
                        <input type="text" class="form-control" value="<?php echo $gtdoc->paydoc; ?>" readonly>
                        <input type="hidden" name="paydoc_u[]" value="<?php echo $gtdoc->paydoc; ?>" class= "form-control">
                      <?php } else { ?>
                        <input type="hidden" name="paydoc_u[]" value="" class= "form-control">
                      <?php } } ?>
                        <input type="file" class="form-control" name="paydoc[]" id="paydoc">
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
                          <input type="file" class="form-control" name="paydoc[]" id="paydoc">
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
                  <input type="submit" name="<?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "upcpaysbmt"; } else { echo "cpaysbmt" ;} ?>" id="cpaysbmt" value="<?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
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
