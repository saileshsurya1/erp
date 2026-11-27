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

    $docname = mysqli_real_escape_string($con, $_POST['docname']);
    $crntval = mysqli_real_escape_string($con, $_POST['crntval']);
    $expiredt = mysqli_real_escape_string($con, $_POST['expiredt']);
    $dprtmnt = mysqli_real_escape_string($con, $_POST['dprtmnt']);
    $place = mysqli_real_escape_string($con, $_POST['place']);
    $cncrnprsn = mysqli_real_escape_string($con, $_POST['cncrnprsn']);
    $fees =  mysqli_real_escape_string($con, $_POST['fees']);
    $upgrdsts =  mysqli_real_escape_string($con, $_POST['upgrdsts']);
    $remarks =  mysqli_real_escape_string($con, $_POST['remarks']);
    $trgtdt =  mysqli_real_escape_string($con, $_POST['trgtdt']);
    $actualdt =  mysqli_real_escape_string($con, $_POST['actualdt']);
    $hrdcpyho =  mysqli_real_escape_string($con, $_POST['hrdcpyho']);
    $hrdcpyhodt =  mysqli_real_escape_string($con, $_POST['hrdcpyhodt']);
    $created_on = date('Y-m-d H:i:s');


    // Main Table Insertion
    $insquery = "INSERT INTO `tend_docsupgrd` (`srch_id`, `techbid_id`, `unique_code`, `tndrnum`, `docname`, `crntval`, `expiredt`, `dprtmnt`, `place`, `cncrnprsn`, `fees`, `upgrdsts`, `remarks`, `trgtdt`, `actualdt`, `hrdcpyho`, `hrdcpyhodt`, `created_on`, `status`) VALUES ('$srch_id', '$techbid_id', '$unique_code', '$tndrnum', '$docname', '$crntval', '$expiredt', '$dprtmnt', '$place', '$cncrnprsn', '$fees', '$upgrdsts', '$remarks', '$trgtdt', '$actualdt', '$hrdcpyho', '$hrdcpyhodt', '$created_on', '1')";

    $sql = mysqli_query($con, $insquery);

    if ($sql) {

      // Material Status Append Insertion
        if (isset($_FILES['docsupld']['name'][0]) && $_FILES['docsupld']['name'][0]!= '') {
          $cnt = count($_FILES['docsupld']['name']);

          for($j = 0; $j < $cnt; $j++) {

            $flnm = pathinfo($_FILES['docsupld']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
            $extn = pathinfo($_FILES['docsupld']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
            $docs = $flnm.'-'.date("dmY").$j.'.'.$extn;
            $movefl = move_uploaded_file($_FILES["docsupld"]["tmp_name"][$j], 'uploads/docsupgrd/'.$docs);
            
            $insrtn = mysqli_query($con, "INSERT INTO `tend_docsupgrd_docs` (`unq_code`, `docsupld`, `status`) VALUES ('$unique_code', '$docs', '1')");
          }
        }  
      // End of Material Status Append Insertion

      $msg = "<p style='color:#1578a5;'><strong>Tender Document Upgradation data has been added successfully</strong></p>";
    }
      
    else {
      $msg = "<p style='color:#c40e0e;'><strong>Document Upgradation data can't be added or Similar data already exist</strong></p>";
    }
  }
?>

<?php

  if (isset($_POST['upusrsbmt'])) // Update Query
  {
    $id=$_GET['id'];

    $docname = mysqli_real_escape_string($con, $_POST['docname']);
    $crntval = mysqli_real_escape_string($con, $_POST['crntval']);
    $expiredt = mysqli_real_escape_string($con, $_POST['expiredt']);
    $dprtmnt = mysqli_real_escape_string($con, $_POST['dprtmnt']);
    $place = mysqli_real_escape_string($con, $_POST['place']);
    $cncrnprsn = mysqli_real_escape_string($con, $_POST['cncrnprsn']);
    $fees =  mysqli_real_escape_string($con, $_POST['fees']);
    $upgrdsts =  mysqli_real_escape_string($con, $_POST['upgrdsts']);
    $remarks =  mysqli_real_escape_string($con, $_POST['remarks']);
    $trgtdt =  mysqli_real_escape_string($con, $_POST['trgtdt']);
    $actualdt =  mysqli_real_escape_string($con, $_POST['actualdt']);
    $hrdcpyho =  mysqli_real_escape_string($con, $_POST['hrdcpyho']);
    $hrdcpyhodt =  mysqli_real_escape_string($con, $_POST['hrdcpyhodt']);


    $updqry = "UPDATE `tend_docsupgrd` SET `docname`='$docname',`crntval`='$crntval',`expiredt`='$expiredt',`dprtmnt`='$dprtmnt',`place`='$place',`cncrnprsn`='$cncrnprsn',`fees`='$fees',`upgrdsts`='$upgrdsts',`remarks`='$remarks',`trgtdt`='$trgtdt',`actualdt`='$actualdt',`hrdcpyho`='$hrdcpyho',`hrdcpyhodt`='$hrdcpyhodt' WHERE `id`=".$id;

    $updsql = mysqli_query($con, $updqry);

    if ($updsql) {

      // Update of Material Details Append

        // First Delete all the records from the database before any action
        $dltdocs = mysqli_query($con , "DELETE FROM `tend_docsupgrd_docs` WHERE `unq_code`='$_POST[unique_code]'"); 

        $uc = $_POST['unique_code'];

        // When Previous Inserted data fetched but No New Files added
        if(isset($_POST['docsupld'][0])!='' && empty($_FILES['docsupld']['name']))
        {

          $cnt_docs = count($_POST['docsupld']);
              
          for ($r=0; $r < $cnt_docs; $r++)
          { // start loop

            $docs = $_POST['docsupld'][$r];

            $docsins = mysqli_query($con, "INSERT INTO `tend_docsupgrd_docs` (`unq_code`, `docsupld`, `status`) VALUES ('$uc','$docs','1')");
          }
        }

        
        // When Previous Inserted data fetched and New Files also added
        else if(isset($_POST['docsupld'][0])!='' && $_FILES['docsupld']['name']== TRUE)
        {

          $cnt_docs = count($_POST['docsupld']);

          for ($r=0; $r < $cnt_docs; $r++)
          { // start loop

            $docs = $_POST['docsupld'][$r];

            $docsins = mysqli_query($con, "INSERT INTO `tend_docsupgrd_docs` (`unq_code`, `docsupld`, `status`) VALUES ('$uc','$docs','1')");
          }

          
          $doc_files = count($_FILES['docsupld']['name']);

          for ($r=0; $r < $doc_files; $r++)
          { // start loop

            $fname = pathinfo($_FILES['docsupld']['name'][$r], PATHINFO_FILENAME); // Returns Filename without extention
            $extn = pathinfo($_FILES['docsupld']['name'][$r], PATHINFO_EXTENSION); // Returns extention without Filename
            $docs = $fname.'-'.date("dmY").$r.'.'.$extn;
            $movecvl = move_uploaded_file($_FILES["docsupld"]["tmp_name"][$r], 'uploads/docsupgrd/'.$docs);

            $docsins = mysqli_query($con, "INSERT INTO `tend_docsupgrd_docs` (`unq_code`, `docsupld`, `status`) VALUES ('$uc','$docs','1')");
          }
        }

        // When fetched all Previous Inserted data deleted and only New Files added
        else {

          $doc_files = count($_FILES['docsupld']['name']);

          for ($r=0; $r < $doc_files; $r++)
          { // start loop

            $fname = pathinfo($_FILES['docsupld']['name'][$r], PATHINFO_FILENAME); // Returns Filename without extention
            $extn = pathinfo($_FILES['docsupld']['name'][$r], PATHINFO_EXTENSION); // Returns extention without Filename
            $docs = $fname.'-'.date("dmY").$r.'.'.$extn;
            $movecvl = move_uploaded_file($_FILES["docsupld"]["tmp_name"][$r], 'uploads/docsupgrd/'.$docs);
         
            $docsins = mysqli_query($con, "INSERT INTO `tend_docsupgrd_docs` (`unq_code`, `docsupld`, `status`) VALUES ('$uc','$docs','1')");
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
    $fetch = mysqli_query($con,"SELECT * FROM `tend_docsupgrd` WHERE `status`='1'  AND `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Document Upgradation : Suryam Group"; } else { echo "Add Document Upgradation : Suryam Group" ;} ?></title>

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
      var docname = $("#docname").val();
      var cncrnprsn = $("#cncrnprsn").val();
      var upgrdsts = $("#upgrdsts").val();

      // var numbers = /^[0-9]+\.?[0-9]*$/;

      if( tndrnum ==''){
        $('#tndrnum').css("border","2px solid #ec1313");
        alert("Select The Tender Number of Whom You Want To Provide The Document Upgradation Details");
        $('#tndrnum').focus();
        return false;
      }

      else if( docname =='') {
        $('#tndrname').css("border","1px solid #D3D3D3");

        $('#docname').css("border","2px solid #ec1313");
        alert("Mention The Documnent Name");
        $('#docname').focus();
        return false;
      }

      else if( cncrnprsn =='') {
        $('#tndrname, #docname').css("border","1px solid #D3D3D3");

        $('#cncrnprsn').css("border","2px solid #ec1313");
        alert("Pick The Name of Concerned Person");
        $('#cncrnprsn').focus();
        return false;
      }

      else if( upgrdsts =='') {
        $('#tndrname, #docname, #cncrnprsn').css("border","1px solid #D3D3D3");

        $('#upgrdsts').css("border","2px solid #ec1313");
        alert("Pick The Upgradation Status");
        $('#upgrdsts').focus();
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

<!-- Append of Upload Documents -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addDoc"); //Fields wrapper
    var add_button      = $("#AddD"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-10"><div class="form-group"><input type="file" name="docsupld[]" id="docsupld" class="form-control" autocomplete="off"></div> </div><button class="btn btn-danger" id="remove_doc" style="margin-left: 15px;">X</button></div>');
      }
    });

    $(wrapper).on("click","#remove_doc", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append').remove(); x--;
    });
  });
</script>
<!-- End of Append of Upload Documents -->


<!-- Script for DateTimepickers -->
<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2,#datetimepicker3,#datetimepicker4').datetimepicker({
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
                  <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['id'])) { echo "Update Document Upgradation Details"; } else { echo "Add Document Upgradation Details" ;} ?></h3>
                </div>
                <!-- /.col-lg-12 -->
				      </div>
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
		            <span style="float:right;">
                  <a href="mngdocsupgrd.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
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
                        $gettn = mysqli_query($con, "SELECT `tndrnum` FROM `tend_docsupgrd` WHERE `status`='1' AND `id`='$cstid'");
                        $fthtn = mysqli_fetch_object($gettn);
                        echo '<option value="'. $fthtn->tndrnum . '">' . $fthtn->tndrnum .'</option>';
                      }

                      else {
                    ?>
                    <option value=''>--- SELECT ---</option>
                    <?php
                        $tnqry = mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_approval` y WHERE x.`unique_code`=y.`unq_code` AND x.`tndrnum`=y.`tender_num` AND y.`aprvl_form`='Tech Bidding' AND y.`is_approved`='1' AND x.`status`='1'");

                        while ($fthtn = mysqli_fetch_object($tnqry)) {
                          $tnum = $fthtn->tender_num;
                          
                          $chktn = mysqli_query($con, "SELECT * FROM `tend_docsupgrd` WHERE `status`='1' AND `tndrnum`='$tnum'");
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
              <legend><h5><b style="color: #752c2c;">Document Upgradation Details:</b></h5></legend>
              <div class="col-lg-12">
                <div class="row">
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="docname">Name of The Document</label>
                      <input type="text" name="docname" id="docname" class="form-control" placeholder="Mention The Name of The Document" autocomplete="off" value="<?php if(isset($_GET['id'])) {echo $row->docname;} ?>">
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="crntval">Current Validation</label>
                      <input type="text" name="crntval" id="crntval" class="form-control" placeholder="Mention The Current Validation" autocomplete="off" value="<?php if(isset($_GET['id'])) {echo $row->crntval;} ?>">
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                        <label for="expiredt">Expiry Date</label>
                        <div class='input-group date' id='datetimepicker1'>
                          <input type="text" name="expiredt" id="expiredt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->expiredt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                          <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                          </span>
                        </div> 
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="dprtmnt">Department</label>
                      <input type="text" name="dprtmnt" id="dprtmnt" class="form-control" placeholder="Department Name" autocomplete="off" value="<?php if(isset($_GET['id'])) {echo $row->dprtmnt;} ?>">
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="place">Place</label>
                      <input type="text" name="place" id="place" class="form-control" placeholder="Name of The Place" autocomplete="off" value="<?php if(isset($_GET['id'])) {echo $row->place;} ?>">
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="cncrnprsn">Concerned Person</label>
                      <select class="form-control" name="cncrnprsn" id="cncrnprsn">
                        <?php
                          if(isset($_GET['id'])) {
                            $empcp = $row->cncrnprsn;
                            $gtcp = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$empcp'");
                            $cp = mysqli_fetch_object($gtcp);
                            echo "<option value='$row->cncrnprsn'>$cp->fullname</option>";
                          }
                        ?>
                        <option value="">---Select ---</option>
                        <?php
                          $empqry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                          while ($fthemp = mysqli_fetch_object($empqry)) {
                            echo "<option value='$fthemp->id'>$fthemp->fullname</option>";
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="fees">Fees/Payments</label>
                      <div class='input-group'>
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="fees" id="fees" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->fees;} ?>" autocomplete="off" placeholder="9999.99">
                      </div> 
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="upgrdsts">Status of Upgradation</label>
                      <select class="form-control" name="upgrdsts" id="upgrdsts">
                        <?php
                          if (isset($_GET['id'])) {
                            echo "<option value='".$row->upgrdsts."'>".$row->upgrdsts."</option>";
                            // echo '<option value="'.$row->upgrdsts.'">'.$row->upgrdsts.'</option>';
                          }
                        ?>
                        <option value="">--- Selelct ---</option>
                        <option value="Applied">Applied</option>
                        <option value="Not Applied">Not Applied</option>
                        <option value="In Process">In Process</option>
                        <option value="Received">Received</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-6 col-md-12">
                    <div class="form-group">
                      <label for="remarks">Remarks</label>
                      <textarea class="form-control" name="remarks" id="remarks" rows="2" autocomplete="off" placeholder="Briefly Mention Your Remarks" style="resize: none;"><?php if(isset($_GET['id'])) { echo $row->remarks; } ?></textarea>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                        <label for="trgtdt">Target Date</label>
                        <div class='input-group date' id='datetimepicker2'>
                          <input type="text" name="trgtdt" id="trgtdt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->trgtdt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                          <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                          </span>
                        </div> 
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                        <label for="actualdt">Actual Date</label>
                        <div class='input-group date' id='datetimepicker3'>
                          <input type="text" name="actualdt" id="actualdt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->actualdt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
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
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="hrdcpyhodt">Date of Hard Copy Hand Over</label>
                      <div class='input-group date' id='datetimepicker4'>
                        <input type="text" name="hrdcpyhodt" id="hrdcpyhodt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->hrdcpyhodt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-6 col-md-12">
                    <div class="row" style="border: 3px double #1f5d4b; border-radius: 10px;">
                      <div class="addDoc" style="margin-top: 10px; margin-bottom: 20px;">
                        <div class="col-lg-12">
                          <div class="col-lg-10 col-md-8">
                            <div class="form-group">
                              <label for="docsupld">Upload Documents</label>
                            <?php if(!isset($_GET['id'])) { ?>
                              <input type="file" name="docsupld[]" id="docsupld" class="form-control" autocomplete="off">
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
                          if (isset($_GET['id'])) {
                            $docqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_docsupgrd` x, `tend_docsupgrd_docs` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                          
                            $count_doc = mysqli_num_rows($docqry);
                          
                            if($count_doc > 0) {
                              $x = 1;
                              while($gtdoc = mysqli_fetch_object($docqry)) {
                        ?>
                      <div id="append" class="col-lg-12">
                        <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                        <div class="col-lg-10 ">
                          <div class="form-group">
                            <input type="text" class="form-control" name="docsupld[]" id="docsupld" value="<?php echo $gtdoc->docsupld; ?>" readonly>
                          </div>
                        </div>
                        <button class="btn btn-danger" id="remove_doc" style="margin-left: 15px;"><strong>X</strong></button>
                      </div>
                      <!-- // -->
                      <?php $x++; } } } ?>
                      </div>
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
