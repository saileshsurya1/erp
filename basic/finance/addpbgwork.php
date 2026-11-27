<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['pbgsbmt'])) // Add query
  {   
    $orgname = mysqli_real_escape_string($con, $_POST['orgname']);
    $issuedto = mysqli_real_escape_string($con, $_POST['issuedto']);
    $state = mysqli_real_escape_string($con, $_POST['state']);
    $inshapeof = mysqli_real_escape_string($con, $_POST['inshapeof']);
    $bgamnt = mysqli_real_escape_string($con, $_POST['bgamnt']);
    $fdagnstbg = mysqli_real_escape_string($con, $_POST['fdagnstbg']);
    $returnamt = mysqli_real_escape_string($con, $_POST['returnamt']);
    $returndt = mysqli_real_escape_string($con, $_POST['returndt']);
    $purpose = mysqli_real_escape_string($con, $_POST['purpose']);
    $ddfdbgno = mysqli_real_escape_string($con, $_POST['ddfdbgno']);
    $fdnoagstbg = mysqli_real_escape_string($con, $_POST['fdnoagstbg']);
    $bnkname = mysqli_real_escape_string($con, $_POST['bnkname']);
    $preparedt = mysqli_real_escape_string($con, $_POST['preparedt']);
    $expiredt = mysqli_real_escape_string($con, $_POST['expiredt']);
    $canceldt = mysqli_real_escape_string($con, $_POST['canceldt']);
    $remarks = mysqli_real_escape_string($con, $_POST['remarks']);
    $empid = $_SESSION['ERP_SESS_ID'];

    $created_on = date('Y-m-d H:i:s');

    $insqry = mysqli_query($con, "INSERT INTO `fin_pbgwork` (`orgname`, `issuedto`, `state`, `inshapeof`, `bgamnt`, `fdagnstbg`, `returnamt`,`returndt`, `purpose`, `ddfdbgno`,`fdnoagstbg`, `bnkname`, `preparedt`, `expiredt`, `canceldt`, `remarks`, `created_by`, `created_on`,`status`) VALUES ('$orgname', '$issuedto', '$state', '$inshapeof', '$bgamnt', '$fdagnstbg', '$returnamt','$returndt', '$purpose', '$ddfdbgno','$fdnoagstbg', '$bnkname', '$preparedt', '$expiredt', '$canceldt', '$remarks', '$empid', '$created_on', '1')");

    if ($insqry) {
      $msg="PBG Work Contract Added Successfully";
    }
  }
?>

<?php 
  if(isset($_POST['uppbgsbmt'])) // Update query
  {
    $id = $_GET['id'];
    $orgname = mysqli_real_escape_string($con, $_POST['orgname']);
    $issuedto = mysqli_real_escape_string($con, $_POST['issuedto']);
    $state = mysqli_real_escape_string($con, $_POST['state']);
    $inshapeof = mysqli_real_escape_string($con, $_POST['inshapeof']);
    $bgamnt = mysqli_real_escape_string($con, $_POST['bgamnt']);
    $fdagnstbg = mysqli_real_escape_string($con, $_POST['fdagnstbg']);
    $returnamt = mysqli_real_escape_string($con, $_POST['returnamt']);
    $returndt = mysqli_real_escape_string($con, $_POST['returndt']);
    $purpose = mysqli_real_escape_string($con, $_POST['purpose']);
    $ddfdbgno = mysqli_real_escape_string($con, $_POST['ddfdbgno']);
    $fdnoagstbg = mysqli_real_escape_string($con, $_POST['fdnoagstbg']);
    $bnkname = mysqli_real_escape_string($con, $_POST['bnkname']);
    $preparedt = mysqli_real_escape_string($con, $_POST['preparedt']);
    $expiredt = mysqli_real_escape_string($con, $_POST['expiredt']);
    $canceldt = mysqli_real_escape_string($con, $_POST['canceldt']);
    $remarks = mysqli_real_escape_string($con, $_POST['remarks']);

    $up = mysqli_query($con, "UPDATE `fin_pbgwork` SET `orgname`='$orgname', `issuedto`='$issuedto', `state`='$state', `inshapeof`='$inshapeof', `bgamnt`='$bgamnt', `fdagnstbg`='$fdagnstbg', `returnamt`='$returnamt', `returndt`='$returndt', `purpose`='$purpose', `ddfdbgno`='$ddfdbgno' , `fdnoagstbg`='$fdnoagstbg', `bnkname`='$bnkname', `preparedt`='$preparedt', `expiredt`='$expiredt', `canceldt`='$canceldt', `remarks`='$remarks' WHERE `id`=".$id);

    if ($up) {
      $msg = "PBG Work Contract Updated Successfully.";
    }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_pbgwork` WHERE `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['id'])) { echo "Update PBG Work Contract"; } else { echo "Add PBG Work Contract" ;} ?> : Suryam Group</title>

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
	
  $("#pbgsbmt").click(function(){
    	
    var orgname = $("#orgname").val();
    var issuedto = $("#issuedto").val();
    var state = $("#state").val();
    var inshapeof = $("#inshapeof").val();
    var bgamnt = $("#bgamnt").val();
    var fdagnstbg = $("#fdagnstbg").val();
    // var returnamt = $("#returnamt").val();
    // var returndt = $("#returndt").val();
    var ddfdbgno = $("#ddfdbgno").val();
    var fdnoagstbg = $("#fdnoagstbg").val();
    var bnkname = $("#bnkname").val();
    var preparedt = $("#preparedt").val();
    var expiredt = $("#expiredt").val();
    // var canceldt = $("#canceldt").val();
    var remarks = $("#remarks").val();

    // Checking for Blank Fields.

    if( orgname ==''){
      $('#orgname').css("border","2px solid #ec1313");
      alert("Pick The Organisation name");
      $('#orgname').focus();
      return false;
    }

    else if(issuedto ==''){
      $('#orgname').css("border","1px solid #D3D3D3");

      $('#issuedto').css("border","2px solid #ec1313");
      alert("Mention The Amount Was Issued To Whom?");
      $('#issuedto').focus();
      return false;
    }

    else if (state == '') {
      $('#orgname, #issuedto').css("border","1px solid #D3D3D3");

      $('#state').css("border","2px solid #ec1313");
      alert("Mention The State Name");
      $('#state').focus();
      return false;
    }

    else if (inshapeof == '') {
      $('#orgname, #issuedto, #state').css("border","1px solid #D3D3D3");

      $('#inshapeof').css("border","2px solid #ec1313");
      alert("Select The Shape of Payment");
      $('#inshapeof').focus();
      return false;
    }

    else if (bgamnt == '') {
      $('#orgname, #issuedto, #state, #inshapeof').css("border","1px solid #D3D3D3");

      $('#bgamnt').css("border","2px solid #ec1313");
      alert("Provide The BG Amount");
      $('#bgamnt').focus();
      return false;
    }

    else if (fdagnstbg == '') {
      $('#orgname, #issuedto, #state, #inshapeof, #bgamnt').css("border","1px solid #D3D3D3");

      $('#fdagnstbg').css("border","2px solid #ec1313");
      alert("Provide The FD Amount Against BG");
      $('#fdagnstbg').focus();
      return false;
    }

    // else if (returnamt == '') {
    //   $('#orgname, #issuedto, #state, #inshapeof, #bgamnt, #fdagnstbg').css("border","1px solid #D3D3D3");

    //   $('#returnamt').css("border","2px solid #ec1313");
    //   alert("Provide The Returned Amount");
    //   $('#returnamt').focus();
    //   return false;
    // }

    // else if (returndt == '') {
    //   $('#orgname, #issuedto, #state, #inshapeof, #bgamnt, #fdagnstbg, #returnamt').css("border","1px solid #D3D3D3");

    //   $('#returndt').css("border","2px solid #ec1313");
    //   alert("Pick The Date The Amount Returned");
    //   $('#returndt').focus();
    //   return false;
    // }

    else if (ddfdbgno == '') {
      $('#orgname, #issuedto, #state, #inshapeof, #bgamnt, #fdagnstbg').css("border","1px solid #D3D3D3");

      $('#ddfdbgno').css("border","2px solid #ec1313");
      alert("Mention The DD/FD/BG Number");
      $('#ddfdbgno').focus();
      return false;
    }

    else if (fdnoagstbg == '') {
      $('#orgname, #issuedto, #state, #inshapeof, #bgamnt, #fdagnstbg, #ddfdbgno').css("border","1px solid #D3D3D3");

      $('#fdnoagstbg').css("border","2px solid #ec1313");
      alert("Mention The FD Number Against BG");
      $('#fdnoagstbg').focus();
      return false;
    }

    else if (bnkname == '') {
      $('#orgname, #issuedto, #state, #inshapeof, #bgamnt, #fdagnstbg, #ddfdbgno, #fdnoagstbg').css("border","1px solid #D3D3D3");

      $('#bnkname').css("border","2px solid #ec1313");
      alert("Select Bank");
      $('#bnkname').focus();
      return false;
    }

    else if (preparedt == '') {
      $('#orgname, #issuedto, #state, #inshapeof, #bgamnt, #fdagnstbg, #ddfdbgno, #fdnoagstbg, #bnkname').css("border","1px solid #D3D3D3");

      $('#preparedt').css("border","2px solid #ec1313");
      alert("Pick The Prepare Date");
      $('#preparedt').focus();
      return false;
    }

    else if (expiredt == '') {
      $('#orgname, #issuedto, #state, #inshapeof, #bgamnt, #fdagnstbg, #ddfdbgno, #fdnoagstbg, #bnkname, #preparedt').css("border","1px solid #D3D3D3");

      $('#expiredt').css("border","2px solid #ec1313");
      alert("Pick The Expire Date");
      $('#expiredt').focus();
      return false;
    }

    // else if (canceldt == '') {
    //   $('#orgname, #issuedto, #state, #inshapeof, #bgamnt, #fdagnstbg, #ddfdbgno, #fdnoagstbg, #bnkname, #preparedt, #expiredt').css("border","1px solid #D3D3D3");

    //   $('#canceldt').css("border","2px solid #ec1313");
    //   alert("Select The Cancelled Date");
    //   $('#canceldt').focus();
    //   return false;
    // }

    else if (remarks == '') {
      $('#orgname, #issuedto, #state, #inshapeof, #bgamnt, #fdagnstbg, #ddfdbgno, #fdnoagstbg, #bnkname, #preparedt, #expiredt').css("border","1px solid #D3D3D3");

      $('#remarks').css("border","2px solid #ec1313");
      alert("Provide The Remarks");
      $('#remarks').focus();
      return false;
    }

    else {
    	return true;
    }
  });
});

</script>

<script>
  $(document).ready(function() {
    $("#bnkname").change(function() { 
      var bnk_id = $(this).val();
      
      if(bnk_id != "") {
        $.ajax({
          url:"bnkifsc.php",
          data:{bnkname:bnk_id},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);

            var str = resp;
            var bankinfo = str.split("-");
           
            document.getElementById("ifsc").value = bankinfo[0];
            document.getElementById("location").value = bankinfo[1];
          }
        });
      } 

    });
  });
</script>

<script>
   $(function () {
    $('#datetimepicker1, #datetimepicker2, #datetimepicker3, #datetimepicker4').datetimepicker({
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
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['id'])) { echo "Update PBG Work Contract"; } else { echo "Add PBG Work Contract" ;} ?></h3>
            </div>
            <!-- /.col-lg-12 -->
          </div>
			   
          <!-- /.row -->
          <div class="row" style="margin: auto;">
          <!-- Body Starts Here -->
				  <span style="float:right;">
            <button onClick='javascript:location.href="mngpbgwork.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				  </span>
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
				  <form name="form" method="post" class="forms-sample">
				    <fieldset>
              <legend><h5><b style="color: #752c2c;">Details:</b></h5></legend>	 
			        <div class="row">
                <div class="col-lg-3 col-md-6">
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
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="issuedto">Issued To</label>
                    <input type="text" class="form-control" name="issuedto" id="issuedto" value="<?php if (isset($_GET['id'])) { echo $row->issuedto; } ?>" placeholder="Amount Issued To" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="state">State</label>
                    <select class="form-control" name="state" id="state">
                      <?php
                        if (isset($_GET['id'])) {
                          $stid = $row->state;
                          $stateqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
                          $ftst = mysqli_fetch_object($stateqr);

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
                    <!-- <input type="text" class="form-control" name="state" id="state" value="<?php // if (isset($_GET['id'])) { echo $row->state; } ?>" placeholder="Name of The State" autocomplete="off"> -->
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="inshapeof">In Shape Of</label>
                    <select class="form-control" name="inshapeof" id="inshapeof">
                      <?php
                        if (isset($_GET['id'])) {
                          echo "<option value='".$row->inshapeof."'>".$row->inshapeof."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <option value="BG">BG</option>
                      <option value="PBG">PBG</option>
                      <option value="SD">SD</option>
                      <option value="EMD">EMD</option>
                      <option value="DD">DD</option>
                      <option value="FD">FD</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="bgamnt">BG Amount</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="bgamnt" id="bgamnt" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->bgamnt; } ?>" placeholder="9999.99" autocomplete="off">
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="fdagnstbg">FD Amount Against BG</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="fdagnstbg" id="fdagnstbg" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->fdagnstbg; } ?>" placeholder="9999.99" autocomplete="off">
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="returnamt">Returned Amount</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" name="returnamt" id="returnamt" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->returnamt; } ?>" placeholder="9999.99" autocomplete="off">
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="returndt">Returned Credit Date</label>
                    <div class='input-group date' id='datetimepicker1'>
                      <input type="text" name="returndt" id="returndt" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['id'])) { echo $row->returndt; } ?>" autocomplete="off">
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
                    <label for="purpose">Purpose</label>
                    <input type="text" name="purpose" id="purpose" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->purpose; } ?>" placeholder="Mention The Purpose" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="ddfdbgno">DD/FD/BG No</label>
                    <input type="text" name="ddfdbgno" id="ddfdbgno" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->ddfdbgno; } ?>" placeholder="Mention The DD/FD/BG No" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="fdnoagstbg">FD No Against BG</label>
                    <input type="text" name="fdnoagstbg" id="fdnoagstbg" class="form-control" value="<?php if (isset($_GET['id'])) { echo $row->fdnoagstbg; } ?>" placeholder="Mention The FD No Against BG" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="bnkname">Bank & Branch Name</label>
                    <select class="form-control" name="bnkname" id="bnkname">
                      <?php
                        if(isset($_GET['id'])) { // Only for Update Purpose

                          $bnkqry=mysqli_query($con, "SELECT x.*,y.bnkname as bank,z.lname FROM `fin_bank` x, `fin_pbgwork` y, `fin_location` z WHERE x.`id` =y.`bnkname` AND x.`location`=z.`id` AND x.`status`='1' AND y.`id`=".$_GET['id']);
                          $gtbnknm = mysqli_fetch_object($bnkqry);

                          echo '<option value="'. $gtbnknm->id . '">' . $gtbnknm->bnkname .' ('.$gtbnknm->branch.')</option>';
                        }
                      ?>
                      <option value="">-- Bank Name (Branch Name) --</option>
                      <?php
                        $bnkqry = "SELECT * FROM `fin_bank` WHERE `status`='1' ORDER BY `bnkname` ASC";
                        $fbqry = mysqli_query($con, $bnkqry);

                        while ($getbnk = mysqli_fetch_object($fbqry)) {
                          echo '<option value="'. $getbnk->id . '">' . $getbnk->bnkname .' ('.$getbnk->branch.')</option>';
                        }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="ifsc">IFSC Code</label>
                    <input type="text" class="form-control" name="ifsc" id="ifsc" placeholder="IFSC code of the branch" readonly value="<?php if(isset($_GET['id'])) { echo $gtbnknm->ifsc; } ?>">
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" class="form-control" name="location" id="location" placeholder="Location of the branch" readonly value="<?php if(isset($_GET['id'])) { echo $gtbnknm->lname; } ?>">
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="preparedt">Prepare Date</label>
                    <div class='input-group date' id='datetimepicker2'>
                      <input type="text" name="preparedt" id="preparedt" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['id'])) { echo $row->preparedt; } ?>" autocomplete="off">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="expiredt">Expire Date</label>
                    <div class='input-group date' id='datetimepicker3'>
                      <input type="text" name="expiredt" id="expiredt" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['id'])) { echo $row->expiredt; } ?>" autocomplete="off">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="canceldt">Cancelled Date</label>
                    <div class='input-group date' id='datetimepicker3'>
                      <input type="text" name="canceldt" id="canceldt" class="form-control" placeholder="yyyy-mm-dd" value="<?php if (isset($_GET['id'])) { echo $row->canceldt; } ?>" autocomplete="off">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="remarks">Remarks</label>
                    <textarea name="remarks" id="remarks" class="form-control" rows="2" placeholder="Mention Any Remarks" autocomplete="off" style="resize: none;"><?php if (isset($_GET['id'])) { echo $row->remarks; } ?></textarea>
                  </div>
                </div>
              </div>
              <div class="row">
      					<div class="col-lg-12">	
                  <div class="form-group">
      						  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "uppbgsbmt"; } else { echo "pbgsbmt" ;} ?>" id="pbgsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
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
