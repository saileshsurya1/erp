<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['cusadvsbmt'])) // Add query
  { 
    $accntid = $_GET['accid'];
    $cstmrnm = mysqli_real_escape_string($con, $_POST['cstmrnm']);
    $gsttreat = mysqli_real_escape_string($con, $_POST['gsttreat']);
    $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
    $splyplace = mysqli_real_escape_string($con, $_POST['splyplace']);
    $splydesc = mysqli_real_escape_string($con, $_POST['splydesc']);
    $advamt = mysqli_real_escape_string($con, $_POST['advamt']);
    $advtax = mysqli_real_escape_string($con, $_POST['advtax']);
    $bnkcharge = mysqli_real_escape_string($con, $_POST['bnkcharge']);
    $advdt = mysqli_real_escape_string($con, $_POST['advdt']);
    $advref = mysqli_real_escape_string($con, $_POST['advref']);
    $advrcvvia = mysqli_real_escape_string($con, $_POST['advrcvvia']);
    $advdesc = mysqli_real_escape_string($con, $_POST['advdesc']);
    $unique_code = "A".rand(10,99)."D".rand(10,99)."V".rand(10,99);
    $transac_code = "TXN".rand(100,999)."CA".rand(100,999);
    $empid = $_SESSION['ERP_SESS_ID'];

    $created_on = date('Y-m-d H:i:s');

    $insqry = mysqli_query($con, "INSERT INTO `fin_mi_cusadvance` (`transac_code`, `unique_code`, `bnkaccid`, `cstmrnm`, `gsttreat`, `gstin`, `splyplace`, `splydesc`, `advamt`, `advtax`, `bnkcharge`, `advdt`, `advref`, `advrcvvia`, `advdesc`, `created_by`, `created_on`,`status`) VALUES ('$transac_code', '$unique_code', '$accntid', '$cstmrnm', '$gsttreat', '$gstin', '$splyplace', '$splydesc', '$advamt', '$advtax', '$bnkcharge', '$advdt', '$advref', '$advrcvvia', '$advdesc', '$empid', '$created_on', '1')");

    if ($insqry) {
      // Attach Files Append Insertion

      $cnt = count($_FILES['cusadvdoc']['name']);

      for($j = 0; $j < $cnt; $j++) {
        if (isset($_FILES['cusadvdoc']['name'][0]) && $_FILES['cusadvdoc']['name'][0]!= '') {
          if($_FILES['cusadvdoc']['name'][$j]!='') {
            $flnm = pathinfo($_FILES['cusadvdoc']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
            $extn = pathinfo($_FILES['cusadvdoc']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
            $docs = $flnm.'-'.date("dmY").$j.'.'.$extn;
          
            $movefl = move_uploaded_file($_FILES["cusadvdoc"]["tmp_name"][$j], 'uploads/cstmradvdoc/'.$docs);
          }

          else {
            $docs = '';
          }
            
          $insrtn = mysqli_query($con, "INSERT INTO `fin_mi_cusadvance_attachments` (`unq_code`, `cusadvdoc`, `status`) VALUES ('$unique_code', '$docs', '1')");            
        }
      }

      // End of Attach Files Append Insertion

      // Final Amount Update Against The Respected Bank Account/ID
        $amtqr = mysqli_query($con, "SELECT `update_amt` FROM `fin_bankaccount` WHERE `status`='1' AND `id`='$accntid'");
        $gtamt = mysqli_fetch_object($amtqr);

        $bnkamt = $gtamt->update_amt;
        $updamt = $bnkamt + $advamt;

        $updamtqr = mysqli_query($con, "UPDATE `fin_bankaccount` SET `update_amt`='$updamt' WHERE `id`='$accntid'");
      // End of Amount Update

      // Transaction Record Insertion
        $transqr = mysqli_query($con, "INSERT INTO `fin_banking_transaction` (`txn_code`, `bnkacc_id`, `transac_type`, `form_type`, `transac_dt`, `transac_amt`, `final_amt`, `created_by`, `created_on`, `status`) VALUES ('$transac_code' ,'$accntid', 'Money In', 'Customer Advance', '$advdt', '$advamt', '$updamt', '$empid', '$created_on', '1')");
      // End of Transaction Record Insertion

      $msg = "<p style='color:#1578a5;'><strong>Customer Advance has been added successfully</strong></p>";
    }
  }
?>

<?php 
  if(isset($_POST['upcusadvsbmt'])) // Update query
  {
    $bnkaccid = $_GET['accid'];
    $transac_code = $_GET['txn'];
    $cstmrnm = mysqli_real_escape_string($con, $_POST['cstmrnm']);
    $gsttreat = mysqli_real_escape_string($con, $_POST['gsttreat']);
    $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
    $splyplace = mysqli_real_escape_string($con, $_POST['splyplace']);
    $splydesc = mysqli_real_escape_string($con, $_POST['splydesc']);
    $advamt = mysqli_real_escape_string($con, $_POST['advamt']);
    $advtax = mysqli_real_escape_string($con, $_POST['advtax']);
    $bnkcharge = mysqli_real_escape_string($con, $_POST['bnkcharge']);
    $advdt = mysqli_real_escape_string($con, $_POST['advdt']);
    $advref = mysqli_real_escape_string($con, $_POST['advref']);
    $advrcvvia = mysqli_real_escape_string($con, $_POST['advrcvvia']);
    $advdesc = mysqli_real_escape_string($con, $_POST['advdesc']);

    $up = mysqli_query($con, "UPDATE `fin_mi_cusadvance` SET `cstmrnm`='$cstmrnm', `gsttreat`='$gsttreat', `gstin`='$gstin', `splyplace`='$splyplace', `splydesc`='$splydesc', `advamt`='$advamt', `advtax`='$advtax', `bnkcharge`='$bnkcharge', `advdt`='$advdt', `advref`='$advref', `advrcvvia`='$advrcvvia', `advdesc`='$advdesc' WHERE `bnkaccid`='$bnkaccid' AND `transac_code`='$transac_code'");

    if ($up) {

      // Update of Append

      $dltdocs = mysqli_query($con , "DELETE FROM `fin_mi_cusadvance_attachments` WHERE `unq_code`='$_POST[unique_code]'");  // First Delete all the records from the database before any action

      $cntt = count($_FILES['cusadvdoc']['name']);

      for($i = 0; $i < $cntt; $i++) {
        $uc = $_POST['unique_code'];
        if(isset($_POST['cusadvdoc_u'][$i])!='' && $_FILES['cusadvdoc']['name'][$i]== FALSE) //For File update with existing value
        {
          $docs = $_POST['cusadvdoc_u'][$i]; // hidden value
        }
        
        else{

          if($_FILES['cusadvdoc']['name'][$i]!='') { // for new file insert with previous data exist
            $flnm = pathinfo($_FILES['cusadvdoc']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
            $extn = pathinfo($_FILES['cusadvdoc']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
            $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          
            $movefl = move_uploaded_file($_FILES["cusadvdoc"]["tmp_name"][$i], 'uploads/refunddoc/'.$docs);
          }

          else {
            $docs = '';
          }
        }
        
        $insrtn = mysqli_query($con, "INSERT INTO `fin_mi_cusadvance_attachments` (`unq_code`, `cusadvdoc`, `status`) VALUES ('$uc', '$docs', '1')");
      }

      // End of Update of Material Details Append
    }

    if ($up) {
      $msg = "Customer Advance Updated Successfully";
    }
  }
?>

<?php
  if(isset($_GET['accid']) && isset($_GET['txn'])) // Fetch query w.r.t `id` 
  {
    $acntid = $_GET['accid'];
    $txncode = $_GET['txn'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_mi_cusadvance` WHERE `bnkaccid`='$acntid' AND `transac_code`='$txncode'");
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "Update Customer Advance"; } else { echo "Add Customer Advance" ;} ?> : Suryam Group</title>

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
	
  $("#cusadvsbmt").click(function(){
    
    var cstmrnm = $("#cstmrnm").val();
    var gsttreat = $("#gsttreat").val();
    var gstin = $("#gstin").val();
    var splyplace = $("#splyplace").val();
    var advamt = $("#advamt").val();
    var bnkcharge = $("#bnkcharge").val();
    var advdt = $("#advdt").val();
    var advrcvvia = $("#advrcvvia").val();

    // Checking for Blank Fields
    var numbers = /^[0-9]+\.?[0-9]*$/;

    if(cstmrnm ==''){
      $('#cstmrnm').css("border","2px solid #ec1313");
      alert("Select The Customer Name");
      $('#cstmrnm').focus();
      return false;
    }

    else if (gsttreat == '') {
      $('#cstmrnm').css("border","1px solid #D3D3D3");

      $('#gsttreat').css("border","2px solid #ec1313");
      alert("Select The GST Treatment");
      $('#gsttreat').focus();
      return false;
    }

    else if (gstin == '') {
      $('#cstmrnm, #gsttreat').css("border","1px solid #D3D3D3");

      $('#gstin').css("border","2px solid #ec1313");
      alert("Provide GSTIN/UIN");
      $('#gstin').focus();
      return false;
    }

    else if (splyplace == '') {
      $('#cstmrnm, #gsttreat, #gstin').css("border","1px solid #D3D3D3");

      $('#splyplace').css("border","2px solid #ec1313");
      alert("Pick The Supply Place");
      $('#splyplace').focus();
      return false;
    }

    else if (advamt == '') {
      $('#cstmrnm, #gsttreat, #gstin, #splyplace').css("border","1px solid #D3D3D3");

      $('#advamt').css("border","2px solid #ec1313");
      alert("Provide The Customer Advance Amount");
      $('#advamt').focus();
      return false;
    }

    else if (!advamt.match(numbers)) {
      $('#advamt').css("border","2px solid #ec1313");
      alert("Provide Customer Advance Amount In INR In Number Or Decimal Format");
      $('#advamt').focus();
      return false;
    }

    else if (bnkcharge != '' && !bnkcharge.match(numbers)) {
      $('#bnkcharge').css("border","2px solid #ec1313");
      alert("Provide Bank Charges In INR In Number Or Decimal Format");
      $('#bnkcharge').focus();
      return false;
    }

    else if (advdt == '') {
      $('#cstmrnm, #gsttreat, #gstin, #splyplace, #advamt, #bnkcharge').css("border","1px solid #D3D3D3");

      $('#advdt').css("border","2px solid #ec1313");
      alert("Pick The Advance Amount Date");
      $('#advdt').focus();
      return false;
    }

    else if (advrcvvia == '') {
      $('#cstmrnm, #gsttreat, #gstin, #splyplace, #advamt, #advdt').css("border","1px solid #D3D3D3");

      $('#advrcvvia').css("border","2px solid #ec1313");
      alert("Pick The Advance Amount Received Via");
      $('#advrcvvia').focus();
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
    
        $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-10"><div class="form-group"><input type="file" name="cusadvdoc[]" id="cusadvdoc" class="form-control" autocomplete="off" required></div> </div><button class="btn btn-danger" id="remove_attach" style="margin-left: 15px;">X</button></div>');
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
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "Update Customer Advance"; } else { echo "Add Customer Advance" ;} ?></h3>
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
                  <label for="cstmrnm">Customer</label>
                  <select class="form-control" name="cstmrnm" id="cstmrnm">
                    <?php
                      if (isset($_GET['accid']) && isset($_GET['txn'])) {
                        $csid = $row->cstmrnm;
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
                  </select>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="gstin">GSTIN/UIN</label>
                  <input type="text" name="gstin" id="gstin" class="form-control" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->gstin; } ?>" placeholder="Mention The Reference" autocomplete="off">
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="splyplace">Place Of Supply</label>
                  <select class="form-control" name="splyplace" id="splyplace">
                    <?php
                      if (isset($_GET['accid']) && isset($_GET['txn'])) {
                        $stid = $row->splyplace;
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
                  <label for="advamt">Amount</label>
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" name="advamt" id="advamt" class="form-control" placeholder="9699.99" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->advamt; } ?>" autocomplete="off" <?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo "readonly"; } ?>>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="advtax">TAX</label><br>
                  <select class="form-control" name="advtax" id="advtax">
                    <?php
                      if (isset($_GET['accid']) && isset($_GET['txn'])) {
                        echo "<option value='".$row->advtax."'>".$row->advtax."</option>";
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
                  <label for="bnkcharge">Bank Charges (If Any)</label>
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" name="bnkcharge" id="bnkcharge" class="form-control" placeholder="9699.99" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->bnkcharge; } ?>" autocomplete="off">
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="advdt">Date</label>
                  <div class='input-group date' id='datetimepicker1'>
                    <input type="text" name="advdt" id="advdt" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->advdt; } ?>" autocomplete="off">
                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div>
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="advref">Reference#</label>
                  <input type="text" name="advref" id="advref" class="form-control" value="<?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->advref; } ?>" placeholder="Mention The Reference" autocomplete="off">
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="advrcvvia">Received Via</label>
                  <select class="form-control" name="advrcvvia" id="advrcvvia">
                    <?php
                      if (isset($_GET['accid']) && isset($_GET['txn'])) {
                        $rcvid = $row->advrcvvia;
                        $gtrcv = mysqli_query($con, "SELECT * FROM `fin_paymode` WHERE `id`='$rcvid'");
                        $fchrcv = mysqli_fetch_object($gtrcv);
                        echo "<option value='".$fchrcv->id."'>".$fchrcv->paymode."</option>";
                      }
                    ?>
                    <option value="">--- Select ---</option>
                    <?php
                      $rcvqr = mysqli_query($con, "SELECT * FROM `fin_paymode` WHERE `status`='1'");
                      while ($fthrv = mysqli_fetch_object($rcvqr)) {
                        echo "<option value='".$fthrv->id."'>".$fthrv->paymode."</option>";
                      }
                    ?>
                  </select>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="advdesc">Description</label>
                  <textarea name="advdesc" id="advdesc" class="form-control" rows="3" placeholder="Describe Briefly" autocomplete="off" style="resize: none;"><?php if (isset($_GET['accid']) && isset($_GET['txn'])) { echo $row->advdesc; } ?></textarea>
                </div>
              </div>
              <div class="col-lg-6 col-md-12">
                <div class="row" style="border: 3px double #1f5d4b; border-radius: 10px;">
                  <div class="addAttach" style="margin-top: 10px; margin-bottom: 20px;">
                    <div class="col-lg-12">
                      <div class="col-lg-10 col-md-8">
                        <div class="form-group">
                          <label for="cusadvdoc">Attach Files</label>
                        <?php if(!(isset($_GET['accid']) && isset($_GET['txn']))) { ?>
                          <input type="file" name="cusadvdoc[]" id="cusadvdoc" class="form-control" autocomplete="off">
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
                      $docqry = mysqli_query($con, "SELECT x.*,y.* FROM `fin_mi_cusadvance` x, `fin_mi_cusadvance_attachments` y WHERE x.`unique_code` = y.`unq_code` AND x.`bnkaccid`='$aid' AND x.`transac_code`='$tcd'");
                    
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
                            if($gtdoc->cusadvdoc !='') { 
                        ?>
                          <input type="text" class="form-control" value="<?php echo $gtdoc->cusadvdoc; ?>" readonly>
                          <input type="hidden" name="cusadvdoc_u[]" value="<?php echo $gtdoc->cusadvdoc; ?>" class= "form-control">
                        <?php } else { ?>
                          <input type="hidden" name="cusadvdoc_u[]" value="" class= "form-control">
                        <?php } } ?>
                          <input type="file" class="form-control" name="cusadvdoc[]" id="cusadvdoc">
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
                          <input type="file" class="form-control" name="cusadvdoc[]" id="cusadvdoc">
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
                  <input type="submit" name="<?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "upcusadvsbmt"; } else { echo "cusadvsbmt" ;} ?>" id="cusadvsbmt" value="<?php if(isset($_GET['accid']) && isset($_GET['txn'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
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
