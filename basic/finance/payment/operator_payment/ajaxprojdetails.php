<?php 
require_once('../../../config.php'); 
require_once('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php'); 
?>
<?php
include "clsOperatorPayment.php";
$objOptrPayment = new clsOperatorPayment($con);
?>
<?php
session_start();
date_default_timezone_set('Asia/Kolkata');
$sesid = $_SESSION['ERP_SESS_ID'];
$datetime = date('Y-m-d H:i:s');
#Code for fetching sub-project name

if(isset($_GET['proj_id']) && $_GET['proj_id']!=''){

    $projid = $_GET['proj_id'];
  
    $sql2 = "SELECT id, spname FROM `prj_subproject` WHERE pid='$projid' AND status='1'";
  
    $result2 = mysqli_query($con, $sql2);
  
    $numrows = mysqli_num_rows($result2);
  
    if($numrows > 0){
      echo "<option value=''>--Select Subproject--</option>";
  
      while($subprojdata = mysqli_fetch_object($result2)){
        echo "<option value='$subprojdata->id'> $subprojdata->spname </option>";
      }
    }else{
      echo "<option value=''> Not Available </option>";
    }
}

#Code for fetching state name

if(isset($_GET['sp_id']) && $_GET['sp_id']!=''){
    // 11-10-2026 start by sailesh
    $sql3 = "SELECT DISTINCT b.id AS stateid, b.sname, b.id FROM prj_state b
             WHERE b.id IN (
                 SELECT stateid FROM prj_optr_rate WHERE projectid='".$_GET['p_id']."' AND status='1'
                 UNION
                 SELECT stateid FROM fin_individual_operator_rate WHERE projectid='".$_GET['p_id']."' AND aprvstatus='1' AND is_renew='1'
             )";
    // 11-10-2026 end by sailesh
    $result3 = mysqli_query($con, $sql3);
    $numrows = mysqli_num_rows($result3);
    if($numrows > 0){
      echo "<option value=''>--Select State--</option>";
      while($statedata = mysqli_fetch_object($result3)){
        echo "<option value='$statedata->id'> $statedata->sname </option>";
      }
    }else{
      echo "<option value=''> Not Available </option>";
    }
}

#Code for fetching district name according to state name

if(isset($_GET['stid']) && $_GET['stid']!=''){
  $stateid = $_GET['stid'];
  $sql4 = "SELECT id, distname FROM `prj_district` WHERE sid='$stateid' AND status='1' ORDER BY distname";
  $result4 = mysqli_query($con, $sql4);
  $numrows = mysqli_num_rows($result4);
  if($numrows > 0){
    echo "<option value=''>--Select District--</option>";
    while($distdata = mysqli_fetch_object($result4)){
      echo "<option value='$distdata->id'> $distdata->distname </option>";
    }
  }else{
    echo "<option value=''> Not Available </option>";
  }
}

#Code for fetching block name according to state and distict name

if(isset($_GET['sttid']) && $_GET['sttid']!='' && isset($_GET['distid']) && $_GET['distid']!=''){
  $stateid = $_GET['sttid'];
  $distid = $_GET['distid'];
  $sql5 = "SELECT id, blockname FROM `prj_block` WHERE sid='$stateid' AND did='$distid' AND status='1' ORDER BY blockname";
  $result5 = mysqli_query($con, $sql5);
  $numrows = mysqli_num_rows($result5);
  if($numrows > 0){
    echo "<option value=''>--Select Block--</option>";
    while($blockdata = mysqli_fetch_object($result5)){
      echo "<option value='$blockdata->id'> $blockdata->blockname </option>";
    }
  }else{
    echo "<option value=''> Not Available </option>";
  }
}

#Code for fetching GP name according to state, distict and block name

if(isset($_GET['stt_id']) && $_GET['stt_id']!='' && isset($_GET['dist_id']) && $_GET['dist_id']!='' && isset($_GET['blkid'])){
  $stateid = $_GET['stt_id'];
  $distid = $_GET['dist_id'];
  $blkid = $_GET['blkid'];

  $sql6 = "SELECT id, gpname FROM `prj_gpanchayat` WHERE sid='$stateid' AND did='$distid' AND bid='$blkid' AND status='1' ORDER BY gpname";
  $result6 = mysqli_query($con, $sql6);
  $numrows = mysqli_num_rows($result6);
  if($numrows > 0){
    echo "<option value=''>--Select Grampanchayat--</option>";
    while($gpdata = mysqli_fetch_object($result6)){
      echo "<option value='$gpdata->id'> $gpdata->gpname </option>";
    }
  }
  else{
    echo "<option value=''> Not Available </option>";
  }
}

# Code for fetching Operator list according to GP
if(isset($_GET['get_operators_for_gp']) && isset($_GET['gpid'])){
  $p_id = mysqli_real_escape_string($con, $_GET['p_id'] ?? '');
  $sp_id = mysqli_real_escape_string($con, $_GET['sp_id'] ?? '');
  $st_id = mysqli_real_escape_string($con, $_GET['st_id'] ?? '');
  $dist_id = mysqli_real_escape_string($con, $_GET['dist_id'] ?? '');
  $blk_id = mysqli_real_escape_string($con, $_GET['blk_id'] ?? '');
  $gp_id = mysqli_real_escape_string($con, $_GET['gpid'] ?? '');

  $sql = "SELECT b.operatorid, b.operatorname 
          FROM prj_optr_master b 
          JOIN prj_optr_prjdetails c ON b.operatorid = c.optrid
          WHERE b.approvalstatus='1' AND b.status='1' 
          AND c.prjid='$p_id' AND c.subprjid='$sp_id' 
          AND c.stateid='$st_id' AND c.distid='$dist_id' 
          AND c.blockid='$blk_id' AND c.gpid='$gp_id'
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

# Modal Details: Paid Breakdown
if((isset($_REQUEST['action']) && $_REQUEST['action'] === 'get_paid_modal_details') || isset($_REQUEST['get_paid_modal_details'])){
  $optrid = mysqli_real_escape_string($con, $_REQUEST['optrid'] ?? ($_REQUEST['operatorid'] ?? ''));

  $optr_name_q = mysqli_query($con, "SELECT operatorname FROM prj_optr_master WHERE operatorid='$optrid'");
  $optr_name_row = mysqli_fetch_object($optr_name_q);
  $optr_name = $optr_name_row ? $optr_name_row->operatorname : $optrid;

  $sql = "SELECT u.id, u.rqstno, u.rqst_date, u.payment_type, u.totalamnt, u.rqst_amount, u.payment_status, u.opr_bank_payment_sts,
                 z.pr_num, z.payreq_dt, z.payreq_amt, z.payreq_status, z.bank_payment_sts, z.payment_status AS all_pmt_status
          FROM prj_optr_payrqst u
          INNER JOIN fin_all_pay_request z ON z.pay_request_id = u.pay_request_id
          WHERE u.operatorid = '$optrid'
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
      $p_type = !empty($r->payment_type) ? $r->payment_type : 'Full';

      $html .= "<tr>
                  <td>$sl</td>
                  <td><strong>$req_no</strong></td>
                  <td>$req_dt</td>
                  <td><span class='label label-default'>$p_type</span></td>
                  <td class='text-right text-success' style='font-weight:bold;'> " . number_format($amt, 2) . "</td>
                  <td><span class='label label-success'>Paid / Approved</span></td>
                </tr>";
      $sl++;
    }
  } else {
    $html .= '<tr><td colspan="6" class="text-danger text-center">No paid records found for this operator.</td></tr>';
  }

  $html .= "</tbody><tfoot style='background-color:#f5f5f5;'>
              <tr>
                <th colspan='4' class='text-right'>Total Paid Amount:</th>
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

  $optr_name_q = mysqli_query($con, "SELECT operatorname FROM prj_optr_master WHERE operatorid='$optrid'");
  $optr_name_row = mysqli_fetch_object($optr_name_q);
  $optr_name = $optr_name_row ? $optr_name_row->operatorname : $optrid;

  $sql = "SELECT u.id, u.rqstno, u.rqst_date, u.payment_type, u.totalamnt, u.rqst_amount, u.payment_status, u.opr_bank_payment_sts,
                 z.pr_num, z.payreq_dt, z.payreq_amt, z.payreq_status, z.bank_payment_sts, z.payment_status AS all_pmt_status
          FROM prj_optr_payrqst u
          INNER JOIN fin_all_pay_request z ON z.pay_request_id = u.pay_request_id
          WHERE u.operatorid = '$optrid'
            AND z.payreq_status != '6'
            AND (
                z.payreq_status = '0' 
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
      $p_type = !empty($r->payment_type) ? $r->payment_type : 'Full';

      if($r->payreq_status == '0'){
        $status_badge = '<span class="label label-warning">Payment Request Pending Approval</span>';
      } else if($r->payreq_status == '1'){
        $status_badge = '<span class="label label-info">Approved (Pending Bank Assignment)</span>';
      } else {
        $status_badge = '<span class="label label-default">In-Progress</span>';
      }

      $html .= "<tr>
                  <td>$sl</td>
                  <td><strong>$req_no</strong></td>
                  <td>$req_dt</td>
                  <td><span class='label label-default'>$p_type</span></td>
                  <td class='text-right text-danger' style='font-weight:bold;'> " . number_format($amt, 2) . "</td>
                  <td>$status_badge</td>
                </tr>";
      $sl++;
    }
  } else {
    $html .= '<tr><td colspan="6" class="text-muted text-center">No in-progress records found for this operator.</td></tr>';
  }

  $html .= "</tbody><tfoot style='background-color:#f5f5f5;'>
              <tr>
                <th colspan='4' class='text-right'>Total In-Progress Amount:</th>
                <th class='text-right text-danger' style='font-size:14px; font-weight:bold;'> " . number_format($total, 2) . "</th>
                <th></th>
              </tr>
            </tfoot></table></div>";
  echo $html;
  exit;
}

# Fetch all the Operators Data shown in Table

if(isset($_GET['project_id']) && isset($_GET['subp_id']) && isset($_GET['state_id']) && isset($_GET['district_id']) && isset($_GET['block_id']) && isset($_GET['gramp_id']))
{
  $project_id = mysqli_real_escape_string($con, $_GET['project_id']);
  $sub_project_id = mysqli_real_escape_string($con, $_GET['subp_id']);
  $state_id = mysqli_real_escape_string($con, $_GET['state_id']);
  $dist_id = mysqli_real_escape_string($con, $_GET['district_id']);
  $block_id = mysqli_real_escape_string($con, $_GET['block_id']);
  $grmp_id = mysqli_real_escape_string($con, $_GET['gramp_id']);

  $optr_filter = "";
  if(isset($_GET['operator_id']) && trim($_GET['operator_id']) != '' && trim($_GET['operator_id']) != 'All'){
    $optr_sel = mysqli_real_escape_string($con, trim($_GET['operator_id']));
    $optr_filter = " AND b.operatorid = '$optr_sel' ";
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
  JOIN prj_optr_bankdetails d ON b.operatorid = d.optrid
  JOIN prj_optr_prjdetails c ON b.operatorid = c.optrid
  WHERE b.approvalstatus='1' AND b.status='1' AND c.prjid='$project_id' AND c.subprjid = '$sub_project_id' AND c.stateid='$state_id' AND c.distid ='$dist_id' AND c.blockid ='$block_id' AND c.gpid='$grmp_id' $optr_filter";

  $fetchdata = mysqli_query($con, $sql);
  $numrows = $fetchdata ? mysqli_num_rows($fetchdata) : 0;

  if($numrows > 0)
  {
    $i = 1;
    $total_requested_sum = 0;

    while($resultData = mysqli_fetch_object($fetchdata))
    {
      $optr_ID = $resultData->operatorid;
      $bankaccntno = base64_decode($resultData->bankaccntno);

      $distname = $objOptrPayment->getDistrictName($resultData->distid, $resultData->stateid);
      $blockname = $objOptrPayment->getBlockName($resultData->blockid, $resultData->stateid, $resultData->distid);
      $gpname = $objOptrPayment->getPanchayatName($resultData->gpid, $resultData->stateid, $resultData->distid, $resultData->blockid);
      $villagename = $objOptrPayment->getVillageName($resultData->villageid, $resultData->stateid, $resultData->distid, $resultData->blockid, $resultData->gpid);

      $optrcost = $objOptrPayment->fetchOperatorCost($optr_ID, $project_id, $sub_project_id, $state_id, $dist_id, $block_id, $grmp_id, $req_from_date, $req_to_date, $resultData->optr_master_id);
      $optrcost = ($optrcost !== "" && $optrcost !== null && $optrcost > 0) ? (float)$optrcost : 0.00;

      // 1. Total Paid Amount
      $qPaid = mysqli_query($con, "SELECT COALESCE(SUM(u.totalamnt), 0) AS total_paid
                                   FROM prj_optr_payrqst u
                                   INNER JOIN fin_all_pay_request z ON z.pay_request_id = u.pay_request_id
                                   WHERE u.operatorid = '$optr_ID'
                                     AND z.payreq_status = '1'
                                     AND (u.payment_status = '2' OR u.opr_bank_payment_sts = '1' OR z.bank_payment_sts = '1' OR z.payment_status = '2')
                                     AND z.payreq_status != '6'");
      $rPaid = mysqli_fetch_object($qPaid);
      $total_paid = $rPaid ? (float)$rPaid->total_paid : 0.00;

      // 2. In-Progress Amount
      $qInp = mysqli_query($con, "SELECT COALESCE(SUM(u.totalamnt), 0) AS total_inprogress
                                  FROM prj_optr_payrqst u
                                  INNER JOIN fin_all_pay_request z ON z.pay_request_id = u.pay_request_id
                                  WHERE u.operatorid = '$optr_ID'
                                    AND z.payreq_status != '6'
                                    AND (
                                        z.payreq_status = '0' 
                                        OR (z.payreq_status = '1' AND u.payment_status != '2' AND u.opr_bank_payment_sts != '1' AND z.bank_payment_sts != '1' AND z.payment_status != '2')
                                    )");
      $rInp = mysqli_fetch_object($qInp);
      $total_inp = $rInp ? (float)$rInp->total_inprogress : 0.00;

      // 3. Cumulative Partial Paid for this selected month/year
      $month_partial_paid = 0.00;
      if(!empty($req_year) && !empty($req_month)){
          $monthNumPad = str_pad($req_month, 2, '0', STR_PAD_LEFT);
          $dateObj = DateTime::createFromFormat('!m', (int)$req_month);
          $mName = $dateObj ? $dateObj->format('F') : '';

          $qPartial = mysqli_query($con, "SELECT COALESCE(SUM(u.totalamnt), 0) AS partial_paid
                                          FROM prj_optr_payrqst u
                                          INNER JOIN fin_all_pay_request z ON z.pay_request_id = u.pay_request_id
                                          WHERE u.operatorid = '$optr_ID'
                                            AND u.payment_type = 'Partial'
                                            AND u.payment_year = '$req_year'
                                            AND (u.payment_month = '$req_month' OR u.payment_month = '$monthNumPad' OR u.payment_month = '$mName')
                                            AND z.payreq_status != '6'");
          $rPartial = mysqli_fetch_object($qPartial);
          $month_partial_paid = $rPartial ? (float)$rPartial->partial_paid : 0.00;
      }
      $month_balance = max(0, $optrcost - $month_partial_paid);

      // 4. Available Advance
      $qTotAdv = mysqli_query($con, "SELECT COALESCE(SUM(u.totalamnt), 0) AS tot_adv
                                     FROM prj_optr_payrqst u
                                     INNER JOIN fin_all_pay_request z ON z.pay_request_id = u.pay_request_id
                                     WHERE u.operatorid = '$optr_ID'
                                       AND u.payment_type = 'Advance'
                                       AND z.payreq_status != '6'");
      $rTotAdv = mysqli_fetch_object($qTotAdv);
      $tot_adv = $rTotAdv ? (float)$rTotAdv->tot_adv : 0.00;

      $qTotAdj = mysqli_query($con, "SELECT COALESCE(SUM(u.advance_adjusted), 0) AS tot_adj
                                     FROM prj_optr_payrqst u
                                     INNER JOIN fin_all_pay_request z ON z.pay_request_id = u.pay_request_id
                                     WHERE u.operatorid = '$optr_ID'
                                       AND z.payreq_status != '6'");
      $rTotAdj = mysqli_fetch_object($qTotAdj);
      $tot_adj = $rTotAdj ? (float)$rTotAdj->tot_adj : 0.00;

      $available_advance = max(0, $tot_adv - $tot_adj);

      $init_req_amt = number_format($month_balance, 2, '.', '');
      $total_requested_sum += (float)$init_req_amt;
      ?>
      <tr>
        <td class="text-center"><?php echo $i; ?></td>
        <td class="text-center">
          <input type='checkbox' name='optrcode[]' id='optrID<?php echo $i; ?>' data-id='<?php echo $i; ?>' value='<?php echo $optr_ID; ?>' onclick='addOptrAmount(this.id)' checked />
        </td>
        <td><?php echo $resultData->operatorname; ?></td>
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
        </td>
        <td>
          <input type='text' id='paid_amt<?php echo $i; ?>' class='form-control text-success' value='<?php echo number_format($total_paid, 2); ?>' readonly style='cursor:pointer; background:#e8f8f5; font-weight:bold; width:95px;' onclick='viewPaidDetails("<?php echo $optr_ID; ?>")' title='Click to view Paid Breakdown' />
        </td>
        <td>
          <input type='text' id='inp_amt<?php echo $i; ?>' class='form-control text-danger' value='<?php echo number_format($total_inp, 2); ?>' readonly style='cursor:pointer; background:#fef9e7; font-weight:bold; width:95px;' onclick='viewInProgressDetails("<?php echo $optr_ID; ?>")' title='Click to view In-Progress Breakdown' />
        </td>
        <td class="text-center">
          <span class="text-primary font-weight-bold" id="span_partpaid<?php echo $i; ?>"><?php echo number_format($month_partial_paid, 2); ?></span>
          <input type="hidden" id="month_partial_paid<?php echo $i; ?>" value="<?php echo $month_partial_paid; ?>" />
        </td>
        <td class="text-center">
          <span class="text-danger font-weight-bold" id="span_balance<?php echo $i; ?>"><?php echo number_format($month_balance, 2); ?></span>
          <input type="hidden" id="month_balance<?php echo $i; ?>" value="<?php echo $month_balance; ?>" />
        </td>
        <td class="text-center">
          <span class="text-info font-weight-bold" id="span_adv<?php echo $i; ?>"><?php echo number_format($available_advance, 2); ?></span>
          <input type="hidden" id="avail_adv<?php echo $i; ?>" value="<?php echo $available_advance; ?>" />
        </td>
        <td>
          <select name='payment_type[]' id='payment_type<?php echo $i; ?>' data-id='<?php echo $i; ?>' class='form-control payment_type' style='width:95px; padding:2px; height:28px;' onchange='onPaymentTypeChange(<?php echo $i; ?>)'>
            <option value='Full'>Full</option>
            <option value='Partial'>Partial</option>
            <option value='Advance'>Advance</option>
          </select>
        </td>
        <td>
          <input type='text' name='adv_deduct[]' id='advdeduct<?php echo $i; ?>' data-id='<?php echo $i; ?>' class='form-control advdeduct' value='0.00' style='width:75px;' oninput='onAdvanceDeductInput(<?php echo $i; ?>)' <?php echo ($available_advance > 0) ? '' : 'disabled'; ?> placeholder='0.00' />
          <br/><b class='text-danger' id='err_adv_msg<?php echo $i; ?>' style='font-size:10px;'></b>
        </td>
        <td>
          <input type='text' name='totrqstamount[]' id='rqstamount<?php echo $i; ?>' data-id='<?php echo $i; ?>' class='form-control rqstamount text-primary font-weight-bold' value='<?php echo $init_req_amt; ?>' readonly style='width:85px;' oninput='onPartialAmountInput(<?php echo $i; ?>)' />
          <br/><b class='text-danger' id='err_part_msg<?php echo $i; ?>' style='font-size:10px;'></b>
        </td>
      </tr>
      <?php
      $i++;
    }

    echo "<tr>
            <td colspan='16' class='text-right' style='vertical-align:middle; font-weight:bold;'>Net Requested Amount (Rs.):</td>
            <td colspan='2'>
              <input type='text' name='nettotamount' id='nettotamount' value='" . number_format($total_requested_sum, 2, '.', '') . "' readonly class='form-control font-weight-bold text-success' style='width:120px; font-size:15px;' />
            </td>
          </tr>";
  } else {
    echo "<tr><td colspan='18' class='text-center text-danger'><strong>No operator records found.</strong></td></tr>";
  }
}

# Fetch all the Operators Data shown in Table while update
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
  if(isset($_POST['operator_id']) && trim($_POST['operator_id']) != '' && trim($_POST['operator_id']) != 'All'){
    $optr_sel = mysqli_real_escape_string($con, trim($_POST['operator_id']));
    $optr_filter = " AND b.operatorid = '$optr_sel' ";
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
  JOIN prj_optr_bankdetails d ON b.operatorid=d.optrid
  JOIN prj_optr_prjdetails c ON b.operatorid=c.optrid
  JOIN prj_optr_payrqst p ON b.operatorid = p.operatorid
  WHERE b.approvalstatus='1' AND b.status='1' AND c.prjid='$project_id' AND c.subprjid='$sub_project_id' AND c.stateid='$state_id' AND c.distid='$dist_id' AND c.blockid='$block_id' AND c.gpid='$grmp_id' AND p.pay_request_id = '$edit_id' $optr_filter";

  $fetchdata = mysqli_query($con, $sql);
  $numrows = $fetchdata ? mysqli_num_rows($fetchdata) : 0;

  if($numrows > 0)
  {
    $i = 1;
    $total_requested_sum = 0;

    while($resultData = mysqli_fetch_object($fetchdata))
    {
      $optr_ID = $resultData->operatorid;
      $bankaccntno = base64_decode($resultData->bankaccntno);

      $distname = $objOptrPayment->getDistrictName($resultData->distid, $resultData->stateid);
      $blockname = $objOptrPayment->getBlockName($resultData->blockid, $resultData->stateid, $resultData->distid);
      $gpname = $objOptrPayment->getPanchayatName($resultData->gpid, $resultData->stateid, $resultData->distid, $resultData->blockid);
      $villagename = $objOptrPayment->getVillageName($resultData->villageid, $resultData->stateid, $resultData->distid, $resultData->blockid, $resultData->gpid);

      $optrcost = $objOptrPayment->fetchOperatorCost($optr_ID, $project_id, $sub_project_id, $state_id, $dist_id, $block_id, $grmp_id, $req_from_date, $req_to_date, $resultData->optr_master_id);
      $optrcost = ($optrcost !== "" && $optrcost !== null && $optrcost > 0) ? (float)$optrcost : 0.00;

      // 1. Total Paid Amount
      $qPaid = mysqli_query($con, "SELECT COALESCE(SUM(u.totalamnt), 0) AS total_paid
                                   FROM prj_optr_payrqst u
                                   INNER JOIN fin_all_pay_request z ON z.pay_request_id = u.pay_request_id
                                   WHERE u.operatorid = '$optr_ID'
                                     AND z.payreq_status = '1'
                                     AND (u.payment_status = '2' OR u.opr_bank_payment_sts = '1' OR z.bank_payment_sts = '1' OR z.payment_status = '2')
                                     AND z.payreq_status != '6'");
      $rPaid = mysqli_fetch_object($qPaid);
      $total_paid = $rPaid ? (float)$rPaid->total_paid : 0.00;

      // 2. In-Progress Amount (exclude current edit_id)
      $qInp = mysqli_query($con, "SELECT COALESCE(SUM(u.totalamnt), 0) AS total_inprogress
                                  FROM prj_optr_payrqst u
                                  INNER JOIN fin_all_pay_request z ON z.pay_request_id = u.pay_request_id
                                  WHERE u.operatorid = '$optr_ID'
                                    AND u.pay_request_id != '$edit_id'
                                    AND z.payreq_status != '6'
                                    AND (
                                        z.payreq_status = '0' 
                                        OR (z.payreq_status = '1' AND u.payment_status != '2' AND u.opr_bank_payment_sts != '1' AND z.bank_payment_sts != '1' AND z.payment_status != '2')
                                    )");
      $rInp = mysqli_fetch_object($qInp);
      $total_inp = $rInp ? (float)$rInp->total_inprogress : 0.00;

      // 3. Cumulative Partial Paid for this month/year (exclude current edit_id)
      $month_partial_paid = 0.00;
      if(!empty($req_year) && !empty($req_month)){
          $monthNumPad = str_pad($req_month, 2, '0', STR_PAD_LEFT);
          $dateObj = DateTime::createFromFormat('!m', (int)$req_month);
          $mName = $dateObj ? $dateObj->format('F') : '';

          $qPartial = mysqli_query($con, "SELECT COALESCE(SUM(u.totalamnt), 0) AS partial_paid
                                          FROM prj_optr_payrqst u
                                          INNER JOIN fin_all_pay_request z ON z.pay_request_id = u.pay_request_id
                                          WHERE u.operatorid = '$optr_ID'
                                            AND u.payment_type = 'Partial'
                                            AND u.payment_year = '$req_year'
                                            AND (u.payment_month = '$req_month' OR u.payment_month = '$monthNumPad' OR u.payment_month = '$mName')
                                            AND u.pay_request_id != '$edit_id'
                                            AND z.payreq_status != '6'");
          $rPartial = mysqli_fetch_object($qPartial);
          $month_partial_paid = $rPartial ? (float)$rPartial->partial_paid : 0.00;
      }
      $month_balance = max(0, $optrcost - $month_partial_paid);

      // 4. Available Advance (exclude current edit_id)
      $qTotAdv = mysqli_query($con, "SELECT COALESCE(SUM(u.totalamnt), 0) AS tot_adv
                                     FROM prj_optr_payrqst u
                                     INNER JOIN fin_all_pay_request z ON z.pay_request_id = u.pay_request_id
                                     WHERE u.operatorid = '$optr_ID'
                                       AND u.payment_type = 'Advance'
                                       AND z.payreq_status != '6'");
      $rTotAdv = mysqli_fetch_object($qTotAdv);
      $tot_adv = $rTotAdv ? (float)$rTotAdv->tot_adv : 0.00;

      $qTotAdj = mysqli_query($con, "SELECT COALESCE(SUM(u.advance_adjusted), 0) AS tot_adj
                                     FROM prj_optr_payrqst u
                                     INNER JOIN fin_all_pay_request z ON z.pay_request_id = u.pay_request_id
                                     WHERE u.operatorid = '$optr_ID'
                                       AND u.pay_request_id != '$edit_id'
                                       AND z.payreq_status != '6'");
      $rTotAdj = mysqli_fetch_object($qTotAdj);
      $tot_adj = $rTotAdj ? (float)$rTotAdj->tot_adj : 0.00;

      $available_advance = max(0, $tot_adv - $tot_adj);

      $saved_ptype = !empty($resultData->payment_type) ? $resultData->payment_type : 'Full';
      $sel_full = ($saved_ptype === 'Full') ? "selected" : "";
      $sel_part = ($saved_ptype === 'Partial') ? "selected" : "";
      $sel_adv  = ($saved_ptype === 'Advance') ? "selected" : "";
      $is_readonly = ($saved_ptype === 'Full') ? "readonly" : "";

      $saved_adv_deduct = isset($resultData->advance_adjusted) ? (float)$resultData->advance_adjusted : 0.00;
      $saved_req_amt = isset($resultData->totalamnt) ? (float)$resultData->totalamnt : $month_balance;
      $total_requested_sum += $saved_req_amt;
      ?>
      <tr>
        <td class="text-center"><?php echo $i; ?></td>
        <td class="text-center">
          <input type='checkbox' name='optrcode[]' id='optrID<?php echo $i; ?>' data-id='<?php echo $i; ?>' value='<?php echo $optr_ID; ?>' onclick='addOptrAmount(this.id)' checked />
        </td>
        <td><?php echo $resultData->operatorname; ?></td>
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
        </td>
        <td>
          <input type='text' id='paid_amt<?php echo $i; ?>' class='form-control text-success' value='<?php echo number_format($total_paid, 2); ?>' readonly style='cursor:pointer; background:#e8f8f5; font-weight:bold; width:95px;' onclick='viewPaidDetails("<?php echo $optr_ID; ?>")' title='Click to view Paid Breakdown' />
        </td>
        <td>
          <input type='text' id='inp_amt<?php echo $i; ?>' class='form-control text-danger' value='<?php echo number_format($total_inp, 2); ?>' readonly style='cursor:pointer; background:#fef9e7; font-weight:bold; width:95px;' onclick='viewInProgressDetails("<?php echo $optr_ID; ?>")' title='Click to view In-Progress Breakdown' />
        </td>
        <td class="text-center">
          <span class="text-primary font-weight-bold" id="span_partpaid<?php echo $i; ?>"><?php echo number_format($month_partial_paid, 2); ?></span>
          <input type="hidden" id="month_partial_paid<?php echo $i; ?>" value="<?php echo $month_partial_paid; ?>" />
        </td>
        <td class="text-center">
          <span class="text-danger font-weight-bold" id="span_balance<?php echo $i; ?>"><?php echo number_format($month_balance, 2); ?></span>
          <input type="hidden" id="month_balance<?php echo $i; ?>" value="<?php echo $month_balance; ?>" />
        </td>
        <td class="text-center">
          <span class="text-info font-weight-bold" id="span_adv<?php echo $i; ?>"><?php echo number_format($available_advance, 2); ?></span>
          <input type="hidden" id="avail_adv<?php echo $i; ?>" value="<?php echo $available_advance; ?>" />
        </td>
        <td>
          <select name='payment_type[]' id='payment_type<?php echo $i; ?>' data-id='<?php echo $i; ?>' class='form-control payment_type' style='width:95px; padding:2px; height:28px;' onchange='onPaymentTypeChange(<?php echo $i; ?>)'>
            <option value='Full' <?php echo $sel_full; ?>>Full</option>
            <option value='Partial' <?php echo $sel_part; ?>>Partial</option>
            <option value='Advance' <?php echo $sel_adv; ?>>Advance</option>
          </select>
        </td>
        <td>
          <input type='text' name='adv_deduct[]' id='advdeduct<?php echo $i; ?>' data-id='<?php echo $i; ?>' class='form-control advdeduct' value='<?php echo number_format($saved_adv_deduct, 2, '.', ''); ?>' style='width:75px;' oninput='onAdvanceDeductInput(<?php echo $i; ?>)' <?php echo ($available_advance > 0 && $saved_ptype !== 'Advance') ? '' : 'disabled'; ?> placeholder='0.00' />
          <br/><b class='text-danger' id='err_adv_msg<?php echo $i; ?>' style='font-size:10px;'></b>
        </td>
        <td>
          <input type='text' name='totrqstamount[]' id='rqstamount<?php echo $i; ?>' data-id='<?php echo $i; ?>' class='form-control rqstamount text-primary font-weight-bold' value='<?php echo number_format($saved_req_amt, 2, '.', ''); ?>' <?php echo $is_readonly; ?> style='width:85px;' oninput='onPartialAmountInput(<?php echo $i; ?>)' />
          <br/><b class='text-danger' id='err_part_msg<?php echo $i; ?>' style='font-size:10px;'></b>
        </td>
      </tr>
      <?php
      $i++;
    }

    echo "<tr>
            <td colspan='16' class='text-right' style='vertical-align:middle; font-weight:bold;'>Net Requested Amount (Rs.):</td>
            <td colspan='2'>
              <input type='text' name='nettotamount' id='nettotamount' value='" . number_format($total_requested_sum, 2, '.', '') . "' readonly class='form-control font-weight-bold text-success' style='width:120px; font-size:15px;' />
            </td>
          </tr>";
  } else {
    echo "<tr><td colspan='18' class='text-center text-danger'><strong>No operator records found.</strong></td></tr>";
  }
}

?>
