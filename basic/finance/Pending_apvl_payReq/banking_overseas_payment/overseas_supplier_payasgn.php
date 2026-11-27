<?php
include("../../../config.php");
include('../../../approvalmatrixfunction.php');

if (!isset($_GET['py_req_id'])) {
  echo "<p style='color:red;'>Error: Payment Request ID is missing.</p>";
  exit;
}

if (!isset($_GET['request_num'])) {
  echo "<p style='color:red;'>Error: Payment Request number is missing.</p>";
  exit;
}

$pay_req_id = mysqli_real_escape_string($con, $_GET['py_req_id']);
$request_no = mysqli_real_escape_string($con, $_GET['request_num']);

// -------- TOTAL PAID AMOUNT --------------
$total_paid_amt = '0.00';

if (isset($_GET['peid'])) {
  $peid = mysqli_real_escape_string($con, $_GET['peid']);
  $splpenty = mysqli_query($con, "SELECT SUM(y.pr_paid_amnt) AS pramt, SUM(y.trns_paid_amnt) AS tramt, SUM(other_charge_amt) AS othamt FROM `fin_payment_entry` x LEFT JOIN `fin_payment_entry_supplier` y ON x.id = y.payent_id WHERE x.id = '$peid'");

  if (!$splpenty) {
    die("Payment Entry Query Failed: " . mysqli_error($con));
  }

  $splpentydetail = mysqli_fetch_object($splpenty);
  $total_paid_amt = (float)$splpentydetail->pramt + (float)$splpentydetail->tramt + (float)$splpentydetail->othamt;
  $total_paid_amt = number_format($total_paid_amt, 2, '.', '');
}

// ----------- SUPPLIER DETAILS --------------
$splquery = "SELECT x.*, x.id AS spleqid, y.id AS spl_id, y.supplier_name, z.pname, z.id AS prj_id FROM fin_payment_request_supplier x INNER JOIN prj_supplier y ON x.splrnm = y.id INNER JOIN prj_project z ON x.prjctnm = z.id WHERE x.payreq_id = '$pay_req_id' LIMIT 1";

$spldetail = mysqli_query($con, $splquery);

if (!$spldetail) {
  die("Supplier Query Failed: " . mysqli_error($con));
}

if (mysqli_num_rows($spldetail) == 0) {
  die("Supplier Payment Request Record Not Found.");
}

$fthsplr = mysqli_fetch_object($spldetail);

if ($fthsplr->currency_cd == 'INR') {
  $currency_icon = 'Rs ';
} elseif ($fthsplr->currency_cd == 'USD') {
  $currency_icon = '$ ';
} elseif ($fthsplr->currency_cd == 'EURO') {
  $currency_icon = '€ ';
} elseif ($fthsplr->currency_cd == 'GBP') {
  $currency_icon = '£ ';
} elseif ($fthsplr->currency_cd == 'CNY') {
  $currency_icon = '¥ ';
} else {
  $currency_icon = '';
}

// ---------- ORGANISATION ------------- 
$sql1 = mysqli_query($con, "SELECT y.id, y.organisation FROM fin_all_pay_request x INNER JOIN prj_organisation y ON x.organisation_id = y.id WHERE x.pay_request_id = '$pay_req_id' LIMIT 1");

if (!$sql1) {
  die("Organisation Query Failed: " . mysqli_error($con));
}

$fthorg = mysqli_fetch_object($sql1);

// ------------ ALL PAYMENT REQUEST -------------
$all_req = mysqli_query($con, "SELECT pr_num FROM fin_all_pay_request WHERE pay_request_id = '$pay_req_id' LIMIT 1");

if (!$all_req) {
  die("Payment Request Query Failed: " . mysqli_error($con));
}

$result_all = mysqli_fetch_object($all_req);
?>
<hr style="margin: 5px 0 20px;">
<div class="col-lg-12">
  <div class="panel panel-default">
    <!-- Header -->
    <div class="panel-heading" style="background-color: #37909e; color: #fff; border-color: #37909e;">
      <h4 class="panel-title">
        <i class="fa fa-globe"></i>
        <strong>Overseas Supplier Payment Request Details</strong>
      </h4>
    </div>

    <!-- Body -->
    <div class="panel-body">

      <!-- Row 1 -->
      <div class="row">

        <!-- Supplier -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="suplrnm">Supplier Name</label>

            <select class="form-control" name="suplrnm" id="suplrnm" disabled>
              <option value="<?php echo htmlspecialchars($fthsplr->spl_id); ?>"><?php echo htmlspecialchars($fthsplr->supplier_name); ?></option>
            </select>

            <!-- disabled select value will not submit -->
            <input type="hidden"
              name="suplrnm"
              value="<?php echo htmlspecialchars($fthsplr->spl_id); ?>">

            <input type="hidden"
              name="pay_rqst_id"
              value="<?php echo htmlspecialchars($pay_req_id); ?>">
          </div>
        </div>

        <!-- Organisation -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="os_organization">Organization Name</label>

            <select class="form-control" id="os_organization" disabled>
              <option value="<?php echo htmlspecialchars($fthorg->id); ?>">
                <?php echo htmlspecialchars($fthorg->organisation); ?>
              </option>
            </select>
          </div>
        </div>

        <!-- Request No -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="request_no">Request No.</label>

            <input type="text"
              name="request_no"
              id="request_no"
              value="<?php echo htmlspecialchars($result_all->pr_num ?? ''); ?>"
              class="form-control"
              readonly>
          </div>
        </div>

        <!-- Project -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="prj_name">Project Name</label>

            <select class="form-control"
              id="prj_name"
              disabled>

              <option value="<?php echo htmlspecialchars($fthsplr->prj_id); ?>">
                <?php echo htmlspecialchars($fthsplr->pname); ?>
              </option>

            </select>

            <input type="hidden"
              name="prj_name"
              value="<?php echo htmlspecialchars($fthsplr->prj_id); ?>">
          </div>
        </div>

      </div>

      <!-- Row 2 -->
      <div class="row">

        <!-- PO Number -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="ponum">PO Number</label>

            <input type="text"
              name="ponum"
              id="ponum"
              value="<?php echo htmlspecialchars($fthsplr->po_num); ?>"
              class="form-control"
              readonly>
          </div>
        </div>

        <!-- PO Date -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="podate">PO Date</label>

            <input type="text"
              name="podate"
              id="podate"
              value="<?php echo htmlspecialchars($fthsplr->podt); ?>"
              class="form-control"
              readonly>
          </div>
        </div>

        <!-- PO Amount -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="poamnt">PO Amount</label>

            <div class="input-group">
              <span class="input-group-addon"><?php echo $currency_icon; ?></span>

              <input type="text"
                class="form-control"
                name="poamnt"
                id="poamnt"
                value="<?php echo htmlspecialchars($fthsplr->poamt); ?>"
                readonly>
            </div>
          </div>
        </div>

        <!-- Transportation -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="transptamt">Transportation Amount</label>

            <div class="input-group">
              <span class="input-group-addon">
                <?php echo $currency_icon; ?>
              </span>

              <input type="text"
                class="form-control"
                name="transptamt"
                id="transptamt"
                value="<?php echo htmlspecialchars($fthsplr->trnsprtamt); ?>"
                readonly>
            </div>
          </div>
        </div>

      </div>

      <!-- Row 3 -->
      <div class="row">

        <!-- Inspection -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="inspamt">Inspection Amount</label>

            <div class="input-group">
              <span class="input-group-addon">
                <?php echo $currency_icon; ?>
              </span>

              <input type="text" class="form-control" name="inspamt" id="inspamt" value="<?php echo htmlspecialchars($fthsplr->inspcamt); ?>"
                readonly>
            </div>
          </div>
        </div>

        <!-- Currency -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="currency">Currency</label>

            <input type="text" class="form-control" name="currency" id="currency"
              value="<?php echo htmlspecialchars($fthsplr->currency_cd); ?>" readonly>
          </div>
        </div>

        <!-- Request Amount -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="final_amount">Request Amount</label>

            <div class="input-group">
              <span class="input-group-addon">
                <?php echo $currency_icon; ?>
              </span>

              <input type="text" class="form-control" name="req_amount" id="req_amount"
                value="<?php echo htmlspecialchars($fthsplr->final_req_amt); ?>" readonly>
            </div>
          </div>
        </div>

        <!-- Exchange Rate -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="exchange_rate">Exchange Rate</label>

            <div class="input-group">
              <span class="input-group-addon">
                <i class="fa fa-exchange"></i>
              </span>

              <input type="text" class="form-control" name="exchange_rate" id="exchange_rate" value="<?php echo htmlspecialchars($fthsplr->ex_rate); ?>" readonly>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <!-- Final Request Amount -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="final_amount">Final Request Amount</label>

            <div class="input-group"><span class="input-group-addon">
                <i class="fa fa-rupee"></i>
              </span>

              <input type="text" class="form-control" name="final_req_amount" id="final_req_amount" value="<?php echo htmlspecialchars($fthsplr->po_balance); ?>" readonly>
            </div>
          </div>
        </div>

        <!-- Banking Final Request Amount -->
        <?php
        $final_amount = '';
        $res_overseas = mysqli_query($con, "SELECT final_amount FROM fin_overseas_payment_approval WHERE payreq_id = '$pay_req_id' ORDER BY id LIMIT 1");

        if ($row_overseas = mysqli_fetch_object($res_overseas)) {
          $final_amount = $row_overseas->final_amount;
        }
        ?>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="final_amount">Banking Final Request Amount</label>

            <div class="input-group"><span class="input-group-addon">
                <i class="fa fa-rupee"></i>
              </span>

              <input type="text" class="form-control" name="final_amount" id="final_amount" value="<?php echo htmlspecialchars($final_amount); ?>" readonly>
            </div>
          </div>
        </div>

      </div>
      <!-- Banking Payment -->
      <?php
      // 
      $con_datefomat = getdateformat($con);

      $sqlquerydtls = mysqli_query($con, "SELECT x.id AS approval_id, x.payreq_id, x.bankacc_id, x.acc_num, x.exchange_rate, x.req_amount, x.final_amount, x.attachment, x.remark, x.created_on, x.updated_by, y.fullname, b.accnm FROM fin_overseas_payment_approval x INNER JOIN mstr_emp y ON x.updated_by = y.id LEFT JOIN fin_bankaccount b ON x.bankacc_id = b.id WHERE x.payreq_id = '$pay_req_id' ORDER BY x.id ASC");
      ?>
      <div class="row">
        <div class="col-lg-12">
          <div class="panel panel-default panel-teal">

            <!-- Banking Payment Header -->
            <div class="panel-heading" style="background-color:#37909e;color:#fff;border-color:#37909e;">
              <h4 class="panel-title">
                <i class="fa fa-university" aria-hidden="true"></i><strong>
                  Banking Payment Details</strong>
              </h4>
            </div>
            <div class="panel-body">

              <?php if (mysqli_num_rows($sqlquerydtls) > 0) { ?>

                <h5 class="section-title">
                  <i class="fa fa-history" aria-hidden="true"></i>
                  Overseas Payment Approval Trail
                </h5>

                <div class="table-responsive">
                  <table class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>Sl. No.</th>
                        <th>Approved By</th>
                        <th>Account Name</th>
                        <th>Account No.</th>
                        <th>Exchange Rate</th>
                        <th>Request Amount</th>
                        <th>Final Amount</th>
                        <th>Attachment</th>
                        <th>Remark</th>
                        <th>Date</th>
                        <th>Time</th>
                      </tr>
                    </thead>

                    <tbody>
                      <?php
                      $i = 1;
                      while ($getmsg = mysqli_fetch_object($sqlquerydtls)) {

                        $approveTime    = $getmsg->created_on;
                        $con_dt         = date($con_datefomat, strtotime($approveTime));
                        $newapproveTime = date('h:i A', strtotime($approveTime));

                        $accnm         = !empty($getmsg->accnm) ? $getmsg->accnm : 'NA';
                        $accnum        = !empty($getmsg->acc_num) ? $getmsg->acc_num : 'NA';

                        $exchange_rate = (isset($getmsg->exchange_rate) && $getmsg->exchange_rate !== '')
                          ? number_format((float)$getmsg->exchange_rate, 2, '.', '')
                          : 'NA';

                        $req_amount = (isset($getmsg->req_amount) && $getmsg->req_amount !== '')
                          ? number_format((float)$getmsg->req_amount, 2, '.', '')
                          : 'NA';

                        $final_amount = (isset($getmsg->final_amount) && $getmsg->final_amount !== '')
                          ? number_format((float)$getmsg->final_amount, 2, '.', '')
                          : 'NA';

                        $attachment     = !empty($getmsg->attachment) ? basename($getmsg->attachment) : '';
                        // D:\xampp\htdocs\erp\basic\finance\payment_assign\overseas_supplier\overseas_supplier_payasgn.php
                        $attachmentPath = '../../finance/Pending_apvl_payReq/banking_overseas_payment/overseas_approval_upload/' . $attachment;
                      ?>
                        <tr>
                          <td><?php echo $i; ?></td>
                          <td><?php echo htmlspecialchars($getmsg->fullname); ?></td>
                          <td><?php echo htmlspecialchars($accnm); ?></td>
                          <td><?php echo htmlspecialchars($accnum); ?></td>
                          <td><?php echo htmlspecialchars($exchange_rate); ?></td>
                          <td><?php echo htmlspecialchars($req_amount); ?></td>
                          <td><?php echo htmlspecialchars($final_amount); ?></td>
                          <td>
                            <?php if (!empty($attachment)) { ?>
                              <a href="<?php echo htmlspecialchars($attachmentPath, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                <i class="fa fa-paperclip"></i> View Attachment
                              </a>
                            <?php } else { ?>
                              NA
                            <?php } ?>
                          </td>
                          <td><?php echo htmlspecialchars($getmsg->remark); ?></td>
                          <td><?php echo htmlspecialchars($con_dt); ?></td>
                          <td><?php echo htmlspecialchars($newapproveTime); ?></td>
                        </tr>
                      <?php
                        $i++;
                      }
                      ?>
                    </tbody>
                  </table>
                </div>

              <?php } else { ?>
                <p class="text-muted">No approval records found.</p>
              <?php } ?>
            </div>

          </div>
        </div>
      </div>
    </div>



    <?php
    $po_num = mysqli_real_escape_string($con, $fthsplr->po_num);
    $splr_req_id = mysqli_real_escape_string($con, $fthsplr->spleqid);

    /* ================= PR TOTALS ================= */
    $inprocessamounts = mysqli_query($con, "SELECT SUM(reqamt) AS sum_pay FROM fin_payment_request_supplier_pr WHERE po_num ='$po_num'");

    if (!$inprocessamounts) {
      die("PR Request Amount Query Failed: " . mysqli_error($con));
    }

    $processamts = mysqli_fetch_object($inprocessamounts);

    $paidamounts = mysqli_query($con, "SELECT COALESCE(SUM(paid_amt), 0) AS paid_sum FROM fin_payment_request_supplier_pr WHERE po_num = '$po_num' AND status = '1'");

    if (!$paidamounts) {
      die("PR Paid Amount Query Failed: " . mysqli_error($con));
    }

    $paidamts = mysqli_fetch_object($paidamounts);

    /* ================= PR RECORDS ================= */
    $prqr = mysqli_query($con, "SELECT * FROM fin_payment_request_supplier_pr WHERE payreq_id = '$fthsplr->payreq_id' AND splr_req_id = '$splr_req_id' AND po_num = '$po_num'");

    if (!$prqr) {
      die("PR Details Query Failed: " . mysqli_error($con));
    }
    ?>
    <!-- PR Details -->
    <div class="form-row">
      <div class="col-lg-12 mt-2" id="prDtls">
        <div class="panel panel-default">

          <!-- PR Details Header -->
          <div class="panel-heading"
            style="background-color:#37909e;color:#fff;border-color:#37909e;">
            <h4 class="panel-title">
              <i class="fa fa-list-alt"></i>
              <strong>PR Details</strong>
            </h4>
          </div>
          <div class="panel-body">
            <div class="table-responsive">
              <table class="table table-bordered" style="min-width:1200px;">
                <thead>
                  <tr>
                    <th>#</th>
                    <th style="width:120px;">Request No.</th>
                    <th>PR No.</th>
                    <th>Sub Project</th>
                    <th>BMS</th>
                    <th>Work Desc(Alias)</th>
                    <th>PR Amount</th>
                    <th>Request Amount</th>
                    <th>Paid</th>
                    <th>In Process</th>
                    <th>Balance</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $a = 1;
                  while ($fthprs = mysqli_fetch_object($prqr)) {
                    // Individual PR in-process amount
                    $singleinprocessamount = mysqli_query($con, "SELECT COALESCE(SUM(reqamt), 0) AS sum_singpay FROM fin_payment_request_supplier_pr WHERE po_num = '$po_num' AND sreqnum = '" . mysqli_real_escape_string($con, $fthprs->sreqnum) . "' AND status = '1'");

                    if (!$singleinprocessamount) {
                      die("Individual PR Query Failed: " . mysqli_error($con));
                    }

                    $singleprocessamt = mysqli_fetch_object($singleinprocessamount);

                    // ----------- Individual PR calculations -----------
                    $pr_amount = (float)$fthprs->pramt;
                    $request_amount = (float)$fthprs->reqamt;
                    $paid_amount = (float)$fthprs->paid_amt;
                    $in_process = (float)$singleprocessamt->sum_singpay;

                    // ---------- Balance calculations -----------
                    $balance_amount = $pr_amount - $request_amount;

                    if ($balance_amount < 0) {
                      $balance_amount = 0;
                    }

                    // ---------- Work description -----------
                    $work = 'Not Available';
                    $sub_project_id = mysqli_real_escape_string($con, $fthprs->subprjid);
                    $bms_name = mysqli_real_escape_string($con, $fthprs->bmsnm);

                    $bms_qry = mysqli_query($con, "SELECT alias_name FROM prj_sub_bms WHERE sub_bms = '$bms_name' AND project_id = '$fthsplr->prjctnm' AND sproject_id = '$sub_project_id'");

                    if ($bms_qry && mysqli_num_rows($bms_qry) > 0) {
                      $bms_ftch = mysqli_fetch_object($bms_qry);

                      if (!empty($bms_ftch->alias_name)) {
                        $work = $bms_ftch->alias_name;
                      }
                    }
                  ?>
                    <tr>
                      <td>
                        <?php echo $a; //if (!isset($_GET['peid']) && $request_amount != 0) { 
                        ?>
                        <!-- <input type="checkbox" name="pr_data[]" value="<?php //echo $fthprs->id; 
                                                                            ?>"> -->
                        <?php //} 
                        ?>
                      </td>
                      <td>
                        <select class="form-control" name="req_num_sup[<?php echo $fthprs->id; ?>]" disabled>
                          <option value="<?php echo htmlspecialchars($fthprs->sreqnum); ?>"><?php echo htmlspecialchars($fthprs->sreqnum); ?></option>
                        </select>
                        <input type="hidden" name="req_num_sup[<?php echo $fthprs->id; ?>]" value="<?php echo htmlspecialchars($fthprs->sreqnum); ?>">
                      </td>
                      <td>
                        <input type="text" class="form-control" name="pr_numbr[<?php echo $fthprs->id; ?>]" value="<?php echo htmlspecialchars($fthprs->prnum); ?>" readonly>
                      </td>
                      <td>
                        <input type="text" class="form-control" name="subprj_nm[<?php echo $fthprs->id; ?>]" value="<?php echo htmlspecialchars($fthprs->subprj ?: 'Not Available'); ?>" readonly>
                        <input type="hidden" name="subprj_id[<?php echo $fthprs->id; ?>]" value="<?php echo htmlspecialchars($fthprs->subprjid); ?>">
                      </td>
                      <td>
                        <input type="text" class="form-control" name="bms_name[<?php echo $fthprs->id; ?>]" value="<?php echo htmlspecialchars($fthprs->bmsnm ?: 'Not Available'); ?>" readonly>
                      </td>
                      <td>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($work); ?>" readonly>
                      </td>
                      <td>
                        <div class="input-group">
                          <span class="input-group-addon"><?php echo $currency_icon; ?></span>
                          <input type="text" name="pramnt[<?php echo $fthprs->id; ?>]" class="form-control" value="<?php echo htmlspecialchars($fthprs->pramt); ?>" readonly>
                        </div>
                      </td>
                      <td>
                        <div class="input-group">
                          <span class="input-group-addon"><?php echo $currency_icon; ?></span>
                          <input type="text" name="pr_reqamt[<?php echo $fthprs->id; ?>]" class="form-control" value="<?php echo htmlspecialchars($fthprs->reqamt); ?>" readonly>
                          <input type="hidden" name="reqamt_p" value="<?php echo htmlspecialchars($fthprs->reqamt); ?>">
                        </div>
                      </td>
                      <td>
                        <div class="input-group">
                          <span class="input-group-addon"><?php echo $currency_icon; ?></span>
                          <input type="text" name="paid[<?php echo $fthprs->id; ?>]" class="form-control" value="<?php echo htmlspecialchars($fthprs->paid_amt); ?>" readonly>
                        </div>
                      </td>
                      <td>
                        <div class="input-group">
                          <span class="input-group-addon"><?php echo $currency_icon; ?></span>
                          <input type="text" name="process[<?php echo $fthprs->id; ?>]" class="form-control" value="<?php echo number_format($in_process, 2, '.', ''); ?>" readonly>
                        </div>
                      </td>
                      <td>
                        <div class="input-group">
                          <span class="input-group-addon"><?php echo $currency_icon; ?></span>
                          <input type="text" name="balance[<?php echo $fthprs->id; ?>]" class="form-control" value="<?php echo number_format($balance_amount, 2, '.', ''); ?>" readonly>
                        </div>
                      </td>
                    </tr>
                  <?php
                    $a++;
                  }
                  ?>
                </tbody>
                <?php //if (!isset($_GET['peid'])) { 
                ?>
                <!-- <tbody>
                  <tr>
                    <th colspan="3">Total PR Amount:</th>
                    <th><input type="text" class="form-control" id="total_re_amount" value="0.00" readonly></th>
                  </tr>
                </tbody> -->
                <?php // } 
                ?>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- End PR Details -->

    <!-- Transportation Details -->
    <div class="form-row">
      <div class="col-lg-12" id="trDtls">
        <div class="panel panel-default">

          <!-- Transportation Details Header -->
          <div class="panel-heading"
            style="background-color:#37909e;color:#fff;border-color:#37909e;">
            <h4 class="panel-title">
              <i class="fa fa-truck"></i>
              <strong>Transportation Details</strong>
            </h4>
          </div>

          <div class="panel-body">
            <div class="table-responsive">
              <table class="table table-bordered" style="min-width:1200px;">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Sl No.</th>
                    <th>Request No.</th>
                    <th>Other Reason</th>
                    <th>Request Amount</th>
                    <th>Paid Amount</th>
                    <th>Balance Amount</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $strqr = mysqli_query($con, "SELECT x.*, y.subtypenm, y.id AS subtype_id FROM fin_payment_request_supplier_transport x INNER JOIN fin_grouping_subtype y ON x.trns_rsn = y.id WHERE x.payreq_id = '$fthsplr->payreq_id' AND x.splr_req_id = '$fthsplr->spleqid'");
                  if (!$strqr) {
                    die("Transportation Query Failed: " . mysqli_error($con));
                  }

                  $q = 1;

                  while ($fchtr = mysqli_fetch_object($strqr)) {
                    $transport_request = (float)$fchtr->trans_req;
                    $transport_paid = (float)$fchtr->trans_paid_amount;

                    $transport_balance =
                      $transport_request - $transport_paid;

                    if ($transport_balance < 0) {
                      $transport_balance = 0;
                    }

                  ?>
                    <tr>
                      <td>
                        <?php if (!isset($_GET['peid']) && $transport_request != 0) { ?>
                          <input type="checkbox" name="tr_data[]" value="<?php echo $fchtr->id; ?>">
                        <?php } ?>
                      </td>
                      <td><?php echo $q; ?></td>
                      <td>
                        <input type="text" class="form-control" name="req_num_sup_tr[<?php echo $fchtr->id; ?>]" value="<?php echo htmlspecialchars($fchtr->streqnum); ?>" readonly>
                      </td>
                      <td>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($fchtr->subtypenm); ?>" readonly>
                        <input type="hidden" name="trnsrsn[<?php echo $fchtr->id; ?>]" value="<?php echo htmlspecialchars($fchtr->subtype_id); ?>">
                      </td>
                      <td>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-inr"></i></span>
                          <input type="text" name="trreqamt[<?php echo $fchtr->id; ?>]" class="form-control" value="<?php echo htmlspecialchars($fchtr->trans_req); ?>" readonly>
                          <input type="hidden" name="trreqamt_d[<?php echo $fchtr->id; ?>]" value="<?php echo htmlspecialchars($fchtr->trans_req); ?>">
                        </div>
                      </td>
                      <td>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-inr"></i></span>
                          <input type="text" name="tr_paid[<?php echo $fchtr->id; ?>]" class="form-control" value="<?php echo htmlspecialchars($fchtr->trans_paid_amount); ?>" readonly>
                        </div>
                      </td>
                      <td>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-inr"></i></span>
                          <input type="text" name="tr_balance[<?php echo $fchtr->id; ?>]" class="form-control" value="<?php echo number_format($transport_balance, 2, '.', ''); ?>" readonly>
                        </div>
                      </td>
                    </tr>
                  <?php $q++;
                  } ?>
                </tbody>
                <?php if (!isset($_GET['peid'])) { ?>
                  <tbody>
                    <tr>
                      <th colspan="3">Total Transportation Amount:</th>
                      <th><input type="text" class="form-control" id="total_tr_amount" value="0.00" readonly></th>
                    </tr>
                  </tbody>
                <?php } ?>
              </table>
              <table class="table table-bordered" style="min-width:1200px;">
                <thead>
                  <tr>
                    <th>Other Charges Reason</th>
                    <th>Other Charges Amount</th>
                    <th>Total Requested Amount</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>
                      <select class="form-control select2" name="other_reason" id="othres">
                        <option value="">---Select---</option>
                        <?php
                        $queryoth = mysqli_query($con, "SELECT id, subtypenm FROM fin_grouping_subtype WHERE lnkwith LIKE 'Indivisual'");
                        while ($other = mysqli_fetch_object($queryoth)) {
                          echo "<option value='" . htmlspecialchars($other->id) . "'>" . htmlspecialchars($other->subtypenm) . "</option>";
                        }
                        ?>
                      </select>
                    </td>
                    <td>
                      <input type="text" class="form-control" name="other_amt" id="oth_amount" oninput="this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1')">
                    </td>
                    <td>
                      <?php //if (isset($_GET['peid'])) { 
                      ?>
                      <!-- <input class="form-control" type="text" id="all_total_auto" value="<?php //echo $total_paid_amt; 
                                                                                              ?>" readonly> -->
                      <?php //} else { 
                      ?>
                      <input class="form-control" type="text" id="all_total" value="0.00" readonly>
                      <?php //} 
                      ?>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- End Transportation Details -->
  </div>
</div>
<?php if (!isset($_GET['peid'])) { ?>
  <script>
    $(document).ready(function() {

      $('#oth_amount').prop('disabled', true).val('');

      $('#othres').on('change', function() {
        if ($(this).val() === '') {
          $('#oth_amount').prop('disabled', true).val('');
        } else {
          $('#oth_amount').prop('disabled', false);
        }

        updateGrandTotal();
      });

      function updateTotalTrAmt() {
        let total_tr = 0;

        $('input[name="tr_data[]"]:checked').each(function() {
          const reqAmtField_tr = $(this).closest('tr').find('input[name="trreqamt_d"]');

          if (reqAmtField_tr.length) {
            total_tr += parseFloat(reqAmtField_tr.val()) || 0;
          }
        });

        $('#total_tr_amount').val(total_tr.toFixed(2));
        updateGrandTotal();
      }

      function updateGrandTotal() {
        const totalReqAmt = parseFloat($('#final_amount').val()) || 0;
        const totalTrAmt = parseFloat($('#total_tr_amount').val()) || 0;
        const othres_data = $('#othres').val();
        const oth_amt = othres_data === '' ? 0 : parseFloat($('#oth_amount').val()) || 0;

        const grandTotal = totalReqAmt + totalTrAmt + oth_amt;

        $('#all_total').val(grandTotal.toFixed(2));
      }

      $('#oth_amount').on('input', function() {
        if ($('#othres').val() === '') {
          alert("Please select 'Other Reason' before entering the amount.");
          $(this).val('');
          updateGrandTotal();
          return false;
        }

        updateGrandTotal();
      });

      $('input[name="tr_data[]"]').on('change', updateTotalTrAmt);

      updateGrandTotal();
    });
  </script>
<?php } else { ?>
  <script>
    $(document).ready(function() {
      $('#othres').prop('disabled', true);
      $('#oth_amount').prop('disabled', true).val('');
    });
  </script>
<?php } ?>

<script>
  $(document).ready(function() {
    $('#othres').select2();
  });
</script>
<!-- End of Supplier Form -->