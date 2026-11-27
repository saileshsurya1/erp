<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include_once('../../../approvalmatrixfunction.php');
date_default_timezone_set("Asia/Kolkata");


$id           = $_GET['id'];
$pg_type      = isset($_GET['pg_type']) ? $_GET['pg_type'] : ''; 

// =================================================
$result = mysqli_query($con, "SELECT x.*,e.transport_name,y.fullname
                        FROM 
                            fin_transport_credit_lmt x  
                        INNER JOIN 
                            prj_transport e ON e.id = x.transport_id                 
                        INNER JOIN 
                            mstr_emp y ON x.created_by = y.id                      
                        WHERE 
                            x.id = '$id'");


$fetch = mysqli_fetch_object($result);


$request_by           = !empty(getAllemployeedetails($con, $fetch->created_by)) ? getAllemployeedetails($con, $fetch->created_by) : "Not Available";
$request_date         = ($fetch->created_on && $fetch->created_on != '0000-00-00') ? date('Y-m-d', strtotime($fetch->created_on)): '';
$transport_name       = !empty($fetch->transport_name) ? $fetch->transport_name : '';
$from_Dt              = ($fetch->fromdt && $fetch->fromdt != '0000-00-00') ? date('Y-m-d', strtotime($fetch->fromdt)): '';
$exp_dt              = ($fetch->exp_dt && $fetch->exp_dt != '0000-00-00') ? date('Y-m-d', strtotime($fetch->exp_dt)): '';
$org_id               = !empty($fetch->org_id) ? $fetch->org_id    : '';
$project_id           = !empty($fetch->prj_id) ? $fetch->prj_id    : '';
$subproject_id        = !empty($fetch->subprj_id) ? $fetch->subprj_id : '';

$req_amount           = !empty($fetch->trnsprt_crdt_lmt_amnt) ? $fetch->trnsprt_crdt_lmt_amnt : '';
$req_amount_words     = ($req_amount > 0) ? convertToIndianCurrency($req_amount) : '';

$msg               = !empty($fetch->msg) ? $fetch->msg : '';
$unique_id            = !empty($fetch->unique_id) ? $fetch->unique_id : '';



$createdby        = !empty(getAllemployeedetails($con, $fetch->created_by)) ? getAllemployeedetails($con, $fetch->created_by) : "Not Available";
$created_on       = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';


?>

<title>Transport Credit Limit Request Deatils: Suryam Group</title>
<style>
  
.table td {
  background-color: #fff;
  vertical-align: middle;
}
  .form-group {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    border-radius: 4px;

  }

  .aligned-form .row {
    display: flex;
    flex-wrap: wrap;
  }

  .aligned-form .col-md-3,
  .aligned-form .col-md-6 {
    display: flex;
  }

  .heading {
    color: green;
    text-align: center;
    font-size: 15px;
    font-weight: bold;
  }

  .section-headingview {
    background: linear-gradient(90deg, #efefef 0%, #dcdcdc 100%);
    padding: 12px 18px;
    border-bottom: 2px solid #c0c0c0;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
  }

  .section-headingview h4 {
    font-weight: 700;
    color: #333;
    letter-spacing: 0.3px;
    margin: 0;
    display: flex;
    align-items: center;
  }

  .section-headingview h4 i {
    color: #6c757d;
    margin-right: 8px;
  }

  .header-content {
    flex-grow: 1;
    text-align: center;
  }

  .header-content h4,
  .header-content h5 {
    margin: 0;
    line-height: 1.2;
  }

  .s-value {
    color: #555;
    margin-left: 5px;
  }

  .scrollable-table {
    max-height: 400px; 
    overflow-y: auto;
    display: block;
  }

  .scrollable-table thead, 
  .scrollable-table tbody tr {
    display: table;
    width: 100%;
    table-layout: fixed;
  }

  .scrollable-table thead {
    width: calc(100% - 1em); 
  }

 
.status-rect {
    background: var(--bg-clr);
    color: var(--font-clr-white-rglr);
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: 600;
    display: inline-block;
    text-align: center;
}


  </style>

<div id="page-wrapper">
  <form name="form" id="formsubmit" method="post" action="" class="forms-sample" enctype="multipart/form-data"
    onsubmit="return validateForm()">
    <section class="top-sec">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div
            class="alert-success p-3 fw-bolder position-relative rounded d-flex align-items-center justify-content-center">
            <div class="list_icon d-flex align-items-center" style="visibility: hidden; flex: 0 0 auto;">
              <a><i class="fa-duotone fa-square-left fa-2x"></i></a>
            </div>
            <div class="header-content text-center flex-grow-1">
              <h4 class="mb-1 fw-bolder">Transport Credit Limit Details</h4>
            </div>
            <div class="list_icon d-flex align-items-center" style="flex: 0 0 auto;">
              <?php
              $id = $_GET['id'];
              ?>
              <div class="" id="down_sec">
                <a href="Trnsprt_crdt_lmit_viewpdf.php?id=<?php echo htmlspecialchars($id); ?>&pg_type=<?php echo urlencode($pg_type); ?>"
                  class="btn btn-light btn-sm me-2" data-bs-toggle="tooltip" data-bs-placement="bottom"
                  title="Download PDF" style="margin-right: 10px;" aria-label="Download PDF" target="_blank">
                  <i class="fa-solid fa-file-pdf fa-xl" style="color: #c12f2f;"></i>
                </a>
                <a href="Trnsprt_crdt_lmit_viewexcel.php?id=<?php echo htmlspecialchars($id); ?>&pg_type=<?php echo urlencode($pg_type); ?>"
                  class="btn btn-light btn-sm me-2" data-bs-toggle="tooltip" data-bs-placement="bottom"
                  title="Download Excel" target="_blank" style="margin-right: 10px;"
                  aria-label="Download Excel">
                  <i class="fa-solid fa-file-excel fa-xl" style="color: #1d6f42;"></i>
                </a>
              </div>
              <a href="#" onclick="location.href = document.referrer; return false;"
                aria-label="Go back to previous page">
                <i class="fa-duotone fa-square-left fa-2x"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

          <!-- ================= BASIC DETAILS PANEL ================= -->
          <div class="panel">
            <div class="panel-heading section-headingview">
              <h4 class="mb-0 statement-title"><i class="fa fa-info-circle"></i>Basic Details</h4>
            </div>
            <div class="panel-body aligned-form">
              <div class="row">  
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Request No:<span class="s-value"><?= $unique_id ?></span></label>
                  </div>
                </div>             
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Transporter Name:<span class="s-value"><?= $transport_name ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">From Date:<span class="s-value"><?= $from_Dt ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Expiry Date:<span class="s-value"><?= $exp_dt ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Request Amount:<span class="s-value" style="color: blue;">₹<?= number_format($req_amount, 2) ?></span></label>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Request Amount in Words:<span class="s-value"  style="color: blue;"><?= $req_amount_words ?></span></label>
                  </div>
                </div>


                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Created On:<span class="s-value"><?= $created_on ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Created By:<span class="s-value"><?= $createdby ?></span></label>
                  </div>
                </div>    
                
                                                        
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Message:<span class="s-value"><?= $msg ?></span></label>
                  </div>
                </div>
                
              </div>
            </div>
          </div>

          <!-- ================= END BASIC DETAILS ================= -->
      
        </div>
      </div>

      <!------------------------------->
      <div class="row">
        <?php
          $sessionid       = $_SESSION['ERP_SESS_ID'];
          $created_by      = $fetch->created_by;
          $url             = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=pending";
          $menuid          = getMenuById($con, $url);
          $stage           = $fetch->stage_no;
          $status          = $fetch->approve_status;
          $project_id      = $fetch->prj_id;
          $subproj_id      = $fetch->sub_prj_id;
          $deptid             = getdeptid($con, $created_by);
          $request_amount     = $fetch->trnsprt_crdt_lmt_amnt;
          $gettable           = "fin_transport_credit_lmt_histry";
          $colfield1          = "trnsprt_crdt_lmt_id";
          $refdata1           = $fetch->id;
          $colfield2          = "approve_by";
          $colfield3          = "aprv_status";
          $stageColumnHistory = "stage_no";
          $organization_id    = $fetch->org_id;

          $group_id_nm = "group_id";
          $where = "$colfield1 = '$refdata1' ORDER BY id DESC LIMIT 1";
          $group_id = getDbResult($con, $group_id_nm, $gettable, $where);
        

          $action_button_show = checkbutton($con, $menuid, $stage, $status, $project_id, $subproj_id, $deptid, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $organization_id, $group_id_nm, $group_id);

          $empdtls = explode(',', $action_button_show);

          $hold_check = mysqli_query($con, "SELECT final_approved_by FROM fin_transport_credit_lmt WHERE id='$id' AND approve_status='4' ORDER BY id DESC LIMIT 1");
          $hold_row   = mysqli_fetch_object($hold_check);
          $hold_exists = $hold_row ? true : false;

        if (isset($_GET['pg_type']) && in_array($_GET['pg_type'], ['pending', 'recheck', 'hold'])){

        ?>

          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
              <div class="panel-heading clearfix p-1 bg-dark">
                <div class="pull-left">
                    <div class="nav nav-pills">
                      <?php 
                          if ($status == '4' && $hold_row->final_approved_by == $sessionid) {
                              ?>
                              <a class="btn btn-primary" href="javascript:void(0);" aria-expanded="true" name="release" id="<?= $id; ?>">Release</a>

                              <?php
                          } else {
                            ?>
                            <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false" name="approve" id="<?= $id; ?>">Approve</a>
                            <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false" name="recheck" id="<?= $id; ?>">Recheck</a>
                            <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>
                            <?php
                            if ($status != '4' && $status != '3') {
                                  ?>
                                  <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false" name="hold" id="<?= $id; ?>">Hold</a>
                                  <?php
                            }
                          }
                          
                      ?>
                    </div>
                </div>
                <div class="panel-title pull-right p-0">
                    <div class="list_icon text-right">
                    </div>
                </div>
              </div>
              <!-- /.panel-heading -->
              <div class="panel-body p-1">
                <div class="tab-content p-0">
                    <div class="tab-pane fade <?php if ($status == '4' && $hold_row && $hold_row->final_approved_by == $sessionid) { echo ''; } else { echo 'active in'; } ?>" id="approvel-pills">
                      <div class="row" id="approveform">
                        <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                  <input type="hidden" name="parent_id" id="parent_id" value="<?php echo $id; ?>">
                                  <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                  <input type="hidden" name="apval_status" id="apval_status" value="<?php echo $status; ?>">
                                  <input type="hidden" name="stage_no" id="stage_no" value="<?php echo $stage; ?>">
                                  <input type="hidden" name="crdt_amt" id="crdt_amt" value="<?php echo $request_amount; ?>">
                                  <input type="hidden" name="group_id" id="group_id" value="<?php echo $group_id; ?>">
                                  <label for="cancel_rf"><h5 class="fw-bolder m-0">Approver Reason</h5></label>
                                  <textarea class="form-control" name="message" id="message" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                </div>
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                <input type="button" name="approvesubmit" id="approvesubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder" >
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="errormessage" style="display:none;" align="center">
                                <div class="" style="padding-top: 20px;text-align: left;">
                                  <strong style="color:red;font-size: 14px;" id="emessage"></strong>
                                </div>
                            </div>
                        </form>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="recheck-pills">
                      <div class="row">
                        <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                  <label for="cancel_rf"><h5 class="fw-bolder m-0">Recheck Reason</h5></label>
                                  <textarea class="form-control" name="msg" id="recheckmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                </div>
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                <input type="button" name="rechecksubmit" id="rechecksubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="recheckerrormessage" style="display:none;" align="center">
                                <div class="" style="padding-top: 20px;text-align: left;"> 
                                  <strong style="color:red;font-size: 14px;" id="recheckemessage"></strong>
                                </div>
                            </div>
                          </form>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="reject-pills">
                      <div class="row">
                        <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                  <label for="cancel_rf"><h5 class="fw-bolder m-0">Cancel Reason</h5></label>
                                  <textarea class="form-control" name="message" id="cancelmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                </div>
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                <input type="button" name="cancelsubmit" id="cancelsubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="cancelerrormessage" style="display:none;" align="center">
                                  <div class="" style="padding-top: 20px;text-align: left;"> 
                                      <strong style="color:red;font-size: 14px;" id="cancelemessage"></strong>
                                  </div>
                            </div>
                          </form>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="hold-pills">
                      <div class="row">
                          <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                      <label for="holdmessage"><h5 class="fw-bolder m-0">Hold Reason</h5></label>
                                      <textarea class="form-control" name="message" id="holdmessage" rows="3" style="resize: none;" required placeholder="Enter your message here..."></textarea>
                                  </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                  <div class="form-group">
                                      <label for="hold_days"><h5 class="fw-bolder m-0">Hold Days</h5></label>
                                      <input type="number" class="form-control" name="hold_days" id="hold_days" placeholder="Enter no. of days" min="1" required>
                                  </div>
                                </div>
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                  <input type="button" name="holdsubmit" id="holdsubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="holderrormessage" style="display:none;" align="center">
                                  <div style="padding-top: 20px;text-align: left;"> 
                                      <strong style="color:red;font-size: 14px;" id="holdemessage"></strong>
                                  </div>
                                </div>
                          </form>
                      </div>
                    </div>
                    <?php if ($status == '4' && $hold_row && $hold_row->final_approved_by == $sessionid) { ?>
                      <div class="row">
                          <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                  <label for="release_rf"><h5 class="fw-bolder m-0">Release Reason</h5></label>
                                  <textarea class="form-control" name="release_rf" id="releasemessage" rows="3" style="resize: none;" required placeholder="Enter your message here..."></textarea>
                                </div>
                            </div>
                            <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                              <input type="button" name="releasesubmit" class="releasesubmit btn btn-warning mr-2 fw-bolder" value="SUBMIT">
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="releaseerrormessage" style="display:none;" align="center">
                                <div class="" style="padding-top: 20px;text-align: left;">
                                  <strong style="color:red;font-size: 14px;" id="releaseemessage"></strong>
                                </div>
                            </div>
                          </form>
                      </div>
                    <?php } ?>
                </div>
              </div>
              <!-- /.panel-body -->       
            </div>
          </div>
        <?php } ?>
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
                                            <thead class="bg-success text-center">
                                              <tr>
                                                  <th style="width: 73px;">Sl.NO</th>
                                                  <th>Status</th>
                                                  <th>Action By</th>
                                                  <th>Date</th>
                                                  <th>Message</th>
                                                  <th>IP Address</th>
                                              </tr>
                                            </thead>
                                            <tbody>
                                              <?php
                                              $trns_crdt_id = $_GET['id'];

                                              $resqry = "SELECT * from  fin_transport_credit_lmt_histry where trnsprt_crdt_lmt_id='$trns_crdt_id' order by id DESC";
                                              $resultapp = mysqli_query($con, $resqry);
                                              
                                              if (mysqli_num_rows($resultapp) == 0) {
                                                echo '<tr><td colspan="7" class="text-center">No record found</td></tr>';
                                              } else {
                                                $i = 1;
                                                while ($ftchappv = mysqli_fetch_object($resultapp)) {
                                                  ?>
                                                  <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td class="text-warning2 fw-bolder"><?php echo $ftchappv->remark;?></td>
                                                    <td>
                                                      <?php
                                                      $action_by = !empty($ftchappv->approve_by)? getAllemployeedetails($con, $ftchappv->approve_by): "Not Available";
                                                      echo $action_by;
                                                      ?>
                                                    </td>
                                                    <td>
                                                      <?php echo (!empty($ftchappv->created_on) && $ftchappv->created_on != '0000-00-00 00:00:00')
                                                        ? date('d-m-Y H:i:s', strtotime($ftchappv->created_on))
                                                        : 'NA'; ?>
                                                    </td>
                                                    <td><?php echo $ftchappv->message; ?></td>
                                                    <td><?php echo $ftchappv->ip_address; ?></td>                         

                                                  </tr>
                                                  <?php
                                                  $i++;
                                                }
                                              }
                                              ?>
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
      </div>
      <!------------------------------>

    </section>
  </form>
</div>
<!------------------------------>

<!-------------------------->
<?php require_once('../../../new_footer.php'); ?>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$url       = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=pending";
$menuid    = getMenuById($con, $url);
$id        = $_GET['id'];
$sql       = mysqli_query($con, "SELECT * FROM `fin_transport_credit_lmt` WHERE `id`=" . $id);
$fetch     = mysqli_fetch_object($sql);
$status    = $fetch->approve_status;
$lo_type   = isset($_GET['pg_type']) ? $_GET['pg_type'] : '';

?>

<script>
  $(function () {
    $('[data-toggle="tooltip"]').tooltip()
  });
</script>

<script>

  // ===================== APPROVE =====================
  $(document).ready(function () {
    $('#approvesubmit').click(function () {
      var msg       = $('#message').val();
      var parent_id = $('#parent_id').val();
      var menu_id   = $('#menu_id').val();
      var status    = $('#apval_status').val();
      var stageno   = $('#stage_no').val();
      var amount    = $('#crdt_amt').val();
      var group_id  = $('#group_id').val();
      var action    = 'approve'; // FIX: must match PHP check (lowercase)
      var lo_type   = "mylist";

      if (msg === '') {
        $('#emessage').html("Enter Message !");
        $('#errormessage').show().delay(6000).fadeOut();
        return false;
      }
      $.ajax({
        url: "submit_Trnsprt_apvl.php",
        type: "POST",
        data: {
          msg: msg,
          parent_id: parent_id,
          menu_id: menu_id,
          action: action,
          status: status,
          stageno: stageno,
          lo_type: lo_type,
          amount: amount,
          group_id: group_id
        },
        success: function (response) {
          response = response.trim();
          if (response === "APPROVED") {
            Swal.fire({
              title: "Transport Credit Limit Details Approved",
              text: "Successfully Approved!",
              icon: "success",
              confirmButtonColor: "#449d44"
            }).then(() => {
              document.location.href = document.referrer;
            });
          } else if (response === "FAILED") {
            Swal.fire({ title: "Approval Failed", text: "Something went wrong!", icon: "error" });
          } else {
            Swal.fire({ title: "Unknown Response", text: response, icon: "warning" });
          }
        }
      });
    });
  });

  // ===================== RECHECK =====================
  // FIX: success callback was accidentally nested inside the data object
  $(document).ready(function () {
    $('#rechecksubmit').click(function () {
      var msg       = $('#recheckmessage').val();
      var parent_id = $('#parent_id').val();
      var menu_id   = $('#menu_id').val();
      var status    = $('#apval_status').val();
      var stageno   = $('#stage_no').val();
      var amount    = $('#crdt_amt').val();
      var group_id  = $('#group_id').val();
      var action    = 'recheck'; // FIX: use 'action' key for consistency
      var lo_type   = "mylist";

      if (msg === '') {
        $('#recheckemessage').html("Enter Message !");
        $('#recheckerrormessage').show().delay(6000).fadeOut();
        return false;
      }
      $.ajax({
        url: "submit_Trnsprt_apvl.php",
        type: "POST",
        data: {
          msg: msg,
          parent_id: parent_id,
          menu_id: menu_id,
          action: action,        // FIX: unified key name
          status: status,
          stageno: stageno,
          lo_type: lo_type,
          amount: amount,
          group_id: group_id
        },
        success: function (response) {   // FIX: moved outside data object
          response = response.trim();
          if (response === "RECHECKED") {
            Swal.fire({
              title: "Transport Credit Limit Details Recheck",
              text: "Successfully Rechecked!",
              icon: "info",
              confirmButtonColor: "#31b0d5"
            }).then(() => {
              document.location.href = document.referrer;
            });
          } else if (response === "FAILED") {
            Swal.fire({ title: "Recheck Failed", text: "Something went wrong!", icon: "error" });
          } else {
            Swal.fire({ title: "Unknown Response", text: response, icon: "warning" });
          }
        }
      });
    });
  });

  // ===================== REJECT =====================
  $(document).ready(function () {
    $('#cancelsubmit').click(function () {
      var msg       = $('#cancelmessage').val();
      var parent_id = $('#parent_id').val();
      var menu_id   = $('#menu_id').val();
      var status    = $('#apval_status').val();
      var stageno   = $('#stage_no').val();
      var amount    = $('#crdt_amt').val();
      var group_id  = $('#group_id').val();
      var action    = 'cancel'; // FIX: unified key name
      var lo_type   = "mylist";

      if (msg === '') {
        $('#cancelemessage').html("Enter Message !");
        $('#cancelerrormessage').show().delay(6000).fadeOut();
        return false;
      }
      $.ajax({
        url: "submit_Trnsprt_apvl.php",
        type: "POST",
        data: {
          msg: msg,
          parent_id: parent_id,
          menu_id: menu_id,
          action: action,
          status: status,
          stageno: stageno,
          lo_type: lo_type,
          amount: amount,
          group_id: group_id
        },
        success: function (response) {
          response = response.trim();
          if (response === "CANCELLED") {
            Swal.fire({
              title: "Transport Credit Limit Details Rejected",
              text: "Successfully Rejected!",
              icon: "error",
              confirmButtonColor: "#c9302c"
            }).then(() => {
              document.location.href = document.referrer;
            });
          } else if (response === "FAILED") {
            Swal.fire({ title: "Rejection Failed", text: "Something went wrong!", icon: "error" });
          } else {
            Swal.fire({ title: "Unknown Response", text: response, icon: "warning" });
          }
        }
      });
    });
  });

  // ===================== HOLD =====================
  // FIX: was posting to wrong file "pattypayment_approval.php" — corrected to submit_Trnsprt_apvl.php
  $(document).ready(function () {
    $('#holdsubmit').click(function () {
      var msg       = $('#holdmessage').val();
      var parent_id = $('#parent_id').val();
      var menu_id   = $('#menu_id').val();
      var hold_days = $('#hold_days').val();
      var status    = $('#apval_status').val();
      var stageno   = $('#stage_no').val();
      var amount    = $('#crdt_amt').val();
      var group_id  = $('#group_id').val();
      var action    = 'hold'; // FIX: unified key name
      var lo_type   = "mylist";

      if (msg === '') {
        $('#holdemessage').html("Enter Message !");
        $('#holderrormessage').show().delay(6000).fadeOut();
        return false;
      }
      if (hold_days === '' || hold_days <= 0) {
        $('#holdemessage').html("Enter valid Hold Days !");
        $('#holderrormessage').show().delay(6000).fadeOut();
        return false;
      }
      $.ajax({
        url: "submit_Trnsprt_apvl.php",  // FIX: corrected URL
        type: "POST",
        data: {
          msg: msg,
          parent_id: parent_id,
          menu_id: menu_id,
          action: action,
          status: status,
          stageno: stageno,
          hold_days: hold_days,
          lo_type: lo_type,
          amount: amount,
          group_id: group_id
        },
        success: function (response) {
          response = response.trim();
          if (response === "HOLD") {
            Swal.fire({
              title: "Transport Credit Limit Details Hold",
              text: "Successfully Hold!",
              icon: "success",
              confirmButtonColor: "#ec971f"
            }).then(() => {
              document.location.href = document.referrer;
            });
          } else if (response === "FAILED") {
            Swal.fire({ title: "Hold Failed", text: "Something went wrong!", icon: "error" });
          } else {
            Swal.fire({ title: "Unknown Response", text: response, icon: "warning" });
          }
        }
      });
    });
  });

  // ===================== RELEASE =====================
  // FIX: was posting to wrong file "pattypayment_approval.php" — corrected to submit_Trnsprt_apvl.php
  $(document).on('click', '.releasesubmit', function () {
    var form      = $(this).closest('form');
    var msg       = form.find('textarea[name="release_rf"]').val();
    var parent_id = $('#parent_id').val();
    var menu_id   = $('#menu_id').val();
    var status    = $('#apval_status').val();
    var stageno   = $('#stage_no').val();
    var amount    = $('#crdt_amt').val();
    var group_id  = $('#group_id').val();
    var action    = 'release'; // FIX: unified key name
    var lo_type   = "mylist";

    if (msg === '') {
      form.find('#releaseemessage').html("Enter Message !");
      form.find('#releaseerrormessage').show().delay(6000).fadeOut();
      return false;
    }
    $.ajax({
      url: "submit_Trnsprt_apvl.php",  // FIX: corrected URL
      type: "POST",
      data: {
        msg: msg,
        parent_id: parent_id,
        menu_id: menu_id,
        action: action,
        status: status,
        stageno: stageno,
        lo_type: lo_type,
        amount: amount,
        group_id: group_id
      },
      success: function (response) {
        response = response.trim();
        if (response === "RELEASED") {
          Swal.fire({
            title: "Transport Credit Limit Details Released",
            text: "Successfully Released!",
            icon: "success",
            confirmButtonColor: "#337ab7"
          }).then(() => {
            document.location.href = document.referrer;
          });
        } else if (response === "FAILED") {
          Swal.fire({ title: "Release Failed", text: "Something went wrong!", icon: "error" });
        } else {
          Swal.fire({ title: "Unknown Response", text: response, icon: "warning" });
        }
      }
    });
  });

</script>