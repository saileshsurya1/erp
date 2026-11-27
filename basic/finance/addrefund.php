<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['rfndsbmt'])) // Add query
  {  
    $accntid = $_GET['accid'];
    $frmacc = mysqli_real_escape_string($con, $_POST['frmacc']);
    $refunddt = mysqli_real_escape_string($con, $_POST['refunddt']);
    $rfndamt = mysqli_real_escape_string($con, $_POST['rfndamt']);
    $rcvvia = mysqli_real_escape_string($con, $_POST['rcvvia']);
    $expnstype = mysqli_real_escape_string($con, $_POST['expnstype']);
    $sachsn = mysqli_real_escape_string($con, $_POST['sachsn']);
    $vndrnm = mysqli_real_escape_string($con, $_POST['vndrnm']);
    $gstrtmnt = mysqli_real_escape_string($con, $_POST['gstrtmnt']);
    $assocexp = mysqli_real_escape_string($con, $_POST['assocexp']);
    $splyplc = mysqli_real_escape_string($con, $_POST['splyplc']);
    $rfndref = mysqli_real_escape_string($con, $_POST['rfndref']);
    $dscrptn = mysqli_real_escape_string($con, $_POST['dscrptn']);
    $unique_code = "D".rand(10,99)."PS".rand(10,99)."T".rand(10,99);
    $transac_code = "TXN".rand(100,999)."ER".rand(100,999);
    $empid = $_SESSION['ERP_SESS_ID'];

    $created_on = date('Y-m-d H:i:s');

    $insqry = mysqli_query($con, "INSERT INTO `fin_mi_refund` (`transac_code`, `unique_code`, `bnkaccid`, `frmacc`, `refunddt`, `rfndamt`, `rcvvia`, `expnstype`, `sachsn`, `vndrnm`, `gstrtmnt`, `assocexp`, `splyplc`, `rfndref`, `dscrptn`, `created_by`, `created_on`,`status`) VALUES ('$transac_code' ,'$unique_code', '$accntid','$frmacc', '$refunddt', '$rfndamt', '$rcvvia', '$expnstype', '$sachsn', '$vndrnm', '$gstrtmnt', '$assocexp', '$splyplc', '$rfndref', '$dscrptn', '$empid', '$created_on', '1')");

    if ($insqry) {
      // Attach Files Append Insertion
      
      $cnt = count($_FILES['rfndattach']['name']);

      for($j = 0; $j < $cnt; $j++) {
        if (isset($_FILES['rfndattach']['name'][0]) && $_FILES['rfndattach']['name'][0]!= '') {
          if($_FILES['rfndattach']['name'][$j]!='') {
            $flnm = pathinfo($_FILES['rfndattach']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
            $extn = pathinfo($_FILES['rfndattach']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
            $docs = $flnm.'-'.date("dmY").$j.'.'.$extn;
          
            $movefl = move_uploaded_file($_FILES["rfndattach"]["tmp_name"][$j], 'uploads/refunddoc/'.$docs);
          }

          else {
            $docs = '';
          }
            
          $insrtn = mysqli_query($con, "INSERT INTO `fin_mi_refund_attachments` (`unq_code`, `rfndattach`, `status`) VALUES ('$unique_code', '$docs', '1')");            
        }
      }

      // End of Attach Files Append Insertion

      // Amount Update Against The Respected Bank Account/ID
        $amtqr = mysqli_query($con, "SELECT `update_amt` FROM `fin_bankaccount` WHERE `status`='1' AND `id`='$accntid'");
        $gtamt = mysqli_fetch_object($amtqr);

        $bnkamt = $gtamt->update_amt;
        $updamt = $bnkamt + $rfndamt;

        $updamtqr = mysqli_query($con, "UPDATE `fin_bankaccount` SET `update_amt`='$updamt' WHERE `id`='$accntid'");
      // End of Amount Update

      // Transaction Record Insertion
        $transqr = mysqli_query($con, "INSERT INTO `fin_banking_transaction` (`txn_code`, `bnkacc_id`, `transac_type`, `form_type`, `transac_dt`, `transac_amt`, `final_amt`, `created_by`, `created_on`, `status`) VALUES ('$transac_code' ,'$accntid', 'Money In', 'Expense Refund', '$refunddt', '$rfndamt', '$updamt', '$empid', '$created_on', '1')");
      // End of Transaction Record Insertion

      $msg = "<p style='color:#1578a5;'><strong>Expense Redund has been added successfully</strong></p>";
    }
  }
?>

<?php 
  if(isset($_POST['uprfndsbmt'])) // Update query
  {
    $bnkaccid = $_GET['accid'];
    $transac_code = $_GET['txn'];
    $frmacc = mysqli_real_escape_string($con, $_POST['frmacc']);
    $refunddt = mysqli_real_escape_string($con, $_POST['refunddt']);
    $rfndamt = mysqli_real_escape_string($con, $_POST['rfndamt']);
    $rcvvia = mysqli_real_escape_string($con, $_POST['rcvvia']);
    $expnstype = mysqli_real_escape_string($con, $_POST['expnstype']);
    $sachsn = mysqli_real_escape_string($con, $_POST['sachsn']);
    $vndrnm = mysqli_real_escape_string($con, $_POST['vndrnm']);
    $gstrtmnt = mysqli_real_escape_string($con, $_POST['gstrtmnt']);
    $assocexp = mysqli_real_escape_string($con, $_POST['assocexp']);
    $splyplc = mysqli_real_escape_string($con, $_POST['splyplc']);
    $rfndref = mysqli_real_escape_string($con, $_POST['rfndref']);
    $dscrptn = mysqli_real_escape_string($con, $_POST['dscrptn']);

    $up = mysqli_query($con, "UPDATE `fin_mi_refund` SET `frmacc`='$frmacc', `refunddt`='$refunddt', `rfndamt`='$rfndamt', `rcvvia`='$rcvvia', `expnstype`='$expnstype', `sachsn`='$sachsn', `vndrnm`='$vndrnm', `gstrtmnt`='$gstrtmnt', `assocexp`='$assocexp', `splyplc`='$splyplc', `rfndref`='$rfndref', `dscrptn`='$dscrptn' WHERE `bnkaccid`='$bnkaccid' AND `transac_code`='$transac_code'");

    if ($up) {

      // Update of Material Details Append

      $dltdocs = mysqli_query($con , "DELETE FROM `fin_mi_refund_attachments` WHERE `unq_code`='$_POST[unique_code]'"); // First Delete all the records from the database before any action

      $cntt = count($_FILES['rfndattach']['name']);
   

      for($i = 0; $i < $cntt; $i++) {
        // if (isset($_FILES['rfndattach']['name'][0]) && $_FILES['rfndattach']['name'][0]!= '') {
        $uc = $_POST['unique_code'];
        if(isset($_POST['rfndattach_u'][$i])!='' && $_FILES['rfndattach']['name'][$i]== FALSE) //For File update with existing value
        {
          $docs = $_POST['rfndattach_u'][$i]; // hidden value
        }
        
        else{

          if($_FILES['rfndattach']['name'][$i]!='') { // for new file insert with previous data exist
            $flnm = pathinfo($_FILES['rfndattach']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
            $extn = pathinfo($_FILES['rfndattach']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
            $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          
            $movefl = move_uploaded_file($_FILES["rfndattach"]["tmp_name"][$i], 'uploads/refunddoc/'.$docs);
          }

          else {
            $docs = '';
          }
        }
         
        $insrtn = mysqli_query($con, "INSERT INTO `fin_mi_refund_attachments` (`unq_code`, `rfndattach`, `status`) VALUES ('$uc', '$docs', '1')");            
       // }
      }
    }
    if ($up) {
      $msg = "Expense Refund Updated Successfully";
    }
  }

?>

<?php
  if(isset($_GET['accid']) && isset($_GET['txn'])) // Fetch query w.r.t `id` 
  {
    $acntid = $_GET['accid'];
    $txncode = $_GET['txn'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_mi_refund` WHERE `bnkaccid`='$acntid' AND `transac_code`='$txncode'");
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "Update Expense Refund"; } else { echo "Add Expense Refund" ;} ?> : Suryam Group</title>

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
  
  $("#rfndsbmt").click(function(){
    
    var frmacc = $("#frmacc").val();
    var refunddt = $("#refunddt").val();
    var rfndamt = $("#rfndamt").val();
    var rcvvia = $("#rcvvia").val();
    var gstrtmnt = $("#gstrtmnt").val();
    var assocexp = $("#assocexp").val();
    var splyplc = $("#splyplc").val();

    // Checking for Blank Fields.
    var numbers = /^[0-9]+\.?[0-9]*$/;

    if(frmacc ==''){
      $('#frmacc').css("border","2px solid #ec1313");
      alert("Pick The From Account");
      $('#frmacc').focus();
      return false;
    }

    else if (refunddt == '') {
      $('#frmacc').css("border","1px solid #D3D3D3");

      $('#refunddt').css("border","2px solid #ec1313");
      alert("Pick The Refund Date");
      $('#refunddt').focus();
      return false;
    }

    else if (rfndamt == '') {
      $('#frmacc, #refunddt').css("border","1px solid #D3D3D3");

      $('#rfndamt').css("border","2px solid #ec1313");
      alert("Enter The Expense Refund Amount");
      $('#rfndamt').focus();
      return false;
    }

    else if (!rfndamt.match(numbers)) {
      $('#rfndamt').css("border","2px solid #ec1313");
      alert("Provide Expense Refund Amount In Number Or Decimal Format");
      $('#rfndamt').focus();
      return false;
    }

    else if (rcvvia == '') {
      $('#frmacc, #refunddt, #rfndamt').css("border","1px solid #D3D3D3");

      $('#rcvvia').css("border","2px solid #ec1313");
      alert("Pick Money Received Via");
      $('#rcvvia').focus();
      return false;
    }

    else if (gstrtmnt == '') {
      $('#frmacc, #refunddt, #rfndamt, #rcvvia').css("border","1px solid #D3D3D3");

      $('#gstrtmnt').css("border","2px solid #ec1313");
      alert("Select The GST Treatment");
      $('#gstrtmnt').focus();
      return false;
    }

    else if (assocexp == '') {
      $('#frmacc, #refunddt, #rfndamt, #rcvvia, #gstrtmnt').css("border","1px solid #D3D3D3");

      $('#assocexp').css("border","2px solid #ec1313");
      alert("Mention The Associated Expense");
      $('#assocexp').focus();
      return false;
    }

    else if (splyplc == '') {
      $('#frmacc, #refunddt, #rfndamt, #rcvvia, #gstrtmnt, #assocexp').css("border","1px solid #D3D3D3");

      $('#splyplc').css("border","2px solid #ec1313");
      alert("Pick The Destination Of Supply");
      $('#splyplc').focus();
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
    
        $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-10"><div class="form-group"><input type="file" name="rfndattach[]" id="rfndattach" class="form-control" autocomplete="off" required></div> </div><button class="btn btn-danger" id="remove_attach" style="margin-left: 15px;">X</button></div>');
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
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "Update Expense Refund"; } else { echo "Add Expense Refund" ;} ?></h3>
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
                    <label for="frmacc">From Account</label>
                    <select class="form-control" name="frmacc" id="frmacc">
                      <?php
                        if (isset($_GET['accid']) && isset($_GET['txn'])) {
                          echo "<option value='".$row->frmacc."'>".$row->frmacc."</option>";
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
                    <label for="refunddt">Refund Date</label>
                    <div class='input-group date' id='datetimepicker1'>
                      <input type="text" name="refunddt" id="refunddt" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->refunddt; } ?>" autocomplete="off">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="rfndamt">Amount</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="rfndamt" id="rfndamt" class="form-control" placeholder="9699.99" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->rfndamt ; } ?>" autocomplete="off" <?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo "readonly"; } ?>>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="rcvvia">Received Via</label>
                    <select class="form-control" name="rcvvia" id="rcvvia">
                      <?php
                        if (isset($_GET['accid']) && isset($_GET['txn'])) {
                          $rcvid = $row->rcvvia;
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
                <div class="col-lg-3 col-md-12">
                  <div class="form-group">
                    <label for="expnstype">Expense Type</label><br>
                    <input type="radio" name="expnstype" id="expnstype" value="Goods"
                      <?php
                        if (isset($_GET['accid']) && isset($_GET['txn'])) {
                          if ($row->expnstype == "Goods") {
                            echo "checked";
                          }
                        }
                      ?>> Goods &nbsp; &nbsp;
                    <input type="radio" name="expnstype" id="expnstype" value="Services"
                      <?php
                        if (isset($_GET['accid']) && isset($_GET['txn'])) {
                          if ($row->expnstype == "Services") {
                            echo "checked";
                          }
                        } else { echo "checked"; }
                      ?>> Services
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="sachsn">SAC/HSN Code</label>
                    <input type="text" class="form-control" name="sachsn" id="sachsn" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->sachsn; } ?>" placeholder="Provide SAC/HSN Code" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="vndrnm">Vendor</label>
                    <select class="form-control" name="vndrnm" id="vndrnm">
                      <?php
                        if (isset($_GET['accid']) && isset($_GET['txn'])) {
                          $rcvid = $row->vndrnm;
                          $gtrcv = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `id`='$rcvid'");
                          $fchrcv = mysqli_fetch_object($gtrcv);
                          echo "<option value='".$fchrcv->id."'>".$fchrcv->vendor_name."</option>";
                        }
                      ?>
                      <option value="">-- Select --</option>
                      <?php
                        $vndrqr = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `status`='1' ORDER BY `vendor_name` ASC");
                        while ($fthvndr = mysqli_fetch_object($vndrqr)) {
                          echo "<option value='".$fthvndr->id."'>".$fthvndr->vendor_name."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="gstrtmnt">GST Treatment</label><br>
                    <select class="form-control" name="gstrtmnt" id="gstrtmnt">
                      <?php
                        if (isset($_GET['accid']) && isset($_GET['txn'])) {
                          echo "<option value='".$row->gstrtmnt."'>".$row->gstrtmnt."</option>";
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
                    <label for="assocexp">Associated Expense</label>
                    <input type="text" class="form-control" name="assocexp" id="assocexp" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->assocexp; } ?>" placeholder="Mention The Associated Expense" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="splyplc">Destination Of Supply</label>
                    <select class="form-control" name="splyplc" id="splyplc">
                      <?php
                        if (isset($_GET['accid']) && isset($_GET['txn'])) {
                          $plcid = $row->splyplc;
                          $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$plcid'");
                          $fthsply = mysqli_fetch_object($splyqr);
                          echo "<option value='".$fthsply->id."'>".$fthsply->sname."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <?php
                        $plcqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1' ORDER BY `sname` ASC");
                        while ($fthplc = mysqli_fetch_object($plcqr)) {
                          echo "<option value='".$fthplc->id."'>".$fthplc->sname."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="rfndref">Reference#</label>
                    <input type="text" name="rfndref" id="rfndref" class="form-control" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->rfndref; } ?>" placeholder="Mention The Reference" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="dscrptn">Description</label>
                    <textarea name="dscrptn" id="dscrptn" class="form-control" rows="2" placeholder="Describe Briefly" autocomplete="off"><?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->dscrptn; } ?></textarea>
                  </div>
                </div>
                <div class="col-lg-6 col-md-12">
                  <div class="row" style="border: 3px double #1f5d4b; border-radius: 10px;">
                    <div class="addAttach" style="margin-top: 10px; margin-bottom: 20px;">
                      <div class="col-lg-12">
                        <div class="col-lg-10 col-md-8">
                          <div class="form-group">
                            <label for="rfndattach">Attach Files</label>
                          <?php if(!(isset($_GET['accid']) && isset($_GET['txn']))) { ?>
                            <input type="file" name="rfndattach[]" id="rfndattach" class="form-control" autocomplete="off">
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
                        $docqry=mysqli_query($con, "SELECT x.*,y.* FROM `fin_mi_refund` x, `fin_mi_refund_attachments` y WHERE x.`unique_code` = y.`unq_code` AND x.`bnkaccid`='$aid' AND x.`transac_code`='$tcd'");
                      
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
                              if($gtdoc->rfndattach !='') { 
                          ?>
                            <input type="text" class="form-control" value="<?php echo $gtdoc->rfndattach; ?>" readonly>
                            <input type="hidden" name="rfndattach_u[]" value="<?php echo $gtdoc->rfndattach; ?>" class= "form-control">
                          <?php } else { ?>
                            <input type="hidden" name="rfndattach_u[]" value="" class= "form-control">
                          <?php } } ?>
                            <input type="file" class="form-control" name="rfndattach[]" id="rfndattach">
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
                            <input type="file" class="form-control" name="rfndattach[]" id="rfndattach">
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
                    <input type="submit" name="<?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "uprfndsbmt"; } else { echo "rfndsbmt" ;} ?>" id="rfndsbmt" value="<?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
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
