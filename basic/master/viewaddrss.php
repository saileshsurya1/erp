<?php require_once('../auth.php');
require_once('../config.php');
include_once('../approvalmatrixfunction.php');
include_once('../workflownotif.php');
require_once('../new_header.php');
?>

<?php
if (isset($_GET['id'])) // Fetch query w.r.t `id` 
{
  $id = $_GET['id'];
  $row = mysqli_query($con, "SELECT x.*,y.`sname`,z.`distname`,a.`organisation` FROM `pur_address` x,`prj_state` y,`prj_district` z,`prj_organisation` a where x.`sid`=y.`id` AND x.`org_id`=a.`id` AND x.`did`=z.`id` AND x.`id`=" . $id);
  $fetch = mysqli_fetch_object($row);
}
?>

<title>Manage Address : View Details</title>


<div id="wrapper">
  <div id="page-wrapper">
    <div class="row">
      <div class="col-lg-12">
        <h4 class="alert-success fw-bolder p-3 text-center">View Details
          <span class="pull-right">
            <a class="alert-success border-0" data-toggle="tooltip"
              href="download_view_Address.php?id=<?php echo $_GET['id']; ?>" data-placement="top"
              title="Download PDF"><i class="fa-sharp fa-file-pdf fa-lg" style="color: #c12f2f;"></i></a>

            <a class="alert-success border-0" data-toggle="tooltip"
              href="download_view_Address_excel.php?id=<?php echo $_GET['id']; ?>" data-placement="top"
              title="Download EXCEL"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
            <a onclick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-lg"></i></a>
          </span>
        </h4>
      </div>
    </div>
    <div class="row">

      <form name="form" method="post" class="forms-sample">
        <div class="form-row">
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="Product">Organisation: </label>
              <?php echo $fetch->organisation; ?>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="Price">Address Type: </label>
              <?php echo $fetch->addrss_type; ?>

            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="Product">State Name: </label>
              <?php echo $fetch->sname; ?>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="Price">District Name: </label>
              <?php echo $fetch->distname; ?>

            </div>
          </div>
        </div>

        <div class="form-row">

          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="Price">GST No.: </label>
              <?php echo strtoupper($fetch->gst_no); ?>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="Product">Addres Line 1: </label>
              <?php echo $fetch->addrs_1; ?>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="Price">Addres Line 2: </label>
              <?php echo $fetch->addrs_2; ?>

            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="Price">Addres Line 3: </label>
              <?php echo $fetch->addrs_3; ?>
            </div>
          </div>

        </div>

        <div class="form-row">
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="Price">PIN Code: </label>
              <?php echo $fetch->pin_code; ?>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="Product">Created On: </label>
              <?php echo date('d-m-Y h:i A', strtotime($fetch->created_on)); ?>
            </div>
          </div>
        </div>

      </form>


      <!-- // approval trail part start -->





      <?php $result4 = mysqli_query($con, "SELECT * FROM `pur_address` WHERE `id` = " . $id);
      $fetch4 = mysqli_fetch_object($result4);
      $url = "master/approve_mngaddress.php";
      $menuid = getMenuById($con, $url);
      $sessionid = $_SESSION['ERP_SESS_ID'];
      $maintable = "pur_address";
      $stage_no = $fetch4->approval_stage;
      // $unique_id_value = $fetch4->unique_id;
      $apval_status = $fetch4->final_approval;
      $org = $fetch4->org_id;
      $request_amount = '';
      $poId = "";
      $project_id = $fetch4->prj_id;
      $subproject_name = $fetch4->subprj_id;
      // $poId = "$fetch4->po_id";
      // $project_id = $fetch4->prj_name;
      // $subproject_name = $fetch4->sub_prj_name;
      $histrytable = "pur_address_approval_history";
      $created_by = $fetch4->created_by;
      $history_fornid = "rel_id";
      $maintbl_id = $fetch4->id;
      $histry_apvlid = "approve_by";
      $histry_act_status = "status";
      $histry_remrk = "remark"; //history table 
      $stagenocol = "apvl_stage";
      $gid = "";
      $dept_id = getdeptid($con, $fetch4->created_by);
      $where = "$history_fornid = '$maintbl_id' ORDER BY `id` DESC LIMIT 1";
      $group_id = getDbResult($con, 'group_id', $histrytable, $where);
      if ($apval_status == '4') {
        $query = "SELECT approve_by FROM pur_address_approval_history WHERE rel_id='$id' ORDER BY id DESC LIMIT 1";
        $asql = mysqli_query($con, $query);
        $fetchs = mysqli_fetch_object($asql);
        $approver = array($fetchs->approve_by);
        $val_Approver = $approver;
        // print_r($val_Approver);
        // exit;
      } else {

        $approver_dtls = checkbutton($con, $menuid, $stage_no, $apval_status, $project_id, $subproject_name, $dept_id, $request_amount, $histrytable, $history_fornid, $maintbl_id, $histry_apvlid, $histry_act_status, $created_by, $stagenocol, $org, 'group_id', $group_id);

        $approver = explode(',', $approver_dtls);
        // print_r($approver);
        // exit;
      }
      $cntapprvrs = count($approver);
      // echo $cntapprvrs;
      // exit;
      
      if ($status == 1) {
        $appr_code = "post";
      } else {
        $appr_code = "during";
      }
      $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");
      $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
      ?>
      <div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="panel panel-default">
            <?php if (($apval_status == 0 || $apval_status == 2 || $apval_status == 4) && in_array($sessionid, $approver)) { ?>
              <div class="panel-heading clearfix p-1 bg-dark">
                <div class="pull-left">
                  <div class="nav nav-pills">
                    <?php if ($cntapprvrs != 0 && $apval_status != 1 && $apval_status != 6 && $apval_status != 4) { ?>
                      <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab"
                        aria-expanded="false">Approve</a>
                      <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab"
                        aria-expanded="false">Recheck</a>
                      <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab"
                        aria-expanded="false">Hold</a>
                      <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab"
                        aria-expanded="false">Reject</a>
                    <?php } ?>
                    <?php //} ?>
                    <?php
                    // echo $sessionid, $approver , $apval_status == 4 , $apval_status != 6 , $cntapprvrs != 0 ;
                    // print_r (in_array($sessionid, $approver));
                    if (in_array($sessionid, $approver) && $apval_status == 4 && $apval_status != 6 && $cntapprvrs != 0) { ?>
                      <a class="btn btn-primary" href="#release-pills" role="button" data-toggle="tab"
                        aria-expanded="false">Release</a>
                    <?php } ?>

                  </div>
                </div>
              </div>
              <div class="panel-body p-1">
                <div class="tab-content p-0">
                  <?php if ($apval_status != 4) { ?>
                    <!-- Approve -->
                    <div class="tab-pane fade active in" id="approvel-pills">
                      <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                        id="submitApproverForm">
                        <div class="row">
                          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <label for="approve_rf">
                                <h5 class="fw-bolder m-0">Approver Reason</h5>
                              </label>
                              <textarea class="form-control" name="approve_rf" id="approve_rf" rows="3"
                                style="resize: none;" required=""
                                placeholder="Mention briefly why you want to approve it"></textarea>
                              <div class="error-message" id="approve_rf_error" style="color: red; display: none;">
                                Please enter a message.</div>
                            </div>
                          </div>
                          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">

                            <input type="hidden" value="<?php echo $_GET['id']; ?>" name="parent_id" id="parent_id">
                            <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                            <input type="hidden" name="apval_status" value="<?= $apval_status; ?>" id="apval_status">
                            <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                            <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                            <button type="button" name="approve_Submit" id="approve_Submit" value="Submit"
                              class="btn btn-success mr-2 mt-4">Submit</button>
                          </div>
                        </div>
                      </form>
                    </div>
                    <!-- Approve End -->
                    <!-- Recheck -->
                    <div class="tab-pane fade" id="recheck-pills">
                      <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                        id="submitRecheckForm">
                        <div class="row">
                          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <label for="recheck_rf">
                                <h5 class="fw-bolder m-0">Recheck Reason</h5>
                              </label>
                              <textarea class="form-control" name="recheck_rf" id="recheck_rf" rows="3"
                                style="resize: none;" required=""
                                placeholder="Mention briefly why you want to Recheck it"></textarea>
                              <div class="error-message" id="recheck_rf_error" style="color: red; display: none;">
                                Please enter a message.</div>
                            </div>
                          </div>
                          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                            <input type="hidden" value="<?php echo $_GET['id']; ?>" name="parent_id" id="parent_id">
                            <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                            <input type="hidden" name="apval_status" value="<?= $apval_status; ?>" id="apval_status">
                            <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                            <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                            <button type="button" name="recheck_Submit" id="recheck_Submit" value="Submit"
                              class="btn btn-success mr-2 mt-4">Submit</button>
                          </div>
                        </div>
                      </form>
                    </div>
                    <!-- Recheck End -->
                    <!-- Hold -->
                    <div class="tab-pane fade" id="hold-pills">
                      <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                        id="submitHoldForm">
                        <div class="row">
                          <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                            <div class="form-group">
                              <label>Hold Days</label>
                              <input type="number" class="form-control" name="hold_days" id="hold_days">
                              <div class="error-message" id="hold_days_error" style="color: red; display: none;">
                                Please enter a valid number of
                                days.</div>
                            </div>
                          </div>
                          <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                            <div class="form-group">
                              <label for="hold_rf">
                                <h5 class="fw-bolder m-0">Hold Reason</h5>
                              </label>
                              <textarea class="form-control" name="hold_rf" id="hold_rf" rows="3" style="resize: none;"
                                required="" placeholder="Mention briefly why you want to Hold it"></textarea>
                              <div class="error-message" id="hold_rf_error" style="color: red; display: none;">
                                Please enter a message.</div>
                            </div>
                          </div>
                          <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                            <input type="hidden" value="<?php echo $_GET['id']; ?>" name="parent_id" id="parent_id">
                            <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                            <input type="hidden" name="apval_status" value="<?= $apval_status; ?>" id="apval_status">
                            <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                            <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                            <button type="button" name="hold_Submit" id="hold_Submit" value="Submit"
                              class="btn btn-success mr-2 mt-4">Submit</button>
                          </div>
                        </div>
                      </form>
                    </div>
                    <!-- Hold End -->
                  <?php } else if ($apval_status == 4) { ?>
                      <div class="tab-pane fade " id="release-pills">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                          id="submitReleaseForm">
                          <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                <label for="release_rf">
                                  <h5 class="fw-bolder m-0">Release Reason</h5>
                                </label>
                                <textarea class="form-control" name="release_rf" id="release_rf" rows="3"
                                  style="resize: none;" required=""
                                  placeholder="Mention briefly why you want to Release it"></textarea>
                                <div class="error-message" id="release_rf_error" style="color: red; display: none;">
                                  Please enter a message.</div>
                              </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                              <input type="hidden" value="<?php echo $_GET['id']; ?>" name="parent_id" id="parent_id">
                              <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                              <input type="hidden" name="apval_status" value="<?= $apval_status; ?>" id="apval_status">
                              <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                              <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                              <button type="button" name="release_Submit" id="release_Submit" value="Submit"
                                class="btn btn-success mr-2 mt-4">Submit</button>
                            </div>
                          </div>
                        </form>
                      </div>
                  <?php } ?>
                  <!-- Reject -->
                  <div class="tab-pane fade" id="reject-pills">
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                      id="submitRejectForm">
                      <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                          <div class="form-group">
                            <label for="cancel_rf">
                              <h5 class="fw-bolder m-0">Reject Reason</h5>
                            </label>
                            <textarea class="form-control" name="cancel_rf" id="cancel_rf" rows="3" style="resize: none;"
                              required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                            <div class="error-message" id="cancel_rf_error" style="color: red; display: none;">
                              Please enter a message.</div>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                          <input type="hidden" value="<?php echo $_GET['id']; ?>" name="parent_id" id="parent_id">
                          <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                          <input type="hidden" name="apval_status" value="<?= $apval_status; ?>" id="apval_status">
                          <input type="hidden" name="created_by" value="<?= $created_by; ?>" id="created_by">
                          <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                          <button type="button" name="reject_Submit" id="reject_Submit" value="Submit"
                            class="btn btn-success mr-2 mt-4">Submit</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            <?php } ?>
          </div>
          <?php
          $resultapp = mysqli_query($con, "SELECT DISTINCT a.*, m.fullname AS empflnm FROM `pur_address_approval_history` a LEFT JOIN  `mstr_emp` m ON a.`approve_by` = m.`id` WHERE  a.rel_id = $id ORDER BY a.id DESC");

          if ($resultapp->num_rows > 0) {
            ?>
            <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                  <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved
                      Trail:-
                    </h5>
                  </div>
                  <!-- /.panel-heading -->
                  <div class="panel-body scrollable-msg">
                    <div class="table-responsive">
                      <table class="table table-striped table-bordered table-hover">
                        <thead>
                          <tr class="bg-success" id="disp1">
                            <th style="width: 73px;">Sl.NO</th>
                            <th>Status</th>
                            <th>Action By</th>
                            <th>Message</th>
                            <th>IP Address</th>
                            <th>Action Date</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $a = 0;
                          while ($ftchappv = $resultapp->fetch_object()) {
                            $a++;
                            $emp_name = $ftchappv->empflnm;
                            $stats = $ftchappv->status;
                            $remark = $ftchappv->remark;
                            $ip_address = $ftchappv->ip_address;
                            $message_all = $ftchappv->dtlmsg;

                            if ($remark != '') {
                              $remark_stat = $remark;
                            } else {
                              //0- Raised , 2- Approved , 3- Recheck, 1 - Passed, 4-Rejected
                              if ($ftchappv->status == '0') {
                                $remark_stat = "<b style='color:orange;'>Raised</b>";
                              }
                              if ($ftchappv->status == '2') {
                                $remark_stat = "<b style='color:green;'>Approved</b>";
                              }
                              if ($ftchappv->status == '3') {
                                $remark_stat = "<b style='color:red;'>Rejected</b>";
                              }
                              if ($ftchappv->status == '1') {
                                $remark_stat = "<b style='color:blue;'>Passed</b>";
                              }
                              if ($ftchappv->status == '4') {
                                $remark_stat = "<b style='color:red;'>Rejected</b>";
                              }
                            }
                            ?>
                            <tr>
                              <td><?php echo $a; ?></td>
                              <td><b><i><?php echo $remark_stat; ?></i></b></td>
                              <td>
                                <?php
                                echo getAllemployeedetails($con, $ftchappv->approve_by);
                                ?>
                              </td>
                              <td><?php echo $message_all; ?></td>
                              <td><?php echo $ip_address; ?></td>
                              <td><?php echo date('d-m-Y h:i A', strtotime($ftchappv->approve_dt)); ?>
                              </td>
                            </tr>
                            <?php
                          }
                          ?>

                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <?php
          }
          ?>
        </div>
      </div>


    </div>


  </div>
</div>

<?php require_once('../new_footer.php'); ?>

<script>
  $(document).ready(function () {
    $('#approve_Submit').on('click', function (event) {
      //event.preventdefault; 
      var msg = $('#approve_rf').val();
      var aprform = $('#submitApproverForm');
      var action_type = $('#action_type').val();
      // alert(action_type);
      if (msg == '') {
        $('#approve_rf').css("border", "2px solid #ec1313");
        $('#approve_rf').focus();
        $('#approve_rf_error').text("Please enter a message.").show();
        return false;
      }
      $.ajax({
        url: "vw_address_approve.php",
        data: aprform.serialize() + "&action=approve",
        type: 'POST',
        beforeSend: function () {
          $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
        },
        success: function (data) {
          if (data == 1) {
            swal({
              title: 'Address Approved',
              text: 'Successfully Approved !',
              type: 'success',
              confirmButtonColor: '#DD6B55'
            }, function () {
              window.history.go(-1);
            });
          }
          // console.log(data);
        }
      });
    });

    $('#reject_Submit').on('click', function (event) {
      var msg = $('#cancel_rf').val();
      var rejform = $('#submitRejectForm');
      var action_type = $('#action_type').val();

      if (msg == '') {
        $('#cancel_rf').css("border", "2px solid #ec1313");
        $('#cancel_rf').focus();
        $('#cancel_rf_error').text("Please enter a message.").show();
        return false;
      }
      $.ajax({
        url: "vw_address_approve.php",
        data: rejform.serialize() + "&action=Reject",
        type: 'POST',
        success: function (data) {
          if (data == 1) {
            swal({
              title: 'Address Rejected',
              text: 'Successfully Rejected !',
              type: 'success',
              confirmButtonColor: '#DD6B55'
            }, function () {
              window.history.go(-1);
            });
          }
        }
      });
    });

    $('#recheck_Submit').on('click', function (event) {
      var msg = $('#recheck_rf').val();
      var recfrom = $('#submitRecheckForm');
      var action_type = $('#action_type').val();

      if (msg == '') {
        $('#recheck_rf').css("border", "2px solid #ec1313");
        $('#recheck_rf').focus();
        $('#recheck_rf_error').text("Please enter a message.").show();
        return false;
      }
      $.ajax({
        url: "vw_address_approve.php",
        data: recfrom.serialize() + "&action=Recheck",
        type: 'POST',
        success: function (data) {
          if (data == 1) {
            swal({
              title: 'Address Recheck',
              text: 'Successfully Rechecked!',
              type: 'success',
              confirmButtonColor: '#DD6B55'
            }, function () {
              window.history.go(-1);
            });
          }
        }
      });
    });

    $('#hold_Submit').on('click', function (event) {
      var msg = $('#hold_rf').val();
      var holform = $('#submitHoldForm');
      var holdDays = $('#hold_days').val();
      var action_type = $('#action_type').val();

      if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
        $('#hold_days').css("border", "2px solid #ec1313");
        $('#hold_days').focus();
        $('#hold_days_error').text("Please enter a valid number of days.").show();
        return false;
      }
      if (msg == '') {
        $('#hold_rf').css("border", "2px solid #ec1313");
        $('#hold_rf').focus();
        $('#hold_rf_error').text("Please enter a message.").show();
        return false;
      }
      $.ajax({
        url: "vw_address_approve.php",
        data: holform.serialize() + "&action=Hold",
        type: 'POST',
        success: function (data) {
          if (data == 1) {
            swal({
              title: 'Address Hold',
              text: 'Successfully Hold!',
              type: 'success',
              confirmButtonColor: '#DD6B55'
            }, function () {
              window.history.go(-1);
            });
          }
        }
      });
    });

    $('#release_Submit,.release_Submit').on('click', function (event) {
      var msg = $('#release_rf').val();
      var relform = $('#submitReleaseForm');
      var action_type = $('#action_type').val();

      if (msg == '') {
        $('#release_rf').css("border", "2px solid #ec1313");
        $('#release_rf').focus();
        $('#release_rf_error').text("Please enter a message.").show();
        return false;
      }
      $.ajax({
        url: "vw_address_approve.php",
        data: relform.serialize() + "&action=Release",
        type: 'POST',
        success: function (data) {
          if (data == 1) {
            swal({
              title: 'Address Release',
              text: 'Successfully Released!',
              type: 'success',
              confirmButtonColor: '#DD6B55'
            }, function () {
              window.history.go(-1);
            });
          }
        }
      });
    });

    $('textarea').on('input', function () {
      $(this).css("border", "");
      $(this).next('.error-message').hide();
    });

    $('#hold_days').on('input', function () {
      $(this).css("border", "");
      $('#hold_days_error').hide();
    });
  });
</script>