<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
require_once('../../dbFun.php');
include('../../../approvalmatrixfunction.php'); ?>

<title>Vendor Payment Lifecycle Management : Suryam Group</title>

<?php
$sessionid   = $_SESSION['ERP_SESS_ID'];
$db          = new Dbfun($con);

$vendornm_ID = isset($_GET['vendornm']) ? $_GET['vendornm'] : '';
if (!$vendornm_ID) {
    echo "<script>alert('Invalid Request');</script>";
    echo '<script>history.back()</script>';
    exit;
}

$fetchSql    = mysqli_query($con, "SELECT x.`vendor_name`,x.`vendor_pan`,x.`vendor_address`,x.`bilstate`,y.sname,x.`created_on` FROM `prj_vendor` x INNER JOIN `prj_state` y ON(x.bilstate = y.id) WHERE x.id='$vendornm_ID'");
$row         = mysqli_fetch_object($fetchSql);
$vendor_name    = $row->vendor_name;
$vendor_pan     = $row->vendor_pan;
$vendor_address = $row->vendor_address;
$bilstate       = $row->bilstate;
$sname          = $row->sname;
$created_on     = $row->created_on;
?>

<style>
    .wrapped-text { word-wrap: break-word; max-width: 200px; }
    .custom-tooltip.bs-tooltip-top .tooltip-arrow::before { border-top-color: #4a4a4a; }
    .custom-tooltip.bs-tooltip-top { background-color: #4a4a4a; color: #f1f1f1; border-radius: 8px; font-size: 14px; padding: 10px 15px; box-shadow: 0px 4px 8px rgba(0,0,0,0.15); }
    .custom-tooltip .tooltip-inner { background-color: transparent; }
    .sub-head-pending  { background: linear-gradient(90deg,#e67e22,#f39c12); padding: 6px 12px; border-radius: 4px 4px 0 0; display:flex; align-items:center; gap:8px; }
    .sub-head-approved { background: linear-gradient(90deg,#27ae60,#2ecc71); padding: 6px 12px; border-radius: 4px 4px 0 0; display:flex; align-items:center; gap:8px; }
    .sub-head-pending span, .sub-head-approved span { color:#fff; font-weight:700; font-size:13px; }
    .rec-badge { background:rgba(255,255,255,0.25); border-radius:10px; padding:1px 8px; font-size:11px; color:#fff; }
</style>

<div id="page-wrapper">
<section class="top-sec">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">Vendor Payment Lifecycle Management
                <span class="float-right list_icon mt-1">
                    <a href="#" onclick="history.back()"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                </span>
            </h4>
        </div>
    </div>

    <!-- Vendor Info -->
    <div class="panel panel-default" style="margin-bottom:8px;">
        <div class="panel-body">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pb-1" style="padding-left:0px !important;">
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="color:darkred;font-weight:bolder;">
                    <i class="fa fa-store"></i> <label>Vendor Name:</label> <?php echo $vendor_name; ?>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <i class="fa fa-id-card"></i> <label>PAN Number:</label> <?php echo $vendor_pan; ?>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <i class="fa-solid fa-map-location-dot"></i> <label>Address:</label> <?php echo $vendor_address; ?>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <i class="fa fa-map-marker"></i> <label>Bill State:</label> <?php echo $sname; ?>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <i class="fa fa-calendar"></i> <label>Created On:</label> <?php echo $created_on; ?>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div style="display:flex;flex-wrap:wrap;justify-content:flex-end;">
                        <div style="display:flex;align-items:center;margin-right:10px;">
                            <div style="width:15px;height:15px;background-color:#ff9595;margin-right:5px;border-radius:50%;"></div>
                            <span>Not Assigned</span>
                        </div>
                        <div style="display:flex;align-items:center;margin-right:10px;">
                            <div style="width:15px;height:15px;background-color:#8c8cff;margin-right:5px;border-radius:50%;"></div>
                            <span>Assigned more than once</span>
                        </div>
                        <div style="display:flex;align-items:center;margin-right:10px;">
                            <div style="width:15px;height:15px;background-color:#ffe295;margin-right:5px;border-radius:50%;"></div>
                            <span style="color:black;">Duplicate Bank reference</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <?php
    // ════════════════════════════════════════════════════════
    //  PAYMENT REQUEST — fetch all rows, then split
    // ════════════════════════════════════════════════════════
    $dateFormat = $db->shownamefromidAlt("value", "site_setting_tbl", "code='df'"); // fetch once

    // Query 1 — Vendor Request
    $sql4VendorPayReqDetails = mysqli_query($con, "SELECT x.pay_request_id, x.pr_num, x.payreq_dt, x.payreq_status, y.vendornm, y.jobodrnum, y.prjnm, u.pname, z.subprjid, v.spname, x.payreq_amt FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_vendor` y ON (x.pay_request_id = y.payreq_id) INNER JOIN `fin_payment_request_vendor_subprj` z ON (z.payreqid = x.pay_request_id) INNER JOIN `prj_project` u ON (u.id = y.prjnm) INNER JOIN `prj_subproject` v ON (v.id = z.subprjid) WHERE x.payreq_status IN ('0', '2', '4', '5', '1') AND y.vendornm='$vendornm_ID' ORDER BY x.pay_request_id DESC, x.payreq_status ASC");
    if (!$sql4VendorPayReqDetails) die("Error in Vendor Pay Request Query: " . mysqli_error($con));
    $rowcheckVendor1 = mysqli_num_rows($sql4VendorPayReqDetails);

    // Query 2 — Other Request
    $sql4OtherPayReqDetails = mysqli_query($con, "SELECT m.pr_num,m.payreq_dt,m.payreq_status,x.prtclr,x.prjid, u.pname,x.subprj_id,v.spname,x.reqst_amt FROM `fin_payment_request_others` x LEFT JOIN fin_all_pay_request m ON (m.pay_request_id=x.payreq_id) INNER JOIN `prj_project` u ON (u.id = x.prjid) INNER JOIN `prj_subproject` v ON (v.id= x.subprj_id) WHERE x.`othrhead` = '2' AND m.payreq_status IN ('0','2','4','5','1') AND x.prtclr='$vendornm_ID' ORDER BY m.pay_request_id DESC, m.payreq_status ASC");
    if (!$sql4OtherPayReqDetails) die("Error in Other Pay Request Query: " . mysqli_error($con));
    $rowcheckOther1 = mysqli_num_rows($sql4OtherPayReqDetails);

    // ── Collect all request rows into two arrays ───────────────────────────────
    $req_pending_rows  = [];
    $req_approved_rows = [];
    $totReqPending = 0; $totReqApv = 0; $totReq = 0;

    // Vendor rows
    while ($rowReqVendor = mysqli_fetch_object($sql4VendorPayReqDetails)) {
        $checkAssign = ''; $style4NotAssign = '';
        $pr_num        = $rowReqVendor->pr_num;
        $payreq_status = $rowReqVendor->payreq_status;
        if (($pr_num != '') && ($payreq_status == '1')) {
            $checkAssign = $db->noofRecordcheck("preqnum", "fin_payment_entry", "preqnum = '$pr_num' AND `trnscto` LIKE 'Vendor'");
            if ($checkAssign == '') $style4NotAssign = 'background: #ff9595;color:black';
            if ($checkAssign >= 2)  $style4NotAssign = 'background: #8c8cff;color:black';
        }
        $pname     = ($rowReqVendor->pname  == 'Others') ? 'NA' : $rowReqVendor->pname;
        $spname    = ($rowReqVendor->spname == 'Others') ? 'NA' : $rowReqVendor->spname;
        $jobodrnum = $rowReqVendor->jobodrnum;
        $payreq_amt= $rowReqVendor->payreq_amt;
        $payreq_dt = date($dateFormat, strtotime($rowReqVendor->payreq_dt));
        if ($pr_num == '') $pr_num = 'NA';

        if ($payreq_status == 1)                          
        { 
            $messg="Finally Approved"; 
            $color="Green";   
            $totReqApv+=$payreq_amt; 
        }
        elseif ($payreq_status==0||$payreq_status==2)     
        { 
            $messg="Pending";          
            $color="#ffb019"; 
            $totReqPending+=$payreq_amt; 
        }
        elseif ($payreq_status==5)                        
        { 
            $messg="Object";           
            $color="darkred"; 
            $totReqPending+=$payreq_amt; 
        }
        elseif ($payreq_status==4)                        
        { 
            $messg="Hold";             
            $color="#fb506e"; 
            $totReqPending+=$payreq_amt; 
        }
        $totReq += $payreq_amt;

        $row_data = compact('pr_num','payreq_status','checkAssign','style4NotAssign','pname','spname','jobodrnum','payreq_amt','payreq_dt','messg','color');
        $row_data['req_for'] = 'Vendor'; $row_data['req_for_color'] = 'chocolate';
        if ($payreq_status == 1) $req_approved_rows[] = $row_data;
        else                     $req_pending_rows[]  = $row_data;
    }

    // Other rows
    while ($rowReqVendor = mysqli_fetch_object($sql4OtherPayReqDetails)) {
        $checkAssign = ''; $style4NotAssign = '';
        $pr_num        = $rowReqVendor->pr_num;
        $payreq_status = $rowReqVendor->payreq_status;
        if (($pr_num != '') && ($payreq_status == '1')) {
            $checkAssign = $db->noofRecordcheck("preqnum", "fin_payment_entry", "preqnum = '$pr_num' AND `trnscto` LIKE 'others'");
            if ($checkAssign == '') $style4NotAssign = 'background: #ff9595;color:black';
            if ($checkAssign >= 2)  $style4NotAssign = 'background: #8c8cff;color:black';
        }
        $pname     = ($rowReqVendor->pname  == 'Others') ? 'NA' : $rowReqVendor->pname;
        $spname    = ($rowReqVendor->spname == 'Others') ? 'NA' : $rowReqVendor->spname;
        $jobodrnum = 'NA';
        $payreq_amt= $rowReqVendor->reqst_amt;
        $payreq_dt = date($dateFormat, strtotime($rowReqVendor->payreq_dt));
        if ($pr_num == '') $pr_num = 'NA';

        if ($payreq_status == 1)                          
        { 
            $messg="Finally Approved"; 
            $color="Green";   
            $totReqApv+=$payreq_amt; 
        }
        elseif ($payreq_status==0||$payreq_status==2)     
        { 
            $messg="Pending";          
            $color="#ffb019"; 
            $totReqPending+=$payreq_amt; 
        }
        elseif ($payreq_status==5)                        
        { 
            $messg="Object";           
            $color="darkred"; 
            $totReqPending+=$payreq_amt; 
        }
        elseif ($payreq_status==4)                        
        { 
            $messg="Hold";             
            $color="#fb506e"; 
            $totReqPending+=$payreq_amt; 
        }
        $totReq += $payreq_amt;

        $row_data = compact('pr_num','payreq_status','checkAssign','style4NotAssign','pname','spname','jobodrnum','payreq_amt','payreq_dt','messg','color');
        $row_data['req_for'] = 'Other'; $row_data['req_for_color'] = 'cadetblue';
        if ($payreq_status == 1) $req_approved_rows[] = $row_data;
        else                     $req_pending_rows[]  = $row_data;
    }
    ?>

    <!-- ════════════════════════════════════════════════════════
         PAYMENT REQUEST DETAILS PANEL
    ════════════════════════════════════════════════════════ -->
    <div class="panel panel-default" style="margin-bottom:8px;">
        <div class="panel-head clearfix bg-dark" style="padding:5px;display:flex;justify-content:space-between;align-items:center;">
            <h5 class="fw-bolder ml-1" style="margin:auto;">Payment Request Details</h5>
            <div style="display:flex;align-items:center;">
                <label style="margin-right:10px;color:black;">Color Status:</label>
                <div style="display:flex;flex-wrap:wrap;">
                    <div style="display:flex;align-items:center;margin-right:10px;">
                        <div style="width:15px;height:15px;background-color:#ff9595;margin-right:5px;border-radius:50%;"></div>
                        <span style="color:black;">Not Assigned</span>
                    </div>
                    <div style="display:flex;align-items:center;margin-right:10px;">
                        <div style="width:15px;height:15px;background-color:#8c8cff;margin-right:5px;border-radius:50%;"></div>
                        <span style="color:black;">Assigned more than once</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel-body p-2">

            <?php
            // ── common thead for request tables ──────────────────────────────
            $reqThead = '<thead style="background-color:#eeeeee;position:sticky;top:0;z-index:1;">
                <tr>
                    <th class="text-center">Sl. No</th>
                    <th class="text-center">Request For</th>
                    <th class="text-center">Request Number</th>
                    <th class="text-center">Project Name</th>
                    <th class="text-center">Sub-Project Name</th>
                    <th class="text-center">JO No.</th>
                    <th class="text-center">Request Date</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Request Amount</th>
                </tr>
            </thead>';
            ?>

            <!-- ── 1. PENDING REQUEST ───────────────────────────────── -->
            <div style="margin-bottom:12px;">
                <div class="sub-head-pending">
                    <i class="fa fa-clock-o" style="color:#fff;"></i>
                    <span>Pending Payment Request Details</span>
                    <span class="rec-badge"><?php echo count($req_pending_rows); ?> records</span>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive" style="max-height:340px;overflow-y:auto;">
                    <table class="table table-bordered mb-0" style="position:relative;">
                        <?php echo $reqThead; ?>
                        <tbody>
                        <?php if (empty($req_pending_rows) && $rowcheckVendor1 == 0 && $rowcheckOther1 == 0): ?>
                            <tr><td colspan="9" class="text-center text-danger">-- NO Data Found --</td></tr>
                        <?php elseif (empty($req_pending_rows)): ?>
                            <tr><td colspan="9" class="text-center text-danger">-- No Pending Records --</td></tr>
                        <?php else: $i=1; foreach ($req_pending_rows as $r): ?>
                            <tr data-bs-toggle="tooltip" data-bs-placement="top"
                                style="<?php echo $r['style4NotAssign']; ?>"
                                title="<?php echo ($r['checkAssign']==''?'Not Assigned yet':($r['checkAssign']>=2?'Assigned '.$r['checkAssign'].' times':'')); ?>">
                                <td class="text-center"><?php echo $i++; ?></td>
                                <td class="text-center" style="color:<?php echo $r['req_for_color']; ?>"><b><i><?php echo $r['req_for']; ?></i></b></td>
                                <td class="text-center"><?php echo $r['pr_num']; ?></td>
                                <td class="text-left"><?php echo $r['pname']; ?></td>
                                <td class="text-left"><?php echo $r['spname']; ?></td>
                                <td class="text-center"><?php echo $r['jobodrnum']; ?></td>
                                <td class="text-center"><?php echo $r['payreq_dt']; ?></td>
                                <td class="text-center" style="color:<?php echo $r['color']; ?>"><b><i><?php echo $r['messg']; ?></i></b></td>
                                <td class="text-right">&#8377; <?php echo number_format($r['payreq_amt'],2); ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                        <tfoot style="background-color:#f0f0f0;position:sticky;bottom:0;z-index:1;">
                            <tr>
                                <th colspan="7" class="text-right">Pending Payment Request</th>
                                <th colspan="2" class="text-right">&#8377; <?php echo number_format($totReqPending,2); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- ── 2. APPROVED REQUEST ──────────────────────────────── -->
            <div>
                <div class="sub-head-approved">
                    <i class="fa fa-check-circle" style="color:#fff;"></i>
                    <span>Approved Payment Request Details</span>
                    <span class="rec-badge"><?php echo count($req_approved_rows); ?> records</span>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive" style="max-height:340px;overflow-y:auto;">
                    <table class="table table-bordered mb-0" style="position:relative;">
                        <?php echo $reqThead; ?>
                        <tbody>
                        <?php if (empty($req_approved_rows)): ?>
                            <tr><td colspan="9" class="text-center text-danger">-- No Approved Records --</td></tr>
                        <?php else: $i=1; foreach ($req_approved_rows as $r): ?>
                            <tr data-bs-toggle="tooltip" data-bs-placement="top"
                                style="<?php echo $r['style4NotAssign']; ?>"
                                title="<?php echo ($r['checkAssign']==''?'Not Assigned yet':($r['checkAssign']>=2?'Assigned '.$r['checkAssign'].' times':'')); ?>">
                                <td class="text-center"><?php echo $i++; ?></td>
                                <td class="text-center" style="color:<?php echo $r['req_for_color']; ?>"><b><i><?php echo $r['req_for']; ?></i></b></td>
                                <td class="text-center"><?php echo $r['pr_num']; ?></td>
                                <td class="text-left"><?php echo $r['pname']; ?></td>
                                <td class="text-left"><?php echo $r['spname']; ?></td>
                                <td class="text-center"><?php echo $r['jobodrnum']; ?></td>
                                <td class="text-center"><?php echo $r['payreq_dt']; ?></td>
                                <td class="text-center" style="color:<?php echo $r['color']; ?>"><b><i><?php echo $r['messg']; ?></i></b></td>
                                <td class="text-right">&#8377; <?php echo number_format($r['payreq_amt'],2); ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                        <tfoot style="background-color:#f0f0f0;position:sticky;bottom:0;z-index:1;">
                            <tr>
                                <th colspan="7" class="text-right">Approved Payment Request</th>
                                <th colspan="2" class="text-right">&#8377; <?php echo number_format($totReqApv,2); ?></th>
                            </tr>
                            <tr>
                                <th colspan="7" class="text-right">Total Payment Request</th>
                                <th colspan="2" class="text-right">&#8377; <?php echo number_format($totReq,2); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>
    </div>


    <?php
    // ════════════════════════════════════════════════════════
    //  PAYMENT ASSIGNMENT — fetch all rows, then split
    // ════════════════════════════════════════════════════════

    // Query 1 — Vendor Assignment
    $sql4VendorPayAssignDetails = mysqli_query($con, "SELECT x.id,x.bnkimprt_id,x.statement_id,x.bankacc_id, x.preqnum,x.trnsc_type,x.trnscto,x.payee_nm,x.pay_approval_stat, x.pmt_no, y.vndrnm,y.prjct_name,u.pname,y.jobodr_num,y.subprjct_nm,v.spname,y.paid_amnt , r.transac_dt,r.reference FROM `fin_payment_entry` x INNER JOIN `fin_payment_entry_vendor` y ON (x.id = y.payent_id) INNER JOIN `fin_banking_imports` r ON (r.id= x.bnkimprt_id) INNER JOIN `prj_project` u ON (u.id = y.prjct_name) INNER JOIN `prj_subproject` v ON (v.id=y.subprjct_nm) WHERE x.trnsc_type='Debit' AND x.pay_approval_stat IN ('0','1','2','3') AND y.vndrnm='$vendornm_ID' ORDER BY x.id DESC, x.pay_approval_stat ASC");
    if (!$sql4VendorPayAssignDetails) die("Error in Vendor Pay Assign Query: " . mysqli_error($con));
    $rowcheckVendor2 = mysqli_num_rows($sql4VendorPayAssignDetails);

    // Query 2 — Other Assignment
    $sql4OtherPayAssignDetails = mysqli_query($con, "SELECT x.id,x.bnkimprt_id,x.statement_id,x.bankacc_id, x.preqnum,x.trnsc_type,x.trnscto,x.payee_nm,x.pay_approval_stat,x.pmt_no,y.othrhd,y.particlr,y.proj_id,u.pname,y.subproj_id,v.spname,r.transac_dt,y.paid_othr_amt,r.reference FROM `fin_payment_entry` x INNER JOIN `fin_payment_entry_others` y ON (x.id=y.payent_id) INNER JOIN `fin_banking_imports` r ON (r.id = x.bnkimprt_id) INNER JOIN `prj_project` u ON (u.id = y.proj_id) INNER JOIN `prj_subproject` v ON(v.id = y.subproj_id) WHERE x.pay_approval_stat IN ('0','1','2','3') AND x.trnsc_type='Debit' AND y.othrhd='2' AND y.particlr = '$vendornm_ID' ORDER BY x.id DESC, x.pay_approval_stat ASC");
    if (!$sql4OtherPayAssignDetails) die("Error in Other Pay Assign Query: " . mysqli_error($con));
    $rowcheckOther2 = mysqli_num_rows($sql4OtherPayAssignDetails);

    // Query 3 — Adjustment
    $sql4AdjustPayAssignDetails = mysqli_query($con, "SELECT a.id,a.adj_no,b.dc_typ,b.inv_typ,b.nm as vnd_id,b.dbt,a.entry_date,b.subprj,u.pname,b.prj,v.spname,a.status FROM `adjustment_entry_details` b INNER JOIN adjustment_entry a on (a.id=b.adj_id) INNER JOIN `prj_project` u ON(u.id = b.prj) INNER JOIN `prj_subproject` v ON (v.id = b.subprj) WHERE a.status IN ('0','3','1') AND b.inv_typ='2' AND b.dc_typ = '1' AND b.nm = '$vendornm_ID'");
    if (!$sql4AdjustPayAssignDetails) die("Error in Adjustment Query: " . mysqli_error($con));
    $rowcheckAdj1 = mysqli_num_rows($sql4AdjustPayAssignDetails);

    // Query 4 — Journal Expense
    $sql4JrExpensePayReqDetails = mysqli_query($con, "SELECT b.id,b.ref_no,b.subproject,b.project,u.pname,v.spname, a.expense_reasons as vndtype,a.expense_reasons_subgroup as vndid,a.amount,b.finl_aprvl,b.dt FROM `exp_journal_expenditure`a INNER JOIN `exp_journal_entry`b ON(b.id =a.journal_id) INNER JOIN `prj_project` u ON (u.id = b.project) INNER JOIN `prj_subproject` v on (v.id  = b.subproject) WHERE a.expense_reasons='2' AND b.finl_aprvl IN ('0','1','3') AND a.expense_reasons_subgroup = '$vendornm_ID'");
    if (!$sql4JrExpensePayReqDetails) die("Error in Journal Expense Query: " . mysqli_error($con));
    $rowcheckExp1 = mysqli_num_rows($sql4JrExpensePayReqDetails);

    // ── Collect all assignment rows into two arrays ────────────────────────────
    $asgn_pending_rows  = [];
    $asgn_approved_rows = [];
    $totAsgnPending = 0; $totAsgnApv = 0; $totAsgn = 0;
    $referenceCount = []; // track duplicate bank reference — same logic as original

    // Loop 1: Vendor Assignment
    while ($rowReqVendor = mysqli_fetch_object($sql4VendorPayAssignDetails)) {
        $pr_num        = $rowReqVendor->preqnum ?: 'NA';
        $trnscto       = $rowReqVendor->trnscto;
        $pmt_no        = $rowReqVendor->pmt_no ?: 'NA';
        $reference     = $rowReqVendor->reference;
        if ($reference != '' && $reference != 'NA') {
            $referenceCount[$reference] = isset($referenceCount[$reference]) ? $referenceCount[$reference]+1 : 1;
        }
        $style4DuplicateTrnscNo = ($referenceCount[$reference] > 1) ? 'background:#ffe295;color:black;' : '';
        $pname     = $rowReqVendor->pname  ?: 'NA';
        $spname    = $rowReqVendor->spname ?: 'NA';
        $jobodrnum = $rowReqVendor->jobodr_num;
        $payreq_amt= $rowReqVendor->paid_amnt;
        $payreq_dt = date($dateFormat, strtotime($rowReqVendor->transac_dt));
        $payreq_status = $rowReqVendor->pay_approval_stat;

        if ($payreq_status=='2')                               
        { 
            $messg="Finally Approved"; 
            $color="Green";   
            $totAsgnApv+=$payreq_amt; 
        }
        elseif ($payreq_status=='0'||$payreq_status=='1')      
        { 
            $messg="Pending";          
            $color="#ffb019"; 
            $totAsgnPending+=$payreq_amt; 
        }
        elseif ($payreq_status=='3')                           
        { 
            $messg="Reject";           
            $color="Red"; 
        }
        else                                                   
        { 
            $messg="No_Status";        
            $color="darkred"; 
            $totAsgnPending+=$payreq_amt; 
        }
        $totAsgn += $payreq_amt;

        $row_data = compact('pr_num','trnscto','pmt_no','reference','style4DuplicateTrnscNo','pname','spname','jobodrnum','payreq_amt','payreq_dt','payreq_status','messg','color');
        $row_data['assign_color'] = 'chocolate';
        if ($payreq_status=='2') $asgn_approved_rows[] = $row_data;
        else                     $asgn_pending_rows[]  = $row_data;
    }

    // Loop 2: Other Assignment
    while ($rowReqOtherAssign = mysqli_fetch_object($sql4OtherPayAssignDetails)) {
        $pr_num        = $rowReqOtherAssign->preqnum ?: 'NA';
        $trnscto       = $rowReqOtherAssign->trnscto;
        $pmt_no        = $rowReqOtherAssign->pmt_no;
        $reference     = $rowReqOtherAssign->reference;
        $pname         = $rowReqOtherAssign->pname  ?: 'NA';
        $spname        = $rowReqOtherAssign->spname ?: 'NA';
        $jobodrnum     = 'NA';
        $payreq_amt    = $rowReqOtherAssign->paid_othr_amt;
        $payreq_dt     = date($dateFormat, strtotime($rowReqOtherAssign->transac_dt));
        $payreq_status = $rowReqOtherAssign->pay_approval_stat;

        if ($reference != '' && $reference != 'NA') {
            $referenceCount[$reference] = isset($referenceCount[$reference]) ? $referenceCount[$reference]+1 : 1;
        }
        $style4DuplicateTrnscNo = ($referenceCount[$reference] > 1) ? 'background:#ffe295;color:black;' : '';

        if ($payreq_status=='2')                               
        { 
            $messg="Finally Approved"; 
            $color="Green";   
            $totAsgnApv+=$payreq_amt; 
        }
        elseif ($payreq_status=='0'||$payreq_status=='1')      
        { 
            $messg="Pending";          
            $color="#ffb019"; 
            $totAsgnPending+=$payreq_amt; 
        }
        elseif ($payreq_status=='3')                           
        { 
            $messg="Reject";           
            $color="Red"; 
        }
        else                                                   
        { 
            $messg="No_Status";        
            $color="darkred"; 
            $totAsgnPending+=$payreq_amt; 
        }
        $totAsgn += $payreq_amt;

        $row_data = compact('pr_num','trnscto','pmt_no','reference','style4DuplicateTrnscNo','pname','spname','jobodrnum','payreq_amt','payreq_dt','payreq_status','messg','color');
        $row_data['assign_color'] = 'cadetblue';
        if ($payreq_status=='2') $asgn_approved_rows[] = $row_data;
        else                     $asgn_pending_rows[]  = $row_data;
    }

    // Loop 3: Adjustment
    while ($rowReqAdjpay = mysqli_fetch_object($sql4AdjustPayAssignDetails)) {
        $pr_num        = $rowReqAdjpay->adj_no ?: 'NA';
        $trnscto       = 'Adjustment Invoice';
        $pmt_no        = 'NA'; $reference = 'NA';
        $style4DuplicateTrnscNo = '';
        $pname         = ($rowReqAdjpay->pname  == 'Others') ? 'NA' : $rowReqAdjpay->pname;
        $spname        = ($rowReqAdjpay->spname == 'Others') ? 'NA' : $rowReqAdjpay->spname;
        $jobodrnum     = 'NA';
        $payreq_amt    = $rowReqAdjpay->dbt;
        $payreq_dt     = date($dateFormat, strtotime($rowReqAdjpay->entry_date));
        $payreq_status = $rowReqAdjpay->status;

        if ($payreq_status=='1')                               { $messg="Finally Approved"; $color="Green";   $totAsgnApv+=$payreq_amt; }
        elseif ($payreq_status=='0'||$payreq_status=='3')      { $messg="Pending";          $color="#ffb019"; $totAsgnPending+=$payreq_amt; }
        elseif ($payreq_status=='')                            { $messg="No_Status";        $color="darkred"; $totAsgnPending+=$payreq_amt; }
        $totAsgn += $payreq_amt;

        $row_data = compact('pr_num','trnscto','pmt_no','reference','style4DuplicateTrnscNo','pname','spname','jobodrnum','payreq_amt','payreq_dt','payreq_status','messg','color');
        $row_data['assign_color'] = 'yellowgreen';
        if ($payreq_status=='1') $asgn_approved_rows[] = $row_data;
        else                     $asgn_pending_rows[]  = $row_data;
    }

    // Loop 4: Journal Expense
    while ($rowReqJExppay = mysqli_fetch_object($sql4JrExpensePayReqDetails)) {
        $pr_num        = $rowReqJExppay->ref_no ?: 'NA';
        $trnscto       = 'Journal Expense';
        $pmt_no        = 'NA'; $reference = 'NA';
        $style4DuplicateTrnscNo = '';
        $pname         = ($rowReqJExppay->pname  == 'Others') ? 'NA' : $rowReqJExppay->pname;
        $spname        = ($rowReqJExppay->spname == 'Others') ? 'NA' : $rowReqJExppay->spname;
        $jobodrnum     = 'NA';
        $payreq_amt    = $rowReqJExppay->amount;
        $payreq_dt     = date($dateFormat, strtotime($rowReqJExppay->dt));
        $payreq_status = $rowReqJExppay->finl_aprvl;

        if ($payreq_status=='1')                               { $messg="Finally Approved"; $color="Green";   $totAsgnApv+=$payreq_amt; }
        elseif ($payreq_status=='0'||$payreq_status=='3')      { $messg="Pending";          $color="#ffb019"; $totAsgnPending+=$payreq_amt; }
        $totAsgn += $payreq_amt;

        $row_data = compact('pr_num','trnscto','pmt_no','reference','style4DuplicateTrnscNo','pname','spname','jobodrnum','payreq_amt','payreq_dt','payreq_status','messg','color');
        $row_data['assign_color'] = 'darkgreen';
        if ($payreq_status=='1') $asgn_approved_rows[] = $row_data;
        else                     $asgn_pending_rows[]  = $row_data;
    }
    ?>

    <!-- ════════════════════════════════════════════════════════
         PAYMENT ASSIGNMENT DETAILS PANEL
    ════════════════════════════════════════════════════════ -->
    <div class="panel panel-default" style="margin-bottom:8px;">
        <div class="panel-head clearfix bg-dark" style="padding:5px;display:flex;justify-content:space-between;align-items:center;">
            <h5 class="fw-bolder ml-1" style="margin:auto;">Payment Assignment Details</h5>
            <div style="display:flex;align-items:center;">
                <label style="margin-right:10px;color:black;">Color Status:</label>
                <div style="display:flex;flex-wrap:wrap;">
                    <div style="display:flex;align-items:center;margin-right:10px;">
                        <div style="width:15px;height:15px;background-color:#ffe295;margin-right:5px;border-radius:50%;"></div>
                        <span style="color:black;">Duplicate Bank reference</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel-body p-2">

            <?php
            $asgnThead = '<thead style="background-color:#eeeeee;position:sticky;top:0;z-index:1;">
                <tr>
                    <th class="text-center">Sl. No</th>
                    <th class="text-center">Request For</th>
                    <th class="text-center">Request Number</th>
                    <th class="text-center">Reference No</th>
                    <th class="text-center">Bank Ref. Number / Chq</th>
                    <th class="text-center">Project Name</th>
                    <th class="text-center">Sub-Project Name</th>
                    <th class="text-center">JO No.</th>
                    <th class="text-center">Assign Date</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Assign Amount</th>
                </tr>
            </thead>';
            ?>

            <!-- ── 1. PENDING ASSIGNMENT ────────────────────────────── -->
            <div style="margin-bottom:12px;">
                <div class="sub-head-pending">
                    <i class="fa fa-clock-o" style="color:#fff;"></i>
                    <span>Pending Payment Assignment Details</span>
                    <span class="rec-badge"><?php echo count($asgn_pending_rows); ?> records</span>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive" style="max-height:340px;overflow-y:auto;">
                    <table class="table table-bordered mb-0" style="position:relative;">
                        <?php echo $asgnThead; ?>
                        <tbody>
                        <?php if (empty($asgn_pending_rows) && $rowcheckVendor2==0 && $rowcheckOther2==0 && $rowcheckAdj1==0 && $rowcheckExp1==0): ?>
                            <tr><td colspan="11" class="text-center text-danger">-- NO Data Found --</td></tr>
                        <?php elseif (empty($asgn_pending_rows)): ?>
                            <tr><td colspan="11" class="text-center text-danger">-- No Pending Records --</td></tr>
                        <?php else: $i=1; foreach ($asgn_pending_rows as $r): ?>
                            <tr style="<?php echo $r['style4DuplicateTrnscNo']; ?>">
                                <td class="text-center"><?php echo $i++; ?></td>
                                <td class="text-center" style="color:<?php echo $r['assign_color']; ?>"><b><i><?php echo $r['trnscto']; ?></i></b></td>
                                <td class="text-center"><?php echo $r['pr_num']; ?></td>
                                <td class="text-left wrapped-text"><?php echo $r['pmt_no']; ?></td>
                                <td class="text-left wrapped-text"><?php echo $r['reference']; ?></td>
                                <td class="text-left wrapped-text"><?php echo $r['pname']; ?></td>
                                <td class="text-left wrapped-text"><?php echo $r['spname']; ?></td>
                                <td class="text-center"><?php echo $r['jobodrnum']; ?></td>
                                <td class="text-center"><?php echo $r['payreq_dt']; ?></td>
                                <td class="text-center" style="color:<?php echo $r['color']; ?>"><b><i><?php echo $r['messg']; ?></i></b></td>
                                <td class="text-right">&#8377; <?php echo number_format($r['payreq_amt'],2); ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                        <tfoot style="background-color:#f0f0f0;position:sticky;bottom:0;z-index:1;">
                            <tr>
                                <th colspan="9" class="text-right">Pending Payment Assignment</th>
                                <th colspan="2" class="text-right">&#8377; <?php echo number_format($totAsgnPending,2); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- ── 2. APPROVED ASSIGNMENT ───────────────────────────── -->
            <div>
                <div class="sub-head-approved">
                    <i class="fa fa-check-circle" style="color:#fff;"></i>
                    <span>Approved Payment Assignment Details</span>
                    <span class="rec-badge"><?php echo count($asgn_approved_rows); ?> records</span>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive" style="max-height:340px;overflow-y:auto;">
                    <table class="table table-bordered mb-0" style="position:relative;">
                        <?php echo $asgnThead; ?>
                        <tbody>
                        <?php if (empty($asgn_approved_rows)): ?>
                            <tr><td colspan="11" class="text-center text-danger">-- No Approved Records --</td></tr>
                        <?php else: $i=1; foreach ($asgn_approved_rows as $r): ?>
                            <tr style="<?php echo $r['style4DuplicateTrnscNo']; ?>">
                                <td class="text-center"><?php echo $i++; ?></td>
                                <td class="text-center" style="color:<?php echo $r['assign_color']; ?>"><b><i><?php echo $r['trnscto']; ?></i></b></td>
                                <td class="text-center"><?php echo $r['pr_num']; ?></td>
                                <td class="text-left wrapped-text"><?php echo $r['pmt_no']; ?></td>
                                <td class="text-left wrapped-text"><?php echo $r['reference']; ?></td>
                                <td class="text-left wrapped-text"><?php echo $r['pname']; ?></td>
                                <td class="text-left wrapped-text"><?php echo $r['spname']; ?></td>
                                <td class="text-center"><?php echo $r['jobodrnum']; ?></td>
                                <td class="text-center"><?php echo $r['payreq_dt']; ?></td>
                                <td class="text-center" style="color:<?php echo $r['color']; ?>"><b><i><?php echo $r['messg']; ?></i></b></td>
                                <td class="text-right">&#8377; <?php echo number_format($r['payreq_amt'],2); ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                        <tfoot style="background-color:#f0f0f0;position:sticky;bottom:0;z-index:1;">
                            <tr>
                                <th colspan="9" class="text-right">Approved Payment Assignment</th>
                                <th colspan="2" class="text-right">&#8377; <?php echo number_format($totAsgnApv,2); ?></th>
                            </tr>
                            <tr>
                                <th colspan="9" class="text-right">Total Payment Assignment</th>
                                <th colspan="2" class="text-right">&#8377; <?php echo number_format($totAsgn,2); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>
    </div>

</section>
</div>

<script>
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl, {
        customClass: 'custom-tooltip'
    }));
</script>

<?php require_once('../../../new_footer.php'); ?>
