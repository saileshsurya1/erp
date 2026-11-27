<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['gstsbmt'])) // Add query
  {   
    $purdt = mysqli_real_escape_string($con, $_POST['purdt']);
    $invoiceno = mysqli_real_escape_string($con, $_POST['invoiceno']);
    $partynm = mysqli_real_escape_string($con, $_POST['partynm']);
    $gstno = mysqli_real_escape_string($con, $_POST['gstno']);
    $hsnsac = mysqli_real_escape_string($con, $_POST['hsnsac']);
    $statenm = mysqli_real_escape_string($con, $_POST['statenm']);
    $ewaybillno = mysqli_real_escape_string($con, $_POST['ewaybillno']);
    $basicamt = mysqli_real_escape_string($con, $_POST['basicamt']);
    $incgst = mysqli_real_escape_string($con, $_POST['incgst']);
    $insgst = mysqli_real_escape_string($con, $_POST['insgst']);
    $inigst = mysqli_real_escape_string($con, $_POST['inigst']);
    $ttlgstamt = mysqli_real_escape_string($con, $_POST['ttlgstamt']);
    $ttlamt = mysqli_real_escape_string($con, $_POST['ttlamt']);
    $gststatus = mysqli_real_escape_string($con, $_POST['gststatus']);
    $salesdt = mysqli_real_escape_string($con, $_POST['salesdt']);
    $invcnum = mysqli_real_escape_string($con, $_POST['invcnum']);
    $partyname = mysqli_real_escape_string($con, $_POST['partyname']);
    $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
    $sachsn = mysqli_real_escape_string($con, $_POST['sachsn']);
    $statename = mysqli_real_escape_string($con, $_POST['statename']);
    $ewaybill = mysqli_real_escape_string($con, $_POST['ewaybill']);
    $basic = mysqli_real_escape_string($con, $_POST['basic']);
    $outcgst = mysqli_real_escape_string($con, $_POST['outcgst']);
    $outsgst = mysqli_real_escape_string($con, $_POST['outsgst']);
    $outigst = mysqli_real_escape_string($con, $_POST['outigst']);
    $ttlgst = mysqli_real_escape_string($con, $_POST['ttlgst']);
    $totalamt = mysqli_real_escape_string($con, $_POST['totalamt']);
    $gstpayable = mysqli_real_escape_string($con, $_POST['gstpayable']);
    $empid = $_SESSION['ERP_SESS_ID'];

    $created_on = date('Y-m-d H:i:s');

    $insqry = mysqli_query($con, "INSERT INTO `fin_gst_compliance` (`purdt`, `invoiceno`, `partynm`, `gstno`, `hsnsac`, `statenm`, `ewaybillno`, `basicamt`, `incgst`, `insgst`, `inigst`, `ttlgstamt`, `ttlamt`, `gststatus`, `salesdt`, `invcnum`, `partyname`, `gstin`, `sachsn`, `statename`, `ewaybill`, `basic`, `outcgst`, `outsgst`, `outigst`, `ttlgst`, `totalamt`, `gstpayable`, `created_by`, `created_on`,`status`) VALUES ('$purdt', '$invoiceno', '$partynm', '$gstno', '$hsnsac', '$statenm','$ewaybillno', '$basicamt', '$incgst', '$insgst', '$inigst', '$ttlgstamt', '$ttlamt', '$gststatus', '$salesdt', '$invcnum', '$partyname', '$gstin', '$sachsn', '$statename', '$ewaybill', '$basic', '$outcgst', '$outsgst', '$outigst', '$ttlgst', '$totalamt', '$gstpayable', '$empid', '$created_on', '1')");

    if ($insqry) {
      $msg="GST Compliance Added Successfully";
    }
  }
?>

<?php 
  if(isset($_POST['upgstsbmt'])) // Update query
  {
    $id = $_GET['id'];
    $purdt = mysqli_real_escape_string($con, $_POST['purdt']);
    $invoiceno = mysqli_real_escape_string($con, $_POST['invoiceno']);
    $partynm = mysqli_real_escape_string($con, $_POST['partynm']);
    $gstno = mysqli_real_escape_string($con, $_POST['gstno']);
    $hsnsac = mysqli_real_escape_string($con, $_POST['hsnsac']);
    $statenm = mysqli_real_escape_string($con, $_POST['statenm']);
    $ewaybillno = mysqli_real_escape_string($con, $_POST['ewaybillno']);
    $basicamt = mysqli_real_escape_string($con, $_POST['basicamt']);
    $incgst = mysqli_real_escape_string($con, $_POST['incgst']);
    $insgst = mysqli_real_escape_string($con, $_POST['insgst']);
    $inigst = mysqli_real_escape_string($con, $_POST['inigst']);
    $ttlgstamt = mysqli_real_escape_string($con, $_POST['ttlgstamt']);
    $ttlamt = mysqli_real_escape_string($con, $_POST['ttlamt']);
    $gststatus = mysqli_real_escape_string($con, $_POST['gststatus']);
    $salesdt = mysqli_real_escape_string($con, $_POST['salesdt']);
    $invcnum = mysqli_real_escape_string($con, $_POST['invcnum']);
    $partyname = mysqli_real_escape_string($con, $_POST['partyname']);
    $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
    $sachsn = mysqli_real_escape_string($con, $_POST['sachsn']);
    $statename = mysqli_real_escape_string($con, $_POST['statename']);
    $ewaybill = mysqli_real_escape_string($con, $_POST['ewaybill']);
    $basic = mysqli_real_escape_string($con, $_POST['basic']);
    $outcgst = mysqli_real_escape_string($con, $_POST['outcgst']);
    $outsgst = mysqli_real_escape_string($con, $_POST['outsgst']);
    $outigst = mysqli_real_escape_string($con, $_POST['outigst']);
    $ttlgst = mysqli_real_escape_string($con, $_POST['ttlgst']);
    $totalamt = mysqli_real_escape_string($con, $_POST['totalamt']);
    $gstpayable = mysqli_real_escape_string($con, $_POST['gstpayable']);

    $up = mysqli_query($con, "UPDATE `fin_gst_compliance` SET `purdt`='$purdt', `invoiceno`='$invoiceno', `partynm`='$partynm', `gstno`='$gstno', `hsnsac`='$hsnsac', `statenm`='$statenm', `ewaybillno`='$ewaybillno', `basicamt`='$basicamt', `incgst`='$incgst', `insgst`='$insgst', `inigst`='$inigst', `ttlgstamt`='$ttlgstamt', `ttlamt`='$ttlamt', `gststatus`='$gststatus', `salesdt`='$salesdt', `invcnum`='$invcnum', `partyname`='$partyname', `gstin`='$gstin', `sachsn`='$sachsn', `statename`='$statename', `ewaybill`='$ewaybill', `basic`='$basic', `outcgst`='$outcgst', `outsgst`='$outsgst', `outigst`='$outigst', `ttlgst`='$ttlgst', `totalamt`='$totalamt', `gstpayable`='$gstpayable' WHERE `id`=".$id);

    if ($up) {
      $msg = "GST Compliance Updated Successfully.";
    }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_gst_compliance` WHERE `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['id'])) { echo "Update GST Compliance"; } else { echo "Add GST Compliance";} ?> : Suryam Group</title>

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
	
  $("#gstsbmt").click(function(){
    	
    var purdt = $("#purdt").val();
    var invoiceno = $("#invoiceno").val();
    var gstno = $("#gstno").val();
    var hsnsac = $("#hsnsac").val();
    var statenm = $("#statenm").val();
    var ewaybillno = $("#ewaybillno").val();
    var basicamt = $("#basicamt").val();
    var incgst = $("#incgst").val();
    var insgst = $("#insgst").val();
    var inigst = $("#inigst").val();
    var salesdt = $("#salesdt").val();
    var invcnum = $("#invcnum").val();
    var gstin = $("#gstin").val();
    var sachsn = $("#sachsn").val();
    var statename = $("#statename").val();
    var ewaybill = $("#ewaybill").val();
    var basic = $("#basic").val();
    var outcgst = $("#outcgst").val();
    var outsgst = $("#outsgst").val();
    var outigst = $("#outigst").val();

    // Checking for Blank Fields.
    var numbers = /^[0-9]+\.?[0-9]*$/;

    if(purdt ==''){
      $('#purdt').css("border","2px solid #ec1313");
      alert("Mention Purchase Date");
      $('#purdt').focus();
      return false;
    }

    else if (invoiceno == '') {
      $('#purdt').css("border","1px solid #D3D3D3");

      $('#invoiceno').css("border","2px solid #ec1313");
      alert("Mention The Purchased Invoice Number");
      $('#invoiceno').focus();
      return false;
    }

    else if (gstno == '') {
      $('#purdt, #invoiceno').css("border","1px solid #D3D3D3");

      $('#gstno').css("border","2px solid #ec1313");
      alert("Provide Purchased GSTIN Number");
      $('#gstno').focus();
      return false;
    }

    else if (hsnsac == '') {
      $('#purdt, #invoiceno, #gstno').css("border","1px solid #D3D3D3");

      $('#hsnsac').css("border","2px solid #ec1313");
      alert("Provide Purchased HSN/SAC");
      $('#hsnsac').focus();
      return false;
    }

    else if (statenm == '') {
      $('#purdt, #invoiceno, #gstno, #hsnsac').css("border","1px solid #D3D3D3");

      $('#statenm').css("border","2px solid #ec1313");
      alert("Mention The State Name");
      $('#statenm').focus();
      return false;
    }

    else if (ewaybillno == '') {
      $('#purdt, #invoiceno, #gstno, #hsnsac, #statenm').css("border","1px solid #D3D3D3");

      $('#ewaybillno').css("border","2px solid #ec1313");
      alert("Mention The Purchased E-WAY Bill Number");
      $('#ewaybillno').focus();
      return false;
    }

    else if (basicamt == '') {
      $('#purdt, #invoiceno, #gstno, #hsnsac, #statenm, #ewaybillno').css("border","1px solid #D3D3D3");

      $('#basicamt').css("border","2px solid #ec1313");
      alert("Provide The Basic Purchased Amount");
      $('#basicamt').focus();
      return false;
    }

    else if (!basicamt.match(numbers)) {
      $('#basicamt').css("border","2px solid #ec1313");
      alert("Provide The Amount In Numbers Or Decimals");
      $('#basicamt').focus();
      return false;
    }

    else if (incgst == '') {
      $('#purdt, #invoiceno, #gstno, #hsnsac, #statenm, #ewaybillno, #basicamt').css("border","1px solid #D3D3D3");

      $('#incgst').css("border","2px solid #ec1313");
      alert("Provide Input CGST Amount");
      $('#incgst').focus();
      return false;
    }

    else if (!incgst.match(numbers)) {
      $('#incgst').css("border","2px solid #ec1313");
      alert("Provide The Amount In Numbers Or Decimals");
      $('#incgst').focus();
      return false;
    }

    else if (insgst == '') {
      $('#purdt, #invoiceno, #gstno, #hsnsac, #statenm, #ewaybillno, #basicamt, #incgst').css("border","1px solid #D3D3D3");

      $('#insgst').css("border","2px solid #ec1313");
      alert("Provide Input SGST Amount");
      $('#insgst').focus();
      return false;
    }

    else if (!insgst.match(numbers)) {
      $('#insgst').css("border","2px solid #ec1313");
      alert("Provide The Amount In Numbers Or Decimals");
      $('#insgst').focus();
      return false;
    }

    else if (inigst == '') {
      $('#purdt, #invoiceno, #gstno, #hsnsac, #statenm, #ewaybillno, #basicamt, #incgst, #insgst').css("border","1px solid #D3D3D3");

      $('#inigst').css("border","2px solid #ec1313");
      alert("Provide Input IGST Amount");
      $('#inigst').focus();
      return false;
    }

    else if (!inigst.match(numbers)) {
      $('#inigst').css("border","2px solid #ec1313");
      alert("Provide The Amount In Numbers Or Decimals");
      $('#inigst').focus();
      return false;
    }

    else if (salesdt == '') {
      $('#purdt, #invoiceno, #gstno, #hsnsac, #statenm, #ewaybillno, #basicamt, #incgst, #insgst, #inigst').css("border","1px solid #D3D3D3");

      $('#salesdt').css("border","2px solid #ec1313");
      alert("Mention The Saled Date");
      $('#salesdt').focus();
      return false;
    }

    else if (invcnum == '') {
      $('#purdt, #invoiceno, #gstno, #hsnsac, #statenm, #ewaybillno, #basicamt, #incgst, #insgst, #inigst, #salesdt').css("border","1px solid #D3D3D3");

      $('#invcnum').css("border","2px solid #ec1313");
      alert("Provide The Saled Invoice Number");
      $('#invcnum').focus();
      return false;
    }

    else if (gstin == '') {
      $('#purdt, #invoiceno, #gstno, #hsnsac, #statenm, #ewaybillno, #basicamt, #incgst, #insgst, #inigst, #salesdt, #invcnum').css("border","1px solid #D3D3D3");

      $('#gstin').css("border","2px solid #ec1313");
      alert("Provide The Saled GSTIN Number");
      $('#gstin').focus();
      return false;
    }

    else if (sachsn == '') {
      $('#purdt, #invoiceno, #gstno, #hsnsac, #statenm, #ewaybillno, #basicamt, #incgst, #insgst, #inigst, #salesdt, #invcnum, #gstin').css("border","1px solid #D3D3D3");

      $('#sachsn').css("border","2px solid #ec1313");
      alert("Provide Saled HSN/SAC");
      $('#sachsn').focus();
      return false;
    }

    else if (statename == '') {
      $('#purdt, #invoiceno, #gstno, #hsnsac, #statenm, #ewaybillno, #basicamt, #incgst, #insgst, #inigst, #salesdt, #invcnum, #gstin').css("border","1px solid #D3D3D3");

      $('#statename').css("border","2px solid #ec1313");
      alert("Mention The State Name");
      $('#statename').focus();
      return false;
    }

    else if (ewaybill == '') {
      $('#purdt, #invoiceno, #gstno, #hsnsac, #statenm, #ewaybillno, #basicamt, #incgst, #insgst, #inigst, #salesdt, #invcnum, #gstin, #statename').css("border","1px solid #D3D3D3");

      $('#ewaybill').css("border","2px solid #ec1313");
      alert("Mention The Saled E-WAY Bill Number");
      $('#ewaybill').focus();
      return false;
    }

    else if (basic == '') {
      $('#purdt, #invoiceno, #gstno, #hsnsac, #statenm, #ewaybillno, #basicamt, #incgst, #insgst, #inigst, #salesdt, #invcnum, #gstin, #statename, #ewaybill').css("border","1px solid #D3D3D3");

      $('#basic').css("border","2px solid #ec1313");
      alert("Provide The Basic saled Amount");
      $('#basic').focus();
      return false;
    }

    else if (outcgst == '') {
      $('#purdt, #invoiceno, #gstno, #hsnsac, #statenm, #ewaybillno, #basicamt, #incgst, #insgst, #inigst, #salesdt, #invcnum, #gstin, #statename, #ewaybill, #basic').css("border","1px solid #D3D3D3");

      $('#outcgst').css("border","2px solid #ec1313");
      alert("Provide Output CGST Amount");
      $('#outcgst').focus();
      return false;
    }

    else if (outsgst == '') {
      $('#purdt, #invoiceno, #gstno, #hsnsac, #statenm, #ewaybillno, #basicamt, #incgst, #insgst, #inigst, #salesdt, #invcnum, #gstin, #statename, #ewaybill, #basic, #outcgst').css("border","1px solid #D3D3D3");

      $('#outsgst').css("border","2px solid #ec1313");
      alert("Provide Output SGST Amount");
      $('#outsgst').focus();
      return false;
    }

    else if (outigst == '') {
      $('#purdt, #invoiceno, #gstno, #hsnsac, #statenm, #ewaybillno, #basicamt, #incgst, #insgst, #inigst, #salesdt, #invcnum, #gstin, #statename, #ewaybill, #basic, #outcgst, #outsgst').css("border","1px solid #D3D3D3");

      $('#outigst').css("border","2px solid #ec1313");
      alert("Provide Output IGST Amount");
      $('#outigst').focus();
      return false;
    }

    else {
    	return true;
    }
  });
});

</script>

<!-- Calculations -->
<script type="text/javascript">
  function getValues() {
    var pbasic = $("#basicamt").val();
    var pcgst = $("#incgst").val();
    var psgst = $("#insgst").val();
    var pigst = $("#inigst").val();

    var ttlingst = (parseFloat(pcgst) + parseFloat(psgst) + parseFloat(pigst)).toFixed(2);
    var ttlinamt = (parseFloat(pbasic) + parseFloat(ttlingst)).toFixed(2);

    $("#ttlgstamt").val(ttlingst);
    $("#ttlamt").val(ttlinamt);

    var sbasic = $("#basic").val();
    var scgst = $("#outcgst").val();
    var ssgst = $("#outsgst").val();
    var sigst = $("#outigst").val();

    var ttloutgst = (parseFloat(scgst) + parseFloat(ssgst) + parseFloat(sigst)).toFixed(2);
    var ttloutamt = (parseFloat(sbasic) + parseFloat(ttloutgst)).toFixed(2);

    $("#ttlgst").val(ttloutgst);
    $("#totalamt").val(ttloutamt);

    var payablegst = (parseFloat(ttloutgst) - parseFloat(ttlingst)).toFixed(2);

    $("#gstpayable").val(payablegst);
  }
</script>

<script>
   $(function () {
    $('#datetimepicker1, #datetimepicker2').datetimepicker({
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
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['id'])) { echo "Update GST Compliance"; } else { echo "Add GST Compliance" ;} ?></h3>
            </div>
            <!-- /.col-lg-12 -->
          </div>
			   
          <!-- /.row -->
          <div class="row">
          <!-- Body Starts Here -->
				  <span style="float:right;">
            <button onClick='javascript:location.href="mnggstcmplnc.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				  </span>
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
				  <form name="form" method="post" class="forms-sample" style="margin-left: 5px;">
				    <fieldset>
              <legend><h5><b style="color: #752c2c;">GST Sheet For Purchase:</b></h5></legend>	 
			        <div class="row">
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="purdt">Date</label>
                    <div class='input-group date' id='datetimepicker1'>
                      <input type="text" name="purdt" id="purdt" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['id'])) { echo $row->purdt; } ?>" autocomplete="off">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="invoiceno">Invoice No.</label>
                    <input type="text" class="form-control" name="invoiceno" id="invoiceno" value="<?php if (isset($_GET['id'])) { echo $row->invoiceno; } ?>" placeholder="Provide Invoice Number" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="partynm">Party Name</label>
                    <input type="text" class="form-control" name="partynm" id="partynm" value="<?php if (isset($_GET['id'])) { echo $row->partynm; } ?>" placeholder="Mention Party Name" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="gstno">GSTIN No.</label>
                    <input type="text" class="form-control" name="gstno" id="gstno" value="<?php if (isset($_GET['id'])) { echo $row->gstno; } ?>" placeholder="Mention GSTIN Number" autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="hsnsac">HSN/SAC</label>
                    <input type="text" class="form-control" name="hsnsac" id="hsnsac" value="<?php if (isset($_GET['id'])) { echo $row->hsnsac; } ?>" placeholder="Provide HSN/SAC" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="statenm">State</label>
                    <input type="text" class="form-control" name="statenm" id="statenm" value="<?php if (isset($_GET['id'])) { echo $row->statenm; } ?>" placeholder="Mention State Name" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="ewaybillno">E-WAY Bill No.</label>
                    <input type="text" class="form-control" name="ewaybillno" id="ewaybillno" value="<?php if (isset($_GET['id'])) { echo $row->ewaybillno; } ?>" placeholder="Provide E-WAY Bill Number" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="basicamt">Basic</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="basicamt" id="basicamt" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->basicamt; } else { echo 0; } ?>" placeholder="9999.99" autocomplete="off" onkeyup="getValues()">
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="incgst">Input CGST</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="incgst" id="incgst" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->incgst; } else { echo 0; } ?>" placeholder="9999.99" autocomplete="off" onkeyup="getValues()">
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="insgst">Input SGST</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="insgst" id="insgst" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->insgst; } else { echo 0; } ?>" placeholder="9999.99" autocomplete="off" onkeyup="getValues()">
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="inigst">Input IGST</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="inigst" id="inigst" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->inigst; } else { echo 0; } ?>" placeholder="9999.99" autocomplete="off" onkeyup="getValues()">
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="ttlgstamt">Total Input GST Amount</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="ttlgstamt" id="ttlgstamt" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->ttlgstamt; } else { echo 0; } ?>" placeholder="9999.99" readonly>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-12">
                  <div class="form-group">
                    <label for="ttlamt">Total Amount (Basic + GST)</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="ttlamt" id="ttlamt" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->ttlamt; } else { echo 0; } ?>" placeholder="9999.99" readonly>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-12">
                  <div class="form-group">
                    <label for="gststatus">GSTR-2A Status</label>
                    <input type="text" name="gststatus" id="gststatus" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->gststatus; } ?>" placeholder="Status of GSTR-2A" autocomplete="off">
                  </div>
                </div>
              </div>

              <legend style="margin-top: 20px;"><h5><b style="color: #752c2c;">GST Sheet For Sales:</b></h5></legend>   
              <div class="row">
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="salesdt">Date</label>
                    <div class='input-group date' id='datetimepicker2'>
                      <input type="text" name="salesdt" id="salesdt" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['id'])) { echo $row->salesdt; } ?>" autocomplete="off">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="invcnum">Invoice No.</label>
                    <input type="text" class="form-control" name="invcnum" id="invcnum" value="<?php if (isset($_GET['id'])) { echo $row->invcnum; } ?>" placeholder="Provide Invoice Number" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="partyname">Party Name</label>
                    <input type="text" class="form-control" name="partyname" id="partyname" value="<?php if (isset($_GET['id'])) { echo $row->partyname; } ?>" placeholder="Mention Party Name" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="gstin">GSTIN No.</label>
                    <input type="text" class="form-control" name="gstin" id="gstin" value="<?php if (isset($_GET['id'])) { echo $row->gstin; } ?>" placeholder="Mention GSTIN Number" autocomplete="off">
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="sachsn">HSN/SAC</label>
                    <input type="text" class="form-control" name="sachsn" id="sachsn" value="<?php if (isset($_GET['id'])) { echo $row->sachsn; } ?>" placeholder="Provide HSN/SAC" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="statename">State</label>
                    <input type="text" class="form-control" name="statename" id="statename" value="<?php if (isset($_GET['id'])) { echo $row->statename; } ?>" placeholder="Mention State Name" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="ewaybill">E-WAY Bill No.</label>
                    <input type="text" class="form-control" name="ewaybill" id="ewaybill" value="<?php if (isset($_GET['id'])) { echo $row->ewaybill; } ?>" placeholder="Provide E-WAY Bill Number" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="basic">Basic</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="basic" id="basic" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->basic; } else { echo 0; } ?>" placeholder="9999.99" autocomplete="off" onkeyup="getValues()">
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="outcgst">Output CGST</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="outcgst" id="outcgst" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->outcgst; } else { echo 0; } ?>" placeholder="9999.99" autocomplete="off" onkeyup="getValues()">
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="outsgst">Output SGST</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="outsgst" id="outsgst" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->outsgst; } else { echo 0; } ?>" placeholder="9999.99" autocomplete="off" onkeyup="getValues()">
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="outigst">Output IGST</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="outigst" id="outigst" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->outigst; } else { echo 0; } ?>" placeholder="9999.99" autocomplete="off" onkeyup="getValues()">
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="ttlgst">Total Output GST Amount</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="ttlgst" id="ttlgst" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->ttlgst; } else { echo 0; } ?>" placeholder="9999.99" readonly>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-12">
                  <div class="form-group">
                    <label for="totalamt">Total Amount (Basic + GST)</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="totalamt" id="totalamt" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->totalamt; } else { echo 0; } ?>" placeholder="9999.99" readonly>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4 col-md-12">
                  <div class="form-group">
                    <label for="gstpayable">GST Payable (Total Output GST - Total Input GST)</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="gstpayable" id="gstpayable" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->gstpayable; } else { echo 0; } ?>" placeholder="9999.99" readonly>
                    </div>
                  </div>
                </div>
              </div>
            
              <div class="row">
      					<div class="col-lg-12">	
                  <div class="form-group">
      						  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upgstsbmt"; } else { echo "gstsbmt" ;} ?>" id="gstsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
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
