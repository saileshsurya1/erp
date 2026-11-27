<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');  ?>
<?php include_once('../../workflownotif.php'); ?>
<?php include_once('../../new_header.php'); ?>
<?php

include('../../approvalmatrixfunction.php');
if (isset($_GET['lcnumid'])) { ?>
<?php
    $id = $_GET["lcnumid"];
    $ids = $_GET['id'];
    $query = mysqli_query($con, "SELECT a.*, b.`lcnum`, b.`orgid`, b.`amnt`, b.`issudt`, b.`issuebank`, b.`limits_type`, c.`organisation`, d.`fin_lclimit_id`, d.`limits`, d.`account_no`, d.`fin_bankacc_id`, d.`sanc_id_name`, e.`sanc_id`, e.`fin_inst_type`, e.`bank_nbfc_id`, CASE WHEN a.`purpose` = 'Supplier' THEN f.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name FROM `fin_lcasgn` a LEFT JOIN `fin_lce` b ON a.`lcnumid` = b.`id` LEFT JOIN `prj_organisation` c ON b.`orgid` = c.`id` LEFT JOIN `lclimitentry_type` d ON ( b.`issuebank` = d.`fin_lclimit_id` AND b.`limits_type` = d.`limits` ) LEFT JOIN `fin_loan_sanction` e ON d.`sanc_id_name` = e.`sanc_id` LEFT JOIN `prj_supplier` f ON ( b.`partyid` = f.`id` AND a.`purpose` = 'Supplier' ) LEFT JOIN `prj_vendor` v ON (b.`partyid` = v.`id` AND a.`purpose` = 'Vendor')
              WHERE e.`finaldd_status`='1' AND a.`lcnumid`='" . $_GET['lcnumid'] . "' AND a.`id`='" . $_GET['id'] . "'
              ORDER BY a.`id` DESC");

    $fetcheddata = mysqli_fetch_object($query);

    if ($fetcheddata->fin_inst_type == 'NBFC/Others') {
        $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`=" . $fetcheddata->bank_nbfc_id . " AND `status`='1'");
        $gtnbfc = mysqli_fetch_object($nbfcqr);
        $institutename = $gtnbfc->nbfcname;
    }

    if ($fetcheddata->fin_inst_type == 'Bank') {
        $bnknameqry = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id`=" . $fetcheddata->bank_nbfc_id);
        $getbnkname = mysqli_fetch_object($bnknameqry);
        $institutename = $getbnkname->bankname;
    }

    if ($fetcheddata->account_no != '') {
        $account_no = $fetcheddata->account_no;
    } else {
        $bank_account = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE orgid='" . $fetcheddata->orgid . "' AND id='" . $fetcheddata->fin_bankacc_id . "' AND `status`='1' ORDER BY `accnm` ASC");
        $getbnk_acc = mysqli_fetch_object($bank_account);
        $account_name = $getbnk_acc->accnm;
        $account_no = $getbnk_acc->accntnum . "(" . $account_name . ")";
    }
}
?>

<title>LC Assignment : Suryam Group</title>

<script>
    $(function() {
        $('#issudt,#lstshipmntdt,#exprdt,#spfydt').datetimepicker({
            format: 'YYYY-MM-DD'
        });
    });
</script>
<div id="page-wrapper">
    <div class="row">

        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">LC Assignment View Details
                <span class="float-right list_icon mt-1">
                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="get_excelpdf(1);" target="_blank"></i></a>
                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="get_excelpdf(2)" id="datapdfformat" title="" data-original-title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                    <?php if (isset($errmsg)) { ?>
                        <a href="all_lcasgnlist.php" class="btn btn-warning btn-xs float-right">Back to List</a>
                    <?php } else if ($_GET['pndpg'] == 'pndpg') { ?>
                        <a href="<?php echo SITE_URL; ?>/basic/finance/LC_Processing/lc_pending/lc_Assignmnt_list_apvl.php?tab_t=pen38" class="btn btn-warning btn-xs float-right">Back to List</a>
                    <?php } else { ?>
                        <a href="<?php echo SITE_URL; ?>/basic/finance/LC_Processing/lc_pending/lc_Assignmnt_list_apvl.php?tab_t=pen38" class="btn btn-warning btn-xs float-right">Back to List</a>
                    <?php } ?>
                </span>
            </h4>
        </div>

    </div>
    <!-- /.row -->
    <div class="row">
        <?php if (isset($errmsg)) {
            echo "<h5><i style=color:red;><b>" . $errmsg . "</b></i></h5>";
        } ?>

        <?php
        if (isset($_GET['lcnumid'])) { ?>
            <?php
            $id = $_GET["lcnumid"];
            $query = mysqli_query($con, "SELECT a.*, b.`lcnum`, b.`orgid`, b.`amnt`, b.`issudt`, b.`issuebank`, b.`limits_type`, c.`organisation`, d.`fin_lclimit_id`, d.`limits`, d.`account_no`, d.`fin_bankacc_id`, d.`sanc_id_name`, e.`sanc_id`, e.`fin_inst_type`, e.`bank_nbfc_id`, CASE WHEN a.`purpose` = 'Supplier' THEN f.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name FROM `fin_lcasgn` a LEFT JOIN `fin_lce` b ON a.`lcnumid` = b.`id` LEFT JOIN `prj_organisation` c ON b.`orgid` = c.`id` LEFT JOIN `lclimitentry_type` d ON ( b.`issuebank` = d.`fin_lclimit_id` AND b.`limits_type` = d.`limits` ) LEFT JOIN `fin_loan_sanction` e ON d.`sanc_id_name` = e.`sanc_id` LEFT JOIN `prj_supplier` f ON ( b.`partyid` = f.`id` AND a.`purpose` = 'Supplier' ) LEFT JOIN `prj_vendor` v ON (b.`partyid` = v.`id` AND a.`purpose` = 'Vendor')
                      WHERE e.`finaldd_status`='1' AND a.`lcnumid`='" . $_GET['lcnumid'] . "' AND a.`id`='" . $_GET['id'] . "'
                      ORDER BY a.`id` DESC");

            $fetcheddata = mysqli_fetch_object($query);

            if ($fetcheddata->fin_inst_type == 'NBFC/Others') {
                $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`=" . $fetcheddata->bank_nbfc_id . " AND `status`='1'");
                $gtnbfc = mysqli_fetch_object($nbfcqr);
                $institutename = $gtnbfc->nbfcname;
            }

            if ($fetcheddata->fin_inst_type == 'Bank') {
                $bnknameqry = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id`=" . $fetcheddata->bank_nbfc_id);
                $getbnkname = mysqli_fetch_object($bnknameqry);
                $institutename = $getbnkname->bankname;
            }

            if ($fetcheddata->account_no != '') {
                $account_no = $fetcheddata->account_no;
            } else {
                $bank_account = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE orgid='" . $fetcheddata->orgid . "' AND id='" . $fetcheddata->fin_bankacc_id . "' AND `status`='1' ORDER BY `accnm` ASC");
                $getbnk_acc = mysqli_fetch_object($bank_account);
                $account_name = $getbnk_acc->accnm;
                $account_no = $getbnk_acc->accntnum . "(" . $account_name . ")";
            }
            ?>
            <div class="col-lg-12">

                <div class="panel-body">
                    <div class="col-lg-3">
                        <label>Bank Name :</label>
                        <?php echo $institutename; ?>
                    </div>
                    <div class="col-lg-3">
                        <label>Account Number :</label>
                        <?php echo $account_no; ?>
                    </div>
                    <div class="col-lg-3">
                        <label>LC Number :</label>
                        <?php echo $fetcheddata->lcnum; ?>

                    </div>
                    <div class="col-lg-3">
                        <label>Loan Type :</label>
                        <?php echo $fetcheddata->limits; ?>
                    </div>
                    <div class="col-lg-3">
                        <label>LC Entry Amount :</label>
                        &#8377;<?php echo " " . $fetcheddata->amnt; ?>
                        <small style="font-size: 10px; color: red;">
                            (<?php echo convertToIndianCurrency($fetcheddata->amnt);  ?> only)
                        </small>
                    </div>
                    <div class="col-lg-3">
                        <label>LC Date :</label>
                        <?php
                        $issudt = $fetcheddata->issudt;
                        $datefomat = getdateformat($con); //D-M-Y
                        $issudt_dt = date($datefomat, strtotime($issudt));
                        echo $issudt_dt;
                        ?>
                    </div>
                    <div class="col-lg-3">
                        <label>Purpose :</label>
                        <?php echo $fetcheddata->purpose; ?>
                    </div>
                    <div class="col-lg-3">
                        <label>Party Name :</label>
                        <?php echo $fetcheddata->party_name; ?>
                    </div>
                    <div class="col-lg-3">
                        <label>Organisation :</label>
                        <?php echo $fetcheddata->organisation; ?>
                    </div>
                    <div class="col-lg-12">
                        <legend>
                            <h5><b>Invoice Details: </b></h5>
                        </legend>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sl No.:</th>
                                    <th>Invoice Number (PO No.)</th>
                                    <th>LC Discount No:</th>
                                    <th>JO No / PO No:</th>
                                    <th>JO / PO Amount:</th>
                                    <th>Invoice Amount:</th>
                                    <th>Invoice Date:</th>
                                    <th>Request Amount</th>
                                    <th>Entered On</th>
                                    <th>Created By</th>
                                </tr>
                            </thead>
                            <!---->
                            <tbody>
                                <?php
                                $ttlpramnt = 0;

                                $sqlquery = mysqli_query(
                                    $con,
                                    "SELECT 
                                        x.*,
                                        y.`lcnumid`,
                                        y.`purpose`,
                                        y.`created_on`,
                                        y.`created_by`,
                                        z.`fullname`,
                                        y.`aprv_status` AS asgn_sts
                                
                                    FROM `fin_lcasgn_dtls` AS x
                                
                                    LEFT JOIN `fin_lcasgn` AS y 
                                        ON x.`lcasgnid` = y.`id`
                                
                                    LEFT JOIN `mstr_emp` AS z  
                                        ON y.`created_by` = z.`id`
                                
                                    WHERE 
                                        y.`lcnumid` = '" . $_GET["lcnumid"] . "'
                                        AND x.`lcasgnid` = '" . $_GET["id"] . "'
                                
                                    ORDER BY x.`id` DESC"
                                );

                                $cntdt = mysqli_num_rows($sqlquery);

                                if ($cntdt > 0) {

                                    $sl = 1;

                                    while ($data = mysqli_fetch_object($sqlquery)) {

                                ?>
                                        <tr>

                                            <td>
                                                <?php
                                                echo $sl;
                                                $sl++;
                                                ?>
                                            </td>

                                            <td>

                                                <?php

                                                /* =========================================
                                                   SUPPLIER
                                                ========================================== */

                                                if ($data->purpose == "Supplier") {

                                                    $invoice = mysqli_query($con, "SELECT Prj_dis.id,invS.po_no,invS.challan_no AS inv_no,IPM.unique_id,Prj_dis.invc_dte FROM prj_dispatch_initial_po_material AS IPM
                                                        INNER JOIN prj_dispatch AS Prj_dis ON IPM.unique_id = Prj_dis.unique_id
                                                        INNER JOIN prj_mrn mrn ON mrn.unique_id = IPM.unique_id LEFT JOIN fin_inv_proc_supplier invS ON invS.mrnid = mrn.id LEFT JOIN fin_lcasgn_dtls AS lcasgn ON Prj_dis.inv_no = lcasgn.invcno AND IPM.unique_id = lcasgn.PO_uniq_id WHERE IPM.unique_id = '" . $data->PO_uniq_id . "' AND Prj_dis.id = '" . $data->prj_dispatch_id . "'");

                                                    $res_invoice = mysqli_fetch_object($invoice);

                                                    echo $res_invoice->inv_no;

                                                    echo "<br><span style='color:blue'>(" . $res_invoice->po_no . ")</span>";
                                                }

                                                /* =========================================
                                                   VENDOR
                                                ========================================== */ else if ($data->purpose == "Vendor") {

                                                    $invoice = mysqli_query(
                                                        $con,
                                                        "SELECT job.jon AS po_no,inv.invno AS inv_no,job.jondt AS invc_dte FROM prj_joborder_req job LEFT JOIN fin_voucher inv ON inv.joborder = job.id
                                                        WHERE job.uniqval = '" . $data->PO_uniq_id . "' AND job.id = '" . $data->prj_dispatch_id . "'"
                                                    );

                                                    $res_invoice = mysqli_fetch_object($invoice);

                                                    echo $res_invoice->inv_no;

                                                    echo "<br><span style='color:blue'>(" . $res_invoice->po_no . ")</span>";
                                                }

                                                ?>

                                            </td>

                                            <td>

                                                <?php

                                                $lcdiscnt = mysqli_query($con, "SELECT a.lcd_uniqueId FROM `fin_lc_discunt` a INNER JOIN fin_lc_discunt_invcdtls b ON a.id = b.lc_discunt_id WHERE a.`lc_no_id` = '" . $data->lcnumid . "' AND b.`invcamnt` = '" . $data->invcamnt . "' AND a.aproval_status = '1'");

                                                $res_lcdiscnt = mysqli_fetch_object($lcdiscnt);

                                                if ($data->aprv_status == '2') {

                                                    echo $res_lcdiscnt->lcd_uniqueId;
                                                } else {

                                                    echo "-- NA --";
                                                }

                                                ?>

                                            </td>

                                            <td>
                                                <?php echo $data->po_no; ?>
                                            </td>

                                            <td>
                                                <?php echo $data->po_amnt; ?>
                                            </td>

                                            <td>

                                                <?php echo $data->invoice_amnt; ?>

                                                <small style="font-size: 10px; color: red;">
                                                    (<?php echo convertToIndianCurrency($data->invoice_amnt); ?> only)
                                                </small>

                                            </td>

                                            <td>

                                                <?php

                                                $invc_dte = $res_invoice->invc_dte;

                                                $datefomat = getdateformat($con);

                                                $invc_dt = date($datefomat, strtotime($invc_dte));

                                                echo $invc_dt;

                                                ?>

                                            </td>

                                            <td>

                                                <?php echo $data->invcamnt; ?>

                                                <small style="font-size: 10px; color: red;">
                                                    (<?php echo convertToIndianCurrency($data->invcamnt); ?> only)
                                                </small>

                                            </td>

                                            <td>
                                                <?php echo $data->created_on; ?>
                                            </td>

                                            <td>
                                                <?php echo $data->fullname; ?>
                                            </td>

                                        </tr>

                                    <?php

                                    }
                                } else {

                                    ?>

                                    <tr>
                                        <td colspan="10">No Records Found</td>
                                    </tr>

                                <?php
                                }
                                ?>
                            </tbody>
                            <!---->
                        </table>
                    </div>
                </div>
                <!-- /.table-responsive -->
            </div>
        <?php }
        ?>
        <!-- /.panel-body --><!--  -->
        <?php
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $menuurl = 'finance/LC_Processing/lc_pending/lc_Assignmnt_list_apvl.php?tab_t=pen38';
        $menuid = getMenuById($con, $menuurl);
        $total_aprv_stage = getTotalapprovalstage($con, $menuid);
        $rentdocs = mysqli_query($con, "SELECT `current_stage`,`aprv_status`,`created_by`,`orgid`,`pr_id`,`spr_id`,`totalinvcamnt` FROM fin_lcasgn WHERE  id = '$ids' ");
        $rentdata = mysqli_fetch_object($rentdocs);
        $stage_no =  $rentdata->current_stage;
        $created_by = $rentdata->created_by;
        $apval_status = $rentdata->aprv_status;
        $gettable = 'fin_lcasgn_aprv';
        $colfield1 = 'fin_lcasgn_id';
        $colfield2 = 'aprver_id';
        $colfield3 = 'aprv_status';
        $refdata1 = $ids;
        $dept_id = getdeptid($con, $created_by);
        $project_id = $rentdata->pr_id;;
        $subproj_id = $rentdata->spr_id;;
        $orgn_id = $rentdata->orgid;
        $request_amount = $rentdata->totalinvcamnt;
        $stageColumnHistory = "stage_no";
        $group_id_nm = "group_id";
        $tblid = 'id';
        $where = "$colfield1 = '$refdata1' ORDER BY `$tblid` DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $gettable, $where);
        $appfirstid = checkbutton($con, $menuid, $stage_no, $apval_status, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $orgn_id, $group_id_nm, $group_id);
        //print_r($appfirstid);
        $approver = explode(',', $appfirstid);
        $cntapprvrs = count($approver);
        $appr_code = "";
        if ($apval_status == 1) {
            $appr_code = "post";
        } else {
            $appr_code = "during";
        }

        $approver_query = mysqli_query($con, "SELECT `aprver_id` FROM fin_lcasgn_aprv WHERE  fin_lcasgn_id = '$ids' AND aprv_status = '4' ORDER BY `update_on` DESC LIMIT 1");
        $rent_approver = mysqli_fetch_object($approver_query);
        $approved_by = $rent_approver->aprver_id;

        $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");

        $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
        ?>

        <!-- Approval Section -->
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
            <div class="panel panel-default">
                <?php if ((in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4)) || (!in_array($sessionid, $approver) && $apval_status == 4 && $approved_by == $sessionid)) { ?>
                    <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">

                            <div class="nav nav-pills">
                                <?php while ($fetch = mysqli_fetch_array($qry)) {
                                    if ($apval_status != 4 && $fetch['name'] != "Release") {

                                ?>

                                        <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                            data-toggle="tab" aria-expanded="false"
                                            style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                    <?php } else if ($fetch['name'] == "Release" && $apval_status == 4 && $approved_by == $sessionid) { ?>
                                        <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                            data-toggle="tab" aria-expanded="false"
                                            style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                <?php
                                    }
                                } ?>

                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-1">
                        <div class="tab-content p-0">
                            <?php
                            $qry2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");
                            while ($fetch1 = mysqli_fetch_array($qry2)) {

                            ?>

                                <div class="tab-pane fade <?php if ($act_rels != '') {
                                                                echo $act_rels;
                                                            } else {
                                                                $act_rels == '';
                                                            } ?>"
                                    id="tab_<?php echo $fetch1['name']; ?>">
                                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                        id="submit<?php echo $fetch1['name']; ?>Form">
                                        <div class="row">
                                            <?php if ($fetch1['name'] == "Hold") { ?>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <div class="form-group">
                                                        <label>Hold Days</label>
                                                        <input type="number" class="form-control" name="hold_days"
                                                            id="hold_days">
                                                        <div class="error-message" id="hold_days_error"
                                                            style="color: red; display: none;">Please enter a valid number
                                                            of days.</div>
                                                    </div>
                                                </div>
                                            <?php }
                                            if ($fetch['name'] != "Release") {

                                                $act_rels = "";
                                            } ?>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <label for="cancel_rf">
                                                            <h5 class="fw-bolder m-0"><?php echo $fetch1['name']; ?>
                                                                Reason</h5>
                                                        </label>

                                                        <textarea class="form-control"
                                                            name="<?php echo $fetch1['name']; ?>"
                                                            id="<?php echo $fetch1['name']; ?>" rows="3"
                                                            style="resize: none;" required=""
                                                            placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>
                                                        <div class="error-message"
                                                            id="<?php echo $fetch1['name']; ?>_error"
                                                            style="color: red; display: none;">Please enter a message.
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" value="<?php echo $_GET['id']; ?>" name="parent_id"
                                                    id="parent_id">
                                                <input type="hidden" value="<?php echo $_GET['lcnumid']; ?>" name="lcnumid"
                                                    id="lcnumid">
                                                <input type="hidden" name="menu_id" value="<?= $menuid; ?>"
                                                    id="menu_id">
                                                <input type="hidden" name="total_amt" value="<?= $request_amount; ?>"
                                                    id="total_amt">
                                                <input type="hidden" name="apval_status" value="<?= $apval_status; ?>"
                                                    id="apval_status">
                                                <input type="hidden" name="created_by" value="<?= $created_by; ?>"
                                                    id="created_by">
                                                <input type="hidden" name="stage_no" value="<?= $stage_no; ?>"
                                                    id="stage_no">
                                                <input type="hidden" name="group_id" value="<?= $group_id; ?>"
                                                    id="group_id">

                                                <?php while ($fetch_button = mysqli_fetch_array($tab_query)) {
                                                    $button_active = $fetch_button['name'];
                                                } ?>
                                                <input type="hidden" name="dynamic_button"
                                                    value="<?= $button_active; ?>" id="dynamic_button">
                                                <button type="button" name="<?php echo $fetch1['name']; ?>_Submit"
                                                    id="<?php echo $fetch1['name']; ?>_Submit" value="Submit"
                                                    class="btn btn-success mr-2 mt-4"
                                                    onclick="tab_submit('<?php echo $fetch1['name']; ?>')">Submit
                                                </button>

                                            </div>
                                        </div>
                                    </form>
                                </div>

                            <?php }
                            ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
        <!-- Approval Trail -->
        <?php
        //echo "SELECT * FROM `fin_lcasgn_aprv` WHERE `fin_lcasgn_id` = $ids ORDER BY  `id`  ASC";
        $fdhistry = mysqli_query($con, "SELECT * FROM `fin_lcasgn_aprv` WHERE `fin_lcasgn_id` = $ids ORDER BY  `id`  ASC");
        if (mysqli_num_rows($fdhistry) > 0) {
        ?>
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
                                                        <th style="width: 73px;" class="text-center">Sl.NO</th>
                                                        <th class="text-center">Status</th>
                                                        <th class="text-center">Action By</th>
                                                        <th class="text-center">Message</th>
                                                        <th class="text-center">Trail Date and Time</th>
                                                        <th class="text-center">IP Address</th>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $i = 1;
                                                        while ($row = mysqli_fetch_object($fdhistry)) {
                                                            $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->aprver_id");
                                                            $employee = mysqli_fetch_object($employeeQuery);
                                                        ?>
                                                            <tr>
                                                                <td class="text-center"><?php echo $i; ?></td>
                                                                <td class="text-center"><?php echo $row->remark ? $row->remark : 'Not Available'; ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php echo $employee->fullname; ?></td>
                                                                <td class="text-center"><?php echo $row->msg ? $row->msg : 'Not Available'; ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php
                                                                    $created_on = $row->update_on;
                                                                    $con_datefomat = getdateformat($con); //D-M-Y
                                                                    $con_dt = date($con_datefomat, strtotime($created_on));
                                                                    $your_array = explode(" ", $created_on);
                                                                    ?>
                                                                    <?php echo $con_dt . " " . $your_array[1]; ?></td>
                                                                <td class="text-center">
                                                                    <?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
                                                            </tr>
                                                        <?php
                                                            $i++;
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
        <?php } ?>
    </div>
    <!-- /.panel -->
</div>
<!-- //Body Ends Here sd-->
</div>
<!-- /.row -->
</div>
<!-- /#page-wrapper sdf-->
<?php require_once('../../new_footer.php'); ?>
</div>
<!-- /#wrapper -->
<!-- #################################################### -->

<script>
    function tab_submit(tab_name) {
        var msg = $('#' + tab_name).val();
        var errorDiv = $('#' + tab_name + '_error');
        var rejform = $('#submit' + tab_name + 'Form');

        if (tab_name == "Hold") {
            var holdDays = $('#hold_days').val();

            if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <=
                0) {
                $('#hold_days').css("border", "2px solid #ec1313");
                $('#hold_days').focus();
                $('#hold_days_error').text(
                    "Please enter a valid number of days.").show();
                return false;
            }
        }

        if (msg == '') {
            $('#' + tab_name).css("border",
                "2px solid #ec1313");
            $('#' + tab_name).focus();
            errorDiv.text("Please enter a message.").show();
            return false;
        }

        $.ajax({
            url: "submit_lcasgn_apvl.php",
            data: rejform.serialize() +
                "&action=" + tab_name,
            type: 'POST',
            beforeSend: function() {
                $('#loading').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                if (data == 1) {
                    swal({
                        title: 'Lc Assignment ' + tab_name,
                        text: 'Successfully ' + tab_name + '!',
                        type: 'success',
                        confirmButtonColor: '#DD6B55'
                    }, function() {
                        window.history.back();
                    });
                }
            }
        });


    }
</script>


<script>
    function get_excelpdf(option) {
        var lcnumid = "<?php echo $_GET['lcnumid']; ?>";
        var id = "<?php echo $_GET['id']; ?>";

        if (option == 1) {
            // Excel download
            window.location.replace(
                "view_lc_assignment_excel.php?lcnumid=" + lcnumid + "&id=" + id
            );
        }
        if (option == 2) {
            // PDF download
            window.location.replace(
                "view_lc_assignment_pdf.php?lcnumid=" + lcnumid + "&id=" + id
            );
        }
    }
</script>