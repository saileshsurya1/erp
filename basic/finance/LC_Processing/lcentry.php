<?php

require_once('../../auth.php');

require_once('../../config.php');

include_once('../../workflownotif.php');

include_once("../../erp_reports/all_activity/function.php");
?>

<!-- 

::Page Nomenclature::



# Module Name: Finance Module <Module name for which is it used>

# Page Name: lcentry.php <self page name>

# About Page: This page is used for lc entry addition page.

# Creation By: Sambit Kumar Pati <who created the page>

# Creation Date: 2021-09-08 <page creation date>

# Modification By:  <who recently modified this page>

# Modification Date:  <page modification date>

# Linked Page(s): lcentrylist.php, get_lcr_dtls.php  <pages name that link with this page>

# Database Tables: mstr_emp , fin_lce ,fin_lce_aprv ,fin_lce_aprv, fin_lce ,fin_lcr ,prj_organisation, fin_bank,mstr_emp <tables name that link with this page>

-->



<?php

$created_by = $_SESSION['ERP_SESS_ID'];

$current_date = date("Y-m-d H:i:s");

$todaydate = date("Y-m-d");

$edt = date('d-m-Y');

$empid = $_SESSION['ERP_SESS_ID'];

$sq = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id='$empid'") or die(mysqli_error($con));

while ($rrs = mysqli_fetch_array($sq)) {

  $cnnn = $rrs['fullname'];
}


/*        Activity         */
$module          = "Finance";
$sub_module      = "LC Processing";
$sub_sub_module  = "LC Entry";
$ip_address      = $_SERVER['REMOTE_ADDR'];

if (isset($_POST['LCE_submit'])) // Add query

{

  $lcnum = $_POST['lcnum'];

  $lcrreqnum = $_POST['lcrreqnum'];

  $partyid = $_POST['partyid'];

  $orgid = $_POST['orgid'];

  $round_amnt = $_POST['round_amnt'];

  $amnt = $_POST['amnt'];

  $cday = $_POST['cday'];



  $LC_attch = $lcnum . "-" . date('d-s') . "-" . $_FILES['LC_attachment']['name'];

  $path = "LC_entry_attach/" . $LC_attch;

  $isUploaded = move_uploaded_file($_FILES["LC_attachment"]["tmp_name"], $path);



  $issudt = date('Y-m-d', strtotime($_POST['issudt']));

  $lstshipmntdt = date('Y-m-d', strtotime($_POST['lstshipmntdt']));

  $exprdt = date('Y-m-d', strtotime($_POST['exprdt']));



  /*if($exprdt<$todaydate)

  {

    $aprvsts='2';

  }

  else

  {

    $aprvsts='0';

  }*/



  $aprvsts = '0';




  if (isset($_POST['issuebank'])) {
    $parts = explode('#', $_POST['issuebank']);

    // Make sure there are at least 2 parts
    $issuebank = isset($parts[0]) ? $parts[0] : '';
    $sanc_id = isset($parts[1]) ? $parts[1] : '';
  } //primary id of fin_lclimit


  $limit_type = $_POST['limit_type']; //limits type from lclimitentry_type



  /*$check_duplicacy = mysqli_query($con, "SELECT * FROM `fin_lce`  WHERE `lcrreqnum`='".$lcrreqnum."' ");

  if ($check_duplicacy->num_rows>0) 

  {

    $msg="LC Entry Already Exist With Request Number....";

    $color="red";

  }

  else

  {*/

  $query = mysqli_query($con, "INSERT INTO `fin_lce`(lcnum, lcrreqnum, partyid, orgid, amnt, entry_amnt, cday, issudt, lstshipmntdt, exprdt , issuebank,sanc_id, limits_type, dt, created_by, aprv_status) VALUES ('$lcnum', '$lcrreqnum', '$partyid', '$orgid', '$round_amnt', '$amnt', '$cday', '$issudt', '$lstshipmntdt', '$exprdt', '$issuebank','$sanc_id', '$limit_type', '$todaydate', '$created_by','$aprvsts')") or die(mysqli_error($con));



  $lid = mysqli_insert_id($con);

  $insertsql = mysqli_query($con, "INSERT INTO fin_lce_aprv(lce_id,aprvr_stg,aprvr_id,dt,msg) VALUES ('$lid','$aprvsts','$created_by','$todaydate','')");



  $lce_amendsql = mysqli_query($con, "INSERT INTO fin_lce_amend(lce_id,expiry_date,last_shipment_dt,cdays,attachment,amend_by) VALUES ('$lid','$exprdt','$lstshipmntdt','$cday', '$LC_attch', '$created_by' )");



  if ($query) {

    $msg = "LC Entry Submitted Successfully  ...";

    $color = "green";



    $lcrnqry = mysqli_query($con, "SELECT `lcrno` FROM `fin_lcr` WHERE `id`='$lcrreqnum' ");

    $lcrn_data = mysqli_fetch_object($lcrnqry);

    $party_fetchs = mysqli_query($con, "SELECT `supplier_name` FROM prj_supplier WHERE id='$partyid'");

    $party_data = mysqli_fetch_object($party_fetchs);



    $notmsg = $lcrn_data->lcrno . " LC entry request of Rs. " . $amnt . " issued to " . $party_data->supplier_name . " is pending for first stage approval";

    sendWfnotification($con, $notmsg, $lid, "LC Request", $lcrn_data->lcrno, $amnt, "43", "finance/LC_Processing/lcentrylist.php", $created_by);

    $sub_sub_module2 = "LC Entry Details";
    $sts_dtls        = "Raised"; // put action status details
    $module_dtls     = "finance/LC_Processing/lcentryview.php?id=" . $lid;
    $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);

    echo "<script>
            window.location.href = 'lcentrylist.php';
    </script>";
  }



  /*}*/
}




if (isset($_POST['LCE_update'])) // Add query

{

  $id = $_GET['id'];

  $lcnum = $_POST['lcnum'];

  $lcrreqnum = $_POST['lcrreqnum'];

  $partyid = $_POST['partyid'];

  $orgid = $_POST['orgid'];

  // $accnoid = $_POST['accnoid'];

  $amnt = $_POST['amnt'];

  $round_amnt = $_POST['round_amnt'];

  $cday = $_POST['cday'];



  $issudt = date('Y-m-d', strtotime($_POST['issudt']));

  $lstshipmntdt = date('Y-m-d', strtotime($_POST['lstshipmntdt']));

  $exprdt = date('Y-m-d', strtotime($_POST['exprdt']));

  $lce_amend_id = $_POST['lce_amend_id'];



  /*if($exprdt<$todaydate)

  {

    $aprvsts='2';

  }

  else

  {

    $aprvsts='0';

  }*/



  $aprvsts = '0';



  if (isset($_POST['issuebank'])) {
    $parts = explode('#', $_POST['issuebank']);

    // Make sure there are at least 2 parts
    $issuebank = isset($parts[0]) ? $parts[0] : '';
    $sanc_id = isset($parts[1]) ? $parts[1] : '';
  } //primary id of fin_lclimit

  $limit_type = $_POST['limit_type']; //limits type from lclimitentry_type



  $query = mysqli_query($con, "UPDATE `fin_lce` SET lcnum ='$lcnum' ,lcrreqnum ='$lcrreqnum' ,partyid = '$partyid' ,orgid = '$orgid' , amnt = '$round_amnt' , entry_amnt = '$amnt' ,cday = '$cday' ,issudt = '$issudt' , lstshipmntdt = '$lstshipmntdt' ,exprdt = '$exprdt' ,issuebank = '$issuebank',sanc_id = '$sanc_id' ,limits_type = '$limit_type' ,dt = '$todaydate' , aprv_status = '$aprvsts' WHERE id='" . $id . "' ") or die(mysqli_error($con));



  $qwertyqry = mysqli_query($con, "DELETE FROM `fin_lce_aprv` WHERE lce_id='$id' ") or die(mysqli_error($con));



  $insertsql = mysqli_query($con, "INSERT INTO fin_lce_aprv (lce_id,aprvr_stg,aprvr_id,dt,msg) VALUES ('$id','0','$created_by','$todaydate','')");



  if ($_FILES['LC_attachment']['name'] != '') {



    unlink("LC_entry_attach/" . $_POST['prev_lc_attach']);

    $LC_attch = $lcnum . "-" . date('d-s') . "-" . $_FILES['LC_attachment']['name'];

    $path = "LC_entry_attach/" . $LC_attch;

    $isUploaded = move_uploaded_file($_FILES["LC_attachment"]["tmp_name"], $path);



    $file_update = mysqli_query($con, "UPDATE `fin_lce_amend` SET attachment ='$LC_attch'  WHERE id='" . $lce_amend_id . "' ") or die(mysqli_error($con));
  }





  if ($query) {

    $sub_sub_module2 = "LC Entry Details";
    $sts_dtls        = "Updated"; // put action status details
    $module_dtls     = "finance/LC_Processing/lcentryview.php?id=" . $id;
    $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);

    $msg = "LC Entry Updated Successfully  ...";

    $color = "green";
    echo "<script>
            window.location.href = 'lcentrylist.php';
    </script>";
  } else {

    $msg = "LC Entry failed to update....";

    $color = "red";
  }
}

?>





<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="utf-8">

  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <meta name="viewport" content="width=device-width, initial-scale=1">



  <title>LC Entry : Suryam Group</title>



  <!-- Bootstrap Core CSS -->

  <link href="../../css/bootstrap.min.css" rel="stylesheet">

  <!-- MetisMenu CSS -->

  <link href="../../css/metisMenu.min.css" rel="stylesheet">

  <!-- Timeline CSS -->

  <link href="../../css/timeline.css" rel="stylesheet">

  <!-- Custom CSS -->

  <link href="../../css/startmin.css" rel="stylesheet">

  <!-- Morris Charts CSS -->

  <link href="../../css/morris.css" rel="stylesheet">

  <!-- Custom Fonts -->

  <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

  <!--[if lt IE 9]>

        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

      <![endif]-->

  <!-- jQuery -->

  <script src="../../js/jquery.min.js"></script>

  <!-- Bootstrap Core JavaScript -->

  <script src="../../js/bootstrap.min.js"></script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">

  <!-- DATETIMEPICKER CDNs -->

  <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>



  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>



  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

  <!-- DATETIMEPICKER CDNs -->



  <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />



  <link rel="shortcut icon" href="images/favicon.png" />



  <style>
    label {

      text-align: center;

    }
  </style>



  <!-- Calendar -->

  <script type="text/javascript" src="../../calendar/datepicker.js"></script>

  <link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css" />

  <!-- //Calendar -->



  <!--Clock-->

  <script src="../../js/clock.js" type="text/javascript"></script>

  <!--//Clock-->

  <script>
    $(document).ready(function() {

      startclock();

    });
  </script>



  <!-- SELECTIZE CDNs -->

  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

  <!-- SELECTIZE CDNs -->

  <script>
    if (window.history.replaceState) {

      window.history.replaceState(null, null, window.location.href);

    }
  </script>



  <script>
    $(function() {

      $('#issudt,#lstshipmntdt,#exprdt').datetimepicker({
        format: 'YYYY-MM-DD'
      });

    });
  </script>



  <script>
    $(document).ready(function() {

      $('#matid').selectize({

        sortField: 'text'

      });

    });
  </script>



  <script type="text/javascript">
    $(document).ready(function()

      {

        var max_fieldss = 100; //Maximum input boxes allowed

        var wrappers = $(".input_fields_wraps"); //Fields wrapper

        var add_buttons = $(".add_field_buttons"); //Add button ID

        var x = 1; //initlal text box count

        $(add_buttons).click(function(e) { //on add input button click

          e.preventDefault(); //max input box allowed

          if (x < max_fieldss) { //max input box allowed

            x++;

            $(wrappers).append('<div class="col-lg-12" id="append"><div class="col-lg-4"><div class="form-group"><input type="text" name="txt[]" id="txt" class="form-control" required></div></div><div class="col-lg-2"><button class="btn btn-danger btn-xs " id="remove_field" style="margin-top:3px;">X</button></div>');

            //add input box

          }

        });



        $(wrappers).on("click", "#remove_field", function(e) { //user click on remove text 

          e.preventDefault();

          $(this).closest('#append').remove();



        });

      });
  </script>



  <script>



  </script>



  <!--<style>

  .glyphicon{

    line-height: 0 !important;

  }

</style>-->

</head>

<body>



  <div id="wrapper">

    <!-- Navigation -->

    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

      <?php require_once('../../header.php'); // include Header Portion 
      ?>

      <?php require_once('../../menu.php'); // include Menu Portion 
      ?>

    </nav>



    <div id="page-wrapper">

      <section class="top-sec">

        <div class="row">

          <div class="col-lg-12 col-md-12 col-sm-12">

            <h4 class="page-header alert-success p-3">LC Entry Details</h4>

          </div>

          <!-- /.col-lg-12 -->

        </div>

        <div class="row">

          <div class="col-lg-12 col-md-12 mb-2">

            <a href="lcentrylist.php" class="btn btn-warning btn-xs float-right">Back to List</a>

          </div>

        </div>



        <div class="row">

          <!-- Body Starts Here -->

          <!-- 

                  <span style="float:right;">

                     <button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>

                  </span> -->

          <div class="col-lg-12 col-md-12 col-sm-12">

            <?php

            if (isset($msg)) {
              echo "<b style=color:" . $color . ";>" . $msg . "</b>";
              echo "<br>";
            }

            ?>

            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

              <?php

              if (isset($_GET['id'])) {

                $id = $_GET['id'];

                //echo "id = ".$id;

                $query = mysqli_query($con, "SELECT x.*,y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` 

                           FROM `fin_lce` x

                           LEFT JOIN `fin_lcr` a ON x.`lcrreqnum`=a.`id`

                           LEFT JOIN `prj_supplier` z ON x.`partyid`=z.`id`

                           LEFT JOIN `prj_organisation` y ON x.`orgid`=y.`id`

                           LEFT JOIN `mstr_emp` c ON x.`created_by`= c.`id`

                           WHERE x.`id`='" . $id . "' AND x.`status`='1' ORDER BY x.`id` DESC");

                $fetcheddata = mysqli_fetch_object($query);
              } ?>

              <input type="hidden" name="rcrdid" id="rcrdid" value="<?php if (isset($_GET['id'])) {
                                                                      echo $id;
                                                                    } ?>">



              <div class="col-lg-12">

                <div class="col-lg-4">

                  <div class="form-group">

                    <label for="org">LC Number</label>

                    <input type="text" name="lcnum" id="lcnum" class="form-control" value="<?php if (isset($_GET['id'])) {
                                                                                              echo $fetcheddata->lcnum;
                                                                                            } ?>" placeholder="Enter LC Number..." autocomplete="off">

                  </div>

                </div>

                <div class="col-lg-4">

                  <div class="form-group">

                    <label for="org">Request Number</label>

                    <select name="lcrreqnum" id="lcrreqnum" class="form-control" onchange="change_lcrreqnum();">

                      <?php

                      if (isset($_GET['id'])) {

                        echo "<option value='" . $fetcheddata->lcrreqnum . "' selected='selected' >" . $fetcheddata->lcrno . "</option>";
                      }

                      ?>

                      <option value=""> --- Select RQ No. --- </option>

                      <?php

                      // $sqlqry=mysqli_query($con,"SELECT x.id, x.lcrno FROM `fin_lcr` AS x WHERE x.status='1' AND x.aprv_status='3' AND NOT EXISTS (SELECT lcrreqnum FROM `fin_lce` AS y WHERE y.lcrreqnum = x.id ) ");

                      $sqlqry = mysqli_query($con, "SELECT x.id, x.lcrno FROM `fin_lcr` AS x WHERE x.status='1' AND x.aprv_status='1' ");

                      if ($sqlqry->num_rows > 0) {

                        while ($data = mysqli_fetch_object($sqlqry)) {



                          echo "<option value='" . $data->id . "'>" . $data->lcrno . "</option>";
                        }
                      } else {

                        echo "<option value=''>No Request No. Available</option>";
                      }

                      ?>

                    </select>

                  </div>

                </div>

                <div class="col-lg-4">

                  <div class="form-group">

                    <label for="org">Party</label>

                    <input type="text" name="partynm" id="partynm" class="form-control" placeholder="Party Name Here..." value="<?php if (isset($_GET['id'])) {
                                                                                                                                  echo $fetcheddata->supplier_name;
                                                                                                                                } ?>" readonly>

                    <input type="hidden" name="partyid" id="partyid" value="<?php if (isset($_GET['id'])) {
                                                                              echo $fetcheddata->partyid;
                                                                            } ?>" class="form-control" placeholder="Party ID Here..." readonly>

                  </div>

                </div>

                <div class="col-lg-4">

                  <div class="form-group">

                    <label for="org">Organisation</label>

                    <input type="text" name="orgnm" id="orgnm" value="<?php if (isset($_GET['id'])) {
                                                                        echo $fetcheddata->organisation;
                                                                      } ?>" class="form-control" placeholder="Organisation Name Here..." readonly>

                    <input type="hidden" name="orgid" id="orgid" value="<?php if (isset($_GET['id'])) {
                                                                          echo $fetcheddata->orgid;
                                                                        } ?>" class="form-control" placeholder="Organisation ID Here..." readonly>

                  </div>

                </div>

                <!-- -->

                <div class="col-lg-4">

                  <div class="form-group">

                    <label for="org">Institute Name</label>

                    <select name="issuebank" id="issuebank" class="form-control" onchange="change_issuebank();">

                      <option value="">-- Choose Issuing Bank --</option>

                    </select>

                  </div>

                </div>

                <div class="col-lg-2">

                  <div class="form-group">

                    <label for="org">Limit Type</label>

                    <select name="limit_type" id="limit_type" class="form-control" onchange="change_limittype();">

                      <option value="">--Select Limit Type--</option>

                    </select>

                  </div>

                </div>

                <div class="col-lg-2">

                  <div class="form-group">

                    <label for="org">Account No.</label>

                    <input type="text" name="accnoshow" id="accnoshow" class="form-control" value="<?php

                                                                                                    if (isset($_GET['id'])) {
                                                                                                      echo $fetcheddata->accnum;
                                                                                                    } ?>" placeholder="Account Number Here ...." readonly>

                    <input type="hidden" name="accnoid" id="accnoid" class="form-control" value="<?php

                                                                                                  if (isset($_GET['id'])) {
                                                                                                    echo $fetcheddata->accnoid;
                                                                                                  } ?>" placeholder="Account ID Here ...." readonly>

                  </div>

                </div>

                <div class="col-lg-2">

                  <div class="form-group">

                    <label for="org">Total LC Request Amount</label>

                    <input type="text" name="tot_lcr_amnt" id="tot_lcr_amnt" class="form-control" value="" placeholder="Request Amount Here ...." readonly>

                  </div>

                </div>

                <div class="col-lg-2">

                  <div class="form-group">

                    <label for="org">Processed LC Request Amount</label>

                    <input type="text" name="process_lcr_amnt" id="process_lcr_amnt" class="form-control" value="" placeholder="0.00" readonly>

                  </div>

                </div>

                <div class="col-lg-2">

                  <div class="form-group">

                    <label for="org">Available LC Request Amount</label>

                    <input type="text" name="avail_lcr_amnt" id="avail_lcr_amnt" class="form-control" value="" placeholder="0.00" readonly>

                  </div>

                </div>

                <div class="col-lg-2">

                  <div class="form-group">

                    <label for="org">LC Limit Amount</label>

                    <div class="input-group">

                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                      <input type="text" step="0.01" name="acclmt" id="acclmt" class="form-control" placeholder="0.00" value="<?php

                                                                                                                              if (isset($_GET['id'])) {
                                                                                                                                echo $fetcheddata->amnt;
                                                                                                                              } ?>" autocomplete="off" readonly>

                    </div>

                  </div>

                </div>

                <div class="col-lg-2">

                  <div class="form-group">

                    <label for="org">LC Limit Amount Already Used</label>

                    <div class="input-group">

                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                      <input type="text" step="0.01" name="prvamnt" id="prvamnt" class="form-control" placeholder="0.00" value="<?php

                                                                                                                                if (isset($_GET['id'])) {
                                                                                                                                  echo $fetcheddata->amnt;
                                                                                                                                } ?>" autocomplete="off" readonly>

                    </div>

                  </div>

                </div>

                <div class="col-lg-2">

                  <div class="form-group">

                    <label for="org">LC Limit Processed Amount</label>

                    <div class="input-group">

                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                      <input type="text" step="0.01" name="processed_limit" id="processed_limit" class="form-control" placeholder="0.00" autocomplete="off" value="" readonly>

                    </div>

                  </div>

                </div>

                <div class="col-lg-2">

                  <div class="form-group">

                    <label for="org">Available LC Limit Amount</label>

                    <div class="input-group">

                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                      <input type="text" step="0.01" name="available_limit" id="available_limit" class="form-control" placeholder="0.00" autocomplete="off" value="" readonly>

                    </div>

                  </div>

                </div>

                <div class="col-lg-2">

                  <div class="form-group">

                    <label for="org">Enter Amount</label>

                    <div class="input-group">

                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                      <input type="text" name="amnt" id="amnt" class="form-control" placeholder="0.00" value="<?php

                                                                                                              if (isset($_GET['id'])) {
                                                                                                                if ($fetcheddata->entry_amnt != '0.00') {
                                                                                                                  echo $fetcheddata->entry_amnt;
                                                                                                                } else {
                                                                                                                  echo $fetcheddata->amnt;
                                                                                                                }
                                                                                                              } ?>" onkeypress="return ssd(this, event);" onkeyup=" $('#round_amnt').val(Math.round(this.value)); ">

                      <input type="hidden" name="prev_amnt_enter" id="prev_amnt_enter" class="form-control" value="<?php

                                                                                                                    if (isset($_GET['id'])) {
                                                                                                                      if ($fetcheddata->entry_amnt != '0.00') {
                                                                                                                        echo $fetcheddata->entry_amnt;
                                                                                                                      } else {
                                                                                                                        echo $fetcheddata->amnt;
                                                                                                                      }
                                                                                                                    } ?>">

                    </div>

                  </div>

                </div>

                <div class="col-lg-2">

                  <div class="form-group">

                    <label for="org">Round Amount</label>

                    <div class="input-group">

                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                      <input type="text" name="round_amnt" id="round_amnt" class="form-control" value="<?php

                                                                                                        if (isset($_GET['id'])) {
                                                                                                          echo $fetcheddata->amnt;
                                                                                                        } ?>" readonly>

                    </div>

                  </div>

                </div>

                <div class="col-lg-2">

                  <div class="form-group">

                    <label for="ltr_ctg_nm">Issuing Date :</label>

                    <div class="input-group">

                      <input type="text" name="issudt" placeholder="Select Issuing Date" id="issudt" class="form-control" value="<?php if (isset($_GET['id'])) {
                                                                                                                                    echo $fetcheddata->issudt;
                                                                                                                                  } ?>">

                      <span class="input-group-addon"><i class="fa fa-calendar"></i></span>

                    </div>

                  </div>

                </div>

                <!-- 3rd repeat here -->

                <div class="col-lg-2">

                  <div class="form-group">

                    <label for="ltr_ctg_nm">Last Shipment Date :</label>

                    <div class="input-group">

                      <input type="text" value="<?php if (isset($_GET['id'])) {
                                                  if ($fetcheddata->lstshipmntdt != "0000-00-00") {
                                                    echo $fetcheddata->lstshipmntdt;
                                                  } else {
                                                    echo "";
                                                  }
                                                } ?>" class="form-control" name="lstshipmntdt" placeholder="Select Valid From Date" id="lstshipmntdt">

                      <span class="input-group-addon"><i class="fa fa-calendar"></i></span>

                    </div>

                  </div>

                </div>

                <div class="col-lg-2" id="vldupto">

                  <div class="form-group">

                    <label for="ltr_ctg_nm">Expiry Date :</label>

                    <div class="input-group">

                      <input type="text" name="exprdt" id="exprdt" value="<?php if (isset($_GET['id'])) {
                                                                            if ($fetcheddata->exprdt != "0000-00-00") {
                                                                              echo $fetcheddata->exprdt;
                                                                            } else {
                                                                              echo "";
                                                                            }
                                                                          } ?>" class="form-control" placeholder="Select Valid Upto Date">

                      <span class="input-group-addon"><i class="fa fa-calendar"></i></span>

                    </div>

                  </div>

                </div>

                <div class="col-lg-2">

                  <div class="form-group">

                    <label for="cday">Credit Days</label>

                    <input type="text" name="cday" id="cday" class="form-control" value="" placeholder="Enter Only Numbers ...." autocomplete="off" readonly>

                  </div>

                </div>

                <div class="col-lg-4">

                  <div class="form-group">

                    <label for="LC_attachment">Attachment</label>

                    <input type="file" class="form-control" name="LC_attachment" id="LC_attachment">

                  </div>

                </div>

                <?php

                if (isset($_GET['id'])) {

                  $query_file = mysqli_query($con, "SELECT * FROM fin_lce_amend WHERE lce_id='" . $id . "' ORDER BY id DESC LIMIT 1");

                  $fetch_file = mysqli_fetch_object($query_file);

                ?>

                  <div class="col-lg-2">

                    <div class="form-group">

                      <a href="<?php echo "LC_entry_attach/" . $fetch_file->attachment; ?>" target="_blank"><i class="fa fa-file-image-o" aria-hidden="true" style="font-size:48px;"></i></a>

                      <input type="hidden" name="prev_lc_attach" value="<?php echo $fetch_file->attachment; ?>">

                      <input type="hidden" name="lce_amend_id" value="<?php echo $fetch_file->id; ?>">

                    </div>

                  </div>

                <?php

                }

                ?>

              </div>

              <div class="col-lg-12">

                <input type="submit" name="<?php if (isset($_GET['id'])) {
                                              echo "LCE_update";
                                            } else {
                                              echo "LCE_submit";
                                            } ?>" id="<?php if (isset($_GET['id'])) {
                                                        echo "LCE_update";
                                                      } else {
                                                        echo "LCE_submit";
                                                      } ?>" value="<?php if (isset($_GET['id'])) {
                                                                      echo "UPDATE";
                                                                    } else {
                                                                      echo "SUBMIT";
                                                                    } ?>" class="btn btn-success mr-2" style="float:right;">

              </div>

            </form>

          </div>

          <p style="padding-top:20px;">&nbsp;</p>

          <!-- //Body Ends Here  -->

        </div>

        <!-- /.row -->

      </section>

    </div>

    <!-- /#page-wrapper -->

    <?php require_once('../../footer.php'); ?>

  </div>

  <!-- /#wrapper -->

  <!-- Metis Menu Plugin JavaScript -->

  <script src="../js/metisMenu.min.js"></script>

  <!-- Custom Theme JavaScript -->

  <script src="../js/startmin.js"></script>

  <script type="text/javascript">
    $(document).ready(function() {

      change_lcrreqnum();

      // change_issuebank();

      // change_limittype();

    });



    var getUrlParameter = function getUrlParameter(sParam) {

      var sPageURL = window.location.search.substring(1),

        sURLVariables = sPageURL.split('&'),

        sParameterName,

        i;



      for (i = 0; i < sURLVariables.length; i++) {

        sParameterName = sURLVariables[i].split('=');



        if (sParameterName[0] === sParam) {

          return sParameterName[1] === undefined ? true : decodeURIComponent(sParameterName[1]);

        }

      }

      // return false;

      return '';

    }



    function change_lcrreqnum()

    {

      var reqnumber = $("#lcrreqnum").val();

      var parameter_id = getUrlParameter('id'); //fin_lce primary id

      //alert(parameter_id);  



      if (reqnumber != '')

      {

        $.ajax(

          {

            url: "ajax_LC_Processing/get_lcr_dtls.php",

            data: {
              reqnumber: reqnumber,
              parameter_id: parameter_id
            },

            type: 'POST',

            beforeSend: function() {

              //alert(this.data);return false;

            },

            success: function(hulk)

            {

              var sd = $.trim(hulk);

              var str = sd;

              var orderinfo = str.split("*"); // partynm partyid orgnm orgid issuebank

              document.getElementById("orgid").value = orderinfo[0];

              document.getElementById("orgnm").value = orderinfo[1];

              document.getElementById("partyid").value = orderinfo[2];

              document.getElementById("partynm").value = orderinfo[3];

              $("#issuebank").html(orderinfo[4]);

              document.getElementById("tot_lcr_amnt").value = orderinfo[5];

              document.getElementById("process_lcr_amnt").value = orderinfo[6];

              document.getElementById("avail_lcr_amnt").value = orderinfo[7];

              document.getElementById("cday").value = orderinfo[8];

              change_issuebank();

            }

          });

      } else

      {

        document.getElementById("orgid").value = '';

        document.getElementById("orgnm").value = '';

        document.getElementById("partyid").value = '';

        document.getElementById("partynm").value = '';

        $("#issuebank, #limit_type").html('<option value="">No Records Found<option>');



        document.getElementById("accnoshow").value = '';

        document.getElementById("acclmt").value = '';

        document.getElementById("prvamnt").value = '';

        document.getElementById("available_limit").value = '';



        document.getElementById("tot_lcr_amnt").value = '';

        document.getElementById("process_lcr_amnt").value = '';

        document.getElementById("avail_lcr_amnt").value = '';

        document.getElementById("cday").value = '';

      }

    }



    function change_issuebank()

    {

      var part = $("#issuebank").val(); // e.g., "1#L/SAN44"
      var issue_bnk = part.split('#'); // splits into ["1", "L/SAN44"]
      var issuebank = issue_bnk[0]; // "1"
      var secondValue = issue_bnk[1]; // "L/SAN44" (optional)
      //alert(issuebank);

      var orgid = $("#orgid").val();

      var parameter_id = getUrlParameter('id'); //fin_lce primary id

      if (issuebank != '')

      {

        $.ajax(

          {

            url: "ajax_LC_Processing/get_limittype_dtls.php",

            data: {
              issuebank: issuebank,
              orgid: orgid,
              parameter_id: parameter_id
            },

            type: 'POST',

            beforeSend: function() {

              // alert(this.data);return false;

            },

            success: function(hulk)

            {

              $("#limit_type").html(hulk);

              change_limittype();

            }

          });

      } else

      {

        $("#limit_type").html('<option value="">No Records Found<option>');



        document.getElementById("accnoshow").value = '';

        // document.getElementById("accnoid").value = '';

        document.getElementById("acclmt").value = '';

        document.getElementById("prvamnt").value = '';

        document.getElementById("available_limit").value = '';

        document.getElementById("processed_limit").value = '';

      }

    }



    function change_limittype()

    {


      var issuebank_val = $("#issuebank").val(); // e.g., "1#L/SAN44"
      var parts = issuebank_val.split('#'); // splits into ["1", "L/SAN44"]
      var issuebank = parts[0]; // "1"
      var sanc_id = parts[1]; // "L/SAN44" (optional)

      var orgid = $("#orgid").val();

      var limit_type = $("#limit_type").val();

      var parameter_id = getUrlParameter('id'); //fin_lce primary id
      var rcrdid = $("#rcrdid").val();
      //alert(rcrdid);

      if (limit_type != '')

      {

        $.ajax(

          {

            url: "ajax_LC_Processing/get_lc_limitdetails.php",

            data: {
              issuebank: issuebank,
              orgid: orgid,
              limit_type: limit_type,
              parameter_id: parameter_id,
              sanc_id: sanc_id,
              rcrdid: rcrdid
            },

            type: 'POST',

            beforeSend: function() {

              // alert(this.data);return false;

            },

            success: function(hulk)

            {

              var sd = $.trim(hulk);

              var str = sd;

              var acc = str.split("*");

              //alert(str);

              document.getElementById("accnoshow").value = acc[0];

              // document.getElementById("accnoid").value = acc[1];  // acclmt  prvamnt

              document.getElementById("acclmt").value = acc[1];

              document.getElementById("prvamnt").value = acc[2];

              document.getElementById("available_limit").value = acc[3];

              document.getElementById("processed_limit").value = acc[4];

            }

          });

      } else

      {

        document.getElementById("accnoshow").value = '';

        // document.getElementById("accnoid").value = '';

        document.getElementById("acclmt").value = '';

        document.getElementById("prvamnt").value = '';

        document.getElementById("available_limit").value = '';

        document.getElementById("processed_limit").value = '';

      }

    }



    function ssd(txt, evt)

    {

      var charCode = (evt.which) ? evt.which : evt.keyCode;

      if (charCode == 46) {

        //Check if the text already contains the . character

        if (txt.value.indexOf('.') === -1) {

          return true;

        } else {

          return false;

        }

      } else {



        if (charCode > 31 && (charCode < 48 || charCode > 57))

          return false;

      }

      return true;

    }



    $(function() {

      $("#reqnum").chosen();

      $("#lcrreqnum").chosen();

      $("#perpose").chosen();

      $("").chosen();

      $("#pr_id").chosen();

    });



    function isNumberKey(evt) {

      var charCode = (evt.which) ? evt.which : evt.keyCode

      return !(charCode > 31 && (charCode < 48 || charCode > 57));

    }
  </script>



  <script>
    $(document).ready(function() {



      // party pr_id cday esd eed

      $("#LCE_submit").click(function() {

        var error = 0;

        var lcnum = $("#lcnum").val();

        var lcrreqnum = $("#lcrreqnum").val();

        var partynm = $("#partynm").val();

        var orgnm = $("#orgnm").val();

        var issuebank = $("#issuebank").val();

        var accno = $("#accno").val();

        var issudt = $("#issudt").val();

        var lstshipmntdt = $("#lstshipmntdt").val();

        var exprdt = $("#exprdt").val();

        var cday = $("#cday").val();

        var acclmt = $("#acclmt").val();



        var amnt = $("#amnt").val();


        var available_limit = parseFloat($("#available_limit").val());



        var limit_type = $("#limit_type").val();



        var tot_lcr_amnt = parseFloat($("#tot_lcr_amnt").val());

        var avail_lcr_amnt = parseFloat($("#avail_lcr_amnt").val());

        if (amnt != '' || amnt != 0) {
          var round_amnt = parseFloat($("#round_amnt").val());
          if (round_amnt >= avail_lcr_amnt + 1) {
            error += 1;
            $("#amnt").css('background', '#f900002b');

            $("#amnt").css('border', '1px solid red');
            $("#avail_lcr_amnt").css('border', '1px solid red');
            alert("Entered Amount should be less than or equal to Available LC Request Amount");
          } else if (round_amnt >= available_limit + 1) {
            error += 1;
            $("#amnt").css('background', '#f900002b');

            $("#amnt").css('border', '1px solid red');
            $("#available_limit").css('border', '1px solid red');
            alert("Entered Amount should be less than or equal to Available LC Limit Amount");
          } else {

          }

        }

        if (lcnum == '')

        {

          error += 1;

          $("#lcnum").css('border', '1px solid red');

        } else

        {

          $("#lcnum").css('border', '1px solid green');

        }



        if (lcrreqnum == '')

        {

          error += 1;

          $("#lcrreqnum_chosen").css('border', '1px solid red');

        } else

        {

          $("#lcrreqnum_chosen").css('border', '1px solid green');

        }



        if (issuebank == '')

        {

          error += 1;

          $("#issuebank").css('border', '1px solid red');

        } else

        {

          $("#issuebank").css('border', '1px solid green');

        }



        if (limit_type == '')

        {

          error += 1;

          $("#limit_type").css('border', '1px solid red');

        } else

        {

          $("#limit_type").css('border', '1px solid green');

        }



        if (amnt == '')

        {

          error += 1;

          $("#amnt").css('border', '1px solid red');

        } else

        {
          var amnt_rnd = Math.round(amnt);
          var available_limit_rnd = Math.round(available_limit);
          var avail_lcr_amnt_rnd = Math.round(avail_lcr_amnt);


          if ((parseFloat(amnt) <= parseFloat(available_limit)) || (parseFloat(amnt) <= parseFloat(available_limit_rnd)))

          {

            $("#amnt").css('background', '#0080000f');

            $("#amnt").css('border', '1px solid green');

          } else

          {

            error += 1;

            $("#amnt").css('background', '#f900002b');

            $("#amnt").css('border', '1px solid red');

            alert("Entered Amount should be less than or equal to or round LC Request Available Limit");

          }



          if ((parseFloat(amnt) <= parseFloat(avail_lcr_amnt)) || (parseFloat(amnt) <= parseFloat(avail_lcr_amnt_rnd)))

          {

            $("#amnt").css('background', '#0080000f');

            $("#amnt").css('border', '1px solid green');

          } else

          {

            error += 1;

            $("#amnt").css('background', '#f900002b');

            $("#amnt").css('border', '1px solid red');

            alert("Entered Amount should be less than LC Request Amount");

          }

        }



        if (accno == '')

        {

          error += 1;

          $("#accno").css('border', '1px solid red');

        } else

        {

          $("#accno").css('border', '1px solid green');

        }



        if (issudt == '')

        {

          error += 1;

          $("#issudt").css('border', '1px solid red');

        } else

        {

          $("#issudt").css('border', '1px solid green');

        }



        if (lstshipmntdt == '')

        {

          error += 1;

          $("#lstshipmntdt").css('border', '1px solid red');

        } else

        {

          $("#lstshipmntdt").css('border', '1px solid green');

        }



        if (exprdt == '')

        {

          error += 1;

          $("#exprdt").css('border', '1px solid red');

        } else

        {

          $("#exprdt").css('border', '1px solid green');

        }



        if (cday == '')

        {

          error += 1;

          $("#cday").css('border', '1px solid red');

        } else

        {

          $("#cday").css('border', '1px solid green');

        }



        if (error > 0)

        {

          return false;

        } else

        {

          return true;

        }



      });



      $("#LCE_update").click(function() {

        var error = 0;

        var lcnum = $("#lcnum").val();

        var lcrreqnum = $("#lcrreqnum").val();

        var partynm = $("#partynm").val();

        var orgnm = $("#orgnm").val();

        var issuebank = $("#issuebank").val();

        var accno = $("#accno").val();

        var issudt = $("#issudt").val();

        var lstshipmntdt = $("#lstshipmntdt").val();

        var exprdt = $("#exprdt").val();

        var cday = $("#cday").val();

        var acclmt = $("#acclmt").val();



        var amnt = $("#amnt").val();



        var available_limit = parseFloat($("#available_limit").val());

        var processed_limit = parseFloat($("#processed_limit").val());



        var prev_amnt_enter = parseFloat($("#prev_amnt_enter").val());

        var avail_lcr_amnt = parseFloat($("#avail_lcr_amnt").val());

        if (amnt != '' || amnt != 0) {
          var round_amnt = parseFloat($("#round_amnt").val());
          if (round_amnt >= avail_lcr_amnt + 1) {
            error += 1;
            $("#amnt").css('background', '#f900002b');

            $("#amnt").css('border', '1px solid red');
            $("#avail_lcr_amnt").css('border', '1px solid red');
            alert("Entered Amount should be less than or equal to Available LC Request Amount");
          } else if (round_amnt >= available_limit + 1) {
            error += 1;
            $("#amnt").css('background', '#f900002b');

            $("#amnt").css('border', '1px solid red');
            $("#available_limit").css('border', '1px solid red');
            alert("Entered Amount should be less than or equal to Available LC Limit Amount");
          } else {

          }

        }

        var limit_type = $("#limit_type").val();



        if (lcnum == '')

        {

          error += 1;

          $("#lcnum").css('border', '1px solid red');

        } else

        {

          $("#lcnum").css('border', '1px solid green');

        }



        if (lcrreqnum == '')

        {

          error += 1;

          $("#lcrreqnum_chosen").css('border', '1px solid red');

        } else

        {

          $("#lcrreqnum_chosen").css('border', '1px solid green');

        }



        if (issuebank == '')

        {

          error += 1;

          $("#issuebank").css('border', '1px solid red');

        } else

        {

          $("#issuebank").css('border', '1px solid green');

        }



        if (limit_type == '')

        {

          error += 1;

          $("#limit_type").css('border', '1px solid red');

        } else

        {

          $("#limit_type").css('border', '1px solid green');

        }



        if (amnt == '')

        {

          error += 1;

          $("#amnt").css('border', '1px solid red');

        } else

        {

          var amnt_rnd = Math.round(amnt);
          var available_limit_rnd = Math.round(available_limit);
          var avail_lcr_amnt_rnd = Math.round(avail_lcr_amnt);

          let check_amount = parseFloat(processed_limit) + parseFloat(available_limit);



          if (parseFloat(amnt) <= parseFloat(check_amount))

          {

            $("#amnt").css('background', '#0080000f');

            $("#amnt").css('border', '1px solid green');

          } else

          {

            error += 1;

            $("#amnt").css('background', '#f900002b');

            $("#amnt").css('border', '1px solid red');

            alert("Entered Amount should be less than or equal to Available");

          }



          if ((parseFloat(amnt) - parseFloat(prev_amnt_enter) <= parseFloat(avail_lcr_amnt)) || (parseFloat(amnt) - parseFloat(prev_amnt_enter) <= parseFloat(avail_lcr_amnt_rnd)))

          {

            $("#amnt").css('background', '#0080000f');

            $("#amnt").css('border', '1px solid green');

          } else

          {

            error += 1;

            $("#amnt").css('background', '#f900002b');

            $("#amnt").css('border', '1px solid red');

            alert("Entered Amount should not Exceed LC Request Request Amount");

          }

        }



        if (accno == '')

        {

          error += 1;

          $("#accno").css('border', '1px solid red');

        } else

        {

          $("#accno").css('border', '1px solid green');

        }



        if (issudt == '')

        {

          error += 1;

          $("#issudt").css('border', '1px solid red');

        } else

        {

          $("#issudt").css('border', '1px solid green');

        }



        if (lstshipmntdt == '')

        {

          error += 1;

          $("#lstshipmntdt").css('border', '1px solid red');

        } else

        {

          $("#lstshipmntdt").css('border', '1px solid green');

        }



        if (exprdt == '')

        {

          error += 1;

          $("#exprdt").css('border', '1px solid red');

        } else

        {

          $("#exprdt").css('border', '1px solid green');

        }



        if (cday == '')

        {

          error += 1;

          $("#cday").css('border', '1px solid red');

        } else

        {

          $("#cday").css('border', '1px solid green');

        }



        if (error > 0)

        {

          return false;

        } else

        {

          return true;

        }



      });



    });
  </script>



</body>

</html>