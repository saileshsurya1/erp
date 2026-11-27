<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php

error_reporting(0);

$sesuserid = $_SESSION['ERP_SESS_ID'];

#Code to Update Operator Details

if(isset($_POST['updatebtn']))
{

  $hid_optr_id = mysqli_real_escape_string($con, $_POST['hidoptrid']);

  $hid_row_id = mysqli_real_escape_string($con, $_POST['hidrowid']);


  # Basic Information

  $optrname = mysqli_real_escape_string($con, strtoupper($_POST['txtoptrname']));

  $fathername = mysqli_real_escape_string($con, strtoupper($_POST['txtfathername']));

  $optrdob = mysqli_real_escape_string($con, $_POST['txtdob']);

  $optrcontno = mysqli_real_escape_string($con, $_POST['txtcontno']);

  $optraddrs = mysqli_real_escape_string($con, ucwords($_POST['txtaddrs']));


  # Project Information

  $projname = mysqli_real_escape_string($con, $_POST['selprojname']);

  $subprjname = mysqli_real_escape_string($con, $_POST['selsubprj']);

  $state = mysqli_real_escape_string($con, $_POST['selstate']);

  $dist = mysqli_real_escape_string($con, $_POST['seldist']);

  $block = mysqli_real_escape_string($con, ucwords($_POST['selblock']));

  $gp = mysqli_real_escape_string($con, strtoupper($_POST['selgp']));

  $village = mysqli_real_escape_string($con, strtoupper($_POST['selvillage']));


  $habitatname = mysqli_real_escape_string($con, $_POST['selhabitat']);

  $habitatid = explode("#",$habitatname);

  $habitat = $habitatid[0];


  $unitid = mysqli_real_escape_string($con, $_POST['txtunit']);

  $unithandover = mysqli_real_escape_string($con, $_POST['txtunithandover']);

  $unitassgn = mysqli_real_escape_string($con, $_POST['txtunitassgn']);

  $fromdate = mysqli_real_escape_string($con, $_POST['txtfromdt']);

  $todate = mysqli_real_escape_string($con, $_POST['txttodt']);


  /*$file_name = $_FILES['txtagrmnt']['name'];

  $file_ext = strtolower(end(explode('.',$_FILES['txtagrmnt']['name'])));

  $file_tmp = $_FILES['txtagrmnt']['tmp_name'];


  $file_name1 = $_FILES['txtattachment']['name'];

  $file_ext1 = strtolower(end(explode('.',$_FILES['txtattachment']['name'])));

  $file_tmp1 = $_FILES['txtattachment']['tmp_name'];


  $extensions = array("jpeg","jpg","png","pdf");


  if(in_array($file_ext,$extensions)=== false){

    echo "<script> alert('Extension not allowed, please choose a JPEG or PNG or PDF file') </script>";

    echo "<script> window.location.href='optrlist.php' </script>";

  }


  else if(in_array($file_ext1,$extensions)=== false){

    echo "<script> alert('Extension not allowed, please choose a JPEG or PNG or PDF file') </script>";

    echo "<script> window.location.href='optrlist.php' </script>";

  }*/


  # For Agreement

  $file_name = $_FILES['txtagrmnt']['name'];

  if($_FILES['txtagrmnt']['name']!="" || $_FILES['txtagrmnt']['name']!=null){

    $file_ext = strtolower(end(explode('.',$_FILES['txtagrmnt']['name'])));

    $file_tmp = $_FILES['txtagrmnt']['tmp_name'];


    $extensions = array("jpeg","jpg","png","pdf");

    if(in_array($file_ext,$extensions)=== false){

      echo "<script> alert('Extension not allowed, please choose a JPEG or PNG or PDF file') </script>";

      //echo "<script> window.location.href='optrlist.php' </script>";

    }

  }

  else{

    //$file_name = 

  }


  # For Attachment

  $file_name1 = $_FILES['txtattachment']['name'];

  if($_FILES['txtattachment']['name']!="" || $_FILES['txtattachment']['name']!=null){

    $file_ext1 = strtolower(end(explode('.',$_FILES['txtattachment']['name'])));

    $file_tmp1 = $_FILES['txtattachment']['tmp_name'];

    $extensions = array("jpeg","jpg","png","pdf");

    if(in_array($file_ext1,$extensions)=== false){

      echo "<script> alert('Extension not allowed, please choose a JPEG or PNG or PDF file') </script>";

      //echo "<script> window.location.href='optrlist.php' </script>";

    }

  }

  else{

    //$file_name1 = 

  }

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

    #-----------------Update Query Begin------------------


    # Update Master Table : `prj_optr_master`

    $masterUpdate = "UPDATE `prj_optr_master` SET 

                    `operatorname`='$optrname',

                    `operatorfathername`='$fathername',

                    `operatordob`='$optrdob',

                    `operatorcontact`='$optrcontno',

                    `operatoraddrs`='$optraddrs',

                    /*`enteredby`='$sesuserid',*/

                    `approvalstatus`='0',

                    `holdstatus`='0'

                    WHERE `status`='1' AND `id`='$hid_row_id' AND `operatorid`='$hid_optr_id'";

    $mstr_updated = mysqli_query($con, $masterUpdate);



    if($mstr_updated)

    {

      # Update Project Table : `prj_optr_prjdetails`

      $prjDetailsUpdate = "UPDATE `prj_optr_prjdetails` SET 

                          `prjid`='$projname',

                          `subprjid`='$subprjname',

                          `stateid`='$state',

                          `distid`='$dist',

                          `blockid`='$block',

                          `gpid`='$gp',

                          `villageid`='$village',

                          `habitatid`='$habitat',

                          `unitid`='$unitid',

                          `unithandover`='$unithandover',

                          `unitassigned`='$unitassgn',

                          `fromdate`='$fromdate',

                          `todate`='$todate'

                          WHERE `optrmstrid`='$hid_row_id' AND `optrid`='$hid_optr_id'";

      $proj_updated = mysqli_query($con, $prjDetailsUpdate);



      # Update Bank Details Table : `prj_optr_bankdetails`

      $prjBankInsert = "UPDATE `prj_optr_bankdetails` SET

                        `aadharno`='$aadharno', 

                        `pan`='$panno', 

                        `bankname`='$bankname', 

                        `bankaccntno`='$bankaccno', 

                        `bankifsc`='$ifscno', 

                        `beneficiaryname`='$benfname',

                        `relationship`='$relation'

                        WHERE `optrmstrid`='$hid_row_id' AND `optrid`='$hid_optr_id'";

      $bank_updated = mysqli_query($con, $prjBankInsert);

    }



    if($mstr_updated && $proj_updated && $bank_updated){

      $msg = "Operator details updated successfully";



      if($_FILES['txtagrmnt']['name']!=""){

        if(in_array($file_ext,$extensions)== true){

          move_uploaded_file($file_tmp,"images/operatorpayment/".$file_name);

          mysqli_query($con, "UPDATE `prj_optr_prjdetails` SET `agrmnt`='$file_name' WHERE `optrmstrid`='$hid_row_id' AND `optrid`='$hid_optr_id'");

        }

      }

      

      if($_FILES['txtattachment']['name']!=""){

        if(in_array($file_ext1,$extensions)== true){

          move_uploaded_file($file_tmp1,"images/operatorpayment/".$file_name1);

          mysqli_query($con, "UPDATE `prj_optr_bankdetails` SET `attachment`='$file_name1' WHERE `optrmstrid`='$hid_row_id' AND `optrid`='$hid_optr_id'");

        }

      }

    }

    else{

      $msg = "Error while updating operator details";

    }

    #-----------------Update Query END------------------

  

}?>



<?php

#Record Updating Block (Get Operator ID from URl)

if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['opid']) && $_GET['opid']!="" && isset($_GET['key']) && $_GET['key']!="")

{

  $rowid = base64_decode($_GET['id']); 

  $optrid = base64_decode($_GET['opid']);

  $key = $_GET['key'];



  #Fetching Operator Master Data from `prj_optr_master` Table

  $sqlmaster =  "SELECT * FROM `prj_optr_master` WHERE `id`='$rowid' AND `operatorid`='$optrid'";

  $masterdata = mysqli_query($con, $sqlmaster);

  $rows = mysqli_num_rows($masterdata);

  if($rows==1){

    while($masterresult = mysqli_fetch_object($masterdata)){

      $operatorname = $masterresult->operatorname;

      $operatorfathername = $masterresult->operatorfathername;

      $operatordob = $masterresult->operatordob;

      $operatorcontact = $masterresult->operatorcontact;

      $operatoraddrs = $masterresult->operatoraddrs;

    }

  }

  #-----------------------------------------------------



  #Fetching Operator Project Data from `prj_optr_prjdetails` Table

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

      $agrmnt = $results->agrmnt;

      $fromdate = $results->fromdate;

      $todate = $results->todate;

    }

  }

  #-----------------------------------------------------

  #Fetching Operator Bank Accounts Details from `prj_optr_bankdetails` Table

  $sqlbank =  "SELECT * FROM `prj_optr_bankdetails` WHERE `optrmstrid`='$rowid' AND `optrid`='$optrid'";

  $bankdata = mysqli_query($con, $sqlbank);

  $numrows = mysqli_num_rows($bankdata);

  if($numrows==1){

    while($bankresult = mysqli_fetch_object($bankdata)){

      $paymentmode = $bankresult->paymentmode;

      $aadharno = base64_decode($bankresult->aadharno);

      $panno = base64_decode($bankresult->pan);

      $bankaccntno = base64_decode($bankresult->bankaccntno);

      $bankname = $bankresult->bankname;

      $bankifsc = $bankresult->bankifsc;

      $beneficiaryname = $bankresult->beneficiaryname;

      $relationship = $bankresult->relationship;

      $attachment = $bankresult->attachment;
    }
  }

  #-----------------------------------------------------
}
?>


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
      $(document).ready(function(){ 
        startclock ();
      });
    </script>


    <script>
      $(document).ready(function(){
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
          <div class="col-lg-12"><h4 class="page-header"> UPDATE OPERATOR </h4></div>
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

                  <input type="text" class="form-control" placeholder="Operator Name" name="txtoptrname" id="txtoptrname" autocomplete="off" value="<?=$operatorname;?>" required />

                </div>

              </div>



              <div class="col-sm-2">

                <div class="form-group">

                  <label for="subprj">Father's Name</label>

                  <input type="text" class="form-control" placeholder="Father's Name" name="txtfathername" id="txtfathername" autocomplete="off" value="<?=$operatorfathername;?>" required />

                </div>

              </div>



              <div class="col-sm-2">

                <div class="form-group">

                  <label for="rate">Date of Birth</label>

                  <input type="date" class="form-control" name="txtdob" id="txtdob" autocomplete="off" value="<?=$operatordob;?>" required />

                </div>

              </div>



              <div class="col-sm-2">

                <div class="form-group">

                  <label for="rate">Contact No</label>

                  <input type="text" class="form-control" placeholder="Contact No" name="txtcontno" id="txtcontno" maxlength="10" pattern="[1-9]{1}[0-9]{9}" autocomplete="off" value="<?=$operatorcontact;?>" required />

                </div>

              </div>



              <div class="col-sm-4">

                <div class="form-group">

                  <label for="rate">Permanent Address</label>

                  <textarea class="form-control" name="txtaddrs" id="txtaddrs" autocomplete="off" required> <?=$operatoraddrs;?> </textarea>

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

                    echo "<select class='form-control' name='selprojname' id='selprojname'>";

                    //$sql1 = "SELECT id, pname FROM `prj_project` WHERE id='$prjid' AND status='1'";
                    $sql1 = "SELECT id, pname FROM `prj_project` WHERE status='1' ORDER BY pname";

                    $result1 = mysqli_query($con, $sql1);
                    $numrows = mysqli_num_rows($result1);

                    if($numrows > 0){
                      while($projdata = mysqli_fetch_object($result1)){
                        if($prjid==$projdata->id){
                          echo "<option value='$projdata->id' selected> $projdata->pname </option>";
                        }
                        else{
                          echo "<option value='$projdata->id'> $projdata->pname </option>";
                        }
                      }
                    }
                    echo "</select>";
                  }
                  else{
                    echo "<select class='form-control' name='selprojname' id='selprojname' required>";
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

                </div>

              </div>



              <div class="col-sm-2">

                <div class="form-group">

                  <label for="subprj">Sub Project</label>

                  <?php

                  if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['opid']) && $_GET['opid']!="" && isset($_GET['key']) && $_GET['key']!=""){

                    echo "<select class='form-control' name='selsubprj' id='selsubprj'>";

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

                    echo "<select class='form-control' name='selsubprj' id='selsubprj' required>";

                    echo "<option value=''>--Select--</option></select>";

                  }?>

                </div>

              </div>



              <div class="col-sm-2">

                <div class="form-group">

                  <label for="rate">State</label>

                  <?php

                  if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['opid']) && $_GET['opid']!="" && isset($_GET['key']) && $_GET['key']!=""){

                    echo "<select class='form-control' name='selstate' id='selstate'>";

                    //$sql3 = "SELECT id, sname FROM `prj_state` WHERE id='$stateid' AND status='1' ORDER BY sname";
                    $sql3 = "SELECT id, sname FROM `prj_state` WHERE status='1' ORDER BY sname";

                    $result3 = mysqli_query($con, $sql3);

                    $numrows = mysqli_num_rows($result3);

                    if($numrows > 0){
                      while($statedata = mysqli_fetch_object($result3)){
                        if($stateid==$statedata->id){
                          echo "<option value='$statedata->id' selected> $statedata->sname </option>";
                        }
                        else{
                          echo "<option value='$statedata->id'> $statedata->sname </option>";
                        }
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

                    echo "<select class='form-control' name='seldist' id='seldist'>";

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

                    echo "<select class='form-control' name='selblock' id='selblock'>";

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

                    echo "<select class='form-control' name='selgp' id='selgp'>";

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

                    echo "<select class='form-control' name='selvillage' id='selvillage'>";

                    $sql7 = "SELECT id, villagename FROM `prj_village` WHERE sid='$stateid' AND did='$distid' AND bid='$blockid' AND gid='$gpid' AND id='$villageid' AND status='1'";

                    $result7 = mysqli_query($con, $sql7);

                    $numrows = mysqli_num_rows($result7);

                    if($numrows > 0){
                      while($villagedata = mysqli_fetch_object($result7)){
                        echo "<option value='$villagedata->id'> $villagedata->villagename </option>";
                      }
                    }
                    else{
                      echo "<option value=''> Not Available </option>";
                    }
                    echo "</select>";

                  }
                  else{
                    echo "<select class='form-control' name='selvillage' id='selvillage' required onchange='getTotalUnit()'>";
                    echo "<option value=''>--Select--</option></select>";
                  }?>

                </div>

              </div>



              <div class="col-sm-2">

                <div class="form-group">

                  <label for="subprj">Habitat</label>

                  <?php

                  if(isset($_GET['id']) && $_GET['id']!="" && isset($_GET['opid']) && $_GET['opid']!="" && isset($_GET['key']) && $_GET['key']!="")
                  {
                    echo "<select class='form-control' name='selhabitat' id='selhabitat' onchange='getTotalUnit()'>";

                    /*$sql8 = "SELECT id, habitatname FROM `prj_habitat` WHERE sid='$stateid' AND did='$distid' AND bid='$blockid' AND gid='$gpid' AND vid='$villageid' AND id='$habitatid' AND status='1'";

                    $result8 = mysqli_query($con, $sql8);

                    $numrows = mysqli_num_rows($result8);

                    if($numrows > 0){

                      while($habitatdata = mysqli_fetch_object($result8)){

                        echo "<option value='$habitatdata->id'> $habitatdata->habitatname </option>";

                      }

                    }else{

                      echo "<option value=''> Not Available </option>";

                    }*/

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

                    if($numrows !=0){
                      $habitatdata = mysqli_fetch_object($fetchdata);
                      echo "<option value='$habitatdata->id#$habitatdata->habitatname'>$habitatdata->habitatname</option>";
                    }

                    if($numrows==0){
                      $habitatsql = "SELECT id, habitatname FROM `main_prj_add` WHERE `project_id`='$prjid' AND `subprj_id`='$subprjid' 
                                    AND `sid`='$stateid' AND `did`='$distid' AND `bid`='$blockid' AND `gid`='$gpid' AND `vid`='$villageid' AND status='1'";

                      $fetchhabitat = mysqli_query($con, $habitatsql);
                      $num_rows = mysqli_num_rows($fetchhabitat);
                      if($num_rows==1){
                        $habitatdata = mysqli_fetch_object($fetchhabitat);
                        echo "<option value='$habitatdata->id#$habitatdata->habitatname'>$habitatdata->habitatname</option>";
                      }
                      else{
                        echo "<option value=''> Not Available </option>";
                      }
                    }
                    echo "</select>";
                  }

                  /*else{

                    echo "<select class='form-control' name='selhabitat' id='selhabitat' required>";

                    echo "<option value=''>--Select--</option></select>";

                  }*/?>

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

                    echo "<input type='text' class='form-control' name='txtunitassgn' id='txtunitassgn' autocomplete='off' value='$unitassigned' />";

                  }else{

                    echo "<input type='text' class='form-control' name='txtunitassgn' id='txtunitassgn' autocomplete='off' required />";

                  }?>

                </div>

              </div>



              <div class="col-sm-2">

                <div class="form-group">

                  <label for="rate">Agreement</label> <br/>

                  <!-- <?//=$agrmnt;?>

                  <input type="file" class="form-control" name="txtagrmnt" id="txtagrmnt" /> -->



                  <?php

                  if(isset($_GET['id']) && $_GET['id']!=""){?>

                    <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?=$agrmnt;?>" target="_blank"> <?=$agrmnt;?> </a>

                    <input type="file" class="form-control" name="txtagrmnt" id="txtagrmnt" />

                  <?php

                  }?>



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

                  <input type="date" class="form-control" name="txtfromdt" id="txtfromdt"  value="<?=$fromdate;?>" required />

                </div>

              </div>



              <div class="col-sm-2">

                <div class="form-group">

                  <label for="subprj">To Date</label>

                  <input type="date" class="form-control" name="txttodt" id="txttodt" value="<?=$todate;?>" required />

                </div>

              </div>



              <div class="col-sm-2">

                <div class="form-group">

                  <label for="rate">Payment Mode</label>

                  <select class="form-control" name="selpaymode" id="selpaymode" readonly style="pointer-events: none;">

                    <option value="">--Select--</option>

                    <option value="Monthly" selected>Monthly</option>

                    <!--<option value="Quaterly">Quaterly</option>-->

                  </select>

                </div>

              </div>



              <div class="col-sm-2">

                <div class="form-group">

                  <label for="rate">Aadhar No</label>

                  <input type="text" class="form-control" name="txtaadharno" id="txtaadharno" maxlength="12" autocomplete="off" value="<?=$aadharno;?>" required />

                </div>

              </div>



              <div class="col-sm-2">

                <div class="form-group">

                  <label for="rate">PAN</label>

                  <input type="text" class="form-control" name="txtpanno" id="txtpanno" maxlength="10" autocomplete="off" value="<?=$panno;?>" required />

                </div>

              </div>



              <div class="col-sm-2">

                <div class="form-group">

                  <label for="rate">Bank Name</label>

                  <input type="text" class="form-control" name="txtbankname" id="txtbankname" autocomplete="off" value="<?=$bankname;?>" required />

                </div>

              </div>

            </div>



            <div class="row">

              <div class="col-sm-2">

                <div class="form-group">

                  <label for="rate">Bank A/C</label>

                  <input type="text" class="form-control" name="txtbankaccno" id="txtbankaccno" autocomplete="off" value="<?=$bankaccntno;?>" required />

                </div>

              </div>



              <div class="col-sm-2">

                <div class="form-group">

                  <label for="project">IFSC</label>

                  <input type="text" class="form-control" name="txtifscno" id="txtifscno" autocomplete="off" value="<?=$bankifsc;?>" required />

                </div>

              </div>



              <div class="col-sm-2">

                <div class="form-group">

                  <label for="subprj">Beneficiary Name</label>

                  <input type="text" class="form-control" name="txtbenfname" id="txtbenfname" autocomplete="off" value="<?=$beneficiaryname;?>" required />

                </div>

              </div>



              <div class="col-sm-2">

                <div class="form-group">

                  <label for="rate">Relationship</label>

                  <input type="text" class="form-control" name="txtrelation" id="txtrelation" autocomplete="off" value="<?=$relationship;?>" required />

                </div>

              </div>



              <div class="col-sm-3">

                <div class="form-group">

                  <label for="rate">Attachment</label> <br/>

                  <!-- <?//=$attachment;?>

                  <input type="file" class="form-control" name="txtattachment" id="txtattachment" value="<?=$attachment;?>" /> -->



                  <?php 

                  if(isset($_GET['id']) && $_GET['id']!=""){?>

                    <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?=$attachment;?>" target="_blank"> <?=$attachment;?> </a>

                    <input type="file" class="form-control" name="txtattachment" id="txtattachment" />

                  <?php

                  }?>



                  <span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG,PDF file allowed.</span>

                </div>

              </div>

            </div>

          </section>



          <br/>



          <div class="row">

            <div class="form-group text-center">

              <?php

              echo "<button type='submit' class='btn btn-warning btn-xs' name='updatebtn' id='updatebtn'> Update </button>";

              echo "<input type='hidden' name='hidoptrid' id='hidoptrid' value='$optrid' readonly />";

              echo "<input type='hidden' name='hidrowid' id='hidrowid' value='$rowid' readonly />";

              ?>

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

      //Fetching Sub Project Name

      $('#selprojname').on('change', function() {

        // Reset the follwing Select Box Data
        $('#seldist,#selblock,#selgp,#selvillage,#selhabitat').prop('selectedIndex',0);
        $('#txtunit,#txtunithandover,#txtunitassgn').val('');

        var optVal = $("#selprojname").val();

        $.ajax({
          url: "operator_payment/ajaxprojdetails.php",
          type: "GET",
          data: {proj_id:optVal},
          success: function(data){
            $("#selsubprj").html(data);
          }
        });
      });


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

        var projectid = $("#selprojname").val();
        var subprojectid = $("#selsubprj").val();

        var stdid = $("#selstate").val();

        var dstid = $("#seldist").val();

        var blkid = $("#selblock").val();

        var pnchtid = $("#selgp").val();

        var villageid = $("#selvillage").val();


        if(stdid!="" && dstid!="" && blkid!="" && pnchtid!="" && villageid!=""){

          $.get("operator_payment/ajaxprojdetails.php", {pjid:projectid,subpjid:subprojectid,stdid:stdid,dstid:dstid,blkid:blkid,pnchtid:pnchtid,villageid:villageid} , function(data){

          $("#selhabitat").html(data);

          console.log(data);

          });

        }

      });

    });



    function getTotalUnit(){

      dataObj = new Object();

      dataObj.projectname = $("#selprojname").val();

      dataObj.subprojectname = $("#selsubprj").val();

      dataObj.state = $("#selstate").val();

      dataObj.district = $("#seldist").val();

      dataObj.block = $("#selblock").val();

      dataObj.panchayat = $("#selgp").val();

      dataObj.village = $("#selvillage").val();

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

          }

        });

      }

    }

  </script>

</html>

