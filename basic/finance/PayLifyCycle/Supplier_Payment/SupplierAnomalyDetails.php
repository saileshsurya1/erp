<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');
require_once('../../dbFun.php');
include('../../../approvalmatrixfunction.php'); ?>


<title>Supplier Payment Lifecycle Management : Suryam Group</title>

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$db = new Dbfun($con);

$suppliernm_ID = isset($_GET['splrnm']) ? $_GET['splrnm'] : '';
if (!$suppliernm_ID) {
    echo "<script>alert('Invalid Request');</script>";
    echo '<script>history.back()</script>';
    exit;
}
$fetchSql = mysqli_query($con, "SELECT x.`supplier_name`,x.`supplier_pan`,x.`supplier_address`,x.`bilstate`,y.sname,x.`created_on` FROM `prj_supplier` x INNER JOIN `prj_state` y ON(x.bilstate = y.id) WHERE x.id='$suppliernm_ID'");
$row = mysqli_fetch_object($fetchSql);
$supplier_name = $row->supplier_name;
$supplier_pan = $row->supplier_pan;
$supplier_address = $row->supplier_address;
$bilstate = $row->bilstate;
$sname = $row->sname;
$created_on = $row->created_on;

?>
<style>
    .wrapped-text {
        word-wrap: break-word;
        max-width: 200px;
    }

    .custom-tooltip.bs-tooltip-top .tooltip-arrow::before {
        border-top-color: #4a4a4a;
    }

    .custom-tooltip.bs-tooltip-top {
        background-color: #4a4a4a;
        color: #f1f1f1;
        border-radius: 8px;
        font-size: 14px;
        padding: 10px 15px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.15);
    }

    .custom-tooltip .tooltip-inner {
        background-color: transparent;
        /* Match tooltip background color */
    }
</style>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Supplier Payment Lifecycle Management
                    <span class="float-right list_icon mt-1">
                        <a href="#" onclick="history.back()"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>

        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-body">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pb-1 " style="padding-left: 0px !important;">

                    <!-- Supplier Name -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="color: darkred;font-weight: bolder;">
                        <i class="fa fa-store"></i>
                        <label for="Vend_name">Supplier Name:</label>
                        <?php echo $supplier_name; ?>
                    </div>

                    <!-- PAN Number -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <i class="fa fa-id-card"></i>
                        <label for="project_name">PAN Number:</label>
                        <?php echo $supplier_pan; ?>
                    </div>

                    <!-- Supplier Address -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <i class="fa-solid fa-map-location-dot"></i>
                        <label for="project_name">Address:</label>
                        <?php echo $supplier_address; ?>
                    </div>

                    <!-- Bill State -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <i class="fa fa-map-marker"></i>
                        <label for="project_name">Bill State:</label>
                        <?php echo $sname; ?>
                    </div>

                    <!-- Created On -->
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <i class="fa fa-calendar"></i>
                        <label for="project_name">Created On:</label>
                        <?php echo $created_on; ?>
                    </div>

                    <!-- table color Status -->
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div style="display: flex; flex-wrap: wrap; justify-content: flex-end;">
                            <div style="display: flex; align-items: center; margin-right: 10px;">
                                <div style="width: 15px; height: 15px; background-color: #ff9595; margin-right: 5px;border-radius: 50%;"></div>
                                <span>Not Assigned</span>
                            </div>
                            <div style="display: flex; align-items: center; margin-right: 10px;">
                                <div style="width: 15px; height: 15px; background-color: #8c8cff; margin-right: 5px;border-radius: 50%;"></div>
                                <span>Assigned more than once</span>
                            </div>
                            <div style="display: flex; align-items: center; margin-right: 10px;">
                                <div style="width: 15px; height: 15px; background-color: #ffe295; margin-right: 5px;border-radius: 50%;"></div>
                                <span style="color: black;">Duplicate Bank reference</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="panel panel-default" style="margin-bottom: 8px;"> <!--- Payment Request Details --->
            <div class="panel-head clearfix bg-dark" style="padding:5px;display: flex; justify-content: space-between; align-items: center;">
                <h5 class="fw-bolder ml-1" style="margin: auto;">Payment Request Details</h5>

                <div style="display: flex; align-items: center;">
                    <label for="project_name" style="margin-right: 10px; color: black;">Color Status:</label>
                    <div style="display: flex; flex-wrap: wrap;">
                        <div style="display: flex; align-items: center; margin-right: 10px;">
                            <div style="width: 15px; height: 15px; background-color: #ff9595; margin-right: 5px;border-radius: 50%;"></div>
                            <span style="color: black;">Not Assigned</span>
                        </div>
                        <div style="display: flex; align-items: center; margin-right: 10px;">
                            <div style="width: 15px; height: 15px; background-color: #8c8cff; margin-right: 5px;border-radius: 50%;"></div>
                            <span style="color: black;">Assigned more than once</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive" style="max-height: 417px; overflow-y: auto;">
                    <table id="approvalHistoryTable" class="table table-bordered" style="position: relative;">
                        <thead style="background-color:#eeeeee; position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <th class="text-center">Sl. No</th>
                                <th class="text-center">Request For</th>
                                <th class="text-center">Request Number</th>
                                <th class="text-center">PR Number</th>
                                <th class="text-center">Project Name</th>
                                <th class="text-center">Sub-Project Name</th>
                                <th class="text-center">Request Date</th>
                                <th class="text-center">Request Amount</th>
                                <th class="text-center">PR Amount</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            $totpending = 0;
                            $totApv = 0;
                            $tot = 0;

                            // Execute first query and check for errors
                            $sql4SupplierPayReqDetails = mysqli_query($con, "SELECT x.pay_request_id, x.pr_num, x.payreq_dt, x.payreq_status, y.splrnm, y.prjctnm, u.pname, z.subprjid, v.spname, x.payreq_amt,z.sreqnum,z.reqamt FROM `fin_all_pay_request` x INNER JOIN `fin_payment_request_supplier` y ON (x.pay_request_id = y.payreq_id) INNER JOIN `fin_payment_request_supplier_pr` z ON (z.payreq_id = x.pay_request_id) INNER JOIN `prj_project` u ON (u.id = y.prjctnm) INNER JOIN `prj_subproject` v ON (v.id = z.subprjid) WHERE x.payreq_status IN ('0', '2', '4', '5', '1') AND y.splrnm='$suppliernm_ID' ORDER BY x.pay_request_id DESC, x.payreq_status ASC");
                            if (!$sql4SupplierPayReqDetails) {
                                die("Error in Supplier Pay Request Query: " . mysqli_error($con));
                            }
                            $rowcheckSupplier1 = mysqli_num_rows($sql4SupplierPayReqDetails);
                            // Execute second query and check for errors
                            $sql4OtherPayReqDetails = mysqli_query($con, "SELECT m.pr_num,m.payreq_dt,m.payreq_status,x.prtclr,x.prjid, u.pname,x.subprj_id,v.spname,x.reqst_amt,x.oreqnum FROM `fin_payment_request_others` x LEFT JOIN fin_all_pay_request m ON (m.pay_request_id=x.payreq_id) INNER JOIN `prj_project` u ON (u.id = x.prjid) INNER JOIN `prj_subproject` v ON (v.id= x.subprj_id) WHERE x.`othrhead` = '2' AND m.payreq_status IN ('0','2','4','5','1') AND x.prtclr='$suppliernm_ID' ORDER BY m.pay_request_id DESC, m.payreq_status ASC");


                            if (!$sql4OtherPayReqDetails) {
                                die("Error in Other Pay Request Query: " . mysqli_error($con));
                            }
                            $rowcheckOther1 = mysqli_num_rows($sql4OtherPayReqDetails);

                            if (($rowcheckOther1 == 0 && $rowcheckSupplier1 == 0)) {
                            ?>
                                <tr>
                                    <td colspan="10" class="text-center text-danger"> -- NO Data Found -- </td>
                                </tr>
                                <?php
                            } else {
                                // Fetch and display data from the supplier request query if available
                                while ($rowReqSupplier = mysqli_fetch_object($sql4SupplierPayReqDetails)) {
                                    $checkAssign = '';
                                    $style4NotAssign = '';
                                    $pr_parts = [];
                                    $pr_numb = $rowReqSupplier->sreqnum;
                                    $pr_num = $rowReqSupplier->pr_num;
                                    $payreq_status = $rowReqSupplier->payreq_status;
                                    if (($pr_num != '') && ($payreq_status == '1')) {

                                        // if ($checkAssign == '')  $style4NotAssign = 'background: #ff9595;color:black';
                                        // if ($checkAssign >= 2)  $style4NotAssign = 'background: #8c8cff;color:black';
                                        $pr_parts = explode('#', $pr_num);

                                        if (!empty($pr_parts[0])) {
                                            $checkAssign = $db->noofRecordcheck("preqnum", "fin_payment_entry", "preqnum LIKE '%$pr_parts[0]%'");

                                            if (empty($checkAssign)) {
                                                $style4NotAssign = 'background: #ff9595; color: black';
                                            } elseif ($checkAssign >= 2) {
                                                $style4NotAssign = 'background: #8c8cff; color: black';
                                            } else {
                                                $style4NotAssign = '';
                                            }
                                        } else {
                                            $style4NotAssign = 'background: #ff9595; color: black';
                                        }
                                    }
                                    $pname = $rowReqSupplier->pname;
                                    if ($pname == 'Others') $pname = 'NA';
                                    $spname = $rowReqSupplier->spname;
                                    if ($spname == 'Others') $spname = 'NA';

                                    $payreq_amt = $rowReqSupplier->payreq_amt;
                                    $pr_amt = $rowReqSupplier->reqamt;
                                    $payreq_dt = $rowReqSupplier->payreq_dt;
                                    if ($pr_num == '') $pr_num = 'NA';
                                    if ($pr_numb == '') $pr_numb = 'NA';

                                    $dateFormat = $db->shownamefromidAlt("value", "site_setting_tbl", "code='df'");
                                    $payreq_dt = date($dateFormat, strtotime($payreq_dt));

                                    if ($payreq_status == 1) {
                                        $messg = "Finally Approved";
                                        $color = "Green";
                                        $totApv += $payreq_amt;
                                        $tot += $payreq_amt;
                                    } else if ($payreq_status == 0 || $payreq_status == 2) {
                                        $messg =  "Pending";
                                        $color = "#ffb019";
                                        $totpending += $payreq_amt;
                                        $tot += $payreq_amt;
                                    } else if ($payreq_status == 5) {
                                        $messg = "Object";
                                        $color = "darkred";
                                        $totpending += $payreq_amt;
                                        $tot += $payreq_amt;
                                    } else if ($payreq_status == 4) {
                                        $messg = "Hold";
                                        $color = "#fb506e";
                                        $totpending += $payreq_amt;
                                        $tot += $payreq_amt;
                                    } ?>
                                    <tr data-bs-toggle="tooltip" data-bs-placement="top" style="<?php echo $style4NotAssign; ?>" title="<?php echo ($checkAssign == '' ? 'Not Assigned yet' : ($checkAssign >= 2 ? 'Assigned ' . $checkAssign . 'times' : '')); ?>">

                                        <td class="text-center"><?php echo $i; ?></td>
                                        <td class="text-center" style="color:chocolate"><b><i><?php echo 'Supplier'; ?></i></b></td>
                                        <td class="text-center"><?php echo $pr_num; ?></td>
                                        <td class="text-center"><?php echo $pr_numb; ?></td>
                                        <td class="text-left"><?php echo $pname; ?></td>
                                        <td class="text-left"><?php echo $spname; ?></td>
                                        <td class="text-center"><?php echo $payreq_dt; ?></td>
                                        <td class="text-right">&#8377 <?php echo number_format($payreq_amt, 2); ?></td>
                                        <td class="text-right">&#8377 <?php echo number_format($pr_amt, 2); ?></td>
                                        <td class="text-center" style="color:<?php echo $color; ?>"><b><i><?php echo $messg; ?></i></b></td>
                                    </tr>
                                <?php
                                    $i++;
                                }

                                while ($rowReqSupplier = mysqli_fetch_object($sql4OtherPayReqDetails)) {
                                    $checkAssign = '';
                                    $style4NotAssign = '';
                                    $pr_num = $rowReqSupplier->pr_num;
                                    $pr_numb = $rowReqSupplier->sreqnum;
                                    $payreq_status = $rowReqSupplier->payreq_status;
                                    if (($pr_num != '') && ($payreq_status == '1')) {
                                        $checkAssign = $db->noofRecordcheck("preqnum", "fin_payment_entry", "preqnum = '$pr_num'");
                                        if ($checkAssign == '')  $style4NotAssign = 'background: #ff9595;color:black';
                                        if ($checkAssign >= 2)  $style4NotAssign = 'background: #8c8cff;color:black';
                                    }
                                    $pname = $rowReqSupplier->pname;
                                    if ($pname == 'Others') $pname = 'NA';
                                    $spname = $rowReqSupplier->spname;
                                    if ($spname == 'Others') $spname = 'NA';

                                    $payreq_amt = $rowReqSupplier->reqst_amt;
                                    $payreq_dt = $rowReqSupplier->payreq_dt;
                                    if ($pr_num == '') $pr_num = 'NA';
                                    if ($pr_numb == '') $pr_numb = 'NA';

                                    $dateFormat = $db->shownamefromidAlt("value", "site_setting_tbl", "code='df'");
                                    $payreq_dt = date($dateFormat, strtotime($payreq_dt));

                                    if ($payreq_status == 1) {
                                        $messg = "Finally Approved";
                                        $color = "Green";
                                        $totApv += $payreq_amt;
                                        $tot += $payreq_amt;
                                    } else if ($payreq_status == 0 || $payreq_status == 2) {
                                        $messg =  "Pending";
                                        $color = "#ffb019";
                                        $totpending += $payreq_amt;
                                        $tot += $payreq_amt;
                                    } else if ($payreq_status == 5) {
                                        $messg = "Object";
                                        $color = "darkred";
                                        $totpending += $payreq_amt;
                                        $tot += $payreq_amt;
                                    } else if ($payreq_status == 4) {
                                        $messg = "Hold";
                                        $color = "#fb506e";
                                        $totpending += $payreq_amt;
                                        $tot += $payreq_amt;
                                    } ?>
                                    <tr data-bs-toggle="tooltip" data-bs-placement="top" style="<?php echo $style4NotAssign; ?>" title="<?php echo ($checkAssign == '' ? 'Not Assigned yet' : ($checkAssign >= 2 ? 'Assigned ' . $checkAssign . 'times' : '')); ?>">
                                        <td class="text-center"><?php echo $i; ?></td>
                                        <td class="text-center" style="color:cadetblue;"><b><i><?php echo 'Other'; ?></i></b></td>
                                        <td class="text-center"><?php echo $pr_num; ?></td>
                                        <td class="text-center"><?php echo $pr_numb; ?></td>
                                        <td class="text-left"><?php echo $pname; ?></td>
                                        <td class="text-left"><?php echo $spname; ?></td>
                                        <td class="text-center"><?php echo $payreq_dt; ?></td>

                                        <td class="text-right">&#8377 <?php echo number_format($payreq_amt, 2); ?></td>
                                        <td class="text-right">&#8377 <?php echo "NA"; ?></td>
                                        <td class="text-center" style="color:<?php echo $color; ?>"><b><i><?php echo $messg; ?></i></b></td>
                                    </tr>
                            <?php
                                    $i++;
                                }
                            }
                            ?>

                        </tbody>
                        <tfoot style="background-color:#f0f0f0; position: sticky; bottom: 0; z-index: 1;">
                            <tr>
                                <th colspan="8" class="text-right">Pending PaymentRequest</th>
                                <th colspan="2" class="text-right">&#8377 <?php echo number_format($totpending, 2); ?></th>
                            </tr>
                            <tr>
                                <th colspan="8" class="text-right">Approved Payment Request</th>
                                <th colspan="2" class="text-right">&#8377 <?php echo number_format($totApv, 2); ?></th>
                            </tr>
                            <tr>
                                <th colspan="8" class="text-right">Total Payment Request</th>
                                <th colspan="2" class="text-right">&#8377 <?php echo number_format($tot, 2); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel panel-default" style="margin-bottom: 8px;"> <!-- Payment Assignment Details -->

            <div class="panel-head clearfix bg-dark" style="padding:5px;display: flex; justify-content: space-between; align-items: center;">
                <h5 class="fw-bolder ml-1" style="margin: auto;">Payment Assignment Details</h5>

                <div style="display: flex; align-items: center;">
                    <label for="project_name" style="margin-right: 10px; color: black;">Color Status:</label>
                    <div style="display: flex; flex-wrap: wrap;">
                        <div style="display: flex; align-items: center; margin-right: 10px;">
                            <div style="width: 15px; height: 15px; background-color: #ffe295; margin-right: 5px;border-radius: 50%;"></div>
                            <span style="color: black;">Duplicate Bank reference</span>
                        </div>
                        <div style="display: flex; align-items: center; margin-right: 10px;">
                            <div style="width: 15px; height: 15px; background-color: rgba(189, 0, 0, 0.58); margin-right: 5px;border-radius: 50%;"></div>
                            <span style="color: black;">Backend Reject</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive" style="max-height: 417px; overflow-y: auto;">
                    <table id="approvalHistoryTable" class="table table-bordered" style="position: relative;">
                        <thead style="background-color:#eeeeee; position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <th class="text-center">Sl. No</th>
                                <th class="text-center">Request For</th>
                                <th class="text-center">Request Number</th>
                                <th class="text-center">PR Number</th>
                                <th class="text-center">Reference No</th>
                                <th class="text-center">Bank Ref. Number / Chq</th>
                                <th class="text-center">Project Name</th>
                                <th class="text-center">Sub-Project Name</th>
                                <th class="text-center">Assign Date</th>
                                <th class="text-center">Assign Amount</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            $totpending = 0;
                            $totApv = 0;
                            $tot = 0;

                            // Execute first query and check for errors
                            $sql4SupplierPayAssignDetails = mysqli_query($con, "SELECT x.id,x.bnkimprt_id,x.statement_id,x.bankacc_id, x.preqnum,x.trnsc_type,x.trnscto,x.payee_nm,x.pay_approval_stat, x.pmt_no, y.suplrnm,y.prj_name,u.pname,y.subprj_nm,v.spname,y.pr_paid_amnt , r.transac_dt,r.transac_amt,r.reference FROM `fin_payment_entry` x INNER JOIN `fin_payment_entry_supplier` y ON (x.id = y.payent_id) INNER JOIN `fin_banking_imports` r ON (r.id= x.bnkimprt_id) INNER JOIN `prj_project` u ON (u.id = y.prj_name) INNER JOIN `prj_subproject` v ON (v.id=y.subprj_nm) WHERE x.trnsc_type='Debit' AND y.suplrnm='$suppliernm_ID' ORDER BY x.id DESC, x.pay_approval_stat ASC ");
                            if (!$sql4SupplierPayAssignDetails) {
                                die("Error in Supplier Pay Request Query: " . mysqli_error($con));
                            }
                            $rowcheckSupplier1 = mysqli_num_rows($sql4SupplierPayAssignDetails);
                            // Execute second query and check for errors
                            $sql4OtherPayAssignDetails = mysqli_query($con, "SELECT x.id,x.bnkimprt_id,x.statement_id,x.bankacc_id, x.preqnum,x.trnsc_type,x.trnscto,x.payee_nm,x.pay_approval_stat,x.pmt_no,y.othrhd,y.particlr,y.proj_id,u.pname,y.subproj_id,v.spname,r.transac_dt,y.paid_othr_amt,r.reference FROM `fin_payment_entry` x INNER JOIN `fin_payment_entry_others` y ON (x.id=y.payent_id) INNER JOIN `fin_banking_imports` r ON (r.id = x.bnkimprt_id) INNER JOIN `prj_project` u ON (u.id = y.proj_id) INNER JOIN `prj_subproject` v ON(v.id = y.subproj_id) WHERE  x.trnsc_type='Debit' AND y.othrhd='2' AND y.particlr = '$suppliernm_ID' ORDER BY x.id DESC, x.pay_approval_stat ASC  ");

                            if (!$sql4OtherPayAssignDetails) {
                                die("Error in Other Pay Request Query: " . mysqli_error($con));
                            }
                            $rowcheckOther1 = mysqli_num_rows($sql4OtherPayAssignDetails);


                            $sql4AdjustPayAssignDetails = mysqli_query($con, "SELECT a.id,a.adj_no,b.dc_typ,b.inv_typ,b.nm as splr_id,b.dbt,a.entry_date,b.subprj,u.pname,b.prj,v.spname,a.status FROM `adjustment_entry_details` b INNER JOIN adjustment_entry a on (a.id=b.adj_id) INNER JOIN `prj_project` u ON(u.id = b.prj) INNER JOIN `prj_subproject` v ON (v.id = b.subprj) WHERE a.status IN ('0','3','1') AND b.inv_typ='2' AND b.dc_typ = '1' AND b.nm = '$suppliernm_ID' ");
                            if (!$sql4AdjustPayAssignDetails) {
                                die("Error in Supplier Pay Request Query: " . mysqli_error($con));
                            }
                            $rowcheckAdj1 = mysqli_num_rows($sql4AdjustPayAssignDetails);

                            // Execute second query and check for errors
                            $sql4JrExpensePayReqDetails = mysqli_query($con, "SELECT b.id,b.ref_no,b.subproject,b.project,u.pname,v.spname, a.expense_reasons as splrtype,a.expense_reasons_subgroup as splrid,a.amount,b.finl_aprvl,b.dt FROM `exp_journal_expenditure`a INNER JOIN `exp_journal_entry`b ON(b.id =a.journal_id) INNER JOIN `prj_project` u ON (u.id = b.project) INNER JOIN `prj_subproject` v on (v.id  = b.subproject) WHERE  a.expense_reasons='2' AND b.finl_aprvl IN ('0','1','3') AND a.expense_reasons_subgroup = '$suppliernm_ID' ");

                            if (!$sql4JrExpensePayReqDetails) {
                                die("Error in Other Pay Request Query: " . mysqli_error($con));
                            }
                            $rowcheckExp1 = mysqli_num_rows($sql4JrExpensePayReqDetails);

                            // Check if both queries return zero rows
                            if (($rowcheckOther1 == 0 && $rowcheckSupplier1 == 0 && $rowcheckAdj1 == 0 && $rowcheckExp1 == 0)) {
                            ?>
                                <tr>
                                    <td colspan="10" class="text-center text-danger"> -- NO Data Found -- </td>
                                </tr>
                                <?php
                            } else {

                                $referenceCount = []; // Array to track the count of each reference

                                // First loop: Supplier Payment Assignments
                                while ($rowReqSupplier = mysqli_fetch_object($sql4SupplierPayAssignDetails)) {  // Supplier payment Assignments
                                    $pr_num = $rowReqSupplier->preqnum ?: 'NA';
                                    $pr_numb_arr = $rowReqSupplier->preqnum;
                                    $pr_numb_rry = explode('#', $pr_numb_arr);
                                    $pr_numb = $pr_numb_rry[0] ?: 'NA';

                                    $trnscto = $rowReqSupplier->trnscto;
                                    $pmt_no = $rowReqSupplier->pmt_no ?: 'NA';
                                    $reference = $rowReqSupplier->reference;

                                    // Increment reference count for Supplier loop
                                    if ($reference != '' && $reference != 'NA') {
                                        if (isset($referenceCount[$reference])) {
                                            $referenceCount[$reference]++;
                                        } else {
                                            $referenceCount[$reference] = 1;
                                        }
                                    }

                                    $style4DuplicateTrnscNo = ($referenceCount[$reference] > 1) ? 'background: #ffe295; color: black;' : '';

                                    $pname = $rowReqSupplier->pname ?: 'NA';
                                    $spname = $rowReqSupplier->spname ?: 'NA';
                                    // $payreq_amt = $rowReqSupplier->pr_paid_amnt;
                                    $payreq_amt = $rowReqSupplier->transac_amt;
                                    $payreq_dt = $rowReqSupplier->transac_dt;
                                    $payreq_status = $rowReqSupplier->pay_approval_stat;

                                    $dateFormat = $db->shownamefromidAlt("value", "site_setting_tbl", "code='df'");
                                    $payreq_dt = date($dateFormat, strtotime($payreq_dt));

                                    $style4BackendRjectTrnscNo = '';
                                    $rowStylecolor = '';
                                    $count = 0;

                                    if ($payreq_status == '2') {
                                        $messg = "Finally Approved";
                                        $color = "Green";
                                        $totApv += $payreq_amt;
                                        $tot += $payreq_amt;
                                    } elseif ($payreq_status == '0' || $payreq_status == '1') {
                                        $messg = "Pending";
                                        $color = "#ffb019";
                                        $totpending += $payreq_amt;
                                        $tot += $payreq_amt;
                                    } elseif ($payreq_status == '3') {
                                        $messg = " Reject";
                                        $color = "darkred";
                                        $totpending += $payreq_amt;
                                        $tot += $payreq_amt;
                                    } elseif ($payreq_status == '6') {
                                        $count = 1;
                                        $messg = "Backend Reject";
                                        $color = 'White';
                                        //$totpending += $payreq_amt;
                                        $backendReject += $payreq_amt;
                                        $tot += $payreq_amt;

                                        $style4BackendRjectTrnscNo = 'background:rgba(189, 0, 0, 0.58); color: white;';
                                    }
                                    $rowStylecolor  = ($count == 1) ? $style4BackendRjectTrnscNo : $style4DuplicateTrnscNo;

                                    ?>
                                    <tr style="<?php echo $rowStylecolor; ?>">
                                        <td class="text-center"><?php echo $i; ?></td>
                                        <td class="text-center" style="color:royalblue"><b><i><?php echo $trnscto; ?></i></b></td>
                                        <td class="text-center" style="<?php echo $style4DuplicateTrnscNo; ?>"><?php echo $pr_num; ?></td>
                                        <td class="text-center wrapped-text"><?php echo $pr_numb; ?></td>
                                        <td class="text-left wrapped-text"><?php echo $pmt_no; ?></td>
                                        <td class="text-left wrapped-text"><?php echo $reference; ?></td>
                                        <td class="text-left wrapped-text"><?php echo $pname; ?></td>
                                        <td class="text-left wrapped-text"><?php echo $spname; ?></td>
                                        <td class="text-center"><?php echo $payreq_dt; ?></td>
                                        <td class="text-right">&#8377 <?php echo number_format($payreq_amt, 2); ?></td>
                                        <td class="text-center" style="color:<?php echo $color; ?>"><b><i><?php echo $messg; ?></i></b></td>
                                        
                                    </tr>
                                <?php
                                    $i++;
                                }

                                // Second loop: Other Payment Assignments
                                while ($rowReqOtherAssign = mysqli_fetch_object($sql4OtherPayAssignDetails)) {  // Other Payment Assignments
                                    $pr_num = $rowReqOtherAssign->preqnum ?: 'NA';
                                    $pr_numb_arr = $rowReqOtherAssign->preqnum;
                                    $pr_numb_rry = explode('#', $pr_numb_arr);
                                    $pr_numb = $pr_numb_rry[0] ?: 'NA';
                                    $trnscto = $rowReqOtherAssign->trnscto;
                                    $pmt_no = $rowReqOtherAssign->pmt_no;
                                    $reference = $rowReqOtherAssign->reference;
                                    $pname = $rowReqOtherAssign->pname ?: 'NA';
                                    $spname = $rowReqOtherAssign->spname ?: 'NA';
                                    $payreq_amt = $rowReqOtherAssign->paid_othr_amt;
                                    $payreq_dt = $rowReqOtherAssign->transac_dt;
                                    $payreq_status = $rowReqOtherAssign->pay_approval_stat;

                                    $dateFormat = $db->shownamefromidAlt("value", "site_setting_tbl", "code='df'");
                                    $payreq_dt = date($dateFormat, strtotime($payreq_dt));

                                    if ($reference != '' && $reference != 'NA') {
                                        if (isset($referenceCount[$reference])) {
                                            $referenceCount[$reference]++;
                                        } else {
                                            $referenceCount[$reference] = 1;
                                        }
                                    }
                                    $style4DuplicateTrnscNo = ($referenceCount[$reference] > 1) ? 'background: #ffe295; color: black;' : '';

                                    if ($payreq_status == '2') {
                                        $messg = "Finally Approved";
                                        $color = "Green";
                                        $totApv += $payreq_amt;
                                        $tot += $payreq_amt;
                                    } elseif ($payreq_status == '0' || $payreq_status == '1') {
                                        $messg = "Pending";
                                        $color = "#ffb019";
                                        $totpending += $payreq_amt;
                                        $tot += $payreq_amt;
                                    } else {
                                        $messg = "No_Status";
                                        $color = "darkred";
                                        $totpending += $payreq_amt;
                                        $tot += $payreq_amt;
                                    } ?>
                                    <tr style="<?php echo $style4DuplicateTrnscNo; ?>">
                                        <td class="text-center"><?php echo $i; ?></td>
                                        <td class="text-center" style="color:cadetblue;"><b><i><?php echo $trnscto; ?></i></b></td>
                                        <td class="text-center"><?php echo $pr_num; ?></td>
                                        <td class="text-center"><?php echo $pr_numb; ?></td>
                                        <td class="text-left wrapped-text"><?php echo $pmt_no; ?></td>
                                        <td class="text-left wrapped-text"><?php echo $reference; ?></td>
                                        <td class="text-left wrapped-text"><?php echo $pname; ?></td>
                                        <td class="text-left wrapped-text"><?php echo $spname; ?></td>
                                        <td class="text-center"><?php echo $payreq_dt; ?></td>
                                        <td class="text-right">&#8377 <?php echo number_format($payreq_amt, 2); ?></td>
                                        <td class="text-center" style="color:<?php echo $color; ?>"><b><i><?php echo $messg; ?></i></b></td>
                                        
                                    </tr>
                                <?php
                                    $i++;
                                }


                                while ($rowReqAdjpay = mysqli_fetch_object($sql4AdjustPayAssignDetails)) { // Adjustment Entry
                                    $pr_num = $rowReqAdjpay->adj_no;
                                    if ($pr_num == '') $pr_num = 'NA';
                                    $trnscto = 'Adjustment Invoice';
                                    $pmt_no = 'NA';
                                    $reference = 'NA';
                                    $pname = $rowReqAdjpay->pname;
                                    if ($pname == 'Others') $pname = 'NA';
                                    $spname = $rowReqAdjpay->spname;
                                    if ($spname == 'Others') $spname = 'NA';
                                    $payreq_amt = $rowReqAdjpay->dbt;
                                    $payreq_dt = $rowReqAdjpay->entry_date;
                                    $payreq_status = $rowReqAdjpay->status;

                                    $dateFormat = $db->shownamefromidAlt("value", "site_setting_tbl", "code='df'");
                                    $payreq_dt = date($dateFormat, strtotime($payreq_dt));

                                    if ($payreq_status == '1') {
                                        $messg = "Finally Approved";
                                        $color = "Green";
                                        $totApv += $payreq_amt;
                                        $tot += $payreq_amt;
                                    } else if ($payreq_status == '0' || $payreq_status == '3') {
                                        $messg =  "Pending";
                                        $color = "#ffb019";
                                        $totpending += $payreq_amt;
                                        $tot += $payreq_amt;
                                    } else if ($payreq_status == '') {
                                        $messg = "No_Status";
                                        $color = "darkred";
                                        $totpending += $payreq_amt;
                                        $tot += $payreq_amt;
                                    }  ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i; ?></td>
                                        <td class="text-center" style="color:yellowgreen;"><b><i><?php echo $trnscto; ?></i></b></td>
                                        <td class="text-center"><?php echo $pr_num; ?></td>
                                        <td class="text-center"><?php echo $pr_num; ?></td>
                                        <td class="text-left wrapped-text"><?php echo $pmt_no; ?></td>
                                        <td class="text-left wrapped-text"><?php echo $reference; ?></td>
                                        <td class="text-left wrapped-text"><?php echo $pname; ?></td>
                                        <td class="text-left wrapped-text"><?php echo $spname; ?></td>
                                        <td class="text-center"><?php echo $payreq_dt; ?></td>
                                        <td class="text-right">&#8377 <?php echo number_format($payreq_amt, 2); ?></td>
                                        <td class="text-center" style="color:<?php echo $color; ?>"><b><i><?php echo $messg; ?></i></b></td>
                                        
                                    </tr>
                                <?php
                                    $i++;
                                }

                                while ($rowReqJExppay = mysqli_fetch_object($sql4JrExpensePayReqDetails)) { // Journal Expense Entry
                                    $pr_num = $rowReqJExppay->ref_no;
                                    if ($pr_num == '') $pr_num = 'NA';
                                    $trnscto = 'Journal Expense';
                                    $pmt_no = 'NA';
                                    $reference = 'NA';
                                    $pname = $rowReqJExppay->pname;
                                    if ($pname == 'Others') $pname = 'NA';
                                    $spname = $rowReqJExppay->spname;
                                    if ($spname == 'Others') $spname = 'NA';
                                    $payreq_amt = $rowReqJExppay->amount;
                                    $payreq_dt = $rowReqJExppay->dt;
                                    $payreq_status = $rowReqJExppay->finl_aprvl;

                                    $dateFormat = $db->shownamefromidAlt("value", "site_setting_tbl", "code='df'");
                                    $payreq_dt = date($dateFormat, strtotime($payreq_dt));

                                    if ($payreq_status == '1') {
                                        $messg = "Finally Approved";
                                        $color = "Green";
                                        $totApv += $payreq_amt;
                                        $tot += $payreq_amt;
                                    } else if ($payreq_status == '0' || $payreq_status == '3') {
                                        $messg =  "Pending";
                                        $color = "#ffb019";
                                        $totpending += $payreq_amt;
                                        $tot += $payreq_amt;
                                    }  ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i; ?></td>
                                        <td class="text-center" style="color:darkgreen;"><b><i><?php echo $trnscto; ?></i></b></td>
                                        <td class="text-center"><?php echo $pr_num; ?></td>
                                        <td class="text-center"><?php echo $pr_num; ?></td>
                                        <td class="text-left wrapped-text"><?php echo $pmt_no; ?></td>
                                        <td class="text-left wrapped-text"><?php echo $reference; ?></td>
                                        <td class="text-left wrapped-text"><?php echo $pname; ?></td>
                                        <td class="text-left wrapped-text"><?php echo $spname; ?></td>
                                        <td class="text-center"><?php echo $payreq_dt; ?></td>
                                        <td class="text-right">&#8377 <?php echo number_format($payreq_amt, 2); ?></td>
                                        <td class="text-center" style="color:<?php echo $color; ?>"><b><i><?php echo $messg; ?></i></b></td>
                                        
                                    </tr>
                            <?php
                                    $i++;
                                }
                            }
                            ?>

                        </tbody>
                        <tfoot style="background-color:#f0f0f0; position: sticky; bottom: 0; z-index: 1;">
                            <tr>
                                <th colspan="9" class="text-right">Pending Payment Assignment</th>
                                <th colspan="2" class="text-right">&#8377 <?php echo number_format($totpending, 2); ?></th>
                            </tr>
                            <tr>
                                <th colspan="9" class="text-right">Approved Payment Assignment</th>
                                <th colspan="2" class="text-right">&#8377 <?php echo number_format($totApv, 2); ?></th>
                            </tr>
                            <tr>
                                <th colspan="9" class="text-right">Backend Reject Payment Assignment</th>
                                <th colspan="2" class="text-right">&#8377 <?php echo number_format($backendReject, 2); ?></th>
                            </tr>
                            <tr>
                                <th colspan="9" class="text-right">Total Payment Assignment</th>
                                <th colspan="2" class="text-right">&#8377 <?php echo number_format($tot, 2); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
<script>
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl, {
        customClass: 'custom-tooltip' // Add custom class
    }));
</script>

<?php require_once('../../../new_footer.php'); ?>