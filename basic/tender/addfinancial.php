<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  $history="-1"; // Variable set for History back to just 1 recent page.

  if(isset($_POST['usrsbmt'])) // Add query
  {
    $tndrnum =  mysqli_real_escape_string($con, $_POST['tndrnum']);

    $getids = mysqli_query($con, "SELECT * FROM `tend_techbid` WHERE `tndrnum`='$tndrnum'");
    $fthids = mysqli_fetch_object($getids);

    $srch_id = $fthids->srch_id;
    $techbid_id = $fthids->id;
    $unique_code = $fthids->unique_code;

    $rspnsprsn = mysqli_real_escape_string($con, $_POST['rspnsprsn']);
    $startdt = mysqli_real_escape_string($con, $_POST['startdt']);
    $bgtext = mysqli_real_escape_string($con, $_POST['bgtext']);
    $emdnum = mysqli_real_escape_string($con, $_POST['emdnum']);
    $bankemd = mysqli_real_escape_string($con, $_POST['bankemd']);
    $issuedt = mysqli_real_escape_string($con, $_POST['issuedt']);
    $emdvaldt =  mysqli_real_escape_string($con, $_POST['emdvaldt']);
    $favourof =  mysqli_real_escape_string($con, $_POST['favourof']);
    $emdamt =  mysqli_real_escape_string($con, $_POST['emdamt']);
    $emdstatus =  mysqli_real_escape_string($con, $_POST['emdstatus']);
    $doccoststs =  mysqli_real_escape_string($con, $_POST['doccoststs']);
    $procfeests =  mysqli_real_escape_string($con, $_POST['procfeests']);
    $emdshape =  mysqli_real_escape_string($con, $_POST['emdshape']);
    $webregfee =  mysqli_real_escape_string($con, $_POST['webregfee']);
    $allotdt =  mysqli_real_escape_string($con, $_POST['allotdt']);
    $targetdt =  mysqli_real_escape_string($con, $_POST['targetdt']);
    $completiondt =  mysqli_real_escape_string($con, $_POST['completiondt']);
    $hrdcpyho =  mysqli_real_escape_string($con, $_POST['hrdcpyho']);
    $hrdcpyhodt =  mysqli_real_escape_string($con, $_POST['hrdcpyhodt']);
    $created_on = date('Y-m-d H:i:s');


    // Main Table Insertion
    $insquery = "INSERT INTO `tend_financial` (`srch_id`, `techbid_id`, `unique_code`, `tndrnum`, `rspnsprsn`, `startdt`, `bgtext`, `emdnum`, `bankemd`, `issuedt`, `emdvaldt`, `favourof`, `emdamt`, `emdstatus`, `doccoststs`, `procfeests`, `emdshape`, `webregfee`, `allotdt`, `targetdt`, `completiondt`, `hrdcpyho`, `hrdcpyhodt`, `created_on`, `status`) VALUES ('$srch_id', '$techbid_id', '$unique_code', '$tndrnum', '$rspnsprsn', '$startdt', '$bgtext', '$emdnum', '$bankemd', '$issuedt', '$emdvaldt', '$favourof', '$emdamt', '$emdstatus', '$doccoststs', '$procfeests', '$emdshape', '$webregfee', '$allotdt', '$targetdt', '$completiondt', '$hrdcpyho', '$hrdcpyhodt', '$created_on', '1')";

    $sql = mysqli_query($con, $insquery);

    if ($sql) {

      // Material Status Append Insertion
        if (isset($_POST['miscexpns'][0]) && $_POST['miscexpns'][0]!= '') {
          $cnt = count($_POST['miscexpns']);

          for($j = 0; $j < $cnt; $j++) {
            $miscexpns = mysqli_real_escape_string($con, $_POST['miscexpns'][$j]);
            
            $insrtn = mysqli_query($con,"INSERT INTO `tend_financial_expenses` (`unq_code`, `miscexpns`, `status`) VALUES ('$unique_code', '$miscexpns', '1')");
           
          }
        }  
      // End of Material Status Append Insertion

      $msg = "<p style='color:#1578a5;'><strong>Tender Financial data has been added successfully</strong></p>";
    }
      
    else {
      $msg = "<p style='color:#c40e0e;'><strong>Financial data can't be added or Similar data already exist</strong></p>";
    }
  }
?>

<?php

  if (isset($_POST['upusrsbmt'])) // Update Query
  {
    $id=$_GET['id'];
    $rspnsprsn = mysqli_real_escape_string($con, $_POST['rspnsprsn']);
    $startdt = mysqli_real_escape_string($con, $_POST['startdt']);
    $bgtext = mysqli_real_escape_string($con, $_POST['bgtext']);
    $emdnum = mysqli_real_escape_string($con, $_POST['emdnum']);
    $bankemd = mysqli_real_escape_string($con, $_POST['bankemd']);
    $issuedt = mysqli_real_escape_string($con, $_POST['issuedt']);
    $emdvaldt =  mysqli_real_escape_string($con, $_POST['emdvaldt']);
    $favourof =  mysqli_real_escape_string($con, $_POST['favourof']);
    $emdamt =  mysqli_real_escape_string($con, $_POST['emdamt']);
    $emdstatus =  mysqli_real_escape_string($con, $_POST['emdstatus']);
    $doccoststs =  mysqli_real_escape_string($con, $_POST['doccoststs']);
    $procfeests =  mysqli_real_escape_string($con, $_POST['procfeests']);
    $emdshape =  mysqli_real_escape_string($con, $_POST['emdshape']);
    $webregfee =  mysqli_real_escape_string($con, $_POST['webregfee']);
    $allotdt =  mysqli_real_escape_string($con, $_POST['allotdt']);
    $targetdt =  mysqli_real_escape_string($con, $_POST['targetdt']);
    $completiondt =  mysqli_real_escape_string($con, $_POST['completiondt']);
    $hrdcpyho =  mysqli_real_escape_string($con, $_POST['hrdcpyho']);
    $hrdcpyhodt =  mysqli_real_escape_string($con, $_POST['hrdcpyhodt']);


    $updqry = "UPDATE `tend_financial` SET `rspnsprsn`='$rspnsprsn',`startdt`='$startdt',`bgtext`='$bgtext',`emdnum`='$emdnum',`bankemd`='$bankemd',`issuedt`='$issuedt',`emdvaldt`='$emdvaldt',`favourof`='$favourof',`emdamt`='$emdamt',`emdstatus`='$emdstatus',`doccoststs`='$doccoststs',`procfeests`='$procfeests',`emdshape`='$emdshape',`webregfee`='$webregfee',`allotdt`='$allotdt',`targetdt`='$targetdt',`completiondt`='$completiondt',`hrdcpyho`='$hrdcpyho',`hrdcpyhodt`='$hrdcpyhodt' WHERE `id`=".$id;

    $updsql = mysqli_query($con, $updqry);

    if ($updsql) {

      // Update of Material Details Append
        $delmdtls = mysqli_query($con , "DELETE FROM `tend_financial_expenses` WHERE `unq_code`='$_POST[unique_code]'");

        if (isset($_POST['miscexpns'][0]) && $_POST['miscexpns'][0]!= '') {
          $ttlexpns = count($_POST['miscexpns']);

          for($i = 0; $i < $ttlexpns; $i++) {
            $uqcode = $_POST['unique_code'];
            $miscexpns = mysqli_real_escape_string($con, $_POST['miscexpns'][$i]);
            
            $insrt = mysqli_query($con,"INSERT INTO `tend_financial_expenses` (`unq_code`, `miscexpns`, `status`) VALUES ('$uqcode', '$miscexpns', '1')");
          }
        }
      // End of Update of Material Details Append
    
      $msg = "Costing details updated successfully";
    }
    else {
      $msg = "Problem occurs during updation of Costing details";
    }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id`
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `tend_financial` x, `mstr_emp` y WHERE x.`status`='1'  AND x.`id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['id'])) { echo "Update Financial : Suryam Group"; } else { echo "Add Financial : Suryam Group" ;} ?></title>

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
      $(document).ready(function() {
        $("#usrsbmt").click(function() {
          var tndrnum = $("#tndrnum").val();
          var rspnsprsn = $("#rspnsprsn").val();
          var startdt = $("#startdt").val();
          var emdstatus = $("#emdstatus").val();

          // var numbers = /^[0-9]+\.?[0-9]*$/;

          if( tndrnum ==''){
            $('#tndrnum').css("border","2px solid #ec1313");
            alert("Select The Tender Number of Whom You Want To Provide The Financial Details");
            $('#tndrnum').focus();
            return false;
          }

          else if( rspnsprsn =='') {
            $('#tndrname').css("border","1px solid #D3D3D3");

            $('#rspnsprsn').css("border","2px solid #ec1313");
            alert("Select The Responsible Person");
            $('#rspnsprsn').focus();
            return false;
          }

          else if( startdt =='') {
            $('#tndrname, #rspnsprsn').css("border","1px solid #D3D3D3");

            $('#startdt').css("border","2px solid #ec1313");
            alert("Pick The Start Date");
            $('#startdt').focus();
            return false;
          }

          else if( emdstatus =='') {
            $('#tndrname, #rspnsprsn, #startdt').css("border","1px solid #D3D3D3");

            $('#emdstatus').css("border","2px solid #ec1313");
            alert("Pick The Status of EMD");
            $('#emdstatus').focus();
            return false;
          }

          else {
            return true;
          }
        });
      });
    </script>
 
    <!-- Fetch of Tender Details -->
    <script>
      $(document).ready(function() {
        $("#tndrnum").change(function() { 
          var tdrnum = $(this).val();
          
          if(tdrnum != "") {
            $.ajax({
              url:"getdtls.php",
              data:{tndrnum:tdrnum},
              type:'POST',
              success:function(response) {
                var resp = $.trim(response);
                var str = resp;
                var tndrinfo = str.split("#");
                
                document.getElementById("tndrname").value = tndrinfo[0];
                document.getElementById("onsubdt").value = tndrinfo[1];
                document.getElementById("offsubdt").value = tndrinfo[2];
              }
            });
          }
        });
      });
    </script>
    <!-- End of Fetch of Department Details -->

    <!-- Append of Miscellaneous Expense (INR) -->
    <script type="text/javascript">
      $(document).ready(function() {
        var max_fields      = 10; //Maximum input boxes allowed
        var wrapper         = $(".addExpense"); //Fields wrapper
        var add_button      = $("#AddE"); //Add button ID
       
        var x = 1; //initlal text box count
        $(add_button).click(function(e){ //on add input button click
          e.preventDefault();
          if(x < max_fields){ //max input box allowed
            x++; //text box increment
        
            $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-10"><div class="form-group"><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" name="miscexpns[]" id="miscexpns" class="form-control" autocomplete="off" placeholder="9999.99"></div></div> </div><button class="btn btn-danger" id="remove_expns" style="margin-left: 15px;">X</button></div>');
          }
        });

        $(wrapper).on("click","#remove_expns", function(e){ //user click on remove text
          e.preventDefault(); 
          $(this).parent('#append').remove(); x--;
        });
      });
    </script>
    <!-- End of Append of Miscellaneous Expense (INR) -->


    <!-- Script for DateTimepickers -->
    <script>
       $(function () {
        $('#datetimepicker1,#datetimepicker2,#datetimepicker3,#datetimepicker4,#datetimepicker5,#datetimepicker6,#datetimepicker7').datetimepicker({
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
            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['id'])) { echo "Update Financial Details"; } else { echo "Add Financial Details" ;} ?></h3>
          </div>
          <!-- /.col-lg-12 -->
	      </div>
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
          <span style="float:right;">
            <a href="mngfinancial.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
  				</span>
          <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
            <div class="row">
              <div class="col-lg-6 col-lg-offset-3">
                <div class="form-group">
                  <label for="tndrnum">Select Tender Number</label>
                  <select class="form-control" name="tndrnum" id="tndrnum">
                    <?php
                      if (isset($_GET['id'])) {
                        $cstid = $_GET['id'];
                        $gettn = mysqli_query($con, "SELECT `tndrnum` FROM `tend_financial` WHERE `status`='1' AND `id`='$cstid'");
                        $fthtn = mysqli_fetch_object($gettn);
                        echo '<option value="'. $fthtn->tndrnum . '">' . $fthtn->tndrnum .'</option>';
                      }

                      else {
                    ?>
                    <option value=''>--- SELECT ---</option>
                    <?php
                        $tnqry = mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_approval` y WHERE x.`unique_code`=y.`unq_code` AND x.`tndrnum`=y.`tender_num` AND y.`aprvl_form`='Tech Bidding' AND y.`is_approved`='1' AND x.`status`='1'");

                        while ($fthtn = mysqli_fetch_object($tnqry)) {
                          $tnum = $fthtn->tndrnum;

                          $chktn = mysqli_query($con, "SELECT * FROM `tend_financial` WHERE `status`='1' AND `tndrnum`='$tnum'");
                          $cnttn = mysqli_num_rows($chktn);

                          if ($cnttn == 0) {
                            echo '<option value="'.$tnum.'">' .$tnum.'</option>';
                          }
                        }
                      }
                    ?>
                  </select>
                </div>
              </div>
            </div>
            <!-- START OF TENDER DETAILS -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Tender Details:</b></h5></legend>
              <?php
                if (isset($_GET['id'])) {
                  $tndrdtls = mysqli_query($con, "SELECT x.*,y.* FROM `tend_costing` x, `tend_searching` y WHERE x.`id`=".$_GET['id']." AND x.`tndrnum`=y.`tndrnum`");
                  $fthdtls = mysqli_fetch_object($tndrdtls);
                }  
              ?>
              <div class="col-lg-12">
                <div class="row">
                  <div class="col-lg-12 col-md-12">
                    <div class="form-group">
                      <label for="tndrname">Tender Name</label>
                      <textarea class="form-control" name="tndrname" id="tndrname" rows="3" placeholder="Name of The Tender" style="resize: none;" readonly><?php if (isset($_GET['id'])) {echo $fthdtls->tndrname;} ?></textarea>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-6 col-md-6">
                    <div class="form-group">
                      <label for="onsubdt">Submission Last Date (Online)</label>
                      <input type="text" name="onsubdt" id="onsubdt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $fthdtls->onsubdt;} ?>" placeholder="yyyy-mm-dd" readonly>
                    </div>
                  </div>
                  <div class="col-lg-6 col-md-6">
                    <div class="form-group">
                      <label for="offsubdt">Submission Last Date (Offline)</label>
                      <input type="text" name="offsubdt" id="offsubdt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $fthdtls->offsubdt;} ?>" placeholder="yyyy-mm-dd" readonly>
                    </div>
                  </div>
                </div>
              </div>
            </fieldset>
            <!-- END OF TENDER DETAILS -->

            <!-- START OF FINANCIAL DETAILS -->
    				<fieldset style="margin-left: 10px; margin-bottom: 20px;">
              <legend><h5><b style="color: #752c2c;">Financial Details:</b></h5></legend>
              <div class="col-lg-12">
                <div class="row">
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="rspnsprsn">Responsible Person</label>
                      <select class="form-control" name="rspnsprsn" id="rspnsprsn">
                        <?php
                          if(isset($_GET['id'])) {
                            $gtrp = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`=".$row->rspnsprsn);
                            $rp = mysqli_fetch_object($gtrp);
                            echo '<option value="'.$row->rspnsprsn.'">'.$rp->fullname.'</option>';
                          }

                        ?>
                        <option value="">---Select ---</option>
                        <?php
                          $empqry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1'");
                          while ($fthemp = mysqli_fetch_object($empqry)) {
                            echo "<option value='$fthemp->id'>$fthemp->fullname</option>";
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                        <label for="startdt">Start Date</label>
                        <div class='input-group date' id='datetimepicker1'>
                          <input type="text" name="startdt" id="startdt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->startdt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                          <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                          </span>
                        </div> 
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="bgtext">BG Text</label>
                      <select class="form-control" name="bgtext" id="bgtext">
                        <?php
                          if (isset($_GET['id'])) {
                            echo '<option value="'.$row->bgtext.'">'.$row->bgtext.'</option>';
                          }
                        ?>
                        <option value="">--- Selelct ---</option>
                        <option value="Uploaded">Uploaded</option>
                        <option value="Not Uploaded">Not Uploaded</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="emdnum">EMD Number</label>
                      <input type="text" name="emdnum" id="emdnum" class="form-control" placeholder="Mention The EMD Number" autocomplete="off" value="<?php if(isset($_GET['id'])) {echo $row->emdnum;} ?>">
                    </div>
                  </div>
                </div>

                <div class="row">  
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="bankemd">EMD Issued By Bank</label>
                      <input type="text" name="bankemd" id="bankemd" class="form-control" autocomplete="off" placeholder="EMD Number Issued By Bank" value="<?php if(isset($_GET['id'])) {echo $row->bankemd;} ?>">
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                        <label for="issuedt">Issued Date</label>
                        <div class='input-group date' id='datetimepicker2'>
                          <input type="text" name="issuedt" id="issuedt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->issuedt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                          <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                          </span>
                        </div> 
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                        <label for="emdvaldt">EMD Validity Date</label>
                        <div class='input-group date' id='datetimepicker3'>
                          <input type="text" name="emdvaldt" id="emdvaldt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->emdvaldt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                          <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                          </span>
                        </div> 
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="favourof">In Favour Of</label>
                      <input type="text" name="favourof" id="favourof" class="form-control" autocomplete="off" placeholder="In Favour of" value="<?php if(isset($_GET['id'])) {echo $row->favourof;} ?>">
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="emdamt">EMD Amount</label>
                      <div class='input-group'>
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="emdamt" id="emdamt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->emdamt;} ?>" autocomplete="off" placeholder="9999.99">
                      </div> 
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="emdstatus">Status of EMD</label>
                      <select class="form-control" name="emdstatus" id="emdstatus">
                        <?php
                          if (isset($_GET['id'])) {
                            echo '<option value="'.$row->emdstatus.'">'.$row->emdstatus.'</option>';
                          }
                        ?>
                        <option value="">--- Selelct ---</option>
                        <option value="Requested">Requested</option>
                        <option value="Received">Received</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="doccoststs">Status of Document Cost</label>
                      <select class="form-control" name="doccoststs" id="doccoststs">
                        <?php
                          if (isset($_GET['id'])) {
                            echo '<option value="'.$row->doccoststs.'">'.$row->doccoststs.'</option>';
                          }
                        ?>
                        <option value="">--- Selelct ---</option>
                        <option value="Requested">Requested</option>
                        <option value="Received">Received</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="procfeests">Status of Processing Fee</label>
                      <select class="form-control" name="procfeests" id="procfeests">
                        <?php
                          if (isset($_GET['id'])) {
                            echo '<option value="'.$row->procfeests.'">'.$row->procfeests.'</option>';
                          }
                        ?>
                        <option value="">--- Selelct ---</option>
                        <option value="Requested">Requested</option>
                        <option value="Received">Received</option>
                      </select>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-8">
                    <div class="col-lg-6 col-md-12">
                      <div class="form-group">
                        <label for="emdshape">Shape of EMD</label>
                        <select class="form-control" name="emdshape" id="emdshape">
                          <?php
                            if (isset($_GET['id'])) {
                              echo '<option value="'.$row->emdshape.'">'.$row->emdshape.'</option>';
                            }
                          ?>
                          <option value="">--- Selelct ---</option>
                          <option value="DD">DD</option>
                          <option value="BG">BG</option>
                          <option value="FD">FD</option>
                          <option value="NEFT">NEFT</option>
                          <option value="Cheque">Cheque</option>
                          <option value="Cash">Cash</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-12">
                      <div class="form-group">
                        <label for="webregfee">Website Registration Fee (INR)</label>
                        <div class='input-group'>
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="text" name="webregfee" id="webregfee" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->webregfee;} ?>" autocomplete="off" placeholder="9999.99">
                        </div> 
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-12">
                      <div class="form-group">
                        <label for="allotdt">Allotment Date</label>
                        <div class='input-group date' id='datetimepicker4'>
                          <input type="text" name="allotdt" id="allotdt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->allotdt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                          <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                          </span>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-12">
                      <div class="form-group">
                        <label for="targetdt">Target Date</label>
                        <div class='input-group date' id='datetimepicker5'>
                          <input type="text" name="targetdt" id="targetdt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->targetdt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                          <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                          </span>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-12">
                      <div class="form-group">
                        <label for="completiondt">Actual Date of Completion</label>
                        <div class='input-group date' id='datetimepicker6'>
                          <input type="text" name="completiondt" id="completiondt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->completiondt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                          <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                          </span>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-12">
                      <div class="form-group">
                        <label for="hrdcpyho">Hard Copy Hand Over To</label>
                        <select class="form-control" name="hrdcpyho" id="hrdcpyho">
                          <?php
                            if(isset($_GET['id'])) {
                              $gthop = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`=".$row->hrdcpyho);
                              $hop = mysqli_fetch_object($gthop);
                              echo '<option value="'.$row->hrdcpyho.'">'.$hop->fullname.'</option>';
                            }
                          ?>
                          <option value="">---Select ---</option>
                          <?php
                            $emps = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1'");
                            while ($empfth = mysqli_fetch_object($emps)) {
                              echo "<option value='$empfth->id'>$empfth->fullname</option>";
                            }
                          ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-12">
                      <div class="form-group">
                        <label for="hrdcpyhodt">Date of Hard Copy Hand Over</label>
                        <div class='input-group date' id='datetimepicker7'>
                          <input type="text" name="hrdcpyhodt" id="hrdcpyhodt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->hrdcpyhodt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                          <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                          </span>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-lg-4 col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px;">
                    <div class="addExpense" style="margin-top: 10px; margin-bottom: 20px;">
                      <div class="col-lg-12">
                        <div class="col-lg-10">
                          <div class="form-group">
                            <label for="miscexpns">Miscellaneous Expense (INR)</label>
                          <?php if(!isset($_GET['id'])) { ?>
                            <div class='input-group'>
                              <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                              <input type="text" name="miscexpns[]" id="miscexpns" class="form-control" autocomplete="off" placeholder="9999.99">
                            </div>
                          <?php } ?>
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label>Add</label>
                            <div id="AddE">
                              <button class="btn btn-primary" id="AddE"><strong>+</strong></button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Division for EDIT -->       
                      <?php 
                      if (isset($_GET['id'])) {
                        $expnsqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_financial` x, `tend_financial_expenses` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                        
                        $count_expns = mysqli_num_rows($expnsqry);
                        
                        if($count_expns > 0) {
                          $x = 1;
                          while($gtexpns = mysqli_fetch_object($expnsqry)) {
                      ?>
                    <div id="append" class="col-lg-12">
                      <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                      <div class="col-lg-10 ">
                        <div class="form-group">
                          <div class='input-group'>
                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            <input type="text" class="form-control" name="miscexpns[]" id="miscexpns" value="<?php echo $gtexpns->miscexpns; ?>">
                          </div>
                        </div>
                      </div>
                      <button class="btn btn-danger" id="remove_expns" style="margin-left: 15px;"><strong>X</strong></button>
                    </div>
                    <!-- // -->
                    <?php $x++; } } } ?>
                    </div>
                  </div>
                </div>
              </div>  
    				</fieldset>
            <!-- END OF FINANCIAL DETAILS -->

            <div class="col-lg-12">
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
