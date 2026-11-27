<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<?php include_once('../../../workflownotif.php');
?>
<?php require_once('../../../new_header.php'); ?>
<?php
include('../../../approvalmatrixfunction.php');
?>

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
    header("Location: " . $url . "/LC_Processing/LC_Entry/lcentrylist.php");

    $notmsg = $fetch->lcrno . " LC entry request of Rs. " . $fetch->amnt . " issued to " . $fetch->party_name . " is pending for first stage approval";
    sendWfnotification($con, $notmsg, $id, "LC Request Ammend", $lcrn_data->lcrno, $amnt, "43", "finance/LC_Processing/LC_Entry/lcentrylist.php", $modify_by);
  } else {
    $errmsg = "Kindly check Expire Date .\n Expire Date must be ahead of Today's Date for amendment...";
  }
}
?>


<script>
  $(function() {
    $('#issudt,#lstshipmntdt,#exprdt,#spfydt').datetimepicker({
      format: 'YYYY-MM-DD'
    });
  });
</script>


<div id="wrapper">


  <div id="page-wrapper">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
        <h4 class="alert-success fw-bolder p-3 text-center">LC Entry View Details
          <span class="float-right list_icon mt-1">
            <a href="lcentrylist.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
          </span>
        </h4>
      </div>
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


      <div class="col-lg-12">

        <div class="panel-body">
          <div class="table-responsive">
            <h5 class="fw-bolder border-bottom">Basic:</h5>
            <div class="col-lg-12">

              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">

                <div class="form-group">

                  <label>Organisation :</label>

                  <span style="font-weight:600"><?php echo $fetch->organisation; ?></span>

                </div>

              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Created By :</label>
                  <?php echo $fetch->fullname; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Entry Date :</label>
                  <?php echo date('d-m-Y', strtotime($fetch->dt)); ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>LC Number :</label>
                  <?php echo $fetch->lcnum; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Request Number :</label>
                  <?php echo $fetch->lcrreqnum; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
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
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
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
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Account Number :</label>
                  <?php echo $account_no . $account_name; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Amount :</label>
                  <?php echo $fetch->amnt; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Issuing Date :</label>
                  <?php echo date('d-m-Y', strtotime($fetch->issudt)); ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Last Shipment Date :</label>
                  <?php echo date('d-m-Y', strtotime($fetch->lstshipmntdt)); ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Expiry Date :</label>
                  <?php echo date('d-m-Y', strtotime($fetch->exprdt)); ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Credit Days :</label>
                  <?php echo $fetch->cday; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Limit Type :</label>
                  <?php echo $fetch->limits_type; ?>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Attachment:</label>
                  <?php
                  $query_file = mysqli_query($con, "SELECT * FROM fin_lce_amend WHERE lce_id='" . $_GET['id'] . "' ORDER BY id ASC LIMIT 1");
                  $fetch_file = mysqli_fetch_object($query_file);
                  ?>
                  <a href="<?php echo "LC_entry_attach/" . $fetch_file->attachment; ?>" target="_blank"><i class="fa fa-file-image-o" aria-hidden="true" style="font-size:48px;"></i></a>
                </div>
              </div>
              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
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

          <?php
          // ============================================================
          // Approval Section (matrix-driven)
          // ============================================================
          $sessionid = $_SESSION['ERP_SESS_ID'];
          $menuurl   = 'finance/LC_Processing/LC_Entry/pending_lcentrylist.php';
          $menuid    = getMenuById($con, $menuurl);
          $total_aprv_stage = getTotalapprovalstage($con, $menuid);

          $lcdocs = mysqli_query($con, "SELECT `stage_no`,`aprv_status`,`created_by`,`orgid`,`amnt`,`prj_id`,`subprj_id`
                              FROM fin_lce WHERE id = '$id'");
          $lcdata = mysqli_fetch_object($lcdocs);

          $stage_no      = $lcdata->stage_no;
          $created_by    = $lcdata->created_by;
          $apval_status  = $lcdata->aprv_status;
          $gettable      = 'fin_lce_aprv';
          $colfield1     = 'lce_id';
          $colfield2     = 'aprvr_id';
          $colfield3     = 'check_status';
          $refdata1      = $id;
          $dept_id       = getdeptid($con, $created_by);
          $project_id    = $lcdata->prj_id;
          $subproj_id    = $lcdata->subprj_id;
          $orgn_id       = $lcdata->orgid;
          $request_amount = $lcdata->amnt;

          $stageColumnHistory = "aprvr_stg";
          $group_id_nm        = "group_id";
          $tblid              = 'id';

          $where    = "$colfield1 = '$refdata1' ORDER BY `$tblid` DESC LIMIT 1";
          $group_id = getDbResult($con, $group_id_nm, $gettable, $where);

          $appfirstid = checkbutton(
            $con,
            $menuid,
            $stage_no,
            $apval_status,
            $project_id,
            $subproj_id,
            $dept_id,
            $request_amount,
            $gettable,
            $colfield1,
            $refdata1,
            $colfield2,
            $colfield3,
            $created_by,
            $stageColumnHistory,
            $orgn_id,
            $group_id_nm,
            $group_id
          );

          $approver    = explode(',', $appfirstid);
          $cntapprvrs  = count($approver);

          $appr_code = ($apval_status == 1) ? "post" : "during";

          $approver_query = mysqli_query($con, "SELECT `aprvr_id` FROM fin_lce_aprv 
                                       WHERE lce_id = '$id' AND check_status = '4' 
                                       ORDER BY `id` DESC LIMIT 1");
          $rent_approver = mysqli_fetch_object($approver_query);
          $approved_by   = $rent_approver->aprvr_id ?? '';

          $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color 
                            FROM approval_layout layout 
                            WHERE layout.apprv_code='" . $appr_code . "' 
                            ORDER BY layout.name");

          $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color 
                                  FROM approval_layout layout 
                                  ORDER BY layout.id ASC LIMIT 1");
          ?>

          <!-- Approval Section -->
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
            <div class="panel panel-default">
              <?php if ((in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4)) || (!in_array($sessionid, $approver) && $apval_status == 4 && $approved_by == $sessionid)) { ?>
                <div class="panel-heading clearfix p-1 bg-dark">
                  <div class="pull-left">
                    <div class="nav nav-pills">
                      <?php
                      $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color 
                                                    FROM approval_layout layout 
                                                    WHERE layout.apprv_code='" . $appr_code . "' 
                                                    ORDER BY layout.name");
                      while ($fetch = mysqli_fetch_array($qry)) {
                        if ($apval_status != 4 && $fetch['name'] != "Release") {
                      ?>
                          <a class="btn" href="#tab_<?php echo $fetch['name']; ?>" role="button"
                            data-toggle="tab" aria-expanded="false"
                            style="background-color: <?php echo $fetch['color']; ?>;color:white">
                            <?php echo $fetch['name']; ?>
                          </a>
                        <?php
                        } else if ($fetch['name'] == "Release" && $apval_status == 4 && $approved_by == $sessionid) {
                        ?>
                          <a class="btn" href="#tab_<?php echo $fetch['name']; ?>" role="button"
                            data-toggle="tab" aria-expanded="false"
                            style="background-color: <?php echo $fetch['color']; ?>;color:white">
                            <?php echo $fetch['name']; ?>
                          </a>
                      <?php
                        }
                      }
                      ?>
                    </div>
                  </div>
                </div>
                <div class="panel-body p-1">
                  <div class="tab-content p-0">
                    <?php
                    $qry2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color 
                                                 FROM approval_layout layout 
                                                 WHERE layout.apprv_code='" . $appr_code . "' 
                                                 ORDER BY layout.name");
                    $act_rels = '';
                    while ($fetch1 = mysqli_fetch_array($qry2)) {
                    ?>
                      <div class="tab-pane fade <?php if ($act_rels != '') {
                                                  echo $act_rels;
                                                } ?>"
                        id="tab_<?php echo $fetch1['name']; ?>">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                          id="submit<?php echo $fetch1['name']; ?>Form">
                          <div class="row">
                            <?php if ($fetch1['name'] == "Hold") { ?>
                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                <div class="form-group">
                                  <label>Hold Days</label>
                                  <input type="number" class="form-control" name="hold_days" id="hold_days">
                                  <div class="error-message" id="hold_days_error"
                                    style="color: red; display: none;">
                                    Please enter a valid number of days.
                                  </div>
                                </div>
                              </div>
                            <?php }
                            if ($fetch1['name'] != "Release") {
                              $act_rels = "";
                            } ?>

                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                <label for="cancel_rf">
                                  <h5 class="fw-bolder m-0"><?php echo $fetch1['name']; ?> Reason</h5>
                                </label>
                                <textarea class="form-control"
                                  name="<?php echo $fetch1['name']; ?>"
                                  id="<?php echo $fetch1['name']; ?>"
                                  rows="3" style="resize: none;" required
                                  placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>
                                <div class="error-message"
                                  id="<?php echo $fetch1['name']; ?>_error"
                                  style="color: red; display: none;">
                                  Please enter a message.
                                </div>
                              </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                              <input type="hidden" name="parent_id" value="<?php echo $id; ?>">
                              <input type="hidden" name="menu_id" value="<?= $menuid; ?>">
                              <input type="hidden" name="total_amt" value="<?= $request_amount; ?>">
                              <input type="hidden" name="apval_status" value="<?= $apval_status; ?>">
                              <input type="hidden" name="created_by" value="<?= $created_by; ?>">
                              <input type="hidden" name="stage_no" value="<?= $stage_no; ?>">
                              <input type="hidden" name="group_id" value="<?= $group_id; ?>">

                              <button type="button"
                                name="<?php echo $fetch1['name']; ?>_Submit"
                                id="<?php echo $fetch1['name']; ?>_Submit"
                                value="Submit"
                                class="btn btn-success mr-2 mt-4"
                                onclick="tab_submit_lce('<?php echo $fetch1['name']; ?>')">
                                Submit
                              </button>
                            </div>
                          </div>
                        </form>
                      </div>
                    <?php } ?>
                  </div>
                </div>
              <?php } ?>
            </div>
          </div>

          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
              <div class="panel-heading bg-dark">
                <h5 class="fw-bolder m-0">Approval Trail:</h5>
              </div>
              <div class="panel-body">
                <div class="panel-group" id="accordion">
                  <div class="panel panel-default">
                    <div class="panel-heading">
                      <h4 class="panel-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne"
                          class="text-decoration-none"> <i
                            class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details
                          :</a>
                      </h4>
                    </div>
                    <div id="collapseOne" class="panel-collapse collapse in">
                      <div class="panel-body">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover">
                              <thead class="bg-success">
                                <th>Action</th>
                                <th>Actions By</th>
                                <th>Actions On</th>
                                <th>Message</th>
                                <th>Type</th>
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
                                        switch ((string)$data->check_status) {
                                          case '0':
                                            $status = 'Raised';
                                            $color = 'color:brown';
                                            break;
                                          case '1':
                                            $status = 'Approved';
                                            $color = 'color:#07cb1e';
                                            break;
                                          case '93':
                                            $status = 'Stage Advanced';
                                            $color = 'color:#07cb1e';
                                            break;
                                          case '99':
                                            $status = 'Pending';
                                            $color = 'color:#cf8e09';
                                            break;
                                          case '92':
                                            $status = 'Approved (JP)';
                                            $color = 'color:#07cb1e';
                                            break;
                                          case '91':
                                            $status = 'Approved (SP)';
                                            $color = 'color:#07cb1e';
                                            break;
                                          case '3':
                                            $status = 'Recheck';
                                            $color = 'color:green';
                                            break;
                                          case '4':
                                            $status = 'Hold';
                                            $color = 'color:#ff8100';
                                            break;
                                          case '6':
                                            $status = 'Rejected';
                                            $color = 'color:#ff8100';
                                            break;
                                          case '95':
                                            $status = 'Released';
                                            $color = 'color:#07cb1e';
                                            break;
                                          case '96':
                                            $status = 'Hold Released';
                                            $color = 'color:#07cb1e';
                                            break;
                                          case '10':
                                            $status = 'Amended';
                                            $color = 'color:#f17a00';
                                            break;
                                          default:
                                            $status = 'Status ' . $data->check_status;
                                            $color  = 'color:#666';
                                        }
                                        echo '<span style="' . $color . '"><b>' . $status . '</b></span>';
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
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>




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


        </div>
        <!-- /.table-responsive -->
      </div>
      <!-- /.panel-body --><!--  -->

    </div>
    <!-- /.panel -->
  </div>
  <!-- //Body Ends Here -->
</div>

<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>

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
  $(document).ready(function() {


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

  function tab_submit_lce(tab_name) {
    var msg = $('#' + tab_name).val();
    var errorDiv = $('#' + tab_name + '_error');
    var rejform = $('#submit' + tab_name + 'Form');

    if (tab_name == "Hold") {
      var holdDays = $('#hold_days').val();
      if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
        $('#hold_days').css("border", "2px solid #ec1313");
        $('#hold_days').focus();
        $('#hold_days_error').text("Please enter a valid number of days.").show();
        return false;
      }
    }

    if (msg == '') {
      $('#' + tab_name).css("border", "2px solid #ec1313");
      $('#' + tab_name).focus();
      errorDiv.text("Please enter a message.").show();
      return false;
    }

    $.ajax({
      url: "sbmt_lce_apvl.php",
      data: rejform.serialize() + "&action=" + tab_name,
      type: 'POST',
      beforeSend: function() {
        $('#loading').html(
          '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
        );
      },
      success: function(data) {
        if (data == 1) {
          swal({
            title: 'LC Entry ' + tab_name,
            text: 'Successfully ' + tab_name + '!',
            type: 'success',
            confirmButtonColor: '#DD6B55'
          }, function() {
            window.location.href = 'lcentrylist.php';
          });
        } else {
          alert('Error: ' + data);
        }
      }
    });
  }
</script>

<!-- Metis Menu Plugin JavaScript -->
<script src="../../../js/metisMenu.min.js"></script>

<!-- Custom Theme JavaScript -->
<script src="../../../js/startmin.js"></script>