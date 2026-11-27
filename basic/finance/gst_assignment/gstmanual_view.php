<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../approvalmatrixfunction.php');

date_default_timezone_set("Asia/Kolkata");


$gst_manual_id = $_GET['id'];
$eid = $_GET['eid'];
$pg_type = isset($_GET['pg_type']) ? $_GET['pg_type'] : ''; 


// ----------------- -----------------
    $result = mysqli_query($con, "SELECT m.*,b.*
            FROM fin_gst_inout_bulkupl b
            LEFT JOIN fin_manual_erpgst m ON m.bulk_excel_gstid = b.id
            WHERE b.id = '$eid' AND m.id = '$gst_manual_id'");


  $fetch = mysqli_fetch_object($result);

  $gstin_of_supplier = $fetch->gstin_of_supplier ? $fetch->gstin_of_supplier : 'NA';
  $trade_legal_name  = !empty($fetch->trade_legal_name) ? $fetch->trade_legal_name : 'NA';
  $created_on        = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
  $created_by        = !empty($fetch->created_by) ? $fetch->created_by : 'Na';
  $createdby         = !empty(getAllemployeedetails($con, $created_by)) ? getAllemployeedetails($con, $created_by) : "Not Available";
  $req_no            =  $fetch->req_no  ?: 'na';
  $invoice_number    =  $fetch->invoice_number  ?:'na';
  $invoice_type      =  $fetch->invoice_type  ?: 'na';
  $invoice_date      =  $fetch->invoice_date  ?: 'na';
  $invoice_value     =  $fetch->invoice_value  ?: 'na';
  $place_of_supply   =  $fetch->place_of_supply  ?:'na';
  $reverse_charge    =  $fetch->reverse_charge  ?:'na';
  $taxable_value     =  $fetch->taxable_value  ?:'na';
  $return_period     =  $fetch->return_period  ?:'na';
  $igst              =  $fetch->igst  ?: 'na';
  $cgst              =  $fetch->cgst  ?: 'na';
  $sgst              =  $fetch->sgst  ?: 'na';
  $cess              =  $fetch->cess  ?: 'na';

  $erp_gst_num        =  $fetch->erp_gst_num  ?:'na';
  $bill_type          =  $fetch->bill_type  ?:'na';
  $party_name         =  $fetch->party_name  ?:'na';
  $erp_invoice_number =  $fetch->erp_invoice_number  ?:'na';
  $erp_invoice_date   =  $fetch->erp_invoice_date  ?:'na';
  $erp_invoice_value  =  $fetch->erp_invoice_value  ?: 'na';
  $erp_pos            =  $fetch->erp_pos  ?: 'na';
  $erp_taxable_value  =  $fetch->erp_taxable_value  ?: 'na';
  $erp_igst           =  $fetch->erp_igst  ?: 'na';
  $erp_cgst           =  $fetch->erp_cgst  ?: 'na';
  $erp_sgst           =  $fetch->erp_sgst  ?: 'na';
  $erp_cess           =  $fetch->erp_cess  ?: 'na';
  $remark             =  $fetch->remark  ?: 'na';

  function splitText($text, $length = 8) {
    return implode('<br>', str_split($text, $length));
}

 function breakWords($text, $limit = 2){
      $words = explode(' ', $text);
      return implode('<br>', array_map(function($chunk){
          return implode(' ', $chunk);
      }, array_chunk($words, $limit)));
  }

?>

<title>Gst Manual Assignment Deatils</title>: Suryam Group</title>
<link rel="stylesheet" type="text/css" href="manualview.css" >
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
              <h4 class="mb-1 fw-bolder">Gst Manual Assignment Deatils</h4>
            </div>
            <div class="list_icon d-flex align-items-center" style="flex: 0 0 auto;">
              <?php
             // $id = $_GET['id'];
              ?>
              <div class="" id="down_sec">
                <a href="gstmanul_viewpdf.php?id=<?php echo htmlspecialchars($gst_manual_id); ?>&pg_type=<?php echo urlencode($pg_type); ?>&eid=<?php echo urlencode($eid); ?>"
                  class="btn btn-light btn-sm me-2" data-bs-toggle="tooltip" data-bs-placement="bottom"
                  title="Download Gst Manual Assignment PDF" target="_blank" style="margin-right: 10px;" aria-label="Download Gst Manual Assignment PDF">
                  <i class="fa-solid fa-file-pdf fa-xl" style="color: #c12f2f;"></i>
                </a>
                <a href="gstmanual_viewexcel.php?id=<?php echo htmlspecialchars($gst_manual_id); ?>&pg_type=<?php echo urlencode($pg_type); ?>&eid=<?php echo urlencode($eid); ?>"
                  class="btn btn-light btn-sm me-2" data-bs-toggle="tooltip" data-bs-placement="bottom"
                  title="Download Gst Manual Assignment Excel" target="_blank" style="margin-right: 10px;"
                  aria-label="Download Gst Manual Assignment Excel">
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

          <!-- ================= GST UPLOAD DATA PANEL ================= -->
          <div class="panel mb-2">
            <div class="panel-heading section-heading">
              <h5 class="mb-0 statement-title"><i class="fa fa-info-circle"></i>Gst Upload Data</h5>
            </div>
            <div class="panel-body p-0">
              <table class="table table-bordered mb-0">
                
                <tr>
                  <th rowspan="2" class="gstr">GSTIN Of Supplier</th>
                  <th rowspan="2" class="gstr">Trade/Legal Name</th>
                  <th colspan="4" class="gst">Invoice Details</th>
                  <th rowspan="2" class="gstr">Place Of Supply</th>
                </tr>
                <tr>
                  <th class="gstr">Invoice Number</th>
                  <th class="gstr">Invoice Type</th>
                  <th class="gstr">Invoice Date</th>
                  <th class="gstr">Invoice Value(₹)</th>
                </tr>
                <tr>
                  <td class="textb"><?= $gstin_of_supplier ?: 'NA' ?></td>
                  <td><?= $trade_legal_name ?: 'NA' ?></td>
                  <td><?= $invoice_number ?: 'NA' ?></td>
                  <td><?= $invoice_type ?: 'NA' ?></td>
                  <td class="textb"><?= $invoice_date  ?: 'NA' ?></td>
                  <td class="textb"><?= $invoice_value ?: 'NA' ?></td>
                  <td><?= $place_of_supply ?: 'NA' ?></td>
                </tr>

                <!-- SECOND SECTION -->
                <tr>
                  <th rowspan="2" class="gstr">Supply Attract Reverse Charge</th>
                  <th rowspan="2" class="gstr">Taxable Value (₹)</th>
                  <th colspan="4" class="gst">Tax Amount</th>
                  <th rowspan="2" class="gstr">GSTR-1/1A/IFF/GSTR-5 Period</th>
                </tr>
                <tr>
                  <th class="gstr">Integrated Tax (₹)</th>
                  <th class="gstr">Central Tax (₹)</th>
                  <th class="gstr">State/UT Tax (₹)</th>
                  <th class="gstr">Cess (₹)</th>
                </tr>
                <tr>
                  <td><?= $reverse_charge ?: 'NA' ?></td>
                  <td><?= $taxable_value ?: 'NA' ?></td>
                  <td class="textb"><?= $igst ?: 'NA' ?></td>
                  <td class="textb"><?= $cgst ?: 'NA' ?></td>
                  <td class="textb"><?= $sgst ?: 'NA' ?></td>
                  <td class="textb"><?= $cess ?: 'NA' ?></td>
                  <td><?= $return_period ?: 'NA' ?></td>
                </tr>

              </table>
            </div>
          </div>
          <!-- ================= END BASIC DETAILS ================= -->
          <div class="panel mb-1">
            <div class="panel-heading section-heading">
              <h5 class="mb-0 statement-title">
                <i class="fa fa-database"></i> Erp Data
              </h5>
            </div>

            <div class="panel-body p-0">
              <table class="table table-bordered mb-0">

                <tr>
                  <th rowspan="2" class="gstr">Gst Number</th>
                  <th rowspan="2" class="gstr">Bill Type</th>
                  <th colspan="4" class="gst">Invoice Details</th>
                  <th rowspan="2" class="gstr">Place Of Supply</th>
                </tr>

                <tr>
                  <th class="gstr">Party Name</th>
                  <th class="gstr">Invoice Number</th>
                  <th class="gstr">Invoice Date</th>
                  <th class="gstr">Invoice Value(₹)</th>
                </tr>

                <tr>
                  <td class="textb"><?= $erp_gst_num ?: 'NA' ?></td>
                  <td>
                    <?php
                      $bill_type_arr = [
                        1 => 'Supplier',
                        2 => 'Vendor',
                        3 => 'Transporter'
                      ];
                      echo $bill_type_arr[$bill_type];
                    ?>
                  </td>
                  <td><?= $party_name ?: 'NA' ?></td>
                  <td><?= $erp_invoice_number ?: 'NA' ?></td>
                  <td class="textb"><?= $erp_invoice_date ?: 'NA' ?></td>
                  <td class="textb"><?= $erp_invoice_value ?: 'NA' ?></td>
                  <td><?= $erp_pos ?: 'NA' ?></td>
                </tr>

                <!-- TAX SECTION -->
                <tr>
                  <th rowspan="2" class="gstr">Taxable Value (₹)</th>
                  <th colspan="4" class="gst">Tax Amount</th>
                  <th colspan="2" rowspan="2" class="gstr">Remark</th>
                </tr>
                <tr>
                  <th class="gstr">Integrated Tax (₹)</th>
                  <th class="gstr">Central Tax (₹)</th>
                  <th class="gstr">State/UT Tax (₹)</th>
                  <th class="gstr">Cess (₹)</th>
                </tr>
                <tr>
                  <td><?= $erp_taxable_value ?: 'NA' ?></td>
                  <td class="textb"><?= $erp_igst ?: 'NA' ?></td>
                  <td class="textb"><?= $erp_cgst ?: 'NA' ?></td>
                  <td class="textb"><?= $erp_sgst ?: 'NA' ?></td>
                  <td class="textb"><?= $erp_cess ?: 'NA' ?></td>
                  <td colspan="2"><?= $remark ?: 'NA' ?></td>
                </tr>
              </table>
            </div>
          </div>
          <!--====================== END GST DETAILS =============== -->
        </div>
      </div>

      <!------------------------------->
      <div class="row">
        <?php
        $sessionid          = $_SESSION['ERP_SESS_ID'];
        $created_by         = $fetch->created_by;
        $url                = "finance/gst_assignment/all_gstmanual_list.php?lo_type=pending";
        $menuid             = getMenuById($con, $url);
        $stage              = $fetch->manual_gst_stageno;
        $status             = $fetch->manual_gst_appr_status;
        $project_id         = $fetch->project_id;
        $subproj_id         = $fetch->subproject_id;
        $deptid             = getdeptid($con, $created_by);
        $request_amount     = '';
        $gettable           = "fin_manual_erpgst_histry";
        $colfield1          = "gst_manual_id";
        $refdata1           = $fetch->gst_manual_id;
        $colfield2          = "act_prsn";
        $colfield3          = "appr_status";
        $stageColumnHistory = "stage_no";
        $organization_id    = $fetch->org_id;

        $group_id_nm = "group_id";
        $where       = "$colfield1 = '$refdata1' ORDER BY id DESC LIMIT 1";
        $group_id    = getDbResult($con, $group_id_nm, $gettable, $where);

        $action_button_show = checkbutton($con, $menuid, $stage, $status, $project_id, $subproj_id, $deptid, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $organization_id, $group_id_nm, $group_id);

        $empdtls = explode(',', $action_button_show);

        $hold_check = mysqli_query($con, "SELECT manual_gst_approveby FROM fin_manual_erpgst WHERE id='$gst_manual_id' AND manual_gst_appr_status='4' ORDER BY id DESC LIMIT 1");
        $hold_row   = mysqli_fetch_object($hold_check);
        $hold_exists = $hold_row ? true : false;

          if (in_array($sessionid, $empdtls) && isset($_GET['pg_type']) && in_array($_GET['pg_type'], ['pending', 'recheck', 'hold'])){

          ?>

        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="panel panel-default">
            <div class="panel-heading clearfix p-1 bg-dark">
              <div class="pull-left">
                  <div class="nav nav-pills">
                    <?php 
                      if (in_array($sessionid, $empdtls)) {
                        if ($status == '4' && $hold_row->manual_gst_approveby == $sessionid) {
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
                  <div class="tab-pane fade <?php if ($status == '4' && $hold_row && $hold_row->manual_gst_approveby == $sessionid) { echo ''; } else { echo 'active in'; } ?>" id="approvel-pills">
                    <div class="row" id="approveform">
                      <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                <input type="hidden" name="gst_manual_id" id="gst_manual_id" value="<?php echo $gst_manual_id; ?>">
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
                  <?php if ($status == '4' && $hold_row && $hold_row->manual_gst_approveby == $sessionid) { ?>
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
          <div class="panel mb-1">
            <div class="panel-heading section-heading">
              <h5 class="mb-0 statement-title">
                <i class="fa-solid fa-clock fa-beat"></i> Action Trail
              </h5>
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
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                      $gst_manual_id = $_GET['id'];
                      $resqry = "SELECT * from  fin_manual_erpgst_histry where gst_manual_id='$gst_manual_id' order by id DESC";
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
<?php require_once('../../new_footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$url       = "finance/gst_assignment/all_gstmanual_list.php?lo_type=pending";
$menuid    = getMenuById($con, $url);// provide menu id   
$id        = $_GET['id'];
$sql       = mysqli_query($con, "SELECT * FROM `fin_manual_erpgst_histry` WHERE `id`=" . $gst_manual_id);
$fetch     = mysqli_fetch_object($sql);
$status    = $fetch->manual_gst_appr_status;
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
      var btn          = $(this);
      var msg          = $('#message').val();
      var gst_manual_id = $('#gst_manual_id').val();
      var menu_id      = $('#menu_id').val();
      var status       = $('#status').val();
      var stageno      = $('#stage').val();
      var action       = 'approve';
      var lo_type      = "pending";
      if (msg === '') {
        $('#emessage').html("Enter Message !");
        $('#errormessage').show().delay(6000).fadeOut();
        return false;
      }else{
          btn.prop('disabled', true);
          btn.val("SUBMITTING..."); 
        
          $.ajax({
            url: "manual_approval.php",
            type: "POST",
            data: {msg: msg, gst_manual_id: gst_manual_id, menu_id: menu_id,action: action, status: status, stageno: stageno, lo_type: lo_type},
              success: function (response) {
                response = response.trim();   
                if (response === "APPROVED") {
                  Swal.fire({
                    title: "Gst Manual Assignment Deatils Approved",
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
      }
    });
  });

  $(document).ready(function () {
    $('#rechecksubmit').click(function () {
      var btn            = $(this);
      var msg            = $('#recheckmessage').val();
      var gst_manual_id   = $('#gst_manual_id').val();
      var menu_id        = $('#menu_id').val();
      var status         = $('#status').val();
      var stageno        = $('#stage').val();
      var actionrecheck  = 'recheck';
      var lo_type        = "my";
      if (msg === '') {
        $('#recheckemessage').html("Enter Message !");
        $('#recheckerrormessage').show().delay(6000).fadeOut();
        return false;
      }else{
          btn.prop('disabled', true);
          btn.val("SUBMITTING..."); 

          $.ajax({
            url: "manual_approval.php",
            type: "POST",
            data: {msg: msg, gst_manual_id: gst_manual_id, menu_id: menu_id, actionrecheck: actionrecheck, status: status, stageno: stageno, lo_type: lo_type},
              success: function (response) {
                response = response.trim(); 
                if (response === "RECHECKED") {
                  Swal.fire({
                    title: "Gst Manual Assignment Deatils Recheck",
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
        } 
    });
  });

  $(document).ready(function () {
    $('#cancelsubmit').click(function () {
      var btn          = $(this);
      var msg          = $('#cancelmessage').val();
      var gst_manual_id = $('#gst_manual_id').val();
      var menu_id      = $('#menu_id').val();
      var status       = $('#status').val();
      var stageno      = $('#stage').val();
      var actioncancel = 'cancel';
      var lo_type      = "my";

      if (msg === '') {
        $('#cancelemessage').html("Enter Message !");
        $('#cancelerrormessage').show().delay(6000).fadeOut();
        return false;
      }else{
          btn.prop('disabled', true);
          btn.val("SUBMITTING..."); 
          $.ajax({
            url: "manual_approval.php",
            type: "POST",
            data: {msg: msg, gst_manual_id: gst_manual_id, menu_id: menu_id, actioncancel: actioncancel, status: status, stageno: stageno, lo_type: lo_type},
            success: function (response) {
              response = response.trim();          
              if (response === "CANCELLED") {
                Swal.fire({
                  title: "Gst Manual Assignment Deatils Rejected",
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
        }
    });
  });

  $(document).ready(function () {
    $('#holdsubmit').click(function () {
      var btn           = $(this);
      var msg           = $('#holdmessage').val();
      var gst_manual_id  = $('#gst_manual_id').val();
      var menu_id       = $('#menu_id').val();
      var hold_days     = $('#hold_days').val();
      var status        = $('#status').val();
      var stageno       = $('#stage').val();
      var actionhold    = 'hold';
      var lo_type       = "my";

      if (msg === '') {
        $('#holdemessage').html("Enter Message !");
        $('#holderrormessage').show().delay(6000).fadeOut();
        return false;
      } 
      if (hold_days === '' || hold_days <= 0) {
        $('#holdemessage').html("Enter valid Hold Days !");
        $('#holderrormessage').show().delay(6000).fadeOut();
        return false;
      }else{
          btn.prop('disabled', true);
          btn.val("SUBMITTING..."); 

          $.ajax({
            url: "manual_approval.php",
            type: "POST",
            data: { msg: msg,gst_manual_id: gst_manual_id, menu_id: menu_id, actionhold: actionhold,status: status,stageno: stageno, hold_days: hold_days, lo_type: lo_type },
            success: function (response) {
              response = response.trim();
              if (response === "Hold") {
                Swal.fire({
                  title: "Gst Manual Assignment Deatils Hold",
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
        }
    });
  });


  $(document).on('click', '.releasesubmit', 
  function () {
    var btn           = $(this);
    var form          = $(this).closest('form');
    var msg           = form.find('textarea[name="release_rf"]').val();
    var gst_manual_id  = $('#gst_manual_id').val();
    var menu_id       = $('#menu_id').val();
    var status        = $('#status').val();
    var stageno       = $('#stage').val();
    var actionrelease = 'release';
    var lo_type       = "my";
    if (msg === '') {
        form.find('#releaseemessage').html("Enter Message !");
        form.find('#releaseerrormessage').show().delay(6000).fadeOut();
        return false;
    }else{
        btn.prop('disabled', true);
        btn.val("SUBMITTING..."); 

        $.ajax({
          url: "manual_approval.php",
          type: "POST",
          data: {msg: msg, gst_manual_id: gst_manual_id, menu_id: menu_id,actionrelease: actionrelease, status: status, stageno: stageno, lo_type: lo_type },
          success: function (response) {
            response = response.trim();
            if (response === "Release") {
              Swal.fire({
                title: "Gst Manual Assignment Deatils Released",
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
      }
  });

</script>
