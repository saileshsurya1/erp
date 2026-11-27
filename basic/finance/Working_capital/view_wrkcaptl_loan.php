<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
require_once '../../new_header.php'; ?>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<title>working capital : Suryam Group</title>
<style type="text/css">
  #alltab .table-responsive {
    overflow-x: unset !important;
  }

  #pro_id thead {
    position: sticky;
    top: 50px;
    z-index: 999;
    background: #f9f9f9;
  }

  @media (min-width: 320px) and (max-width: 767px) {
    #pro_id thead {
      position: sticky;
      top: 0px;
      z-index: 999;
      background: #f9f9f9;
    }
  }
</style>
<?php
$first_approver = array('43');  //sangram, prabodh
$second_approver = array('584');  //sangram, prabodh

//////////// For 1st And 2nd Stage Approval start/////////  
if (isset($_POST['fstapvl_btn'])) {
  $id = $_GET['id'];
  $fstapvl_rsn = $_POST['fstapvl_rsn'];
  $aprovl_by = $_SESSION['ERP_SESS_FULLNAME'];
  $reason_date = date("Y-m-d");
  $upqry = mysqli_query($con, "UPDATE `fin_work_capital` SET `firstg_apv`='1' WHERE `id`='$id'");

  $fstrechk = mysqli_query($con, "INSERT INTO `fin_work_capapvl`(`wrkcap_id`, `reason_for`, `reason_date`, `aprovl_by`, `whatstatus`) VALUES ('$id', '$fstapvl_rsn', '$reason_date', '$aprovl_by', 'Approved')");
  if ($fstrechk) {
    $msg = "First Stage Approved Successfully.";

    if (isset($_GET['key_type'])) {
      header('location:../approvals/pendingapprovals.php');
    } else {
      header('location:workingcapital.php');
    }
  }
}
if (isset($_POST['scndapvl_btn'])) {
  $id = $_GET['id'];
  $scndapvl_rsn = $_POST['scndapvl_rsn'];
  $aprovl_by = $_SESSION['ERP_SESS_FULLNAME'];
  $reason_date = date("Y-m-d");
  $upqry = mysqli_query($con, "UPDATE `fin_work_capital` SET `scndstg_apv`='1' WHERE `id`='$id'");

  $fstrechk = mysqli_query($con, "INSERT INTO `fin_work_capapvl`(`wrkcap_id`, `reason_for`, `reason_date`, `aprovl_by`, `whatstatus`) VALUES ('$id', '$scndapvl_rsn', '$reason_date', '$aprovl_by', 'Approved')");
  if ($fstrechk) {
    $msg = "Recheck Successfully.";

    if (isset($_GET['key_type'])) {
      header('location:../approvals/pendingapprovals.php');
    } else {
      header('location:workingcapital.php');
    }
  }
}

////////// For 1st And 2nd Stage Approval end///////////
//////////// For 1st And 2nd Stage Recheck start///////
if (isset($_POST['fstreck_btn'])) {
  $id = $_GET['id'];
  $fstreck_rsn = $_POST['fstreck_rsn'];
  $aprovl_by = $_SESSION['ERP_SESS_FULLNAME'];
  $reason_date = date("Y-m-d");
  $upqry = mysqli_query($con, "UPDATE `fin_work_capital` SET `firstg_apv`='2' WHERE `id`='$id'");

  $fstrechk = mysqli_query($con, "INSERT INTO `fin_work_capapvl`(`wrkcap_id`, `reason_for`, `reason_date`, `aprovl_by`, `whatstatus`) VALUES ('$id', '$fstreck_rsn', '$reason_date', '$aprovl_by', 'Recheck')");
  if ($fstrechk) {
    $msg = "Recheck Successfully.";

    if (isset($_GET['key_type'])) {
      header('location:../approvals/pendingapprovals.php');
    } else {
      header('location:workingcapital.php');
    }
  }
}
if (isset($_POST['scndreck_btn'])) {
  $id = $_GET['id'];
  $scndreck_rsn = $_POST['scndreck_rsn'];
  $aprovl_by = $_SESSION['ERP_SESS_FULLNAME'];
  $reason_date = date("Y-m-d");
  $upqry = mysqli_query($con, "UPDATE `fin_work_capital` SET `scndstg_apv`='2' WHERE `id`='$id'");

  $fstrechk = mysqli_query($con, "INSERT INTO `fin_work_capapvl`(`wrkcap_id`, `reason_for`, `reason_date`, `aprovl_by`, `whatstatus`) VALUES ('$id', '$scndreck_rsn', '$reason_date', '$aprovl_by', 'Recheck')");
  if ($fstrechk) {
    $msg = "Cancelled Successfully.";

    if (isset($_GET['key_type'])) {
      header('location:../approvals/pendingapprovals.php');
    } else {
      header('location:workingcapital.php');
    }
  }
}

////////// For 1st And 2nd Stage Recheck end///////////
//////////// For 1st And 2nd Stage Cancel start///////
if (isset($_POST['fstcnl_btn'])) {
  $id = $_GET['id'];
  $fstcncl_rsn = $_POST['fstcncl_rsn'];
  $aprovl_by = $_SESSION['ERP_SESS_FULLNAME'];
  $reason_date = date("Y-m-d");
  $upqry = mysqli_query($con, "UPDATE `fin_work_capital` SET `firstg_apv`='3' WHERE `id`='$id'");

  $fstrechk = mysqli_query($con, "INSERT INTO `fin_work_capapvl`(`wrkcap_id`, `reason_for`, `reason_date`, `aprovl_by`, `whatstatus`) VALUES ('$id', '$fstcncl_rsn', '$reason_date', '$aprovl_by', 'Cancel')");
  if ($fstrechk) {
    $msg = "Cancelled Successfully.";

    if (isset($_GET['key_type'])) {
      header('location:../approvals/pendingapprovals.php');
    } else {
      header('location:workingcapital.php');
    }
  }
}
if (isset($_POST['scndcnl_btn'])) {
  $id = $_GET['id'];
  $scndcncl_rsn = $_POST['scndcncl_rsn'];
  $aprovl_by = $_SESSION['ERP_SESS_FULLNAME'];
  $reason_date = date("Y-m-d");
  $upqry = mysqli_query($con, "UPDATE `fin_work_capital` SET `scndstg_apv`='3' WHERE `id`='$id'");

  $fstrechk = mysqli_query($con, "INSERT INTO `fin_work_capapvl`(`wrkcap_id`, `reason_for`, `reason_date`, `aprovl_by`, `whatstatus`) VALUES ('$id', '$scndcncl_rsn', '$reason_date', '$aprovl_by', 'Cancel')");
  if ($fstrechk) {
    $msg = "Recheck Successfully.";

    if (isset($_GET['key_type'])) {
      header('location:../approvals/pendingapprovals.php');
    } else {
      header('location:workingcapital.php');
    }
  }
}
////////// For 1st And 2nd Stage Cancel end///////////
if (isset($_GET['id'])) // Fetch query w.r.t `id` 
{
  $id = $_GET['id'];
  $get_detls = mysqli_query($con, "SELECT * FROM `fin_work_capital` WHERE `id`='$id'");
  $fetch = mysqli_fetch_object($get_detls);
}
?>


<div id="page-wrapper">
  <div class="row">
    <div class="col-lg-12">
      <h4 class="page-header">Loan Details</h4>
    </div>
    <!-- /.col-lg-12 -->
  </div>
  <!-- /.row -->
  <div class="row">
    <!-- Body Starts Here -->
    <span style="float:right;">
      <!-- <a href="workingcapital.php" ><button class="btn btn-warning" style="font-weight: bold;">Back</button></a> -->
      <button class="btn btn-warning" style="font-weight: bold;" onclick="history.back()">Back</button>
    </span>
    <?php if (isset($msg)) {
      echo "<i style=color:#33D15B;>" . $msg . "</i>";
    } ?>
    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
      <!-- START OF BANK DETAILS -->
      <fieldset style="margin-left: 10px;">
        <legend>
          <h5><b style="color: #752c2c;">Bank/NBFC/Others Details:</b></h5>
        </legend>
        <div class="col-lg-12">
          <div class="col-lg-3">
            <div class="form-group">
              <label for="orgname">Organisation Name</label>
              <select class="form-control" name="orgname" id="orgname" disabled="disabled">
                <?php
                if (isset($_GET['id'])) {
                  $gtorg = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$fetch->org_id'");
                  $fchorg = mysqli_fetch_object($gtorg);
                  echo "<option value='" . $fchorg->id . "'>" . $fchorg->organisation . "</option>";
                }
                ?>
                <option value="">--- Select ---</option>
                <?php
                $getorgs = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1'");
                while ($fthorg = mysqli_fetch_object($getorgs)) {
                  echo "<option value='" . $fthorg->id . "'>" . $fthorg->organisation . "</option>";
                }
                ?>
              </select>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
              <label for="Loan Category">Loan Category</label>
              <select class="form-control" name="loancat" id="loancat" disabled>
                <?php
                if (isset($_GET['id'])) {
                  echo "<option value='" . $fetch->loancat . "'>" . $fetch->loancat . "</option>";
                }
                ?>
                <option value="">--- Select ---</option>
                <option value="Secured">Secured</option>
                <option value="Unsecured">Unsecured</option>
              </select>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
              <label for="loanfrom">Loan Type</label>
              <select class="form-control" name="loantype" id="loantype" disabled>
                <?php
                if (isset($_GET['id'])) {
                  echo "<option value='" . $fetch->loantype . "'>" . $fetch->loantype . "</option>";
                }
                ?>
                <option value="">--- Select ---</option>
                <option value="Working Capital">Working Capital</option>
              </select>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
              <label for="loanfrom">Alies Name</label>
              <?php
              if (isset($_GET['id'])) {
                echo '<input type="text" name="" class="form-control" value="' . $fetch->alies_name . '" disabled>';
              }
              ?>
            </div>
          </div>
        </div>
        <div class="col-lg-12">
          <div class="col-lg-3">
            <div class="form-group">
              <label for="Sanction ID">Sanction ID</label>
              <select class="form-control" name="sanctnid" id="sanctnid" disabled="disabled">
                <?php
                if (isset($_GET['id'])) {
                  $getsanc = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `id`='$fetch->sanctnid'");
                  $ftch_sanc = mysqli_fetch_object($getsanc);
                  echo "<option value='" . $ftch_sanc->id . "'>" . $ftch_sanc->sanc_id . "</option>";
                }
                ?>
                <option value="">--- Select ---</option>
                <?php
                $getsanc = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `org_id`='$orgn' ORDER BY sanc_id ASC");
                while ($fthsanc = mysqli_fetch_object($getsanc)) {
                  $bnktype = $fthsanc->fin_inst_type;
                  echo "<option value='" . $fthsanc->id . "'>" . $fthsanc->sanc_id . "</option>";
                }
                ?>
              </select>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
              <label for="Loan Sub Type">Loan Sub Type</label>
              <select class="form-control" name="loansub_typ" id="loansub_typ" disabled>
                <?php
                if (isset($_GET['id'])) {
                  echo "<option value='" . $fetch->loansub_typ . "'>" . $fetch->loansub_typ . "</option>";
                }
                ?>
              </select>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
              <label for="Limit Amount">Limit Amount</label>
              <input type="text" class="form-control" name="lmt_amt" id="lmt_amt" placeholder="Limit Amount" autocomplete="off" value="<?php if (isset($_GET['id'])) {
                                                                                                                                          echo $fetch->lmt_amt;
                                                                                                                                        } ?>" readonly>
            </div>
          </div>
          <?php
          if (isset($_GET['id'])) {
            if ($fetch->rtofintrst != '') {
          ?>
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="Rate Of Interest">Rate Of Interest</label>

                  <input type="text" class="form-control" name="rtofintrst" id="rtofintrst" placeholder="Rate Of Interest" autocomplete="off" value="<?php echo $fetch->rtofintrst; ?>" readonly>
                </div>
              </div>
          <?php
            }
          }
          ?>
          <?php if (isset($_GET['id'])) {
            if ($fetch->sublmt_amt != '') {
          ?>
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="Sub Limit Amount">Sub Limit Amount</label>
                  <input type="text" class="form-control" name="sublmt_amt" id="sublmt_amt" placeholder="Sub Limit Amount" autocomplete="off" value="<?php echo $fetch->sublmt_amt; ?>" readonly>
                </div>
              </div>
          <?php
            }
          }
          ?>
        </div>
        <div class="col-lg-12">
          <div class="col-lg-3">
            <div class="form-group">
              <label for="Institution Type">Institution Type</label>
              <input type="text" class="form-control" name="intitnfrom" id="intitnfrom" value="<?php if (isset($_GET['id'])) {
                                                                                                  echo $fetch->intitnfrom_typ;
                                                                                                } ?>" placeholder="Institution Type" autocomplete="off" readonly>
            </div>
          </div>
          <?php
          if ($fetch->intitnfrom_typ == 'Bank') {
          ?>
            <div class="col-lg-3">
              <div class="form-group">
                <label for="Account Number">Account Number</label>
                <input type="text" class="form-control numbers" name="bnkaccno" id="bnkaccno" placeholder="Account Number" autocomplete="off" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $fetch->bnkaccno;
                                                                                                                                                      } ?>" readonly>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label for="Bank Name">Bank Name</label>
                <input type="text" class="form-control" name="bnkname" id="bnkname" value="<?php if (isset($_GET['id'])) {
                                                                                              echo $fetch->bnkname;
                                                                                            } ?>" placeholder="Bank Name" autocomplete="off" readonly>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label for="Branch">Branch</label>
                <input type="text" class="form-control" name="bnkbranchnm" id="bnkbranchnm" value="<?php if (isset($_GET['id'])) {
                                                                                                      echo $fetch->bnkbranchnm;
                                                                                                    } ?>" placeholder="Branch Name" autocomplete="off" readonly>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label for="ifsc">IFSC Code</label>
                <input type="text" class="form-control" name="ifsc" id="ifsc" placeholder="IFSC code of the branch" autocomplete="off" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                echo $fetch->ifsc;
                                                                                                                                              } ?>" readonly>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label for="Location">Location</label>
                <input type="text" class="form-control mycharloc" name="bnkloc" id="bnkloc" placeholder="Location of the branch" autocomplete="off" onkeydown="return /[a-z ]/i.test(event.key)" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                                          echo $fetch->bnkloc;
                                                                                                                                                                                                        } ?>" readonly>
              </div>
            </div>

          <?php
            //echo "string1";
          } else {
            //echo "string2";
          ?>

            <div class="col-lg-3">
              <div class="form-group">
                <label for="Account Number">Account Number</label>
                <input type="text" class="form-control numbers" name="nbfc_accnm" id="nbfc_accnm" placeholder="Account Number of The NBFC" autocomplete="off" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                        echo $fetch->bnkaccno;
                                                                                                                                                                      } ?>" readonly>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label for="NBFC Name">NBFC Name</label>
                <input type="text" class="form-control" name="nbfcnm" id="nbfcnm" value="<?php if (isset($_GET['id'])) {
                                                                                            echo $fetch->bnkname;
                                                                                          } ?>" placeholder="NBFC Name" autocomplete="off" readonly>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label for="nbfcloc">Location</label>
                <input type="text" class="form-control mycharloc" name="nbfcloc" id="nbfcloc" placeholder="Location of The NBFC" autocomplete="off" onkeydown="return /[a-z ]/i.test(event.key)" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                                          echo $fetch->bnkloc;
                                                                                                                                                                                                        } ?>" readonly>
              </div>
            </div>
        </div>
      <?php
          }
      ?>
      </fieldset>
    </form>
    <fieldset style="margin-left: 10px;">
      <?php
      $k = 1;
      $get_apvl_details = mysqli_query($con, "SELECT * FROM `fin_work_capapvl` WHERE `wrkcap_id`='$fetch->id'");
      if ($get_apvl_details->num_rows > 0) {
      ?>

        <legend>
          <h5><b style="color: #752c2c; padding-top: 50px;">Approval Details :</b></h5>
        </legend>
        <div class="col-lg-12">
          <div class="table-responsive">
            <table class="table table-striped" border="1px">
              <thead>
                <tr style="background-color: #c8a9a9; ">
                  <th>#</th>
                  <th>STATUS</th>
                  <th>MESSAGE</th>
                  <th>ENQUIERD BY</th>
                  <th>CREATE ON</th>
                </tr>
              </thead>
              <tbody>
                <?php
                while ($fetch_apvlstats = mysqli_fetch_object($get_apvl_details)) {
                ?>
                  <tr>
                    <td><?php echo $k++; ?></td>
                    <td><?php echo $fetch_apvlstats->whatstatus; ?></td>
                    <td><?php echo $fetch_apvlstats->reason_for; ?></td>
                    <td><?php echo $fetch_apvlstats->aprovl_by; ?></td>
                    <td><?php echo $fetch_apvlstats->reason_date; ?></td>
                  </tr>
                <?php
                  $k++;
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php
      }
      ?>
      <div class="col-lg-12" style="padding-top: 50px;">
        <?php
        if (($fetch->firstg_apv == '0' && $fetch->scndstg_apv == '0' && in_array($_SESSION['ERP_SESS_ID'], $first_approver))) {
        ?>
          <button type="button" class="btn btn-danger" style="margin-right:15px;float: right;" name="fstcancel" id="fstcancel<?php echo $fetch->id; ?>">Cancel</button>
          <button type="button" class="btn btn-primary" style="margin-right:15px;float: right;" name="fstreck" id="fstreck<?php echo $fetch->id; ?>">Recheck</button>
          <!-- <a href="view_wrkcaptl_loan.php?id=<?php echo $fetch->id; ?>&fst_apvl" class="btn btn-success" style="margin-right:15px;float: right;" onClick="return confirm('Are You Sure To Approve ?');">Approve</a> -->
          <button type="button" class="btn btn-success" style="margin-right:15px;float: right;" name="fstapvl" id="fstapvl<?php echo $fetch->id; ?>">Approve</a>
          <?php
        }

        if ($fetch->firstg_apv == '1' && $fetch->scndstg_apv == '0' && in_array($_SESSION['ERP_SESS_ID'], $second_approver)) {
          ?>
            <button type="button" class="btn btn-danger" style="margin-right:15px;float: right;" name="scndcancel" id="scndcancel<?php echo $fetch->id; ?>">Cancel</button>
            <button type="button" class="btn btn-primary" style="margin-right:15px;float: right;" name="scndreck1" id="scndreck<?php echo $fetch->id; ?>">Recheck</button>
            <button type="button" class="btn btn-success" style="margin-right:15px;float: right;" name="scndapvl" id="scndapvl<?php echo $fetch->id; ?>">Approve</a>
            <?php
          }
            ?>
            <script>
              $(document).ready(function() {
                $('#fstcancel<?php echo $fetch->id; ?>').on('click', function() {
                  $('#fstcancel1<?php echo $fetch->id; ?>').toggle('show');
                });
                $('#fstreck<?php echo $fetch->id; ?>').on('click', function() {
                  $('#fstreck1<?php echo $fetch->id; ?>').toggle('show');
                });
                $('#scndcancel<?php echo $fetch->id; ?>').on('click', function() {
                  $('#scndcancel1<?php echo $fetch->id; ?>').toggle('show');
                });
                $('#scndreck<?php echo $fetch->id; ?>').on('click', function() {
                  $('#scndreck1<?php echo $fetch->id; ?>').toggle('show');
                });
                $('#fstapvl<?php echo $fetch->id; ?>').on('click', function() {
                  $('#fstapvl1<?php echo $fetch->id; ?>').toggle('show');
                });
                $('#scndapvl<?php echo $fetch->id; ?>').on('click', function() {
                  $('#scndapvl1<?php echo $fetch->id; ?>').toggle('show');
                });
              });
            </script>
      </div>
      <?php
      if ($fetch->firstg_apv == '0' && $fetch->scndstg_apv == '0' && in_array($_SESSION['ERP_SESS_ID'], $first_approver)) {
      ?>
        <div id="fstcancel1<?php echo $fetch->id; ?>" style="display: none;">
          <form method="post" class="forms-sample">
            <div class="row">
              <div class="col-lg-2" style="float: right;">
                <input type="submit" name="fstcnl_btn" id="fstcnl_btn" value="Cancel" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder; ">
              </div>
              <div class="col-lg-5" style="float: right;">
                <div class="form-group">
                  <label for="fstcncl_rsn" style="color: #de140e;">Reason Cancel</label>
                  <textarea class="form-control" style="resize: none;" name="fstcncl_rsn" required placeholder="Mention briefly why you want to Cancel it"></textarea>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div id="fstreck1<?php echo $fetch->id; ?>" style="display: none;">
          <form method="post" class="forms-sample">
            <div class="row">
              <div class="col-lg-2" style="float: right;">
                <input type="submit" name="fstreck_btn" id="fstreck_btn" value="Recheck" class="btn btn-primary mr-2" style="margin-top: 40px; font-weight: bolder; ">
              </div>
              <div class="col-lg-5" style="float: right;">
                <div class="form-group">
                  <label for="fstreck_rsn" style="color: #de140e;">Reason Recheck</label>
                  <textarea class="form-control" style="resize: none;" name="fstreck_rsn" required placeholder="Mention briefly why you want to recheck it"></textarea>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div id="fstapvl1<?php echo $fetch->id; ?>" style="display: none;">
          <form method="post" class="forms-sample">
            <div class="row">
              <div class="col-lg-2" style="float: right;">
                <input type="submit" name="fstapvl_btn" id="fstapvl_btn" value="Approve" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder; ">
              </div>
              <div class="col-lg-5" style="float: right;">
                <div class="form-group">
                  <label for="fstapvl_rsn" style="color: #de140e;">Reason Approve</label>
                  <textarea class="form-control" style="resize: none;" name="fstapvl_rsn" required placeholder="Mention briefly why you want to Approve it"></textarea>
                </div>
              </div>
            </div>
          </form>
        </div>
      <?php
      } else if ($fetch->firstg_apv == '1' && $fetch->scndstg_apv == '0' && in_array($_SESSION['ERP_SESS_ID'], $second_approver)) {
      ?>
        <div id="scndcancel1<?php echo $fetch->id; ?>" style="display: none;">
          <form method="post" class="forms-sample">
            <div class="row">
              <div class="col-lg-2" style="float: right;">
                <input type="submit" name="scndcnl_btn" id="scndcnl_btn" value="Cancel" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder; ">
              </div>
              <div class="col-lg-5" style="float: right;">
                <div class="form-group">
                  <label for="scndcncl_rsn" style="color: #de140e;">Reason Cancel</label>
                  <textarea class="form-control" style="resize: none;" name="scndcncl_rsn" required placeholder="Mention briefly why you want to Cancel it"></textarea>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div id="scndreck1<?php echo $fetch->id; ?>" style="display: none;">
          <form method="post" class="forms-sample">
            <div class="row">
              <div class="col-lg-2" style="float: right;">
                <input type="submit" name="scndreck_btn" id="scndreck_btn" value="Recheck" class="btn btn-primary mr-2" style="margin-top: 40px; font-weight: bolder; ">
              </div>
              <div class="col-lg-5" style="float: right;">
                <div class="form-group">
                  <label for="scndreck_rsn" style="color: #de140e;">Reason Recheck</label>
                  <textarea class="form-control" style="resize: none;" name="scndreck_rsn" required placeholder="Mention briefly why you want to recheck it"></textarea>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div id="scndapvl1<?php echo $fetch->id; ?>" style="display: none;">
          <form method="post" class="forms-sample">
            <div class="row">
              <div class="col-lg-2" style="float: right;">
                <input type="submit" name="scndapvl_btn" id="scndapvl_btn" value="Approve" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder; ">
              </div>
              <div class="col-lg-5" style="float: right;">
                <div class="form-group">
                  <label for="scndapvl_rsn" style="color: #de140e;">Reason Approve</label>
                  <textarea class="form-control" style="resize: none;" name="scndapvl_rsn" required placeholder="Mention briefly why you want to Approve it"></textarea>
                </div>
              </div>
            </div>
          </form>
        </div>
      <?php
      }
      ?>
    </fieldset>
    <p style="padding-top:20px;">&nbsp;</p>
    <!-- //Body Ends Here -->
  </div>
  <!-- /.row -->
</div>
<!-- /#page-wrapper -->

<?php require_once('../../new_footer.php'); ?>