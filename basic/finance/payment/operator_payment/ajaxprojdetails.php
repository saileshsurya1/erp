<?php
require_once('../../../config.php');
require_once('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include_once "clsOperatorPayment.php";
$objOptrPayment = new clsOperatorPayment($con);

# Code for fetching Operator list according to GP (MUST BE AT TOP to avoid sp_id collision)
if(isset($_REQUEST['get_operators_for_gp']) || (isset($_REQUEST['action']) && $_REQUEST['action'] === 'get_operators_for_gp')){
  $p_id = mysqli_real_escape_string($con, $_REQUEST['p_id'] ?? ($_REQUEST['prjid'] ?? ''));
  $sp_id = mysqli_real_escape_string($con, $_REQUEST['sp_id'] ?? ($_REQUEST['subprjid'] ?? ''));
  $st_id = mysqli_real_escape_string($con, $_REQUEST['st_id'] ?? ($_REQUEST['stateid'] ?? ''));
  $dist_id = mysqli_real_escape_string($con, $_REQUEST['dist_id'] ?? ($_REQUEST['distid'] ?? ''));
  $blk_id = mysqli_real_escape_string($con, $_REQUEST['blk_id'] ?? ($_REQUEST['blockid'] ?? ''));
  $gp_id = mysqli_real_escape_string($con, $_REQUEST['gpid'] ?? '');

  $where = " b.approvalstatus='1' AND b.status='1' ";
  if(!empty($gp_id)) $where .= " AND c.gpid='$gp_id' ";
  if(!empty($p_id)) $where .= " AND c.prjid='$p_id' ";
  if(!empty($sp_id)) $where .= " AND c.subprjid='$sp_id' ";
  if(!empty($st_id)) $where .= " AND c.stateid='$st_id' ";
  if(!empty($dist_id)) $where .= " AND c.distid='$dist_id' ";
  if(!empty($blk_id)) $where .= " AND c.blockid='$blk_id' ";

  $sql = "SELECT DISTINCT b.operatorid, b.operatorname 
          FROM prj_optr_master b 
          JOIN prj_optr_prjdetails c ON b.operatorid = c.optrid
          WHERE $where
          ORDER BY b.operatorname ASC";
  $res = mysqli_query($con, $sql);
  echo '<option value="">--Select Operator--</option>';
  if($res && mysqli_num_rows($res) > 0){
    echo '<option value="All">All Operators</option>';
    while($row = mysqli_fetch_object($res)){
      echo "<option value='$row->operatorid'>$row->operatorname ($row->operatorid)</option>";
    }
  } else {
    echo '<option value="">No Operators Found</option>';
  }
  exit;
}

# Helper: Render Payment Type Badge
function formatPaymentTypeBadge($p_type) {
  $p_type = !empty($p_type) ? trim($p_type) : 'Full';
  if (strcasecmp($p_type, 'Advance') === 0) {
    return "<span class='label label-warning'>Advance</span>";
  } elseif (strcasecmp($p_type, 'Partial') === 0) {
    return "<span class='label label-info'>Partial</span>";
  }
  return "<span class='label label-default'>Full</span>";
}

# Helper: Format Payment Month-Year Label
function formatPaymentMonthLabel($r) {
  if (!empty($r->payment_month) && !empty($r->payment_year)) {
    if (is_numeric($r->payment_month)) {
      $dObj = DateTime::createFromFormat('!m', (int)$r->payment_month);
      $mName = $dObj ? $dObj->format('F') : $r->payment_month;
    } else {
      $mName = $r->payment_month;
    }
    return $mName . ' - ' . $r->payment_year;
  } elseif (!empty($r->fromdate) && $r->fromdate != '0000-00-00') {
    return date('F - Y', strtotime($r->fromdate));
  }
  return 'NA';
}

# Modal Details: Paid Breakdown
if((isset($_REQUEST['action']) && $_REQUEST['action'] === 'get_paid_modal_details') || isset($_REQUEST['get_paid_modal_details'])){
  $optrid = mysqli_real_escape_string($con, $_REQUEST['optrid'] ?? ($_REQUEST['operatorid'] ?? ''));

  $optr_name_q = mysqli_query($con, "SELECT operatorname FROM prj_optr_master WHERE operatorid='$optrid' OR id='$optrid'");
  $optr_name_row = mysqli_fetch_object($optr_name_q);
  $optr_name = $optr_name_row ? $optr_name_row->operatorname : $optrid;

  $sql = "SELECT u.id, u.rqstno, u.rqst_date, u.payment_type, u.totalamnt, u.rqst_amount, u.payment_status, u.opr_bank_payment_sts,
                 u.payment_month, u.payment_year, u.fromdate, u.todate,
                 z.pr_num, z.payreq_dt, z.payreq_amt, z.payreq_status, z.bank_payment_sts, z.payment_status AS all_pmt_status
          FROM prj_optr_payrqst u
          INNER JOIN fin_all_pay_request z ON z.pay_request_id = u.pay_request_id
          WHERE (u.operatorid = '$optrid' OR u.operatorid IN (SELECT id FROM prj_optr_master WHERE operatorid = '$optrid'))
            AND z.payreq_status = '1'
            AND (u.payment_status = '2' OR u.opr_bank_payment_sts = '1' OR z.bank_payment_sts = '1' OR z.payment_status = '2')
            AND z.payreq_status != '6'
          ORDER BY u.id DESC";
  $res = mysqli_query($con, $sql);

  $html = '<div class="alert alert-info" style="padding:6px 12px; margin-bottom:10px;"><strong>Operator:</strong> ' . htmlspecialchars($optr_name) . ' (' . htmlspecialchars($optrid) . ')</div>';
  $html .= '<div class="table-responsive"><table class="table table-bordered table-striped text-center table-condensed">';
  $html .= '<thead class="bg-primary" style="color:#fff;"><tr>
              <th class="text-center">Sl. No.</th>
              <th class="text-center">Request No</th>
              <th class="text-center">Request Date</th>
              <th class="text-center">Payment Req For Month</th>
              <th class="text-center">Payment Type</th>
              <th class="text-center">Amount Paid (Rs.)</th>
              <th class="text-center">Status</th>
            </tr></thead><tbody>';

  $total = 0;
  $sl = 1;
  if($res && mysqli_num_rows($res) > 0){
    while($r = mysqli_fetch_object($res)){
      $amt = (float)$r->totalamnt;
      $total += $amt;
      $req_no = !empty($r->rqstno) ? $r->rqstno : (!empty($r->pr_num) ? $r->pr_num : 'NA');
      $req_dt = (!empty($r->payreq_dt) && $r->payreq_dt != '0000-00-00') ? date('d-m-Y', strtotime($r->payreq_dt)) : ((!empty($r->rqst_date) && $r->rqst_date != '0000-00-00') ? date('d-m-Y', strtotime($r->rqst_date)) : 'NA');
      $p_month_str = formatPaymentMonthLabel($r);
      $p_type_badge = formatPaymentTypeBadge($r->payment_type);

      $html .= "<tr>
                  <td>$sl</td>
                  <td><strong>$req_no</strong></td>
                  <td>$req_dt</td>
                  <td>$p_month_str</td>
                  <td>$p_type_badge</td>
                  <td class='text-right text-success' style='font-weight:bold;'> " . number_format($amt, 2) . "</td>
                  <td><span class='label label-success'>Paid / Approved</span></td>
                </tr>";
      $sl++;
    }
  } else {
    $html .= '<tr><td colspan="7" class="text-danger text-center">No paid records found for this operator.</td></tr>';
  }

  $html .= "</tbody><tfoot style='background-color:#f5f5f5;'>
              <tr>
                <th colspan='5' class='text-right'>Total Paid Amount:</th>
                <th class='text-right text-success' style='font-size:14px; font-weight:bold;'> " . number_format($total, 2) . "</th>
                <th></th>
              </tr>
            </tfoot></table></div>";
  echo $html;
  exit;
}

# Modal Details: In-Progress Breakdown
if((isset($_REQUEST['action']) && $_REQUEST['action'] === 'get_inprogress_modal_details') || isset($_REQUEST['get_inprogress_modal_details'])){
  $optrid = mysqli_real_escape_string($con, $_REQUEST['optrid'] ?? ($_REQUEST['operatorid'] ?? ''));

  $optr_name_q = mysqli_query($con, "SELECT operatorname FROM prj_optr_master WHERE operatorid='$optrid' OR id='$optrid'");
  $optr_name_row = mysqli_fetch_object($optr_name_q);
  $optr_name = $optr_name_row ? $optr_name_row->operatorname : $optrid;

  $sql = "SELECT u.id, u.rqstno, u.rqst_date, u.payment_type, u.totalamnt, u.rqst_amount, u.payment_status, u.opr_bank_payment_sts,
                 u.payment_month, u.payment_year, u.fromdate, u.todate,
                 z.pr_num, z.payreq_dt, z.payreq_amt, z.payreq_status, z.bank_payment_sts, z.payment_status AS all_pmt_status
          FROM prj_optr_payrqst u
          INNER JOIN fin_all_pay_request z ON z.pay_request_id = u.pay_request_id
          WHERE (u.operatorid = '$optrid' OR u.operatorid IN (SELECT id FROM prj_optr_master WHERE operatorid = '$optrid'))
            AND z.payreq_status != '6'
            AND (
                z.payreq_status IN ('0', '3')
                OR (z.payreq_status = '1' AND u.payment_status != '2' AND u.opr_bank_payment_sts != '1' AND z.bank_payment_sts != '1' AND z.payment_status != '2')
            )
          ORDER BY u.id DESC";
  $res = mysqli_query($con, $sql);

  $html = '<div class="alert alert-warning" style="padding:6px 12px; margin-bottom:10px;"><strong>Operator:</strong> ' . htmlspecialchars($optr_name) . ' (' . htmlspecialchars($optrid) . ')</div>';
  $html .= '<div class="table-responsive"><table class="table table-bordered table-striped text-center table-condensed">';
  $html .= '<thead class="bg-primary" style="color:#fff;"><tr>
              <th class="text-center">Sl. No.</th>
              <th class="text-center">Request No</th>
              <th class="text-center">Request Date</th>
              <th class="text-center">Payment Req For Month</th>
              <th class="text-center">Payment Type</th>
              <th class="text-center">Requested Amount (Rs.)</th>
              <th class="text-center">Status Details</th>
            </tr></thead><tbody>';

  $total = 0;
  $sl = 1;
  if($res && mysqli_num_rows($res) > 0){
    while($r = mysqli_fetch_object($res)){
      $amt = (float)$r->totalamnt;
      $total += $amt;
      $req_no = !empty($r->rqstno) ? $r->rqstno : (!empty($r->pr_num) ? $r->pr_num : 'NA');
      $req_dt = (!empty($r->payreq_dt) && $r->payreq_dt != '0000-00-00') ? date('d-m-Y', strtotime($r->payreq_dt)) : ((!empty($r->rqst_date) && $r->rqst_date != '0000-00-00') ? date('d-m-Y', strtotime($r->rqst_date)) : 'NA');
      $p_month_str = formatPaymentMonthLabel($r);
      $p_type_badge = formatPaymentTypeBadge($r->payment_type);

      if($r->payreq_status == '0'){
        $status_badge = '<span class="label label-warning">Payment Request Pending Approval</span>';
      } else if($r->payreq_status == '3'){
        $status_badge = '<span class="label label-warning">Returned / Pending Resubmission</span>';
      } else if($r->payreq_status == '1'){
        $status_badge = '<span class="label label-info">Approved in request but pending in payment assignment stage</span>';
      } else {
        $status_badge = '<span class="label label-default">In-Progress</span>';
      }

      $html .= "<tr>
                  <td>$sl</td>
                  <td><strong>$req_no</strong></td>
                  <td>$req_dt</td>
                  <td>$p_month_str</td>
                  <td>$p_type_badge</td>
                  <td class='text-right text-danger' style='font-weight:bold;'> " . number_format($amt, 2) . "</td>
                  <td>$status_badge</td>
                </tr>";
      $sl++;
    }
  } else {
    $html .= '<tr><td colspan="7" class="text-muted text-center">No in-progress records found for this operator.</td></tr>';
  }

  $html .= "</tbody><tfoot style='background-color:#f5f5f5;'>
              <tr>
                <th colspan='5' class='text-right'>Total In-Progress Amount:</th>
                <th class='text-right text-danger' style='font-size:14px; font-weight:bold;'> " . number_format($total, 2) . "</th>
                <th></th>
              </tr>
            </tfoot></table></div>";
  echo $html;
  exit;
}
# Code for fetching sub-project name
if(isset($_REQUEST['proj_id']) || isset($_REQUEST['prjid'])){
    $projid = mysqli_real_escape_string($con, $_REQUEST['proj_id'] ?? $_REQUEST['prjid']);
    $sql2 = "SELECT id, spname FROM `prj_subproject` WHERE pid='$projid' AND status='1'";
    $result2 = mysqli_query($con, $sql2);
    $numrows = $result2 ? mysqli_num_rows($result2) : 0;
    if($numrows > 0){
      echo "<option value=''>--Select Subproject--</option>";
      while($subprojdata = mysqli_fetch_object($result2)){
        echo "<option value='$subprojdata->id'> $subprojdata->spname </option>";
      }
    }else{
      echo "<option value=''> Not Available </option>";
    }
    exit;
}

# Code for fetching state name
if(isset($_REQUEST['sp_id']) || isset($_REQUEST['subprjid'])){
    $p_id = mysqli_real_escape_string($con, $_REQUEST['p_id'] ?? ($_REQUEST['projectid'] ?? ''));
    $sql3 = "SELECT DISTINCT b.id AS stateid, b.sname, b.id FROM prj_state b
             WHERE b.id IN (
                 SELECT stateid FROM prj_optr_rate WHERE projectid='$p_id' AND status='1'
                 UNION
                 SELECT stateid FROM fin_individual_operator_rate WHERE projectid='$p_id' AND aprvstatus='1' AND is_renew='1'
                 UNION
                 SELECT stateid FROM prj_optr_prjdetails WHERE prjid='$p_id'
             )";
    $result3 = mysqli_query($con, $sql3);
    $numrows = $result3 ? mysqli_num_rows($result3) : 0;
    if($numrows > 0){
      echo "<option value=''>--Select State--</option>";
      while($statedata = mysqli_fetch_object($result3)){
        echo "<option value='$statedata->id'> $statedata->sname </option>";
      }
    }else{
      echo "<option value=''> Not Available </option>";
    }
    exit;
}

# Code for fetching district name according to state name
if((isset($_REQUEST['stid']) || isset($_REQUEST['stateid'])) && !isset($_REQUEST['distid']) && !isset($_REQUEST['dist_id'])){
  $stateid = mysqli_real_escape_string($con, $_REQUEST['stid'] ?? $_REQUEST['stateid']);
  $sql4 = "SELECT id, distname FROM `prj_district` WHERE sid='$stateid' AND status='1' ORDER BY distname";
  $result4 = mysqli_query($con, $sql4);
  $numrows = $result4 ? mysqli_num_rows($result4) : 0;
  if($numrows > 0){
    echo "<option value=''>--Select District--</option>";
    while($distdata = mysqli_fetch_object($result4)){
      echo "<option value='$distdata->id'> $distdata->distname </option>";
    }
  }else{
    echo "<option value=''> Not Available </option>";
  }
  exit;
}

# Code for fetching block name according to state and district name
if((isset($_REQUEST['sttid']) && isset($_REQUEST['distid'])) || (isset($_REQUEST['state_id']) && isset($_REQUEST['distid']) && !isset($_REQUEST['blkid']) && !isset($_REQUEST['blockid']))){
  $stateid = mysqli_real_escape_string($con, $_REQUEST['sttid'] ?? $_REQUEST['state_id']);
  $distid = mysqli_real_escape_string($con, $_REQUEST['distid']);
  $sql5 = "SELECT id, blockname FROM `prj_block` WHERE sid='$stateid' AND did='$distid' AND status='1' ORDER BY blockname";
  $result5 = mysqli_query($con, $sql5);
  $numrows = $result5 ? mysqli_num_rows($result5) : 0;
  if($numrows > 0){
    echo "<option value=''>--Select Block--</option>";
    while($blockdata = mysqli_fetch_object($result5)){
      echo "<option value='$blockdata->id'> $blockdata->blockname </option>";
    }
  }else{
    echo "<option value=''> Not Available </option>";
  }
  exit;
}

# Code for fetching GP name according to state, district and block name
if(isset($_REQUEST['stt_id']) || (isset($_REQUEST['blockid']) && isset($_REQUEST['dist_id']))){
  $stateid = mysqli_real_escape_string($con, $_REQUEST['stt_id'] ?? $_REQUEST['state_id']);
  $distid = mysqli_real_escape_string($con, $_REQUEST['dist_id']);
  $blkid = mysqli_real_escape_string($con, $_REQUEST['blkid'] ?? $_REQUEST['blockid']);

  $sql6 = "SELECT id, gpname FROM `prj_gpanchayat` WHERE sid='$stateid' AND did='$distid' AND bid='$blkid' AND status='1' ORDER BY gpname";
  $result6 = mysqli_query($con, $sql6);
  $numrows = $result6 ? mysqli_num_rows($result6) : 0;
  if($numrows > 0){
    echo "<option value=''>--Select Grampanchayat--</option>";
    while($gpdata = mysqli_fetch_object($result6)){
      echo "<option value='$gpdata->id'> $gpdata->gpname </option>";
    }
  }
  else{
    echo "<option value=''> Not Available </option>";
  }
  exit;
}

# Shared Helper: Render Operator Payment Table Row (Add & Edit)
function renderOperatorPaymentRow($objOptrPayment, $i, $resultData, $ctx) {
  $optr_ID = $resultData->operatorid;
  $optr_master_id = $resultData->optr_master_id;
  $bankaccntno = base64_decode($resultData->bankaccntno);

  $costDetails = $objOptrPayment->fetchOperatorCostDetails(
    $optr_ID,
    $ctx['project_id'],
    $ctx['sub_project_id'],
    $ctx['state_id'],
    $ctx['dist_id'],
    $ctx['block_id'],
    $ctx['grmp_id'],
    $ctx['req_from_date'],
    $ctx['req_to_date'],
    $optr_master_id
  );
  $optrcost = (float)$costDetails['rate'];
  $rate_source = $costDetails['source'];
  $assigned_months = isset($costDetails['assigned_months']) ? (int)$costDetails['assigned_months'] : 0;
  $rate_fromdate = isset($costDetails['fromdate']) ? $costDetails['fromdate'] : '';
  $rate_todate = isset($costDetails['todate']) ? $costDetails['todate'] : '';

  $exclude_id = $ctx['edit_id'] ?? '';
  $totals = $objOptrPayment->getOperatorPaymentTotals($optr_ID, $optr_master_id, $exclude_id);
  $total_paid = $totals['total_paid'];
  $total_inp = $totals['total_inprogress'];

  $monthTotals = $objOptrPayment->getOperatorMonthTotals($optr_ID, $optr_master_id, $ctx['req_year'], $ctx['req_month'], $exclude_id);
  $month_paid = $monthTotals['month_paid'];
  $month_inprocess = $monthTotals['month_inprocess'];

  // Balance = Base Rate - (In-Process + Paid) for Selected Month
  $month_balance = max(0, $optrcost - ($month_inprocess + $month_paid));

  // Overall contract calculation for Advance Payment validation
  $adv_total_payable = $optrcost * $assigned_months;
  $adv_balance = max(0, $adv_total_payable - ($total_paid + $total_inp));

  if (!empty($ctx['is_edit'])) {
    $saved_ptype = 'Full';
    if (!empty($resultData->payment_type)) {
      if (strcasecmp($resultData->payment_type, 'Partial') === 0) $saved_ptype = 'Partial';
      elseif (strcasecmp($resultData->payment_type, 'Advance') === 0) $saved_ptype = 'Advance';
    }
    $init_req_amt = isset($resultData->totalamnt) ? (float)$resultData->totalamnt : $month_balance;
  } else {
    $saved_ptype = 'Full';
    $init_req_amt = $month_balance;
  }

  $sel_full = ($saved_ptype === 'Full') ? 'selected' : '';
  $sel_part = ($saved_ptype === 'Partial') ? 'selected' : '';
  $sel_adv  = ($saved_ptype === 'Advance') ? 'selected' : '';
  $is_readonly = ($saved_ptype === 'Full') ? 'readonly' : '';
  $balanceTooltip = 'Base Rate (' . number_format($optrcost, 2) . ') - [Month Paid (' . number_format($month_paid, 2) . ') + Month In-Process (' . number_format($month_inprocess, 2) . ')]';
  ?>
  <tr>
    <td class="text-center"><?php echo $i; ?></td>
    <td class="text-center">
      <input type='checkbox' name='optrcode[]' id='optrID<?php echo $i; ?>' data-id='<?php echo $i; ?>' value='<?php echo $optr_ID; ?>' onclick='addOptrAmount(this.id)' checked />
    </td>
    <td><?php echo $resultData->operatorcontact; ?></td>
    <td><?php echo $resultData->ACCHOLDERNAME; ?></td>
    <td><?php echo $resultData->relationship; ?></td>
    <td><?php echo $resultData->bankname; ?></td>
    <td>
      <input type='text' name='optracntno[]' id='optracntno<?php echo $i; ?>' value='<?php echo $bankaccntno; ?>' readonly style='border:0px; pointer-events:none; background-color:#eee; width:110px;' />
    </td>
    <td><?php echo $resultData->bankifsc; ?></td>
    <td>
      <input type='text' name='ratepermonth[]' id='permonthrate<?php echo $i; ?>' class='form-control permonthrate' value='<?php echo number_format($optrcost, 2, '.', ''); ?>' readonly style='width:75px; background:#f9f9f9;' />
      <div style="font-size:10px; color:#555; font-weight:bold; margin-top:2px;">(<?php echo $rate_source; ?>)</div>
    </td>
    <td>
      <input type='text' id='paid_amt<?php echo $i; ?>' class='form-control text-success' value='<?php echo number_format($total_paid, 2); ?>' readonly style='cursor:pointer; background:#e8f8f5; font-weight:bold; width:95px;' onclick='viewPaidDetails("<?php echo $optr_ID; ?>")' title='Click to view Paid Breakdown' />
    </td>
    <td>
      <input type='text' id='inp_amt<?php echo $i; ?>' class='form-control text-danger' value='<?php echo number_format($total_inp, 2); ?>' readonly style='cursor:pointer; background:#fef9e7; font-weight:bold; width:95px;' onclick='viewInProgressDetails("<?php echo $optr_ID; ?>")' title='Click to view In-Progress Breakdown' />
    </td>
    <td class="text-center" title="<?php echo htmlspecialchars($balanceTooltip); ?>">
      <span class="text-danger font-weight-bold" id="span_balance<?php echo $i; ?>"><?php echo number_format($month_balance, 2); ?></span>
      <input type="hidden" id="month_balance<?php echo $i; ?>" value="<?php echo number_format($month_balance, 2, '.', ''); ?>" />
      <input type="hidden" id="month_paid<?php echo $i; ?>" value="<?php echo number_format($month_paid, 2, '.', ''); ?>" />
      <input type="hidden" id="month_inprocess<?php echo $i; ?>" value="<?php echo number_format($month_inprocess, 2, '.', ''); ?>" />
      <input type="hidden" id="assigned_months<?php echo $i; ?>" value="<?php echo $assigned_months; ?>" />
      <input type="hidden" id="rate_fromdate<?php echo $i; ?>" value="<?php echo htmlspecialchars($rate_fromdate); ?>" />
      <input type="hidden" id="rate_todate<?php echo $i; ?>" value="<?php echo htmlspecialchars($rate_todate); ?>" />
      <input type="hidden" id="rate_source<?php echo $i; ?>" value="<?php echo htmlspecialchars($rate_source); ?>" />
      <input type="hidden" id="adv_total_payable<?php echo $i; ?>" value="<?php echo number_format($adv_total_payable, 2, '.', ''); ?>" />
      <input type="hidden" id="total_paid_all<?php echo $i; ?>" value="<?php echo number_format($total_paid, 2, '.', ''); ?>" />
      <input type="hidden" id="total_inp_all<?php echo $i; ?>" value="<?php echo number_format($total_inp, 2, '.', ''); ?>" />
      <input type="hidden" id="adv_balance<?php echo $i; ?>" value="<?php echo number_format($adv_balance, 2, '.', ''); ?>" />
      <input type="hidden" id="optr_name<?php echo $i; ?>" value="<?php echo htmlspecialchars($resultData->operatorname); ?>" />
    </td>
    <td>
      <select name='payment_type[]' id='payment_type<?php echo $i; ?>' data-id='<?php echo $i; ?>' class='form-control payment_type' style='width:95px; padding:2px; height:28px;' onchange='onPaymentTypeChange(<?php echo $i; ?>)'>
        <option value='Full' <?php echo $sel_full; ?>>Full</option>
        <option value='Partial' <?php echo $sel_part; ?>>Partial</option>
        <option value='Advance' <?php echo $sel_adv; ?>>Advance</option>
      </select>
    </td>
    <td>
      <input type='text' name='totrqstamount[]' id='rqstamount<?php echo $i; ?>' data-id='<?php echo $i; ?>' class='form-control rqstamount text-primary font-weight-bold' value='<?php echo number_format($init_req_amt, 2, '.', ''); ?>' <?php echo $is_readonly; ?> style='width:85px;' oninput='onPartialAmountInput(<?php echo $i; ?>)' />
      <br/><b class='text-danger' id='err_part_msg<?php echo $i; ?>' style='font-size:10px;'></b>
    </td>
  </tr>
  <?php
  return $init_req_amt;
}

# Fetch all the Operators Data shown in Table (Request)
if(isset($_GET['project_id']) && isset($_GET['subp_id']) && isset($_GET['state_id']) && isset($_GET['district_id']) && isset($_GET['block_id']) && isset($_GET['gramp_id']))
{
  $project_id = mysqli_real_escape_string($con, $_GET['project_id']);
  $sub_project_id = mysqli_real_escape_string($con, $_GET['subp_id']);
  $state_id = mysqli_real_escape_string($con, $_GET['state_id']);
  $dist_id = mysqli_real_escape_string($con, $_GET['district_id']);
  $block_id = mysqli_real_escape_string($con, $_GET['block_id']);
  $grmp_id = mysqli_real_escape_string($con, $_GET['gramp_id']);

  $optr_filter = "";
  if(isset($_GET['operator_id']) && trim($_GET['operator_id']) != '' && trim($_GET['operator_id']) != 'All' && trim($_GET['operator_id']) != 'All Operators'){
    $optr_sel = mysqli_real_escape_string($con, trim($_GET['operator_id']));
    $optr_filter = " AND (b.operatorid = '$optr_sel' OR b.id = '$optr_sel') ";
  }

  $req_year  = isset($_GET['year']) ? trim($_GET['year']) : '';
  $req_month = isset($_GET['payment_req_month']) ? trim($_GET['payment_req_month']) : (isset($_GET['month']) ? trim($_GET['month']) : '');

  if(!empty($req_year) && !empty($req_month)){
    $monthPad = str_pad($req_month, 2, '0', STR_PAD_LEFT);
    $req_from_date = sprintf('%04d-%02d-01', $req_year, $monthPad);
    $req_to_date   = sprintf('%04d-%02d-%02d', $req_year, $monthPad, date('t', strtotime($req_from_date)));
  } else {
    $req_from_date = isset($_GET['from_date']) ? trim($_GET['from_date']) : null;
    $req_to_date   = isset($_GET['to_date']) ? trim($_GET['to_date']) : null;
  }

  $sql = "SELECT b.id AS optr_master_id, b.operatorid, b.operatorname, b.operatorcontact,
  d.beneficiaryname AS ACCHOLDERNAME, d.relationship, d.bankname, d.bankaccntno, d.bankifsc,
  c.stateid, c.distid, c.blockid, c.gpid, c.villageid,
  c.fromdate, c.todate
  FROM prj_optr_master b 
  JOIN prj_optr_bankdetails d ON (b.operatorid = d.optrid OR b.id = d.optrmstrid)
  JOIN prj_optr_prjdetails c ON (b.operatorid = c.optrid OR b.id = c.optrmstrid)
  WHERE b.approvalstatus='1' AND b.status='1' AND c.prjid='$project_id' AND c.subprjid = '$sub_project_id' AND c.stateid='$state_id' AND c.distid ='$dist_id' AND c.blockid ='$block_id' AND c.gpid='$grmp_id' $optr_filter";

  $fetchdata = mysqli_query($con, $sql);
  $numrows = $fetchdata ? mysqli_num_rows($fetchdata) : 0;

  if($numrows > 0)
  {
    $i = 1;
    $total_requested_sum = 0;
    $ctx = [
      'project_id' => $project_id,
      'sub_project_id' => $sub_project_id,
      'state_id' => $state_id,
      'dist_id' => $dist_id,
      'block_id' => $block_id,
      'grmp_id' => $grmp_id,
      'req_year' => $req_year,
      'req_month' => $req_month,
      'req_from_date' => $req_from_date,
      'req_to_date' => $req_to_date,
      'edit_id' => '',
      'is_edit' => false
    ];

    while($resultData = mysqli_fetch_object($fetchdata))
    {
      $total_requested_sum += renderOperatorPaymentRow($objOptrPayment, $i, $resultData, $ctx);
      $i++;
    }

    echo "<tr>
            <td colspan='12' class='text-right' style='vertical-align:middle; font-weight:bold;'>Net Requested Amount (Rs.):</td>
            <td colspan='2'>
              <input type='text' name='nettotamount' id='nettotamount' value='" . number_format($total_requested_sum, 2, '.', '') . "' readonly class='form-control font-weight-bold text-success' style='width:120px; font-size:15px;' />
            </td>
          </tr>";
  } else {
    echo "<tr><td colspan='14' class='text-center text-danger'><strong>No operator records found.</strong></td></tr>";
  }
}

# Fetch all the Operators Data shown in Table while update (Edit)
if(isset($_POST['projects_id']) && isset($_POST['subps_id']) && isset($_POST['states_id']) && isset($_POST['districts_id']) && isset($_POST['blocks_id']) && isset($_POST['gramps_id']))
{
  $project_id = mysqli_real_escape_string($con, $_POST['projects_id']);
  $sub_project_id = mysqli_real_escape_string($con, $_POST['subps_id']);
  $state_id = mysqli_real_escape_string($con, $_POST['states_id']);
  $dist_id = mysqli_real_escape_string($con, $_POST['districts_id']);
  $block_id = mysqli_real_escape_string($con, $_POST['blocks_id']);
  $grmp_id = mysqli_real_escape_string($con, $_POST['gramps_id']);
  $edit_id = mysqli_real_escape_string($con, $_POST['edtid']);

  $optr_filter = "";
  if(isset($_POST['operator_id']) && trim($_POST['operator_id']) != '' && trim($_POST['operator_id']) != 'All' && trim($_POST['operator_id']) != 'All Operators'){
    $optr_sel = mysqli_real_escape_string($con, trim($_POST['operator_id']));
    $optr_filter = " AND (b.operatorid = '$optr_sel' OR b.id = '$optr_sel') ";
  }

  $req_year  = isset($_POST['year']) ? trim($_POST['year']) : '';
  $req_month = isset($_POST['payment_req_month']) ? trim($_POST['payment_req_month']) : (isset($_POST['month']) ? trim($_POST['month']) : '');

  if(!empty($req_year) && !empty($req_month)){
    $monthPad = str_pad($req_month, 2, '0', STR_PAD_LEFT);
    $req_from_date = sprintf('%04d-%02d-01', $req_year, $monthPad);
    $req_to_date   = sprintf('%04d-%02d-%02d', $req_year, $monthPad, date('t', strtotime($req_from_date)));
  } else {
    $req_from_date = isset($_POST['from_date']) ? trim($_POST['from_date']) : null;
    $req_to_date   = isset($_POST['to_date']) ? trim($_POST['to_date']) : null;
  }

  $sql = "SELECT 
  b.id AS optr_master_id, b.operatorid, b.operatorname, b.operatorcontact,
  d.beneficiaryname AS ACCHOLDERNAME, d.relationship, d.bankname, d.bankaccntno, d.bankifsc,
  c.stateid, c.distid, c.blockid, c.gpid, c.villageid,
  c.fromdate, c.todate, p.rqst_amount, p.totalamnt, p.noofmonth, p.payment_type, p.advance_adjusted, p.balance_amount
  FROM prj_optr_master b
  JOIN prj_optr_bankdetails d ON (b.operatorid=d.optrid OR b.id=d.optrmstrid)
  JOIN prj_optr_prjdetails c ON (b.operatorid=c.optrid OR b.id=c.optrmstrid)
  JOIN prj_optr_payrqst p ON (b.operatorid = p.operatorid OR b.id = p.operatorid)
  WHERE b.approvalstatus='1' AND b.status='1' AND c.prjid='$project_id' AND c.subprjid='$sub_project_id' AND c.stateid='$state_id' AND c.distid='$dist_id' AND c.blockid='$block_id' AND c.gpid='$grmp_id' AND p.pay_request_id = '$edit_id' $optr_filter";

  $fetchdata = mysqli_query($con, $sql);
  $numrows = $fetchdata ? mysqli_num_rows($fetchdata) : 0;

  if($numrows > 0)
  {
    $i = 1;
    $total_requested_sum = 0;
    $ctx = [
      'project_id' => $project_id,
      'sub_project_id' => $sub_project_id,
      'state_id' => $state_id,
      'dist_id' => $dist_id,
      'block_id' => $block_id,
      'grmp_id' => $grmp_id,
      'req_year' => $req_year,
      'req_month' => $req_month,
      'req_from_date' => $req_from_date,
      'req_to_date' => $req_to_date,
      'edit_id' => $edit_id,
      'is_edit' => true
    ];

    while($resultData = mysqli_fetch_object($fetchdata))
    {
      $total_requested_sum += renderOperatorPaymentRow($objOptrPayment, $i, $resultData, $ctx);
      $i++;
    }

    echo "<tr>
            <td colspan='12' class='text-right' style='vertical-align:middle; font-weight:bold;'>Net Requested Amount (Rs.):</td>
            <td colspan='2'>
              <input type='text' name='nettotamount' id='nettotamount' value='" . number_format($total_requested_sum, 2, '.', '') . "' readonly class='form-control font-weight-bold text-success' style='width:120px; font-size:15px;' />
            </td>
          </tr>";
  } else {
    echo "<tr><td colspan='14' class='text-center text-danger'><strong>No operator records found.</strong></td></tr>";
  }
}

?>
