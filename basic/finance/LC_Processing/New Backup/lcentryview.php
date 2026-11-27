<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');
include_once("../../erp_reports/all_activity/function.php");
?>
<?php
$todaydate = date("Y-m-d");
$first_approver = array('43'); //samarendra (1st)
$second_approver = array('584'); //prabodh (2nd)

$first_do_cancel = array('20'); //rohit (1st)
$second_cancel_approve = array('1'); //k.k (1st)

$url = SITE_URL . '/basic/finance';
?>

<!-- 
::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcentryview.php <self page name>
# About Page: This page is used for viewing LC Entry.
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-09-08 <page creation date>
# Modification By:  <who recently modified this page>
# Modification Date:  <page modification date>
# Linked Page(s): lcentrylist.php, get_lcr_dtls.php  <pages name that link with this page>
# Database Tables: mstr_emp , fin_lce ,fin_lce_aprv ,fin_lce_aprv, fin_lce ,fin_lcr ,prj_organisation, fin_bank,mstr_emp <tables name that link with this page>
-->
<?php
$id = $_GET['id'];
$query = mysqli_query($con, "SELECT x.*,y.`organisation`,
    CASE 
        WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name`
        WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name`
        END AS party_name,a.`lcrno`,c.`fullname`
    FROM `fin_lce` x LEFT JOIN `fin_lcr` a ON x.`lcrreqnum` = a.`id`
    LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND a.`purpose` = 'Supplier'
    LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND a.`purpose` = 'Vendor'
    LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id`
    LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id`
    WHERE x.`id` = '" . $id . "' ORDER BY x.`id` DESC");
$fetch = mysqli_fetch_object($query); ?>
<?php

/*       Activity  |  Santosh      */
$module          = "Finance";
$sub_module      = "LC Processing";
$sub_sub_module  = "LC Entry";
$sub_sub_module2 = "View Details";
$ip_address      = $_SERVER['REMOTE_ADDR'];

if (isset($_POST['submit'])) // Add query      
{
  $id = $_GET['id'];
  $dolrpyrqid = $id;
  $modify_by = $_SESSION['ERP_SESS_ID'];
  $dt = date("Y-m-d H:i:s");
  // $spfydt = date('Y-m-d',strtotime($_POST['spfydt']));
  $msge = mysqli_real_escape_string($con, $_POST['msg']);
  $apsts = mysqli_real_escape_string($con, $_POST['apsts']);

  if ($apsts == 'Approve') {
    if (in_array($_SESSION['ERP_SESS_ID'], $first_approver)) {
      $aprv_status = '1';
      $status = '1';
      $sts_dtls   = "Approved"; // put action status details
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $second_approver)) {
      $aprv_status = '2';
      $status = '1';
      $sts_dtls   = "Final Approved"; // put action status details
    }

    $msg = "LC Entry Approved Successfully ...";
  }

  if ($apsts == 'Recheck') {
    if (in_array($_SESSION['ERP_SESS_ID'], $first_approver)) {
      $aprv_status = '3';
      $status = '1';
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $second_approver)) {
      $aprv_status = '4';
      $status = '1';
    }

    $msg = "LC Entry Recheck Successfully ...";
    $sts_dtls   = "Rechecked"; // put action status details
  }

  if ($apsts == 'Reject') {
    if (in_array($_SESSION['ERP_SESS_ID'], $first_approver)) {
      $aprv_status = '5';
      $status = '1';
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $second_approver)) {
      $aprv_status = '6';
      $status = '1';
    }

    $msg = "LC Entry Rejected Successfully ...";
    $sts_dtls   = "Rejected"; // put action status details
  }

  if ($apsts == 'Cancel') {
    if (in_array($_SESSION['ERP_SESS_ID'], $first_do_cancel)) {
      $aprv_status = '7';
      $status = '1';
    }

    if (in_array($_SESSION['ERP_SESS_ID'], $second_cancel_approve)) {
      $get_invoice = mysqli_query($con, "SELECT LC_Asgn.lcnumid, lcasgn_dtls.*
                          FROM fin_lcasgn AS LC_Asgn 
                          LEFT JOIN fin_lcasgn_dtls AS lcasgn_dtls ON LC_Asgn.id = lcasgn_dtls.lcasgnid
                          WHERE LC_Asgn.lcnumid='" . $id . "' ");

      foreach ($get_invoice as $key => $value) {
        $updt_invoice = mysqli_query($con, "UPDATE fin_lcasgn_dtls SET rcrdstatus='2' WHERE id='" . $value['id'] . "' ");
      }

      $aprv_status = '8';
      $status = '2';
    }

    $msg = "LC Entry Cancelled Successfully ...";
    $sts_dtls   = "Canceled"; // put action status details
  }

  if ($aprv_status == '1') {
    $apprver_id = "584";
    $msg_type = " is pending for second stage approval";
  } elseif ($aprv_status == '2') {
    $apprver_id = $fetch->created_by;
    $msg_type = " is approved by " . $_SESSION['ERP_SESS_FULLNAME'];
  } elseif ($aprv_status == '3') {
    $apprver_id = $fetch->created_by;
    $msg_type = " is rechecked by " . $_SESSION['ERP_SESS_FULLNAME'];
  } elseif ($aprv_status == '4') {
    $apprver_id = $fetch->created_by;
    $msg_type = " is rechecked by " . $_SESSION['ERP_SESS_FULLNAME'];
  } elseif ($aprv_status == '5') {
    $apprver_id = $fetch->created_by;
    $msg_type = " is reject by " . $_SESSION['ERP_SESS_FULLNAME'];
  } elseif ($aprv_status == '6') {
    $apprver_id = $fetch->created_by;
    $msg_type = " is reject by " . $_SESSION['ERP_SESS_FULLNAME'];
  } elseif ($aprv_status == '7') {
    $apprver_id = "1";
    $msg_type = " is cancelled by " . $_SESSION['ERP_SESS_FULLNAME'];
  } elseif ($aprv_status == '8') {
    $apprver_id = $fetch->created_by;
    $msg_type = " is cancelled by " . $_SESSION['ERP_SESS_FULLNAME'];
  }
  $insertsql = mysqli_query($con, "INSERT INTO fin_lce_aprv (lce_id,aprvr_stg,aprvr_id,msg,updated_on) VALUES ('$id','$aprv_status','$modify_by','$msge','$dt')");
  $updatesql = mysqli_query($con, "UPDATE fin_lce SET aprv_status='$aprv_status', status='$status' WHERE id='$id' ");
  $notmsg = $fetch->lcrno . " LC entry request of Rs. " . $fetch->amnt . " issued to " . $fetch->party_name . $msg_type;
  sendWfnotification($con, $notmsg, $id, "LC Entry", $fetch->lcrno, $fetch->amnt, $apprver_id, "finance/LC_Processing/lcentrylist.php", $modify_by);

  /*       Activity  |  Santosh      */
  $module_dtls     = "finance/LC_Processing/lcentryview.php?id=" . $id;
  $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $modify_by, $sub_sub_module, $sub_sub_module2);

  header("Location: " . $url . "/LC_Processing/lcentryview.php");
}

if (isset($_POST['amend'])) // Add query      
{
  $id = $_GET['id'];
  $modify_by = $_SESSION['ERP_SESS_ID'];
  $dt = date("Y-m-d H:i:s");
  $lcname = mysqli_real_escape_string($con, $_POST['lcname']);
  $issudt = date('Y-m-d', strtotime($_POST['issudt']));
  $lstshipmntdt = date('Y-m-d', strtotime($_POST['lstshipmntdt']));
  $exprdt = date('Y-m-d', strtotime($_POST['exprdt']));
  $cday = mysqli_real_escape_string($con, $_POST['credit_days']);
  $msge = mysqli_real_escape_string($con, $_POST['msg']);

  $LC_attch = $lcname . "-" . date('d-s') . "-" . $_FILES['LC_attach']['name'];
  $path = "LC_entry_attach/" . $LC_attch;
  $isUploaded = move_uploaded_file($_FILES["LC_attach"]["tmp_name"], $path);
  // $status= mysqli_real_escape_string($con, $_POST['status']);

  if ($todaydate < $exprdt) {
    $insertsql = mysqli_query($con, "INSERT INTO fin_lce_aprv (lce_id,aprvr_stg,aprvr_id,dt,msg,type) VALUES ('$id','0','$modify_by','$todaydate','$msge','Amend') ");

    $insert_amndhistry = mysqli_query($con, "INSERT INTO fin_lce_amend (lce_id,expiry_date,last_shipment_dt,cdays,attachment,amend_by) VALUES ('$id','$exprdt','$lstshipmntdt','$cday','$LC_attch','$modify_by') ");

    $updatesql = mysqli_query($con, "UPDATE fin_lce SET issudt = '$issudt' ,lstshipmntdt = '$lstshipmntdt' ,exprdt = '$exprdt', cday='$cday', aprv_status='0'  WHERE id='$id' ");

    /*if($status!='1')
    {
      $updatesql=mysqli_query($con,"UPDATE fin_lce SET aprv_status='0',issudt = '$issudt' ,lstshipmntdt = '$lstshipmntdt' ,exprdt = '$exprdt'  WHERE id='$id'");
    }  */
    $msg = "LC Entry Amendment done Successfully ...";
    header("Location: " . $url . "/LC_Processing/lcentrylist.php");

    $notmsg = $fetch->lcrno . " LC entry request of Rs. " . $fetch->amnt . " issued to " . $fetch->party_name . " is pending for first stage approval";
    sendWfnotification($con, $notmsg, $id, "LC Request Ammend", $lcrn_data->lcrno, $amnt, "43", "finance/LC_Processing/lcentrylist.php", $modify_by);

    /*       Activity  |  Santosh      */
    $sts_dtls        = "Amendment"; // put action status details
    $module_dtls     = "finance/LC_Processing/lcentryview.php?id=" . $id;
    $storeActivity   = storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $modify_by, $sub_sub_module, $sub_sub_module2);
  } else {
    $errmsg = "Kindly check Expire Date .\n Expire Date must be ahead of Today's Date for amendment...";
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LC ENTRY : Suryam Group</title>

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
  <!--Choosen typing select style-->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">


  <script>
    $(function() {
      $('#issudt,#lstshipmntdt,#exprdt,#spfydt').datetimepicker({
        format: 'YYYY-MM-DD'
      });
    });
  </script>

</head>

<body>
  <div id="wrapper">
    <!-- Navigation -->
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
      <?php require_once('../../header.php'); // include Header Portion 
      ?>
      <?php require_once('../../menu.php'); // include Menu Portion 
      ?>
    </nav>

    <div id="page-wrapper">
      <div class="row">
        <div class="col-lg-12">
          <h4 class="page-header">View Details</h4>
        </div><!-- 
                      <?php //if(isset($msg)) { echo $msg; } 
                      ?> -->
      </div>
      <!-- /.row -->
      <div class="row">
        <?php
        if (isset($msg)) {
          echo "<i style='color:#33D15B;'>" . $msg . "</i>";
          $msg = '';

          echo "<script>
                                window.location.href = 'lcentrylist.php';
                              </script>";
        }
        ?>

        <?php if (isset($errmsg)) {
          echo "<h5><i style=color:red;><b>" . $errmsg . "</b></i></h5>";
        } ?>
        <span style="float:right;">
          <?php if (isset($msg) || isset($errmsg)) { ?>
            <!--<button onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>-->
            <a href="lcentrylist.php" class="btn btn-warning btn-xs float-right">Back to List</a>
          <?php } else if (isset($_GET['pndpg']) && $_GET['pndpg'] == 'pndpg') { ?>
            <a href="<?php echo SITE_URL; ?>/basic/finance/LC_Processing/lc_pending/lc_Entry_list_apvl.php?tab_t=approve_pending_list" class="btn btn-warning btn-xs float-right">Back to List</a>
          <?php } else { ?>
            <a href="lcentrylist.php" class="btn btn-warning btn-xs float-right">Back to List</a>
          <?php } ?>
        </span>

        <div class="col-lg-12">
          <legend>
            <h5>
              <font size="3"><b>Basic Info:-</b></font>
            </h5>
          </legend>
          <div class="panel-body">
            <div class="table-responsive">
              <div class="col-lg-12">

                <h5>
                  <font size="3"><b><?php echo $fetch->organisation; ?></b></font>
                </h5>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Created By :</label>
                    <?php echo $fetch->fullname; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Entry Date :</label>
                    <?php echo date('d-m-Y', strtotime($fetch->dt)); ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>LC Number :</label>
                    <?php echo $fetch->lcnum; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Request Number :</label>
                    <?php echo $fetch->lcrreqnum; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Party :</label>
                    <?php echo $fetch->party_name; ?>
                  </div>
                </div>
                <?php
                $deptmntqry = mysqli_query($con, "SELECT DISTINCT x.id AS lc_limit_id, x.`orgid`, x.sanctionID, x.sanc_id_name, z.`org_id`, z.sanc_id, z.fin_inst_type, z.bank_nbfc_id 
                          FROM `fin_lclimit` x
                          LEFT JOIN `fin_loan_sanction` z ON (x.sanctionID=z.id AND x.orgid=z.org_id)
                          WHERE  x.`orgid`='" . $fetch->orgid . "' AND x.`id`='" . $fetch->issuebank . "' AND x.`status`='1' AND z.`status`='1' ORDER BY x.`id` DESC");
                $data = mysqli_fetch_object($deptmntqry);
                if ($data->fin_inst_type == 'NBFC/Others') {
                  $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`=" . $data->bank_nbfc_id . " AND `status`='1'");
                  $gtnbfc = mysqli_fetch_object($nbfcqr);

                  $bank_nbfc = $gtnbfc->nbfcname;
                  $bank_nbfc_id = $gtnbfc->id;
                }

                if ($data->fin_inst_type == 'Bank') {
                  $bnknameqry = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id`=" . $data->bank_nbfc_id);
                  $getbnkname = mysqli_fetch_object($bnknameqry);

                  $bank_nbfc = $getbnkname->bankname;
                  $bank_nbfc_id = $getbnkname->id;
                }
                ?>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Issuing Bank :</label>
                    <?php echo $bank_nbfc; ?>
                  </div>
                </div>
                <?php
                //get account no.
                $lclimit_type = mysqli_query($con, "SELECT * FROM `lclimitentry_type`  WHERE `limits`='" . $fetch->limits_type . "' AND `fin_lclimit_id`='" . $fetch->issuebank . "' ");
                if ($lclimit_type->num_rows > 0) {
                  $row_lclimit_type = mysqli_fetch_object($lclimit_type);
                  // echo "<pre>";print_r($row_lclimit_type );

                  if ($row_lclimit_type->account_no != '') {
                    $account_name = '';
                    $account_no = $row_lclimit_type->account_no;
                  } else {
                    $bank_account = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE orgid='" . $fetch->orgid . "' AND id='" . $row_lclimit_type->fin_bankacc_id . "' AND `status`='1' ORDER BY `accnm` ASC");
                    $getbnk_acc = mysqli_fetch_object($bank_account);
                    $account_name = "(" . $getbnk_acc->accnm . ")";
                    $account_no = $getbnk_acc->accntnum;
                  }
                }
                ?>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Account Number :</label>
                    <?php echo $account_no . $account_name; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Amount :</label>
                    <?php echo $fetch->amnt; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Issuing Date :</label>
                    <?php echo date('d-m-Y', strtotime($fetch->issudt)); ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Last Shipment Date :</label>
                    <?php echo date('d-m-Y', strtotime($fetch->lstshipmntdt)); ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Expiry Date :</label>
                    <?php echo date('d-m-Y', strtotime($fetch->exprdt)); ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Credit Days :</label>
                    <?php echo $fetch->cday; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Limit Type :</label>
                    <?php echo $fetch->limits_type; ?>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Attachment:</label>
                    <?php
                    $query_file = mysqli_query($con, "SELECT * FROM fin_lce_amend WHERE lce_id='" . $_GET['id'] . "' ORDER BY id ASC LIMIT 1");
                    $fetch_file = mysqli_fetch_object($query_file);
                    ?>
                    <a href="<?php echo "LC_entry_attach/" . $fetch_file->attachment; ?>" target="_blank"><i class="fa fa-file-image-o" aria-hidden="true" style="font-size:48px;"></i></a>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Status :</label>
                    <?php $aprvstatus = $fetch->aprv_status;
                    if ($fetch->aprv_status == '0') {
                      $status = 'Raised';
                      $color = 'color:brown';
                    }

                    if ($fetch->aprv_status == '1') {
                      $status = '1st Stage Approved';
                      $color = 'color:blue';
                    }

                    if ($fetch->aprv_status == '2') {
                      $status = '2nd Stage Approved';
                      $color = 'color:#07cb1e';
                    }

                    if ($fetch->aprv_status == '3') {
                      $status = '1st Stage Recheck';
                      $color = 'color:green';
                    }

                    if ($fetch->aprv_status == '4') {
                      $status = '2nd Stage Recheck';
                      $color = 'color:#ff8100';
                    }

                    if ($fetch->aprv_status == '5') {
                      $status = '1st Stage Rejected';
                      $color = 'color:#ff8100';
                    }

                    if ($fetch->aprv_status == '6') {
                      $status = '2nd Stage Rejected';
                      $color = 'color:#ff8100';
                    }

                    if ($fetch->aprv_status == '7') {
                      $status = 'Raise to Cancel LC';
                      $color = 'color:#ff005e';
                    }

                    if ($fetch->aprv_status == '8') {
                      $status = '2nd Stage Cancelled';
                      $color = 'color:#ff005e';
                    }

                    echo  '<span style=' . $color . '><b>' . $status . '</b></span>';
                    ?>
                  </div>
                </div>
              </div>
            </div>

            <legend>
              <h5><b>Approval Details: </b></h5>
            </legend>
            <table class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>Action</th>
                  <th>Actions By</th>
                  <th>Actions On</th>
                  <th>Message</th>
                  <th>Type</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $ttlpramnt = 0;
                $sqlquery = mysqli_query($con, "SELECT x.*,y.`fullname` 
                                    FROM `fin_lce_aprv` x
                                    LEFT JOIN `mstr_emp` y  ON x.`aprvr_id`=y.`id`
                                    WHERE  x.`lce_id`='" . $id . "' order by x.`id` ASC");
                $cntdt = mysqli_num_rows($sqlquery);
                if ($cntdt > 0) {
                  while ($data = mysqli_fetch_object($sqlquery)) { ?>
                    <tr>
                      <td>
                        <?php
                        if ($data->aprvr_stg == '0') {
                          $status = 'Raised';
                          $color = 'color:brown';
                        }

                        if ($data->aprvr_stg == '1') {
                          $status = '1st Stage Approved';
                          $color = 'color:blue';
                        }

                        if ($data->aprvr_stg == '2') {
                          $status = '2nd Stage Approved';
                          $color = 'color:#07cb1e';
                        }

                        if ($data->aprvr_stg == '3') {
                          $status = '1st Stage Recheck';
                          $color = 'color:green';
                        }

                        if ($data->aprvr_stg == '4') {
                          $status = '2nd Stage Recheck';
                          $color = 'color:#ff8100';
                        }

                        if ($data->aprvr_stg == '5') {
                          $status = '1st Stage Rejected';
                          $color = 'color:#ff8100';
                        }

                        if ($data->aprvr_stg == '6') {
                          $status = '2nd Stage Rejected';
                          $color = 'color:#ff8100';
                        }

                        if ($data->aprvr_stg == '7') {
                          $status = 'Raise to Cancel LC';
                          $color = 'color:#ff005e';
                        }

                        if ($data->aprvr_stg == '8') {
                          $status = '2nd Stage Cancelled';
                          $color = 'color:#ff005e';
                        }

                        echo  '<span style=' . $color . '><b>' . $status . '</b></span>';
                        ?>
                      </td>
                      <td><?php echo $data->fullname; ?></td>
                      <td><?php echo date('d-m-Y', strtotime($data->dt)); ?></td>
                      <td><?php echo $data->msg; ?></td>
                      <td style="color: #f17a00;font-weight: bold;letter-spacing: 1px;"><?php echo $data->type; ?></td>
                    </tr>
                  <?php  }
                } else { ?>
                  <tr>
                    <td colspan='4'>No Records Found</td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>

            <!-- Amendment Detail -->
            <?php
            $i = 0;
            $sql_amend_count = mysqli_query($con, "SELECT COUNT(*) AS lce_amend_count FROM `fin_lce_amend` WHERE `lce_id`='" . $_GET['id'] . "' ");
            $res_amend_count = mysqli_fetch_object($sql_amend_count);

            $limit = ($res_amend_count->lce_amend_count) - 1;

            $sql_amend = mysqli_query($con, "SELECT x.*, y.`fullname` 
                                      FROM `fin_lce_amend` x
                                      LEFT JOIN `mstr_emp` y  ON x.`amend_by`=y.`id`
                                      WHERE  x.`lce_id`='" . $_GET['id'] . "' order by x.`id` DESC LIMIT " . $limit . " "); //get all row except first
            if ($sql_amend->num_rows > 0) {
            ?>
              <legend>
                <h5><b>Amendment Details: </b></h5>
              </legend>
              <table class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th>Sl No.</th>
                    <th>Expiry Date:</th>
                    <th>Last Shipment Date</th>
                    <th>Credit Days</th>
                    <th>Attachment</th>
                    <th>Amend By</th>
                    <th>Created On</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  while ($data_amend = mysqli_fetch_object($sql_amend)) {
                    $i++;
                  ?>
                    <tr>
                      <td><?= $i; ?></td>
                      <td><?= date('d-m-Y', strtotime($data_amend->expiry_date)); ?></td>
                      <td><?= date('d-m-Y', strtotime($data_amend->last_shipment_dt)); ?></td>
                      <td><?= $data_amend->cdays; ?></td>
                      <td><?= '<a target="_blank" href="' . $url . '/LC_Processing/LC_entry_attach/' . $data_amend->attachment . '">Attachment</a>'; ?></td>
                      <td><?= $data_amend->fullname; ?></td>
                      <td><?= date('d-m-Y', strtotime($data_amend->created_date)); ?></td>
                    </tr>
                  <?php
                  }
                  ?>
                </tbody>
              </table>
            <?php
            }
            ?>



            <!-- Amendment Update -->
            <?php if ($fetch->aprv_status == '2' && isset($_GET['amend'])) {
            ?>
              <form name="Amendform" method="POST" class="forms-sample" enctype="multipart/form-data">
                <legend>
                  <h5><b>Amendment LC Entry :</b></h5>
                </legend>

                <input type="hidden" name="lcname" value="<?php echo $fetch->lcnum; ?>">

                <div class="col-lg-12">
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="ltr_ctg_nm">Issuing Date :</label>
                      <div class="input-group">
                        <input type="text" name="issudt" placeholder="Select Issuing Date" id="issudt" class="form-control" value="" autocomplete="off">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                      </div>
                    </div>
                  </div>
                  <!-- 3rd repeat here -->

                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="ltr_ctg_nm">Last Shipment Date :</label>
                      <div class="input-group">
                        <input type="text" class="form-control" name="lstshipmntdt" placeholder="Select Valid From Date" id="lstshipmntdt" value="" autocomplete="off">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-3" id="vldupto">
                    <div class="form-group">
                      <label for="ltr_ctg_nm">Expiry Date :</label>
                      <div class="input-group">
                        <input type="text" name="exprdt" id="exprdt" class="form-control" placeholder="Select Valid Upto Date" value="" autocomplete="off">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-3" id="vldupto">
                    <div class="form-group">
                      <label for="ltr_ctg_nm">Credit Days :</label>
                      <input type="text" name="credit_days" id="credit_days" class="form-control" placeholder="Enter Credit Days" value="" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="ltr_ctg_nm">Attachment :</label>
                      <input type="file" name="LC_attach" id="LC_attach" class="form-control">
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="ltr_ctg_nm">Remarks :</label>
                      <textarea name="msg" id="msg" class="form-control" rows="1" cols="40" placeholder="Remarks/Reason Here" style="resize:none" required></textarea>
                      <!--   <input type="hidden" name="status" id="status"  class="form-control" placeholder="status here..." value="" autocomplete="off"> -->
                    </div>
                  </div>
                  <div class="col-lg-2">
                    <div class="form-group">
                      <input type="submit" name="amend" id="amend" value="AMEND" class="btn btn-primary" style="margin-top:20px">
                    </div>
                  </div>
                </div>
              </form>
            <?php
            }
            ?>

            <?php if (($fetch->aprv_status == '0' && in_array($_SESSION['ERP_SESS_ID'], $first_approver))) {
            ?>
              <form name="form" method="POST" class="forms-sample">
                <legend>
                  <h5><b>Update LC entry Status:</b></h5>
                </legend>
                <div class="col-lg-12">
                  <fieldset>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="ltr_ctg_nm">Update Status :</label>
                        <select class="form-control" name="apsts" id="apsts">
                          <option value="">---SELECT STATUS---</option>
                          <option value="Approve">Approve</option>
                          <option value="Recheck">Recheck</option>
                          <option value="Reject">Reject</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="ltr_ctg_nm">Add Message :</label>
                        <textarea name="msg" id="msg" class="form-control" rows="1" cols="40" placeholder="Reason / Description Here" style="resize:none" required></textarea>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <input type="submit" name="submit" id="submit" value="Update Status" class="btn btn-primary" style="margin-top:20px">
                      </div>
                    </div>
                  </fieldset>
                </div>
              </form>
            <?php
            }
            ?>
            <?php if (($fetch->aprv_status == '1' && in_array($_SESSION['ERP_SESS_ID'], $second_approver))) {
            ?>
              <form name="form" method="POST" class="forms-sample">
                <legend>
                  <h5><b>Update LC entry Status:</b></h5>
                </legend>
                <div class="col-lg-12">
                  <fieldset>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="ltr_ctg_nm">Update Status :</label>
                        <select class="form-control" name="apsts" id="apsts">
                          <option value="">---SELECT STATUS---</option>
                          <option value="Approve">Approve</option>
                          <option value="Recheck">Recheck</option>
                          <option value="Reject">Reject</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="ltr_ctg_nm">Add Message :</label>
                        <textarea name="msg" id="msg" class="form-control" rows="1" cols="40" placeholder="Reason / Description Here" style="resize:none" required></textarea>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <input type="submit" name="submit" id="submit" value="Update Status" class="btn btn-primary" style="margin-top:20px">
                      </div>
                    </div>
                  </fieldset>
                </div>
              </form>
            <?php
            }
            ?>

            <?php if (($fetch->status == '1')) {
              if (($fetch->aprv_status == '2' && in_array($_SESSION['ERP_SESS_ID'], $first_do_cancel)) || ($fetch->aprv_status == '7' && in_array($_SESSION['ERP_SESS_ID'], $second_cancel_approve))) {
            ?>
                <form name="form" method="POST" class="forms-sample">
                  <legend>
                    <h5><b>Update LC entry Cancel:</b></h5>
                  </legend>
                  <div class="col-lg-12">
                    <fieldset>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="ltr_ctg_nm">Update Status :</label>
                          <select class="form-control" name="apsts" id="apsts">
                            <option value="">---SELECT STATUS---</option>
                            <option value="Cancel">Cancel</option>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="ltr_ctg_nm">Add Message :</label>
                          <textarea name="msg" id="msg" class="form-control" rows="1" cols="40" placeholder="Reason / Description Here" style="resize:none" required></textarea>
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <input type="submit" name="submit" id="submit" value="Update Status" class="btn btn-primary" style="margin-top:20px">
                        </div>
                      </div>
                    </fieldset>
                  </div>
                </form>
            <?php
              }
            }
            ?>
          </div>
          <!-- /.table-responsive -->
        </div>
        <!-- /.panel-body --><!--  -->

      </div>
      <!-- /.panel -->
    </div>
    <!-- //Body Ends Here -->
  </div>
  <!-- /.row -->
  </div>
  <!-- /#page-wrapper -->
  <?php require_once('../../footer.php'); ?>
  </div>
  <!-- /#wrapper -->
  <!-- #################################################### -->
  <style type="text/css">
    table th {
      background-color: #a1d4ed;
    }

    table th,
    label {
      font-size: 12px;
    }
  </style>
  <script type="text/javascript">
    $(function() {
      $("#apsts").chosen();
    });
  </script>

  <script type="text/javascript">
    $(document).ready(function() {
      $("#submit").click(function() {
        var apsts = $("#apsts").val();
        var spfydt = $("#spfydt").val();

        if (apsts == '') {
          $('#apsts').css("border", "2px solid #ec1313");
          alert("Select Status Please");
          $('#apsts').focus();
          return false;
        } else if (spfydt == '') {
          $('#spfydt').css("border", "2px solid #ec1313");
          alert("Select Specify Date");
          $('#spfydt').focus();
          return false;
        }
      })

      $("#amend").click(function() {
        var issudt = $("#issudt").val();
        var spfydt = $("#spfydt").val();
        var exprdt = $("#exprdt").val();
        if (issudt == '') {
          $('#issudt').css("border", "2px solid #ec1313");
          alert("Select Issueing Date");
          $('#issudt').focus();
          return false;
        } else if (lstshipmntdt == '') {
          $('#lstshipmntdt').css("border", "2px solid #ec1313");
          alert("Select Last Shipment Date");
          $('#lstshipmntdt').focus();
          return false;
        } else if (exprdt == '') {
          $('#exprdt').css("border", "2px solid #ec1313");
          alert("Select Expire Date");
          $('#exprdt').focus();
          return false;
        }
      })

    });
  </script>

  <!-- Metis Menu Plugin JavaScript -->
  <script src="../../js/metisMenu.min.js"></script>

  <!-- Custom Theme JavaScript -->
  <script src="../../js/startmin.js"></script>
</body>

</html>