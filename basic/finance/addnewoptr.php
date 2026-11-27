<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../workflownotif.php'); ?>

<?php
error_reporting(0);
$sesuserid = $_SESSION['ERP_SESS_ID'];

if(isset($_POST['sbmtbtn']))
{
  $currdate = date('Ymd');

  # Basic Information
  $optrname = mysqli_real_escape_string($con, strtoupper($_POST['txtoptrname']));
  $fathername = mysqli_real_escape_string($con, strtoupper($_POST['txtfathername']));
  $optrdob = mysqli_real_escape_string($con, $_POST['txtdob']);
  $optrcontno = mysqli_real_escape_string($con, $_POST['txtcontno']);
  $optraddrs = mysqli_real_escape_string($con, ucwords($_POST['txtaddrs']));

  # Project Information
  //$projname = mysqli_real_escape_string($con, $_POST['selprojname']);

  $projname = mysqli_real_escape_string($con, $_POST['selprojname']);
  $project_name = mysqli_real_escape_string($con, $_POST['hidprjname']);

  $subprjname = mysqli_real_escape_string($con, $_POST['selsubprj']);
  $sub_prj_name = mysqli_real_escape_string($con, $_POST['hidsbprjname']);

  $state = mysqli_real_escape_string($con, $_POST['selstate']);
  $dist = mysqli_real_escape_string($con, $_POST['seldist']);
  $block = mysqli_real_escape_string($con, ucwords($_POST['selblock']));
  $gp = mysqli_real_escape_string($con, strtoupper($_POST['selgp']));
  $village = mysqli_real_escape_string($con, strtoupper($_POST['selvillage']));

  $habitatnameid = mysqli_real_escape_string($con, $_POST['selhabitat']);
  $arrHabitat = explode("#",$habitatnameid);
  $habitat = $arrHabitat[0];

  $unitid = mysqli_real_escape_string($con, $_POST['txtunit']);
  $unithandover = mysqli_real_escape_string($con, $_POST['txtunithandover']);
  $unitassgn = mysqli_real_escape_string($con, $_POST['txtunitassgn']);
  $fromdate = mysqli_real_escape_string($con, $_POST['txtfromdt']);
  $todate = mysqli_real_escape_string($con, $_POST['txttodt']);

  # Bank Information
  $paymode = mysqli_real_escape_string($con, $_POST['selpaymode']);
  $aadhar = mysqli_real_escape_string($con, $_POST['txtaadharno']);
  $aadharno = base64_encode($aadhar);

  $pannum = mysqli_real_escape_string($con, strtoupper($_POST['txtpanno']));
  $panno = base64_encode($pannum);

  $bankname = mysqli_real_escape_string($con, strtoupper($_POST['txtbankname']));
  $bankaccnum = mysqli_real_escape_string($con, $_POST['txtbankaccno']);
  $bankaccno = base64_encode($bankaccnum);

  $ifscno = mysqli_real_escape_string($con, strtoupper($_POST['txtifscno']));
  $benfname = mysqli_real_escape_string($con, ucwords($_POST['txtbenfname']));
  $relation = mysqli_real_escape_string($con, ucwords($_POST['txtrelation']));
  
  # Operator ID creation
  $result = mysqli_query($con, "SELECT * FROM prj_optr_master");
  $totRows = mysqli_num_rows($result);
  if($totRows==0){
    $totRows = 1;
  }else{
    $totRows = $totRows + 1;
  }
  $optrid = $currdate.$totRows;

  # Duplicate Record Checking
  $duplicatesql =  "SELECT * FROM `prj_optr_bankdetails` WHERE `aadharno`='$aadharno' AND `pan`='$panno'";
  $duplicatedata = mysqli_query($con, $duplicatesql);
  $numRows = mysqli_num_rows($duplicatedata);
  if($numRows >=1){
    $msg = "Operator already registered.";
  }
  else{
    $masterInsert = "INSERT INTO `prj_optr_master` (`operatorid`,`operatorname`,`operatorfathername`,`operatordob`,`operatorcontact`,`operatoraddrs`,`isreplaced`,`replacedbyid`,`status`,`approvalstatus`,`holdstatus`,`createdon`,`enteredby`)
    VALUES('$optrid','$optrname','$fathername','$optrdob','$optrcontno','$optraddrs','0','Null','1','0','0',NOW(),'$sesuserid')";
    $mstr_inserted = mysqli_query($con, $masterInsert);

    if($mstr_inserted){
      $last_id = mysqli_insert_id($con);
      
      # ----------------- File movemnt codes start ------------------------------
      $arrallfiles = $_FILES['txtagrmnt']['name'];
      $allfiles = implode(",", $arrallfiles);
      $total = count($_FILES['txtagrmnt']['name']);
      for($i=0 ; $i < $total ; $i++) {
        $file_name = $_FILES['txtagrmnt']['name'][$i];
        $file_ext = strtolower(end(explode('.',$_FILES['txtagrmnt']['name'][$i])));
        $file_tmp = $_FILES['txtagrmnt']['tmp_name'][$i];

        $extensions = array("jpeg","jpg","png","pdf");

        if(in_array($file_ext,$extensions)===false){
          echo "<script> alert('Extension not allowed, please choose a JPEG or PNG or PDF file') </script>";
          //echo "<script> window.location.href='addnewoptr.php' </script>";
        }
        else{
          move_uploaded_file($file_tmp,"images/operatorpayment/".$file_name);
        }
      }

      $arrallfiles1 = $_FILES['txtattachment']['name'];
      $allfiles1 = implode(",", $arrallfiles1);
      $total1 = count($_FILES['txtattachment']['name']);
      for($j=0; $j < $total1; $j++){
        $file_name1 = $_FILES['txtattachment']['name'][$j];
        $file_ext1 = strtolower(end(explode('.',$_FILES['txtattachment']['name'][$j])));
        $file_tmp1 = $_FILES['txtattachment']['tmp_name'][$j];

        $extensions = array("jpeg","jpg","png","pdf");

        if(in_array($file_ext1,$extensions)===false){
          echo "<script> alert('Extension not allowed, please choose a JPEG or PNG or PDF file') </script>";
          //echo "<script> window.location.href='addnewoptr.php' </script>";
        }
        else{
          move_uploaded_file($file_tmp1,"images/operatorpayment/".$file_name1);
        }
      }
      # ----------------- File movemnt codes end ------------------------------

      $prjdetailsInsert = "INSERT INTO `prj_optr_prjdetails` (`optrmstrid`,`optrid`,`prjid`,`subprjid`,`stateid`,`distid`,`blockid`,`gpid`,`villageid`,`habitatid`,`unitid`,`unithandover`,`unitassigned`,`agrmnt`,`fromdate`,`todate`)
      VALUES('$last_id','$optrid','$projname','$subprjname','$state','$dist','$block','$gp','$village','$habitat','$unitid','$unithandover','$unitassgn','$allfiles','$fromdate','$todate')";
      $proj_inserted = mysqli_query($con, $prjdetailsInsert);

      $prjbankInsert = "INSERT INTO `prj_optr_bankdetails` (`optrmstrid`,`optrid`,`paymentmode`,`aadharno`,`pan`,`bankname`,`bankaccntno`,`bankifsc`,`beneficiaryname`,`relationship`,`attachment`)
      VALUES('$last_id','$optrid','$paymode','$aadharno','$panno','$bankname','$bankaccno','$ifscno','$benfname','$relation','$allfiles1')";
      $bank_inserted = mysqli_query($con, $prjbankInsert);

      $sqlApproval = "INSERT INTO `prj_optr_approval_details`(`optrid`, `approvaldate`, `approvalstatus`, `holdstatus`, `approvedby`, `remarks`) VALUES ('$optrid', NOW(), '0', '0', '$sesuserid', 'Raised')";
      $insertApproval = mysqli_query($con, $sqlApproval);

      if($mstr_inserted && $proj_inserted && $bank_inserted && $insertApproval){
        $msg = "Data saved successfully";

        //=========Work Flow Notification implemented on 20-09-2022============
        $created_on = date('Y-m-d H:i:s');
        $rowid = base64_encode($last_id);
        $codedoptrid = base64_encode($optrid);
        $page_url = "finance/optrdetails.php?id=$rowid&opid=$codedoptrid";
        
        $type_name = "Operator Registration"; 
        //$msg = "New Operator with Reff No:".$optrid." and is pending for first approval";
        $msg = "New Operator:".$optrname.", for Project:".$project_name." and Sub-project:".$sub_prj_name.", is pending for first approval";
        $apprv_id = "89";
        
        saveNotice($con, $last_id, $type_name, $optrid, $page_url, '', $msg, $apprv_id, $sesuserid, $created_on);      
        //======================Work Flow Notification=============================
      }
      else{
        //$msg = "Error while saving data";
        $msg = "Data saved successfully";
      }
    }
  }
}

#Code to Replace the Operator
if(isset($_POST['replacebtn'])){
  $currdate = date('Ymd');

  $hidoptrid = mysqli_real_escape_string($con, $_POST['hidoptrid']); 

  # Basic Information
  $optrname = mysqli_real_escape_string($con, strtoupper($_POST['txtoptrname']));
  $fathername = mysqli_real_escape_string($con, strtoupper($_POST['txtfathername']));
  $optrdob = mysqli_real_escape_string($con, $_POST['txtdob']);
  $optrcontno = mysqli_real_escape_string($con, $_POST['txtcontno']);
  $optraddrs = mysqli_real_escape_string($con, ucwords($_POST['txtaddrs']));

  # Project Information
  //$projname = mysqli_real_escape_string($con, $_POST['selprojname']);
  $projname = mysqli_real_escape_string($con, $_POST['selprojname']);
  $project_name = mysqli_real_escape_string($con, $_POST['hidprjname']);

  $subprjname = mysqli_real_escape_string($con, $_POST['selsubprj']);
  $sub_prj_name = mysqli_real_escape_string($con, $_POST['hidsbprjname']);

  $state = mysqli_real_escape_string($con, $_POST['selstate']);
  $dist = mysqli_real_escape_string($con, $_POST['seldist']);
  $block = mysqli_real_escape_string($con, ucwords($_POST['selblock']));
  $gp = mysqli_real_escape_string($con, strtoupper($_POST['selgp']));
  $village = mysqli_real_escape_string($con, strtoupper($_POST['selvillage']));
  //$habitat = mysqli_real_escape_string($con, $_POST['selhabitat']);

  $habitatnameid = mysqli_real_escape_string($con, $_POST['selhabitat']);
  $arrHabitat = explode("#",$habitatnameid);
  $habitat = $arrHabitat[0];

  $unitid = mysqli_real_escape_string($con, $_POST['txtunit']);
  $unithandover = mysqli_real_escape_string($con, $_POST['txtunithandover']);
  $unitassgn = mysqli_real_escape_string($con, $_POST['txtunitassgn']);
  $fromdate = mysqli_real_escape_string($con, $_POST['txtfromdt']);
  $todate = mysqli_real_escape_string($con, $_POST['txttodt']);

  # Bank Information
  $paymode = mysqli_real_escape_string($con, $_POST['selpaymode']);
  $aadhar = mysqli_real_escape_string($con, $_POST['txtaadharno']);
  $aadharno = md5($aadhar);

  $pannum = mysqli_real_escape_string($con, strtoupper($_POST['txtpanno']));
  $panno = md5($pannum);

  $bankname = mysqli_real_escape_string($con, strtoupper($_POST['txtbankname']));
  $bankaccnum = mysqli_real_escape_string($con, $_POST['txtbankaccno']);
  $bankaccno = md5($bankaccnum);

  $ifscno = mysqli_real_escape_string($con, strtoupper($_POST['txtifscno']));
  $benfname = mysqli_real_escape_string($con, ucwords($_POST['txtbenfname']));
  $relation = mysqli_real_escape_string($con, ucwords($_POST['txtrelation']));
  
  # Operator ID creation
  $result = mysqli_query($con, "SELECT * FROM prj_optr_master");
  $totRows = mysqli_num_rows($result);
  if($totRows==0){
    $totRows = 1;
  }else{
    $totRows = $totRows + 1;
  }
  $optrid = $currdate.$totRows;

  # Duplicate Record Checking
  $duplicatesql =  "SELECT * FROM `prj_optr_bankdetails` WHERE `aadharno`='$aadharno' AND `pan`='$panno'";
  $duplicatedata = mysqli_query($con, $duplicatesql);
  $numRows = mysqli_num_rows($duplicatedata);
  if($numRows >=1){
    $msg = "Operator already registered.";
  }
  else{
    $masterInsert = "INSERT INTO `prj_optr_master` (`operatorid`,`operatorname`,`operatorfathername`,`operatordob`,`operatorcontact`,`operatoraddrs`,`isreplaced`,`replacedbyid`,`status`,`approvalstatus`,`createdon`,`enteredby`)
    VALUES('$optrid','$optrname','$fathername','$optrdob','$optrcontno','$optraddrs','1','$hidoptrid','1','0',NOW(),'$sesuserid')";
    $mstr_inserted = mysqli_query($con, $masterInsert);

    #Update Operator Status when replace
    $mstrtblupdt = "UPDATE `prj_optr_master` SET `status`='0',`modifiedon`=NOW() WHERE `operatorid`='$hidoptrid'";
    $mstr_updated = mysqli_query($con, $mstrtblupdt);

    if($mstr_inserted){
      $last_id = mysqli_insert_id($con);

      # ----------------- File movemnt codes start ------------------------------
      $arrallfiles = $_FILES['txtagrmnt']['name'];
      $allfiles = implode(",", $arrallfiles);
      $total = count($_FILES['txtagrmnt']['name']);
      for($i=0 ; $i < $total ; $i++) {
        $file_name = $_FILES['txtagrmnt']['name'][$i];
        $file_ext = strtolower(end(explode('.',$_FILES['txtagrmnt']['name'][$i])));
        $file_tmp = $_FILES['txtagrmnt']['tmp_name'][$i];

        $extensions = array("jpeg","jpg","png","pdf");

        if(in_array($file_ext,$extensions)===false){
          echo "<script> alert('Extension not allowed, please choose a JPEG or PNG or PDF file') </script>";
          //echo "<script> window.location.href='addnewoptr.php' </script>";
        }
        else{
          move_uploaded_file($file_tmp,"images/operatorpayment/".$file_name);
        }
      }

      $arrallfiles1 = $_FILES['txtattachment']['name'];
      $allfiles1 = implode(",", $arrallfiles1);
      $total1 = count($_FILES['txtattachment']['name']);
      for($j=0; $j < $total1; $j++){
        $file_name1 = $_FILES['txtattachment']['name'][$j];
        $file_ext1 = strtolower(end(explode('.',$_FILES['txtattachment']['name'][$j])));
        $file_tmp1 = $_FILES['txtattachment']['tmp_name'][$j];

        $extensions = array("jpeg","jpg","png","pdf");

        if(in_array($file_ext1,$extensions)===false){
          echo "<script> alert('Extension not allowed, please choose a JPEG or PNG or PDF file') </script>";
          //echo "<script> window.location.href='addnewoptr.php' </script>";
        }
        else{
          move_uploaded_file($file_tmp1,"images/operatorpayment/".$file_name1);
        }
      }
      # ----------------- File movemnt codes end ------------------------------

      $prjdetailsInsert = "INSERT INTO `prj_optr_prjdetails` (`optrmstrid`,`optrid`,`prjid`,`subprjid`,`stateid`,`distid`,`blockid`,`gpid`,`villageid`,`habitatid`,`unitid`,`unithandover`,`unitassigned`,`agrmnt`,`fromdate`,`todate`)
      VALUES('$last_id','$optrid','$projname','$subprjname','$state','$dist','$block','$gp','$village','$habitat','$unitid','$unithandover','$unitassgn','$allfiles','$fromdate','$todate')";
      $proj_inserted = mysqli_query($con, $prjdetailsInsert);

      $prjbankInsert = "INSERT INTO `prj_optr_bankdetails` (`optrmstrid`,`optrid`,`paymentmode`,`aadharno`,`pan`,`bankname`,`bankaccntno`,`bankifsc`,`beneficiaryname`,`relationship`,`attachment`)
      VALUES('$last_id','$optrid','$paymode','$aadharno','$panno','$bankname','$bankaccno','$ifscno','$benfname','$relation','$allfiles1')";
      $bank_inserted = mysqli_query($con, $prjbankInsert);

      if($mstr_inserted && $proj_inserted && $bank_inserted){
        $msg = "Operator details replaced successfully";

        //=========Work Flow Notification implemented on 20-09-2022============
        $created_on = date('Y-m-d H:i:s');
        $rowid = base64_encode($last_id);
        $codedoptrid = base64_encode($optrid);
        $page_url = "finance/optrdetails.php?id=$rowid&opid=$codedoptrid";
        
        $type_name = "Operator Registration"; 
        //$msg = "Operator is replaced with Reff No:".$optrid." and is pending for first approval";
        $msg = "Operator:".$optrname." and Project:".$project_name." and Sub-project:".$sub_prj_name." is replaced and pending for first approval";
        $apprv_id = "89";
        
        saveNotice($con, $last_id, $type_name, $optrid, $page_url, '', $msg, $apprv_id, $sesuserid, $created_on);      
        //======================Work Flow Notification=============================
      }
      else{
        $msg = "Error while replacing operator details";
      }
    }
  }
}

#Record Replacing Block
if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['opid']) && $_GET['opid']!="" && isset($_GET['key']) && $_GET['key']!="")
{
  $rowid = base64_decode($_GET['id']); 
  $optrid = base64_decode($_GET['opid']);
  $key = $_GET['key'];

  $fetchsql =  "SELECT * FROM `prj_optr_prjdetails` WHERE `optrmstrid`='$rowid' AND `optrid`='$optrid'";
  $arrdata = mysqli_query($con, $fetchsql);
  $num_rows = mysqli_num_rows($arrdata);
  if($num_rows==1){
    while($results = mysqli_fetch_object($arrdata)){
      
      $prjid = $results->prjid;
      $subprjid = $results->subprjid;

      $stateid = $results->stateid;
      $distid = $results->distid;

      $blockid = $results->blockid;
      $gpid = $results->gpid;

      $villageid = $results->villageid;
      $habitatid = $results->habitatid; 

      $totalunit = $results->unitid;
      $unithandover = $results->unithandover;
      $unitassigned = $results->unitassigned;
    }
  }
}?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>: : Suryam Group : :</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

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
    <script src="../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->

    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">

    <style type="text/css">
      .form-control {border-radius: 0px;}
      label{font-weight:100} 
      .bg-heading{
        background:#31708f; 
        color:#fff;
        padding:3px;
      }
    </style>

    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>

    <script>
      $(document).ready(function() {
        $('#heads').DataTable({
          pagingType: "full_numbers",
          // stateSave: true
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
          <div class="col-lg-12"><h4 class="page-header"> ADD OPERATOR </h4></div>
        </div>

        <div class="row">
          <div class="col-lg-12 text-right"><a href="optrlist.php" class="btn btn-xs btn-info"> << Back </a></div>
        </div>
        <div class="row">
          <div class="col-lg-12">
            <?php
            if(isset($msg)){
              echo "<div class='well well-sm text-center' id='msgalrt' style='color:#fff;background-color:#37d0c8;'><strong>$msg</strong></div>";
            }?>
          </div>
        </div>
         
        <form class="well well-sm" method="POST" enctype="multipart/form-data" id="frmOptr">

          <div class="row">
            <div class="col-lg-12">
              <h6 class="bg-heading">Basic Information</h6>
            </div>
          </div>

          <section style="border:1px solid #ddd; padding:5px">
            <div class="row">
              <div class="col-sm-2">
                <div class="form-group">
                  <label for="project">Operator Name</label>
                  <input type="text" class="form-control" placeholder="Operator Name" name="txtoptrname" id="txtoptrname" autocomplete="off" required />
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="subprj">Father's Name</label>
                  <input type="text" class="form-control" placeholder="Father's Name" name="txtfathername" id="txtfathername" autocomplete="off" required />
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="rate">Date of Birth</label>
                  <input type="date" class="form-control" name="txtdob" id="txtdob" autocomplete="off" required />
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="rate">Contact No</label>
                  <input type="text" class="form-control" placeholder="Contact No" name="txtcontno" id="txtcontno" maxlength="10" pattern="[1-9]{1}[0-9]{9}" autocomplete="off" required />
				          <span style="color:#888; font-size:10px">Hint:10 digit number</span>
                </div>
              </div>

              <div class="col-sm-4">
                <div class="form-group">
                  <label for="rate">Permanent Address</label>
                  <textarea class="form-control" name="txtaddrs" id="txtaddrs" autocomplete="off" required> </textarea>
                </div>
              </div>
            </div>
          </section>

          <div class="row">
            <div class="col-lg-12">
              <h6 class="bg-heading">Professional Information</h6>
            </div>
          </div>

          <section style="border:1px solid #ddd; padding:5px">
            <div class="row">
              <div class="col-sm-2">
                <div class="form-group">
                  <label for="project">Project Name</label>
                  <?php
                  if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['opid']) && $_GET['opid']!="" && isset($_GET['key']) && $_GET['key']!=""){
                    echo "<select class='form-control' name='selprojname' id='selprojname' readonly>";
                    $sql1 = "SELECT id, pname FROM `prj_project` WHERE id='$prjid' AND status='1'";
                    $result1 = mysqli_query($con, $sql1);
                    $numrows = mysqli_num_rows($result1);
                    if($numrows > 0){
                      while($projdata = mysqli_fetch_object($result1)){
                        echo "<option value='$projdata->id' selected> $projdata->pname </option>";
                      }
                    }
                    echo "</select>";
                  }
                  else{
                    echo "<select class='form-control' name='selprojname' id='selprojname' required onchange='getProjectName()'>";
                    $sql1 = "SELECT id, pname FROM `prj_project` WHERE status='1' ORDER BY pname";
                    $result1 = mysqli_query($con, $sql1);
                    $numrows = mysqli_num_rows($result1);
                    if($numrows > 0){
                      echo "<option value=''>--Select--</option>";
                      while($projdata = mysqli_fetch_object($result1)){
                        echo "<option value='$projdata->id'> $projdata->pname </option>";
                      }
                    }
                    echo "</select>";
                  }?>

                  <input type="hidden" name="hidprjname" id="hidprjname"  readonly />
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="subprj">Sub Project</label>
                  <?php
                  if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['opid']) && $_GET['opid']!="" && isset($_GET['key']) && $_GET['key']!=""){
                    echo "<select class='form-control' name='selsubprj' id='selsubprj' readonly>";
                    $sql2 = "SELECT id, spname FROM `prj_subproject` WHERE pid='$prjid' AND id='$subprjid' AND status='1'";
                    $result2 = mysqli_query($con, $sql2);
                    $numrows = mysqli_num_rows($result2);
                    if($numrows > 0){
                      while($subprojdata = mysqli_fetch_object($result2)){
                        echo "<option value='$subprojdata->id' selected> $subprojdata->spname </option>";
                      }
                    }else{
                      echo "<option value=''> Not Available </option>";
                    }
                    echo "</select>";
                  }else{
                    echo "<select class='form-control' name='selsubprj' id='selsubprj' required onchange='getSubProjectName()'>";
                    echo "<option value=''>--Select--</option></select>";
                  }?>

                  <input type="hidden" name="hidsbprjname" id="hidsbprjname"  readonly />
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="rate">State</label>
                  <?php
                  if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['opid']) && $_GET['opid']!="" && isset($_GET['key']) && $_GET['key']!=""){
                    echo "<select class='form-control' name='selstate' id='selstate' readonly>";
                    $sql3 = "SELECT id, sname FROM `prj_state` WHERE id='$stateid' AND status='1' ORDER BY sname";
                    $result3 = mysqli_query($con, $sql3);
                    $numrows = mysqli_num_rows($result3);
                    if($numrows > 0){
                      while($statedata = mysqli_fetch_object($result3)){
                        echo "<option value='$statedata->id' selected> $statedata->sname </option>";
                      }
                    }
                    echo "</select>";
                  }else{
                    echo "<select class='form-control' name='selstate' id='selstate' required>";
                    $sql3 = "SELECT id, sname FROM `prj_state` WHERE status='1' ORDER BY sname";
                    $result3 = mysqli_query($con, $sql3);
                    $numrows = mysqli_num_rows($result3);
                    if($numrows > 0){
                      echo "<option value=''>--Select--</option>";
                      while($statedata = mysqli_fetch_object($result3)){
                        echo "<option value='$statedata->id'> $statedata->sname </option>";
                      }
                    }
                    echo "</select>";
                  }?>
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="rate">District</label>
                  <?php
                  if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['opid']) && $_GET['opid']!="" && isset($_GET['key']) && $_GET['key']!=""){
                    echo "<select class='form-control' name='seldist' id='seldist' readonly>";
                    $sql4 = "SELECT id, distname FROM `prj_district` WHERE sid='$stateid' AND id='$distid' AND status='1'";
                    $result4 = mysqli_query($con, $sql4);
                    $numrows = mysqli_num_rows($result4);
                    if($numrows > 0){
                      while($distdata = mysqli_fetch_object($result4)){
                        echo "<option value='$distdata->id' selected> $distdata->distname </option>";
                      }
                    }else{
                      echo "<option value=''> Not Available </option>";
                    }
                    echo "</select>";
                  }else{
                    echo "<select class='form-control' name='seldist' id='seldist' required>";
                    echo "<option value=''>--Select--</option></select>";
                  }?>
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="rate">Block</label>
                  <?php
                  if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['opid']) && $_GET['opid']!="" && isset($_GET['key']) && $_GET['key']!=""){
                    echo "<select class='form-control' name='selblock' id='selblock' readonly>";
                    $sql5 = "SELECT id, blockname FROM `prj_block` WHERE sid='$stateid' AND did='$distid' AND id='$blockid' AND status='1'";
                    $result5 = mysqli_query($con, $sql5);
                    $numrows = mysqli_num_rows($result5);
                    if($numrows > 0){
                      while($blockdata = mysqli_fetch_object($result5)){
                        echo "<option value='$blockdata->id' selected> $blockdata->blockname </option>";
                      }
                    }else{
                      echo "<option value=''> Not Available </option>";
                    }
                    echo "</select>";
                  }else{
                    echo "<select class='form-control' name='selblock' id='selblock' required>";
                    echo "<option value=''>--Select--</option></select>";
                  }?>
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="rate">GP</label>
                  <?php
                  if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['opid']) && $_GET['opid']!="" && isset($_GET['key']) && $_GET['key']!=""){
                    echo "<select class='form-control' name='selgp' id='selgp' readonly>";
                    $sql6 = "SELECT id, gpname FROM `prj_gpanchayat` WHERE sid='$stateid' AND did='$distid' AND bid='$blockid' AND id='$gpid' AND status='1'";
                    $result6 = mysqli_query($con, $sql6);
                    $numrows = mysqli_num_rows($result6);
                    if($numrows > 0){
                      while($gpdata = mysqli_fetch_object($result6)){
                        echo "<option value='$gpdata->id'> $gpdata->gpname </option>";
                      }
                    }else{
                      echo "<option value=''> Not Available </option>";
                    }
                    echo "</select>";
                  }else{
                    echo "<select class='form-control' name='selgp' id='selgp' required>";
                    echo "<option value=''>--Select--</option></select>";
                  }?>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-sm-2">
                <div class="form-group">
                  <label for="project">Village</label>
                  <?php
                  if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['opid']) && $_GET['opid']!="" && isset($_GET['key']) && $_GET['key']!=""){
                    echo "<select class='form-control' name='selvillage' id='selvillage' readonly>";

                    $sql7 = "SELECT id, villagename FROM `prj_village` WHERE sid='$stateid' AND did='$distid' AND bid='$blockid' AND gid='$gpid' AND id='$villageid' AND status='1'";
                    $result7 = mysqli_query($con, $sql7);
                    $numrows = mysqli_num_rows($result7);
                    if($numrows > 0){
                      while($villagedata = mysqli_fetch_object($result7)){
                        echo "<option value='$villagedata->id'> $villagedata->villagename </option>";
                      }
                    }else{
                      echo "<option value=''> Not Available </option>";
                    }
                    echo "</select>";
                  }else{
                    echo "<select class='form-control' name='selvillage' id='selvillage' required>";
                    echo "<option value=''>--Select--</option></select>";
                  }?>
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="subprj">Habitat</label>
                  <?php
                  if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['opid']) && $_GET['opid']!="" && isset($_GET['key']) && $_GET['key']!=""){
                    echo "<select class='form-control' name='selhabitat' id='selhabitat' readonly onchange='getTotalUnit()'>";

                    $sql8 = "SELECT poa.id, poa.unique_id, poa.habitatname
                    FROM prj_order po, prj_order_details pod, prj_order_add poa
                    WHERE 
                    po.unique_id=pod.unique_id AND 
                    po.unique_id=poa.unique_id AND 
                    pod.unique_id=poa.unique_id AND
                    po.status=pod.status=1 AND po.status=poa.status=1 AND 
                    po.project_name='$prjid' AND pod.sp_name='$subprjid' AND pod.sid='$stateid' AND 
                    poa.did='$distid' AND poa.bid='$blockid' AND poa.gid='$gpid' AND poa.vid='$villageid'";

                    $fetchdata = mysqli_query($con, $sql8);
                    $numrows = mysqli_num_rows($fetchdata);
                    if($numrows > 0){
                      $habitatdata = mysqli_fetch_object($fetchdata);
                      echo "<option value='$habitatdata->id#$habitatdata->habitatname'>$habitatdata->habitatname</option>";
                    }
                    else{
                      $habitatsql = "SELECT habitatname FROM `main_prj_add` WHERE `project_id`='$prjid' AND `subprj_id`='$subprjid' 
                                    AND `sid`='$stateid' AND `did`='$distid' AND `bid`='$blockid' AND `gid`='$gpid' AND `vid`='$villageid' AND status='1'";
                      $fetchhabitat = mysqli_query($con, $habitatsql);
                      $num_rows = mysqli_num_rows($fetchhabitat);
                      if($num_rows > 0){
                        echo "<option value='$habitatdata->id#$habitatdata->habitatname'>$habitatdata->habitatname</option>";
                      }
                      else{
                        echo "<option value=''> Not Available </option>";
                      }
                    }
                    echo "</select>";
                  }
                  else{
                    echo "<select class='form-control' name='selhabitat' id='selhabitat' required onchange='getTotalUnit()'>";
                    echo "<option value=''>--Select--</option></select>";
                  }?>
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="rate">Unit</label>
                  <?php
                  if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['opid']) && $_GET['opid']!="" && isset($_GET['key']) && $_GET['key']!=""){
                    echo "<input type='text' class='form-control' name='txtunit' id='txtunit' value='$totalunit' readonly />";
                  }else{
                    echo "<input type='text' class='form-control' name='txtunit' id='txtunit' readonly />";
                  }?>
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="rate">Unit Handover</label>
                  <?php
                  if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['opid']) && $_GET['opid']!="" && isset($_GET['key']) && $_GET['key']!=""){
                    echo "<input type='text' class='form-control' name='txtunithandover' id='txtunithandover' value='$unithandover' readonly />";
                  }else{
                    echo "<input type='text' class='form-control' name='txtunithandover' id='txtunithandover' readonly />";
                  }?>
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="rate">Unit Assigned</label>
                  <?php
                  if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['opid']) && $_GET['opid']!="" && isset($_GET['key']) && $_GET['key']!=""){
                    echo "<input type='text' class='form-control' name='txtunitassgn' id='txtunitassgn' autocomplete='off' value='$unitassigned' readonly />";
                  }else{
                    echo "<input type='number' class='form-control' name='txtunitassgn' id='txtunitassgn' autocomplete='off' min='0' required onblur='checkTotalAssign()' />";
                  }?>
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="rate">Agreement</label>
                  <input type="file" class="form-control" name="txtagrmnt[]" id="txtagrmnt" multiple required />
                  <span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG,PDF file allowed.</span>
                </div>
              </div>
            </div>
          </section>

          <div class="row">
            <div class="col-lg-12">
              <h6 class="bg-heading">Other Information</h6>
            </div>
          </div>

          <section style="border:1px solid #ddd; padding:5px">
            <div class="row">
              <div class="col-sm-2">
                <div class="form-group">
                  <label for="project">From Date</label>
                  <input type="date" class="form-control" name="txtfromdt" id="txtfromdt"  required />
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="subprj">To Date</label>
                  <input type="date" class="form-control" name="txttodt" id="txttodt" required />
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="rate">Payment Mode</label>
                  <select class="form-control" name="selpaymode" id="selpaymode" required>
                    <option value="">--Select--</option>
                    <option value="Monthly">Monthly</option>
                    <!--<option value="Quaterly">Quaterly</option>-->
                  </select>
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="rate">Aadhar No</label>
                  <input type="text" class="form-control" name="txtaadharno" id="txtaadharno" maxlength="12" autocomplete="off" required />
				  <span style="color:#888; font-size:10px">Hint:12 digit number</span>
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="rate">PAN</label>
                  <input type="text" class="form-control" name="txtpanno" id="txtpanno" maxlength="10" autocomplete="off" required />
				  <span style="color:#888; font-size:10px">Hint:10 digit number</span>
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="rate">Bank Name</label>
                  <input type="text" class="form-control" name="txtbankname" id="txtbankname" autocomplete="off" required />
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-sm-2">
                <div class="form-group">
                  <label for="rate">Bank A/C</label>
                  <input type="number" class="form-control" name="txtbankaccno" id="txtbankaccno" autocomplete="off" required />
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="project">IFSC</label>
                  <input type="text" class="form-control" name="txtifscno" id="txtifscno" autocomplete="off" required />
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="subprj">Beneficiary Name</label>
                  <input type="text" class="form-control" name="txtbenfname" id="txtbenfname" autocomplete="off" required />
                </div>
              </div>

              <div class="col-sm-2">
                <div class="form-group">
                  <label for="rate">Relationship</label>
                  <input type="text" class="form-control" name="txtrelation" id="txtrelation" autocomplete="off" required />
                </div>
              </div>

              <div class="col-sm-3">
                <div class="form-group">
                  <label for="rate">Attachment</label>
                  <input type="file" class="form-control" name="txtattachment[]" id="txtattachment" multiple required />
                  <span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG,PDF file allowed.</span>
                </div>
              </div>
            </div>
          </section>

          <br/>

          <div class="row">
            <div class="form-group text-center">
              <?php
              if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['opid']) && $_GET['opid']!="" && isset($_GET['key']) && $_GET['key']!=""){
                echo "<button type='submit' class='btn btn-default btn-xs' name='replacebtn' id='replacebtn'> Replace </button>";
                echo "<input type='hidden' name='hidoptrid' id='hidoptrid' value='$optrid' readonly />";
              }
              else{
                echo "<button type='submit' class='btn btn-success btn-xs' name='sbmtbtn' id='sbmtbtn'> Save Details </button>";
              }?>
            </div>
          </div>

        </form>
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

  <script language="javascript">
    $(document).ready(function(){

      $('#msgalrt').delay(2500).fadeOut();
      //Fetching Project Name
      /* var pid = "fetchpid";
      $.ajax({
        url: "operator_payment/ajaxprojdetails.php",
        type: "GET",
        data: {p_id:pid},
        success: function(data){
          $("#selprojname").html(data);
        }
      }); */

      //Fetching Sub Project Name
      $('#selprojname').on('change', function() {
        //var optVal = $("#selprojname").val();
        var prjVal = $("#selprojname").val();
        var aarval = prjVal.split("#");
        var optVal = aarval[0];

        $.ajax({
          url: "operator_payment/ajaxprojdetails.php",
          type: "GET",
          data: {proj_id:optVal},
          success: function(data){
            $("#selsubprj").html(data);
          }
        });
      });

      //Fetching Project's State Name
      /* var state_name = "statename";
      $.get("operator_payment/ajaxprojdetails.php", {stnm:state_name} , function(data){
        $("#selstate").html(data);
      }); */

      //Fetching Project's District Name
      $('#selstate').on('change', function(){
        var stateid = $("#selstate").val();
        $.get("operator_payment/ajaxprojdetails.php", {stid:stateid} , function(data){
          $("#seldist").html(data);
          $("#selblock,#selgp,#selvillage,#selhabitat").empty();
        });
      });

      //Fetching Project's Block Name
      $('#seldist').on('change', function(){
        var state_id = $("#selstate").val();
        var distictid = $("#seldist").val();

        if(state_id!="" && distictid!=""){
          $.get("operator_payment/ajaxprojdetails.php", {sttid:state_id,distid:distictid} , function(data){
          $("#selblock").html(data);
          });
        }
      });

      //Fetching Project's GP Name
      $('#selblock').on('change', function(){
        var stateID = $("#selstate").val();
        var distictID = $("#seldist").val();
        var blockid = $("#selblock").val();

        if(stateID!="" && distictID!="" && blockid!=""){
          $.get("operator_payment/ajaxprojdetails.php", {stt_id:stateID,dist_id:distictID,blkid:blockid} , function(data){
          $("#selgp").html(data);
          });
        }
      });

      //Fetching Project's Village Name
      $('#selgp').on('change', function(){
        var state_ID = $("#selstate").val();
        var distict_ID = $("#seldist").val();
        var blockID = $("#selblock").val();
        var gpid = $("#selgp").val();

        if(state_ID!="" && distict_ID!="" && blockID!="" && gpid!=""){
          $.get("operator_payment/ajaxprojdetails.php", {stateID:state_ID,distictID:distict_ID,blockID:blockID,gpid:gpid} , function(data){
          $("#selvillage").html(data);
          });
        }
      });

  		//Fetching Project's Habitat Name
  		$('#selvillage').on('change', function(){
        var pjid = $("#selprojname").val();
        var subpjid = $("#selsubprj").val();
  			var stdid = $("#selstate").val();
  			var dstid = $("#seldist").val();
  			var blkid = $("#selblock").val();
  			var pnchtid = $("#selgp").val();
  			var villageid = $("#selvillage").val();

  			if(pjid!="" && subpjid!="" && stdid!="" && dstid!="" && blkid!="" && pnchtid!="" && villageid!=""){
  				$.get("operator_payment/ajaxprojdetails.php",{pjid:pjid,subpjid:subpjid,stdid:stdid,dstid:dstid,blkid:blkid,pnchtid:pnchtid,villageid:villageid} , function(data){
  					console.log(data);
            $("#selhabitat").html(data);
  				});
  			}
  		});

      //Auto setting Project name during operator replace case
      var selprojname = $("#selprojname option:selected").text();
      if(selprojname!="" || selprojname!=null){
        $("#hidprjname").val(selprojname);
      }

      //Auto setting sub-project name during operator replace case
      var selsubprj = $("#selsubprj option:selected").text();
      if(selsubprj!="" || selsubprj!=null){
        $("#hidsbprjname").val(selsubprj);
      }
      
    });

    function getProjectName(){
      var selprojname = $("#selprojname option:selected").text();
      $("#hidprjname").val(selprojname);
    }

    function getSubProjectName(){
      var selsubprj = $("#selsubprj option:selected").text();
      $("#hidsbprjname").val(selsubprj);
    }

    function getTotalUnit(){
      $("#txtunit").val('');
      $("#txtunithandover").val('');

      dataObj = new Object();
      dataObj.projectname = $("#selprojname").val();
      dataObj.subprojectname = $("#selsubprj").val();
      dataObj.state = $("#selstate").val();
      dataObj.district = $("#seldist").val();
      dataObj.block = $("#selblock").val();
      dataObj.panchayat = $("#selgp").val();
      dataObj.village = $("#selvillage").val();
      //dataObj.habitat = $("#selhabitat").val();
      var postData = $.param(dataObj);

      var habitatdata = $("#selhabitat").val();

      if($("#selvillage").val()!=""){
        $.ajax({
          url: "operator_payment/ajaxprojdetails.php",
          type: "POST",
          data: {post_data:postData,habitatdetails:habitatdata},
          success: function(resp){
            var result = resp.split("#");
            $("#txtunit").val(result[0]);
            $("#txtunithandover").val(result[1]);

            var unithandover = result[1];
            if(unithandover==0){
              $('#txtunitassgn').prop("readonly", true);
            }
            else{
              $('#txtunitassgn').prop('readonly', false);
            }
          }
        });
      }
    }

    function checkTotalAssign(){
      var handover = $("#txtunithandover").val();
      var assigned = $("#txtunitassgn").val();
      if(assigned > handover){
        alert("Assigned Unit is more than Handover Unit");
        $('#txtunitassgn').val('');
      }
      else{}
    }
  </script>
</html>
