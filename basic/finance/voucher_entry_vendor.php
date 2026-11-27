<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  // $history="-1"; // Variable set for History back to just 1 recent page.

  // if(isset($_POST['usrsbmt'])) // Add query
  // {
  //   $orgname = mysqli_real_escape_string($con, $_POST['orgname']);
  //   $loanfrom = mysqli_real_escape_string($con, $_POST['loanfrom']);

  //   if ($loanfrom == "Bank") {
  //     $bnkname = mysqli_real_escape_string($con, $_POST['bnkname']);
  //     $nbfcnm = '';
  //   } else {
  //     $bnkname = '';
  //     $nbfcnm = mysqli_real_escape_string($con, $_POST['nbfcnm']);
  //   }
    
  //   $laccn = mysqli_real_escape_string($con, $_POST['laccn']);
  //   $sancdt = date("Y-m-d", strtotime($_POST['sancdt']));
  //   $sancamt = mysqli_real_escape_string($con, $_POST['sancamt']);
  //   $amtrcv = mysqli_real_escape_string($con, $_POST['amtrcv']);
  //   $prfee = mysqli_real_escape_string($con, $_POST['prfee']);
  //   $incamt = mysqli_real_escape_string($con, $_POST['incamt']);
  //   $retamt = mysqli_real_escape_string($con, $_POST['retamt']);
  //   $intrate = mysqli_real_escape_string($con, $_POST['intrate']);
  //   $tenure = mysqli_real_escape_string($con, $_POST['tenure']);
  //   $emistdt = date("Y-m-d", strtotime($_POST['emistdt']));
  //   $emidt = date("Y-m-d", strtotime($_POST['emidt']));
  //   $emiamt = mysqli_real_escape_string($con, $_POST['emiamt']);
  //   $eminum = mysqli_real_escape_string($con, $_POST['eminum']);
  //   $intpaidt = mysqli_real_escape_string($con, $_POST['intpaidt']);
  //   $emipaymode = mysqli_real_escape_string($con, $_POST['emipaymode']);
  //   $paybank = mysqli_real_escape_string($con, $_POST['paybank']);
  //   $empid = $_SESSION['ERP_SESS_ID'];

  //   $created_on = date('Y-m-d H:i:s');

    
  //   $insquery = "INSERT INTO `fin_loan` (`orgname`, `loanfrom`, `bnkname`, `nbfcnm`, `laccn`, `sancdt`, `sancamt`, `amtrcv`, `prfee`, `incamt`, `retamt`, `intrate`, `tenure`, `emistdt`, `emidt`, `emiamt`, `eminum`, `intpaidt`, `emipaymode`, `paybank`, `created_by`, `created_on`, `updated_by`, `updated_on`, `status`) VALUES ('$orgname', '$loanfrom', '$bnkname', '$nbfcnm', '$laccn', '$sancdt', '$sancamt', '$amtrcv', '$prfee', '$incamt', '$retamt', '$intrate', '$tenure', '$emistdt', '$emidt', '$emiamt', '$eminum', '$intpaidt', '$emipaymode', '$paybank', '$empid','$created_on', '0', '$created_on', '1')";

  //   $sql = mysqli_query($con, $insquery);

  //   if ($sql) {
  //     $msg = "<p style='color:#1578a5;'><strong>Loan Details Added Successfully</strong></p>";
  //   }

  //   else {
  //     $msg = "<p style='color:#1578a5;'><strong>Unable To Add Loan Details</strong></p>";
  //   }
  // }
?>

<?php 
  // if(isset($_POST['upusrsbmt'])) // Update query
  // {
  //   $id = $_GET['id'];
  //   $orgname = mysqli_real_escape_string($con, $_POST['orgname']);
  //   $loanfrom = mysqli_real_escape_string($con, $_POST['loanfrom']);

  //   if ($loanfrom == "Bank") {
  //     $bnkname = mysqli_real_escape_string($con, $_POST['bnkname']);
  //     $nbfcnm = '';
  //   } else {
  //     $bnkname = '';
  //     $nbfcnm = mysqli_real_escape_string($con, $_POST['nbfcnm']);
  //   }

  //   $laccn = mysqli_real_escape_string($con, $_POST['laccn']);
  //   $sancdt = date("Y-m-d", strtotime($_POST['sancdt']));
  //   $sancamt = mysqli_real_escape_string($con, $_POST['sancamt']);
  //   $amtrcv = mysqli_real_escape_string($con, $_POST['amtrcv']);
  //   $prfee = mysqli_real_escape_string($con, $_POST['prfee']);
  //   $incamt = mysqli_real_escape_string($con, $_POST['incamt']);
  //   $retamt = mysqli_real_escape_string($con, $_POST['retamt']);
  //   $intrate = mysqli_real_escape_string($con, $_POST['intrate']);
  //   $tenure = mysqli_real_escape_string($con, $_POST['tenure']);
  //   $emistdt = date("Y-m-d", strtotime($_POST['emistdt']));
  //   $emidt = date("Y-m-d", strtotime($_POST['emidt']));
  //   $emiamt = mysqli_real_escape_string($con, $_POST['emiamt']);
  //   $eminum = mysqli_real_escape_string($con, $_POST['eminum']);
  //   $intpaidt = mysqli_real_escape_string($con, $_POST['intpaidt']);
  //   $emipaymode = mysqli_real_escape_string($con, $_POST['emipaymode']);
  //   $paybank = mysqli_real_escape_string($con, $_POST['paybank']);
  //   $empid = $_SESSION['ERP_SESS_ID'];

  //   $upd="UPDATE `fin_loan` SET `orgname`='$orgname', `loanfrom`='$loanfrom', `bnkname`='$bnkname', `nbfcnm`='$nbfcnm', `laccn`='$laccn', `sancdt`='$sancdt', `sancamt`='$sancamt', `amtrcv`='$amtrcv', `prfee`='$prfee', `incamt`='$incamt', `retamt`='$retamt', `intrate`='$intrate', `tenure`='$tenure', `emistdt`='$emistdt', `emidt`='$emidt', `emiamt`='$emiamt', `eminum`='$eminum', `intpaidt`='$intpaidt', `emipaymode`='$emipaymode', `paybank`='$paybank', `updated_by`='$empid' WHERE `id`='$id'";

  //   $updsql = mysqli_query($con, $upd);

  //   if($updsql) { 
  //     $msg="Loan Details Updated Successfully";
  //   }
  // }
?>

<?php
  // if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  // {
  //   $id = $_GET['id'];
  //   $fetch = mysqli_query($con,"SELECT * FROM `fin_loan` where `id`=".$id);
  //   $row = mysqli_fetch_object($fetch);
  // }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title>Vendor Voucher Entry : Suryam Group</title>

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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous">
    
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
  // $(document).ready(function(){
  	
  //   $("#usrsbmt").click(function(){
      
  //     var orgname = $("#orgname").val();
  //     var loanfrom = $("#loanfrom").val();
  //     var bnkname = $("#bnkname").val();
  //     var nbfcnm = $("#nbfcnm").val();
  //     var laccn = $("#laccn").val();
  //     var sancdt = $("#sancdt").val();
  //     var sancamt = $("#sancamt").val();
  //     var amtrcv = $("#amtrcv").val();
  //     var prfee = $("#prfee").val();
  //     var incamt = $("#incamt").val();
  //     var retamt = $("#retamt").val();
  //     var intrate = $("#intrate").val();
  //     var tenure = $("#tenure").val();
  //     var emistdt = $("#emistdt").val();
  //     var emidt = $("#emidt").val();
  //     var emiamt = $("#emiamt").val();
  //     var eminum = $("#eminum").val();
  //     var intpaidt = $("#intpaidt").val();
  //     var emipaymode = $("#emipaymode").val();
  //     var paybank = $("#paybank").val();

  //     // Checking for Blank Fields.
  //     var numbers = /^[0-9]+\.?[0-9]*$/;

  //     if( orgname ==''){
  //       $('#orgname').css("border","2px solid #ec1313");
  //       alert("Pick The Organisation name");
  //       $('#orgname').focus();
  //       return false;
  //     }

  //     else if( loanfrom ==''){
  //       $('#orgname').css("border","2px solid #D3D3D3");

  //       $('#loanfrom').css("border","2px solid #ec1313");
  //       alert("Select Loan Taken From");
  //       $('#loanfrom').focus();
  //       return false;
  //     }

  //     else if( loanfrom == 'Bank' && bnkname == ''){
  //       $('#orgname, #loanfrom').css("border","1px solid #D3D3D3");

  //       $('#bnkname').css("border","2px solid #ec1313");
  //       alert("Select Bank Name");
  //       $('#bnkname').focus();
  //       return false;
  //     }

  //     else if( loanfrom == 'NBFC/Others' && nbfcnm == ''){
  //       $('#orgname, #loanfrom').css("border","1px solid #D3D3D3");

  //       $('#nbfcnm').css("border","2px solid #ec1313");
  //       alert("Select NBFC/Other Name");
  //       $('#nbfcnm').focus();
  //       return false;
  //     }

  //     else if( laccn ==''){
  //       $('#orgname, #loanfrom, #bnkname, #nbfcnm').css("border","1px solid #D3D3D3");

  //       $('#laccn').css("border","2px solid #ec1313");
  //       alert("Provide Loan Account Number");
  //       $('#laccn').focus();
  //       return false;
  //     }

  //     else if( sancdt ==''){
  //       $('#orgname, #loanfrom, #bnkname, #nbfcnm, #laccn').css("border","1px solid #D3D3D3");

  //       $('#sancdt').css("border","2px solid #ec1313");
  //       alert("Provide Loan Sanction Date");
  //       $('#sancdt').focus();
  //       return false;
  //     }

  //     else if( sancamt ==''){
  //       $('#orgname, #loanfrom, #bnkname, #nbfcnm, #laccn, #sancdt').css("border","1px solid #D3D3D3");

  //       $('#sancamt').css("border","2px solid #ec1313");
  //       alert("Provide Sanction Amount");
  //       $('#sancamt').focus();
  //       return false;
  //     }

  //     else if( !sancamt.match(numbers)){
  //       $('#sancamt').css("border","2px solid #ec1313");
  //       alert("Provide Sanction Amount In Numbers or Decimals");
  //       $('#sancamt').focus();
  //       return false;
  //     }

  //     else if( amtrcv ==''){
  //       $('#orgname, #loanfrom, #bnkname, #nbfcnm, #laccn, #sancdt, #sancamt').css("border","1px solid #D3D3D3");

  //       $('#amtrcv').css("border","2px solid #ec1313");
  //       alert("Provide How Much Amount Has Been Received");
  //       $('#amtrcv').focus();
  //       return false;
  //     }

  //     else if( !amtrcv.match(numbers)){
  //       $('#amtrcv').css("border","2px solid #ec1313");
  //       alert("Provide Amount Received In Numbers or Decimals");
  //       $('#amtrcv').focus();
  //       return false;
  //     }

  //     else if( prfee ==''){
  //       $('#orgname, #loanfrom, #bnkname, #nbfcnm, #laccn, #sancdt, #sancamt, #amtrcv').css("border","1px solid #D3D3D3");

  //       $('#prfee').css("border","2px solid #ec1313");
  //       alert("Provide The Processing Fee Amount");
  //       $('#prfee').focus();
  //       return false;
  //     }

  //     else if( !prfee.match(numbers)){
  //       $('#prfee').css("border","2px solid #ec1313");
  //       alert("Provide Processing Fee In Numbers or Decimals");
  //       $('#prfee').focus();
  //       return false;
  //     }

  //     else if( incamt ==''){
  //       $('#orgname, #loanfrom, #bnkname, #nbfcnm, #laccn, #sancdt, #sancamt, #amtrcv, #prfee').css("border","1px solid #D3D3D3");

  //       $('#incamt').css("border","2px solid #ec1313");
  //       alert("Provide Insurance Amount & Other DED");
  //       $('#incamt').focus();
  //       return false;
  //     }

  //     else if( !incamt.match(numbers)){
  //       $('#incamt').css("border","2px solid #ec1313");
  //       alert("Provide Insurance Amount & Other DED In Numbers or Decimals");
  //       $('#incamt').focus();
  //       return false;
  //     }

  //     else if( retamt ==''){
  //       $('#orgname, #loanfrom, #bnkname, #nbfcnm, #laccn, #sancdt, #sancamt, #amtrcv, #prfee, #incamt').css("border","1px solid #D3D3D3");

  //       $('#retamt').css("border","2px solid #ec1313");
  //       alert("Provide The Returnable Amount");
  //       $('#retamt').focus();
  //       return false;
  //     }

  //     else if( !retamt.match(numbers)){
  //       $('#retamt').css("border","2px solid #ec1313");
  //       alert("Provide Returnable Amount In Numbers or Decimals");
  //       $('#retamt').focus();
  //       return false;
  //     }

  //     else if( intrate ==''){
  //       $('#orgname, #loanfrom, #bnkname, #nbfcnm, #laccn, #sancdt, #sancamt, #amtrcv, #prfee, #incamt, #retamt').css("border","1px solid #D3D3D3");

  //       $('#intrate').css("border","2px solid #ec1313");
  //       alert("Provide What Is The Rate of Interest");
  //       $('#intrate').focus();
  //       return false;
  //     }

  //     else if( !intrate.match(numbers)){
  //       $('#intrate').css("border","2px solid #ec1313");
  //       alert("Provide The Rate of Interest In Numbers or Decimals");
  //       $('#intrate').focus();
  //       return false;
  //     }

  //     else if( tenure ==''){
  //       $('#orgname, #loanfrom, #bnkname, #nbfcnm, #laccn, #sancdt, #sancamt, #amtrcv, #prfee, #incamt, #retamt, #intrate').css("border","1px solid #D3D3D3");

  //       $('#tenure').css("border","2px solid #ec1313");
  //       alert("Provide The Tenure Period");
  //       $('#tenure').focus();
  //       return false;
  //     }

  //     else if( emistdt ==''){
  //       $('#orgname, #loanfrom, #bnkname, #nbfcnm, #laccn, #sancdt, #sancamt, #amtrcv, #prfee, #incamt, #retamt, #intrate, #tenure').css("border","1px solid #D3D3D3");

  //       $('#emistdt').css("border","2px solid #ec1313");
  //       alert("Provide The EMI Starting Date");
  //       $('#emistdt').focus();
  //       return false;
  //     }

  //     else if( emidt ==''){
  //       $('#orgname, #loanfrom, #bnkname, #nbfcnm, #laccn, #sancdt, #sancamt, #amtrcv, #prfee, #incamt, #retamt, #intrate, #tenure, #emistdt').css("border","1px solid #D3D3D3");

  //       $('#emidt').css("border","2px solid #ec1313");
  //       alert("Provide The EMI Date");
  //       $('#emidt').focus();
  //       return false;
  //     }

  //     else if( emiamt ==''){
  //       $('#orgname, #loanfrom, #bnkname, #nbfcnm, #laccn, #sancdt, #sancamt, #amtrcv, #prfee, #incamt, #retamt, #intrate, #tenure, #emistdt, #emidt').css("border","1px solid #D3D3D3");

  //       $('#emiamt').css("border","2px solid #ec1313");
  //       alert("Provide The EMI Amount");
  //       $('#emiamt').focus();
  //       return false;
  //     }

  //     else if( !emiamt.match(numbers)){
  //       $('#emiamt').css("border","2px solid #ec1313");
  //       alert("Provide EMI Amount In Numbers or Decimals");
  //       $('#emiamt').focus();
  //       return false;
  //     }

  //     else if( eminum ==''){
  //       $('#orgname, #loanfrom, #bnkname, #nbfcnm, #laccn, #sancdt, #sancamt, #amtrcv, #prfee, #incamt, #retamt, #intrate, #tenure, #emistdt, #emidt, #emiamt').css("border","1px solid #D3D3D3");

  //       $('#eminum').css("border","2px solid #ec1313");
  //       alert("Provide The Number of EMI");
  //       $('#eminum').focus();
  //       return false;
  //     }

  //     else if( intpaidt ==''){
  //       $('#orgname, #loanfrom, #bnkname, #nbfcnm, #laccn, #sancdt, #sancamt, #amtrcv, #prfee, #incamt, #retamt, #intrate, #tenure, #emistdt, #emidt, #emiamt, #eminum').css("border","1px solid #D3D3D3");

  //       $('#intpaidt').css("border","2px solid #ec1313");
  //       alert("Provide The Total Interest Paid");
  //       $('#intpaidt').focus();
  //       return false;
  //     }

  //     else if( !intpaidt.match(numbers)){
  //       $('#intpaidt').css("border","2px solid #ec1313");
  //       alert("Provide Total Interest Paid In Numbers or Decimals");
  //       $('#intpaidt').focus();
  //       return false;
  //     }

  //     else if( emipaymode ==''){
  //       $('#orgname, #loanfrom, #bnkname, #nbfcnm, #laccn, #sancdt, #sancamt, #amtrcv, #prfee, #incamt, #retamt, #intrate, #tenure, #emistdt, #emidt, #emiamt, #eminum, #intpaidt').css("border","1px solid #D3D3D3");

  //       $('#emipaymode').css("border","2px solid #ec1313");
  //       alert("Select The EMI Payment Mode");
  //       $('#emipaymode').focus();
  //       return false;
  //     }

  //     else if( paybank ==''){
  //       $('#orgname, #loanfrom, #bnkname, #nbfcnm, #laccn, #sancdt, #sancamt, #amtrcv, #prfee, #incamt, #retamt, #intrate, #tenure, #emistdt, #emidt, #emiamt, #eminum, #intpaidt, #emipaymode').css("border","1px solid #D3D3D3");

  //       $('#paybank').css("border","2px solid #ec1313");
  //       alert("Select The Bank From Which EMI Payment Mode");
  //       $('#paybank').focus();
  //       return false;
  //     }

  //     else {
  //       return true;
  //     }

  //   });
  // });
</script>

<script>
  $(function () {
    $('#datetimepicker1').datetimepicker({
      format:'DD-MM-YYYY',
    });
  });
</script>

<script type="text/javascript">
  $(document).ready(function () {
    $('#vndrnm').selectize({
      sortField: 'text'
    });
  });
</script>

<script>
  $(document).ready(function() {
    $("#org").change(function() { 
      $("#org_gst").val("");
      var org_id = $(this).val();
      
      if(org_id != "") {
        $.ajax({
          url:"billstate.php",
          data:{org:org_id},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#bill_state").html(resp);
          }
        });
      } 
      else {
        $("#bill_state").html("<option value=''>No Bill State Found</option>");
      }
    });
  });
</script>

<script>
  $(document).ready(function() {
    $("#bill_state").change(function() { 
      var state_id = $(this).val();
      
      if(state_id != "") {
        $.ajax({
          url:"billstate_gst.php",
          data:{billstate:state_id},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#org_gst").val(resp);
          }
        });
      } 
      else {
        $("#org_gst").val("");
      }
    });
  });
</script>

<!-- Get Project Name As Per Vendor Selection -->
<script>
  $(document).ready(function() {
    $("#vendnm").change(function() { 
      var vndrid = $(this).val();
      
      if(vndrid != "") {
        $.ajax({
          url:"get_prjnm.php",
          data:{vndr:vndrid},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#pr_id").html(resp);
          }
        });
      } 
      else {
        $("#pr_id").html("<option value=''>Pick A Valid Vendor</option>");
      }
    });
  });
</script>
<!-- End of Get Project Name As Per Vendor Selection -->

<!-- Get JO As Per Vendor Selection -->
<script type="text/javascript">
  $(document).ready(function(){
    $("#prjnm").change(function(){
      var vndr = $("#vendornm").val();
      var prjid = $("#prjnm").val();
      if (prjid != "") {
        $.ajax({
          url:"get_jo_dtls.php",
          data:{vendornm:vndr,prjnm:prjid},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#jobodrnum").html(resp);
          }
        });
      }
      else {
        $("#jobodrnum").html("<option value=''>Pick A Valid Project</option>");
      }
    });
  });
</script>
<!-- End of Get JO As Per Vendor Selection -->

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
            <h4 class="page-header"><strong><?php if(isset($_GET['id'])) { echo "Update Vendor Voucher :"; } else { echo "Vendor Voucher Entry" ;} ?></strong></h4>
          </div>
          <!-- /.col-lg-12 -->
	      </div>
			  <!-- /.row -->
        <div class="row">
          <!-- Body Starts Here -->
          <span style="float:right;">
  					<a href="mngloan.php"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button></a>
  				</span>
        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
            <!-- START OF ORGANISATION DETAILS -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #5cb85c;">Organisation Details:</b></h5></legend>
              <div class="col-lg-12">
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="org">Organisation Name</label>
                    <select class="form-control" name="org" id="org">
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
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="bill_state">Billing State</label>
                    <select class="form-control" name="bill_state" id="bill_state">
                      <option value="">--- Select State ---</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="org_gst">Organisation GST</label>
                    <input type="text" class="form-control" name="org_gst" id="org_gst" placeholder="GSTIN" readonly>
                  </div>
                </div>
              </div>
            </fieldset>
            <!-- END OF ORGANISATION DETAILS -->

            <!-- START OF VENDOR & INVOICE DETAILS -->
    				<fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #5cb85c;">Vendor Invoice Details:</b></h5></legend>
    				  <div class="col-lg-12">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="enteredby">Entered BY</label>
                    <input type="text" class="form-control" name="enteredby" id="enteredby" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" readonly>
                  </div>
                </div>
                <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
    				      <div class="form-group">
                    <label for="invtp">Invoice Type</label>
                    <select name="invtp" id="invtp" class="form-control">
									  	<option value="Vendor">Vendor</option>
							   		</select>
                  </div>
    				    </div> -->
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="dtt">Date</label>
                    <div class='input-group date' id='datetimepicker1'>
                      <input type="text" name="dtt" id="dtt" class="form-control" placeholder="dd-mm-yyyy" autocomplete="off">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                  	<label for="vendnm">Vendor Name</label>
                    <select class="form-control" name="vendnm" id="vendnm">
                    	<option value="">--- Select Vendor Name ---</option>
                    <?php 
                    	$vndrqr = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `status`='1' ORDER BY `vendor_name` ASC");
                    	while ($fthvndr = mysqli_fetch_object($vndrqr)) { 
                    		echo "<option value='".$fthvndr->id."'>".$fthvndr->vendor_name."</option>";
                    	}
                    ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="pr_id">Project Name</label>
                    <select class="form-control" name="pr_id" id="pr_id">
                      <option value="">--- Select Project ---</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="jobodrnum">Job Order Number</label>
                    <select class="form-control" name="jobodrnum" id="jobodrnum">
                      <option value="">--- Select Job Order ---</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="invno">Invoice No.</label>
                    <input type="text" name="invno" id="invno" class="form-control" autocomplete="off" onblur="checkInv()" placeholder="Invoice No. .....">
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="attchfile">Upload Doc</label>
                    <input type="file" name="attchfile" id="attchfile" class="btn btn-danger">
                  </div>
                </div>
              </div>
    				</fieldset>
            <!-- END OF VENDOR & INVOICE DETAILS -->

            <div class="col-lg-12" style="margin-top: 50px;">
    				  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upusrsbmt"; } else { echo "usrsbmt" ;} ?>" id="usrsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
    				</div>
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
