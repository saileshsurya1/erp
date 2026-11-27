<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include_once('../../../approvalmatrixfunction.php');

date_default_timezone_set("Asia/Kolkata");

// error_reporting(E_ALL);
// ini_set('display_errors', 1); 

$id = $_GET['id'];
$manual_id = isset($_GET['manual_id']) ? $_GET['manual_id'] : 0; 
$pg_type = isset($_GET['pg_type']) ? $_GET['pg_type'] : ''; 
//======================================================================
    $result = mysqli_query($con, "SELECT x.*, de.*,ms.*,ms.id as manual_id, de.id as details_id, fbi.id AS fbi_id, fbi.pr_num, fpe.payment_mode,o.organisation, pr.pname, sp.spname
        FROM single_statement_main_details x
        LEFT JOIN single_statement_details de ON x.id = de.parent_id
        LEFT JOIN single_manual_statement ms ON ms.single_deatils_id = de.id
        LEFT JOIN fin_banking_imports fbi 
          ON DATE(fbi.transac_dt) = DATE(de.transaction_date) 
          AND fbi.reference = de.utr_number
          AND fbi.account_num = de.account_number
          AND fbi.transac_type = de.amount_type
          AND fbi.transac_amt = de.amount
        LEFT JOIN fin_payment_entry fpe ON fpe.bnkimprt_id = fbi.id
        LEFT JOIN prj_project pr ON x.project_id = pr.id
        LEFT JOIN prj_subproject sp ON x.subproject_id = sp.id
        LEFT JOIN prj_organisation o ON x.organization_id = o.id
        WHERE x.id = '$id'");

  $fetch = mysqli_fetch_object($result);
  $organisation      = $fetch->organisation ? $fetch->organisation : 'NA';
  $pname             = $fetch->pname ? $fetch->pname : 'NA';
  $spname            = !empty($fetch->spname) ? $fetch->spname : 'NA';
  $bank_account_name = !empty($fetch->bank_account_name) ? $fetch->bank_account_name : 'NA';
  $upload_file       = !empty($fetch->upload_file) ? $fetch->upload_file : 'NA';

  $created_on        = (!empty($fetch->manual_created_on) && $fetch->manual_created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->manual_created_on)) : '0000-00-00';
  $created_by        = !empty($fetch->manual_created_by) ? $fetch->manual_created_by : 'Na';
  $createdby         = !empty(getAllemployeedetails($con, $created_by)) ? getAllemployeedetails($con, $created_by) : "Not Available";
  $bulk_import       = $fetch->bulk_import == 1 ? 'No' : ($fetch->bulk_import == 2 ? 'Yes' : 'NA');
  $fbi_id            =  $fetch->fbi_id  ?: 'na';
  $details_id        =  $fetch->details_id  ?:'na';
  $pr_num            =  $fetch->pr_num  ?: 'na';
  $manual_unique_id  =  $fetch->manual_unique_id  ?: 'na'; 
  $payment_mode      =  $fetch->payment_mode  ?: 'na'; 
?>

<title>Manual Match Bank Deatils</title>: Suryam Group</title>
<link rel="stylesheet" type="text/css" href="bankview.css" >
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
              <h4 class="mb-1 fw-bolder">Manual Match Bank Validation Statement Upload Details</h4>
            </div>
            <div class="list_icon d-flex align-items-center" style="flex: 0 0 auto;">
              <?php
             // $id = $_GET['id'];
              ?>
              <div class="" id="down_sec">
                <a href="manual_view_pdf.php?id=<?php echo htmlspecialchars($id); ?>&pg_type=<?php echo urlencode($pg_type); ?>&manual_id=<?php echo urlencode($manual_id); ?>"
                  class="btn btn-light btn-sm me-2" data-bs-toggle="tooltip" data-bs-placement="bottom"
                  title="Download Manual Match Bank upload PDF" target="_blank" style="margin-right: 10px;" aria-label="Download Manual Match Bank upload PDF">
                  <i class="fa-solid fa-file-pdf fa-xl" style="color: #c12f2f;"></i>
                </a>
                <a href="manual_view_excel.php?id=<?php echo htmlspecialchars($id); ?>&pg_type=<?php echo urlencode($pg_type); ?>&manual_id=<?php echo urlencode($manual_id); ?>"
                  class="btn btn-light btn-sm me-2" data-bs-toggle="tooltip" data-bs-placement="bottom"
                  title="Download Manual Match Bank Upload Excel" target="_blank" style="margin-right: 10px;"
                  aria-label="Download Manual Match Bank upload Excel">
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
            <div class="panel-heading section-heading">
              <h4 class="mb-0 statement-title"><i class="fa fa-info-circle"></i>Basic Details</h4>
            </div>
            <div class="panel-body aligned-form">
              <div class="row">
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Unique Id:<span class="s-value"><?= $manual_unique_id ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Id:<span class="s-value"><?= $details_id ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Matched Id:<span class="s-value"><?= $fbi_id ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">PR Number:<span class="s-value"><?= $pr_num ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Payment Mode:<span class="s-value"><?= $payment_mode ?></span></label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Organization:<span class="s-value"><?= $organisation ?></span></label>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Project:<span class="s-value"><?= $pname ?></span></label>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Sub Project:<span class="s-value"><?= $spname ?></span></label>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Bank Account Name:<span
                        class="s-value"><?= $bank_account_name ?></span></label>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label class="c-label">Import Status<span
                        class="s-value"><?= $bulk_import ?></span></label>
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
                    <label class="c-label">Upload File:<span class="s-value">
                      <?php
                        if (!empty($upload_file) && $upload_file !== 'NA') {
                            $isBulkImport = isset($fetch->bulk_import) && $fetch->bulk_import == 2;
                            $folder = $isBulkImport ? 'uploads/excel/' : 'uploads/image/';
                            
                            $file_path = SITE_URL . "/basic/finance/payment/single_bank_upload/" . $folder . $upload_file;                          
                            $display_name = basename($upload_file);

                            echo "<a href='{$file_path}' target='_blank' 
                                    style='color: blue; text-decoration: underline;'>
                                    {$display_name}
                                  </a>";
                        } else {
                            echo "No file uploaded.";
                        }
                      ?>
                      </span>
                    </label>
                  </div>
                </div>
                
              </div>
            </div>
          </div>
          <!-- ================= END BASIC DETAILS ================= -->
          <!-- ================= STATEMENT DETAILS PANEL ================= -->
          <div class="panel">
            <div class="panel-heading section-heading">
              <h4 class="mb-0 statement-title">
                <i class="fa fa-university"></i> Statement Details
              </h4>
            </div>

            <div class="panel-body p-0">
              <div class="table-responsive" style="max-height: 400px; overflow-x: auto; overflow-y: auto;">
                <table class="table table-bordered table-striped mb-0">
                  <thead>
                    <tr class="success">
                      <th>Sl. No</th>
                      <th>Transaction Date</th>
                      <th>Reference Number</th>
                      <th>From Account Number</th>
                      <th>To Account Number</th>
                      <th>Amount Type</th>
                      <th>Amount</th> 
                      <th>Payee Name</th>                                         
                      <th>Description / Remark</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php          
                    $sql_details = "SELECT de.* FROM single_statement_details de  WHERE de.id = '$details_id'";            
                    $result_details = mysqli_query($con, $sql_details);
                    if (mysqli_num_rows($result_details) > 0) {
                        $slno = 1;
                        while ($row = mysqli_fetch_object($result_details)) {
                            $transaction_date  = (!empty($row->transaction_date) && $row->transaction_date != '0000-00-00' && $row->transaction_date != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($row->transaction_date)) : 'NA';
                            $account_number    = !empty($row->account_number) ? $row->account_number : 'NA';
                            $utr_number        = !empty($row->utr_number) ? $row->utr_number : 'NA';
                            $to_account_number = !empty($row->to_account_number) ? $row->to_account_number : 'NA';
                            $amount_type       = !empty($row->amount_type) ? $row->amount_type : 'NA';
                            $amount            = !empty($row->amount) ? $row->amount : 'NA';
                            $description       = !empty($row->description) ? $row->description : 'NA';
                            $payee_name        = !empty($row->payee_name) ? $row->payee_name : 'NA';

                            echo "<tr>
                                    <td>{$slno}</td>
                                    <td>{$transaction_date}</td>
                                    <td>{$utr_number}</td>
                                    <td>{$account_number}</td>
                                    <td>{$to_account_number}</td>
                                    <td>{$amount_type}</td>
                                    <td>{$amount}</td>      
                                    <td>{$payee_name}</td>                            
                                    <td>{$description}</td>
                                  </tr>";
                            $slno++;
                        }
                    } else {
                        echo "<tr><td colspan='9' class='text-center'>No transaction details found.</td></tr>";
                    }
                  ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <!--================================= END STATEMENT DETAILS ========================================== -->

          <div class="panel">
            <div class="panel-heading section-heading">
              <h4 class="mb-0 statement-title">
                <i class="fa-solid fa-clock fa-beat"></i> Modification History
              </h4>
            </div>
            <div class="panel-body p-0">
              <div class="table-responsive">
                <table class="table table-bordered mb-0">
                  <thead>
                    <tr class="success">
                        <th>Sl. No</th>                        
                        <th>New Reference</th>
                        <th>Old Reference</th>
                        <th>Modified By</th>
                        <th>Modified On</th>                        
                    </tr>
                  </thead>
                  <tbody>
                  <?php    
                                 
                    $sql_details = "SELECT ms.* FROM single_manual_statement ms  WHERE ms.id = '$manual_id'";                  
                    $result_details = mysqli_query($con, $sql_details);

                    if (mysqli_num_rows($result_details) > 0) {
                        $slno = 1;
                        while ($row = mysqli_fetch_object($result_details)) {
                          $manual_created_on        = (!empty($row->manual_created_on) && $row->manual_created_on !== '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($row->manual_created_on)) : 'NA';
                          $manual_created_by = !empty($row->manual_created_by)? getAllemployeedetails($con, $row->manual_created_by): "Not Available";
                          $old_utr           = !empty($row->old_utr) ? $row->old_utr : 'NA';
                          $new_utr           = !empty($row->new_utr) ? $row->new_utr : 'NA';
                            

                          echo "<tr>
                                  <td>{$slno}</td>
                                  <td>{$new_utr}</td>
                                  <td>{$old_utr}</td>
                                  <td>{$manual_created_by}</td>
                                  <td>{$manual_created_on}</td>
                                </tr>";
                          $slno++;
                        }
                    } else {
                        echo "<tr><td colspan='9' class='text-center'>No transaction details found.</td></tr>";
                    }
                  ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
      </div>

      <!------------------------------->
      <div class="row">
        <?php
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $created_by      = $fetch->manual_created_by;
        $url             = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_pending";
        $menuid          = getMenuById($con, $url);
        $stage           = $fetch->manual_stage_no;
        $status          = $fetch->manual_appr_status;
        $project_id      = $fetch->project_id;
        $subproj_id      = $fetch->subproject_id;
        $deptid             = getdeptid($con, $created_by);
        $request_amount     = $fetch->amount;
        $gettable           = "single_manual_statement_history";
        $colfield1          = "manual_id";
        $refdata1           = $fetch->manual_id;
        $colfield2          = "act_prsn";
        $colfield3          = "appr_status";
        $stageColumnHistory = "stage_no";
        $organization_id    = $fetch->org_id;

        $group_id_nm = "group_id";
        $where       = "$colfield1 = '$refdata1' ORDER BY id DESC LIMIT 1";
        $group_id    = getDbResult($con, $group_id_nm, $gettable, $where);

        $action_button_show = checkbutton($con, $menuid, $stage, $status, $project_id, $subproj_id, $deptid, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $organization_id, $group_id_nm, $group_id);

        $empdtls = explode(',', $action_button_show);

        $hold_check = mysqli_query($con, "SELECT manual_approve_by FROM single_manual_statement WHERE id='$manual_id' AND manual_appr_status='4' ORDER BY id DESC LIMIT 1");
        $hold_row   = mysqli_fetch_object($hold_check);
        $hold_exists = $hold_row ? true : false;

          if (in_array($sessionid, $empdtls) && isset($_GET['pg_type']) && in_array($_GET['pg_type'], ['all_pending', 'all_recheck', 'all_hold'])){

          ?>

        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="panel panel-default">
            <div class="panel-heading clearfix p-1 bg-dark">
              <div class="pull-left">
                  <div class="nav nav-pills">
                    <?php 
                      if (in_array($sessionid, $empdtls)) {
                        if ($status == '4' && $hold_row->manual_approve_by == $sessionid) {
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
                      }
                    ?>
                  </div>
              </div>
              <div class="panel-title pull-right p-0">
                  <div class="list_icon text-right">
                    <!--  <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                  </div>
              </div>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body p-1">
              <div class="tab-content p-0">
                  <div class="tab-pane fade <?php if ($status == '4' && $hold_row && $hold_row->manual_approve_by == $sessionid) { echo ''; } else { echo 'active in'; } ?>" id="approvel-pills">
                    <div class="row" id="approveform">
                      <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                <input type="hidden" name="manual_id" id="manual_id" value="<?php echo $manual_id; ?>">
                                <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                                <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
                                <input type="hidden" name="itemmsg" id="itemmsg" value="<?php echo $itemmsg; ?>">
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
                                <!-- Hold Reason -->
                                <div class="form-group">
                                    <label for="holdmessage"><h5 class="fw-bolder m-0">Hold Reason</h5></label>
                                    <textarea class="form-control" name="message" id="holdmessage" rows="3" style="resize: none;" required placeholder="Enter your message here..."></textarea>
                                </div>
                              </div>

                              <!-- Hold Days -->
                              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="form-group">
                                    <label for="hold_days"><h5 class="fw-bolder m-0">Hold Days</h5></label>
                                    <input type="number" class="form-control" name="hold_days" id="hold_days" placeholder="Enter no. of days" min="1" required>
                                </div>
                              </div>

                              <!-- Submit Button -->
                              <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                <input type="button" name="holdsubmit" id="holdsubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                              </div>

                              <!-- Error Message -->
                              <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="holderrormessage" style="display:none;" align="center">
                                <div style="padding-top: 20px;text-align: left;"> 
                                    <strong style="color:red;font-size: 14px;" id="holdemessage"></strong>
                                </div>
                              </div>
                        </form>
                    </div>
                  </div>
                  <?php if ($status == '4' && $hold_row && $hold_row->manual_approve_by == $sessionid) { ?>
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
          <div class="panel">
            <div class="panel-heading section-heading">
              <h4 class="mb-0 statement-title">
                <i class="fa-solid fa-clock fa-beat"></i> Action Trail
              </h4>
            </div>
            <div class="panel-body p-0">
              <div class="table-responsive">
                <table class="table table-bordered mb-0">
                  <thead>
                    <tr class="success text-center">
                        <th style="width: 73px;">Sl.NO</th>
                        <th>Status</th>
                        <th>Action By</th>
                        <th>Date</th>
                        <th>Message</th>
                        <th>IP Address</th>
                        <th>Reference Number</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                      $manual_id = $_GET['manual_id'];
                      $resqry = "SELECT * from  single_manual_statement_history where manual_id='$manual_id' order by id DESC";
                      $resultapp = mysqli_query($con, $resqry);
                      if (mysqli_num_rows($resultapp) == 0) {
                        echo '<tr><td colspan="7" class="text-center">No record found</td></tr>';
                      } else {
                        $i = 1;
                        while ($ftchappv = mysqli_fetch_object($resultapp)) {
                          ?>
                          <tr>
                            <td><?php echo $i; ?></td>
                            <td class="text-warning2 fw-bolder">
                              <?php echo $ftchappv->stage_remark; ?>
                            </td>
                            <td>
                              <?php
                              $action_by = !empty($ftchappv->act_prsn)? getAllemployeedetails($con, $ftchappv->act_prsn): "Not Available";
                              echo $action_by;
                              ?>
                            </td>
                            <td>
                              <?php echo (!empty($ftchappv->act_time) && $ftchappv->act_time != '0000-00-00 00:00:00')
                                ? date('d-m-Y H:i:s', strtotime($ftchappv->act_time))
                                : 'NA'; ?>
                            </td>
                            <td><?php echo $ftchappv->msg; ?></td>
                            <td><?php echo $ftchappv->ip_add; ?></td>
                            <td><?php echo $ftchappv->nw_utr; ?></td>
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
      <!------------------------------>

    </section>
  </form>
</div>
<!------------------------------>

<!-------------------------->
<?php require_once('../../../new_footer.php'); ?>

<?php include 'modal.php' ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$url       = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_pending";
$menuid    = getMenuById($con, $url);// provide menu id   
$id        = $_GET['manual_id'];
$sql       = mysqli_query($con, "SELECT * FROM `single_manual_statement_history` WHERE `id`=" . $id);
$fetch     = mysqli_fetch_object($sql);
$status    = $fetch->manual_appr_status;
$lo_type   = isset($_GET['pg_type']) ? $_GET['pg_type'] : '';

?>
<script>
  $(function () {
    $('[data-toggle="tooltip"]').tooltip()
  });

</script>
<script>
  $(document).ready(function () {
    $('#approvesubmit').click(function () {
      var msg                 = $('#message').val();
      var manual_id           = $('#manual_id').val();
      var menu_id             = $('#menu_id').val();
      var status              = $('#status').val();
      var stageno             = $('#stage').val();
      var action              = 'approve';
      var lo_type             = "all_pending";
      if (msg === '') {
        $('#emessage').html("Enter Message !");
        $('#errormessage').show().delay(6000).fadeOut();
        return false;
      }
      $.ajax({
        url: "manual_approval.php",
        type: "POST",
        data: {msg: msg, manual_id: manual_id, menu_id: menu_id,action: action, status: status, stageno: stageno, lo_type: lo_type},
          success: function (response) {
            response = response.trim();   
            if (response === "APPROVED") {
              Swal.fire({
                title: "Manual Match Bank Statement Upload Approved",
                text: "Successfully Approved!",
                icon: "success",
                confirmButtonColor: "#449d44"
              }).then(() => {
                document.location.href = document.referrer;
              });
            }
            else {Swal.fire({title: "Error",text: response,icon: "error"}); }
          }
      });
    });
  });

  $(document).ready(function () {
    $('#rechecksubmit').click(function () {
      var msg                 = $('#recheckmessage').val();
      var manual_id           = $('#manual_id').val();
      var menu_id             = $('#menu_id').val();
      var status              = $('#status').val();
      var stageno             = $('#stage').val();
      var actionrecheck       = 'recheck';
      var lo_type             = "my_all";
      if (msg === '') {
        $('#recheckemessage').html("Enter Message !");
        $('#recheckerrormessage').show().delay(6000).fadeOut();
        return false;
      }
      $.ajax({
        url: "manual_approval.php",
        type: "POST",
        data: {msg: msg, manual_id: manual_id, menu_id: menu_id, actionrecheck: actionrecheck, status: status, stageno: stageno, lo_type: lo_type},
          success: function (response) {
            response = response.trim(); 
            if (response === "RECHECKED") {
              Swal.fire({
                title: "Manual Match Bank Statement Upload Recheck",
                text: "Successfully Rechecked!",
                icon: "info",
                confirmButtonColor: "#31b0d5"
              }).then(() => {
                document.location.href = document.referrer;
              });
            } 
            else {Swal.fire({title: "Error",text: response,icon: "error"}); }
          }
      });

    });
  });

  $(document).ready(function () {
    $('#cancelsubmit').click(function () {
      var msg                 = $('#cancelmessage').val();
      var manual_id           = $('#manual_id').val();
      var menu_id             = $('#menu_id').val();
      var status              = $('#status').val();
      var stageno             = $('#stage').val();
      var actioncancel        = 'cancel';
      var lo_type             = "my_all";

      if (msg === '') {
        $('#cancelemessage').html("Enter Message !");
        $('#cancelerrormessage').show().delay(6000).fadeOut();
        return false;
      }
      $.ajax({
        url: "manual_approval.php",
        type: "POST",
        data: {msg: msg, manual_id: manual_id, menu_id: menu_id, actioncancel: actioncancel, status: status, stageno: stageno, lo_type: lo_type},
        success: function (response) {
          response = response.trim();          
          if (response === "CANCELLED") {
            Swal.fire({
              title: "Manual Match Bank Statement Upload Rejected",
              text: "Successfully Rejected!",
              icon: "error",
              confirmButtonColor: "#c9302c"
            }).then(() => {
              document.location.href = document.referrer;
            });
          }
          else {Swal.fire({title: "Error",text: response,icon: "error"}); }
        }
      });

    });

  });

  $(document).ready(function () {
    $('#holdsubmit').click(function () {
      var msg                 = $('#holdmessage').val();
      var manual_id           = $('#manual_id').val();
      var menu_id             = $('#menu_id').val();
      var hold_days           = $('#hold_days').val();
      var status              = $('#status').val();
      var stageno             = $('#stage').val();
      var actionhold          = 'hold';
      var lo_type             = "my_all";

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
        url: "manual_approval.php",
        type: "POST",
        data: { msg: msg,manual_id: manual_id, menu_id: menu_id, actionhold: actionhold,status: status,stageno: stageno, hold_days: hold_days, lo_type: lo_type },
        success: function (response) {
          response = response.trim();
          if (response === "Hold") {
            Swal.fire({
              title: "Manual Match Bank Statement Upload Hold",
              text: "Successfully Hold!",
              icon: "success",
              confirmButtonColor: "#ec971f"
            }).then(() => {
              document.location.href = document.referrer;
            });
          } 
          else {Swal.fire({title: "Error",text: response,icon: "error"}); }
        }
      });

    });
  });


  $(document).on('click', '.releasesubmit', function () {
    var form                = $(this).closest('form');
    var msg                 = form.find('textarea[name="release_rf"]').val();
    var manual_id           = $('#manual_id').val();
    var menu_id             = $('#menu_id').val();
    var status              = $('#status').val();
    var stageno             = $('#stage').val();
    var actionrelease       = 'release';
    var lo_type             = "my_all";
    if (msg === '') {
        form.find('#releaseemessage').html("Enter Message !");
        form.find('#releaseerrormessage').show().delay(6000).fadeOut();
        return false;
    }
    $.ajax({
      url: "manual_approval.php",
      type: "POST",
      data: {msg: msg, manual_id: manual_id, menu_id: menu_id,actionrelease: actionrelease, status: status, stageno: stageno, lo_type: lo_type },
      success: function (response) {
        response = response.trim();
        if (response === "Release") {
          Swal.fire({
            title: "Manual Match Bank Statement Upload Released",
            text: "Successfully Released!",
            icon: "success",
            confirmButtonColor: "#337ab7"
          }).then(() => {
              document.location.href = document.referrer;
          });
        } 
        else {Swal.fire({title: "Error",text: response,icon: "error"}); }
      }
    });
  });

</script>
