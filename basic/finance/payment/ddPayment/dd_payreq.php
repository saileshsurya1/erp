<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
include('../supplierPayment/modelsForDetailsViewPage.php');


?>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2();
    });
</script>
<?php
if (isset($_GET['prid'])) // Fetch query 
{
    $prid = $_GET['prid'];
    $fthother = mysqli_query($con, "SELECT * FROM `fin_payment_request_dd` WHERE `payreq_id`='$prid'");
    $other = mysqli_fetch_object($fthother);
    $fetchqry = mysqli_query($con, "SELECT organisation_id,project_id,sub_prj FROM `fin_dd_pay_request` WHERE `pay_request_id`='$prid'");
    $orgrow = mysqli_fetch_object($fetchqry);
}
?>

<div class="row mt-2">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h4 style="text-decoration: underline; color: #37909e;" class="fw-bolder text-center">
            <?php if (!$_GET['prid']) { ?>
                DD Payment Details
            <?php } else { ?>
                Update DD Payment Details
            <?php } ?>
        </h4>
    </div>
    <div class="form-row">
        <!-- Organisation -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="orgnstn">Organisation <span style="color:red">*</span></label>
                <select class="form-control select2" name="orgnstn" id="orgnstn">
                    <option value="">--- Select Organisation ---</option>
                    <?php
                    if (isset($_GET['prid']) && isset($orgrow->organisation_id)) {
                        $orgid = mysqli_real_escape_string($con, $orgrow->organisation_id);
                        $gtorgnm = mysqli_query(
                            $con,
                            "SELECT `id`, `organisation`
                            FROM `prj_organisation`
                            WHERE `id`='$orgid'
                            LIMIT 1"
                        );
                        if ($fthorgnm = mysqli_fetch_object($gtorgnm)) {

                            echo "<option value='" . $fthorgnm->id . "' selected>"
                                . $fthorgnm->organisation .
                                "</option>";
                        }
                    } else {

                        $orgid = '';
                    }
                    $orgqr = mysqli_query(
                        $con,
                        "SELECT `id`, `organisation`
                        FROM `prj_organisation`
                        WHERE `status`='1'
                        AND `id`!='$orgid'
                        ORDER BY `organisation` ASC"
                    );

                    while ($fthorg = mysqli_fetch_object($orgqr)) {

                        echo "<option value='" . $fthorg->id . "'>"
                            . $fthorg->organisation .
                            "</option>";
                    }
                    ?>

                </select>
                <input type="hidden"
                    id="prid"
                    value="<?php echo $_GET['prid']; ?>" />
            </div>
            <div class="col-md-12"
                id="errororgnstn"
                style="display:none;"
                align="center">
                <span style="color:red;font-size:12px;"
                    id="orgnstnmsg"></span>
            </div>
        </div>

        <!-- Account No -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="dd_accntno">Account No <span style="color:red;">*</span></label>
                <select class="form-control select2" name="dd_accntno" id="dd_accntno">
                    <?php
                    if (isset($_GET['prid']) && isset($other->dd_accntno) && $other->dd_accntno != '') {
                        echo '<option value="' . $other->dd_accntno . '">' . $other->dd_accntno . '</option>';
                    }
                    ?>
                    <option value="">---Select---</option>
                </select>
                <div class="col-md-12" id="errordd_accntno" style="display:none;" align="center">
                    <strong style="color:red;font-size:12px;" id="dd_accntnomsg"></strong>
                </div>
            </div>
        </div>

        <!-- Bank Name -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="dd_banknm">Bank Name</label>
                <input type="text" class="form-control" name="dd_banknm" id="dd_banknm"
                    placeholder="Bank Name"
                    value="<?php if (isset($_GET['prid'])) {
                                echo $other->dd_banknm ?? '';
                            } ?>"
                    autocomplete="off" readonly>
                <div class="col-md-12" id="errordd_banknm" style="display:none;" align="center">
                    <strong style="color:red;font-size:12px;" id="dd_banknmmsg"></strong>
                </div>
            </div>
        </div>

        <!-- Bank IFSC Code -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="dd_bnkifsc">Bank IFSC Code</label>
                <input type="text" class="form-control" name="dd_bnkifsc" id="dd_bnkifsc"
                    placeholder="Bank IFSC"
                    value="<?php if (isset($_GET['prid'])) {
                                echo $other->dd_bnkifsc ?? '';
                            } ?>"
                    autocomplete="off" readonly>
                <div class="col-md-12" id="errordd_bnkifsc" style="display:none;" align="center">
                    <strong style="color:red;font-size:12px;" id="dd_bnkifscmsg"></strong>
                </div>
            </div>
        </div>

        <!-- CIF No/CRN No -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="dd_ciforcrno">CIF No/ CRN No</label>
                <input type="text" class="form-control" name="dd_ciforcrno" id="dd_ciforcrno"
                    placeholder="CIF No/ CRN No"
                    value="<?php if (isset($_GET['prid'])) {
                                echo $other->dd_ciforcrno ?? '';
                            } ?>"
                    autocomplete="off" readonly>
                <div class="col-md-12" id="errordd_ciforcrno" style="display:none;" align="center">
                    <strong style="color:red;font-size:12px;" id="dd_ciforcrnomsg"></strong>
                </div>
            </div>
        </div>

        <!-- Project -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="prjid">
                    Project Name <span style="color:red">*</span>
                </label>
                <select class="form-control select2"
                    name="prjid"
                    id="prjid">
                    <?php
                    if (isset($_GET['prid'])) {

                        $prjid = $orgrow->project_id;
                        $gtpnm = mysqli_query(
                            $con,
                            "SELECT * FROM `prj_project` WHERE `id`='$prjid'"
                        );
                        $fthpnm = mysqli_fetch_object($gtpnm);

                        echo "<option value='" . $orgrow->project_id . "'>"
                            . $fthpnm->pname .
                            "</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-12"
                id="errorprjid"
                style="display:none;"
                align="center">

                <strong style="color:red;font-size:12px;"
                    id="prjidmsg"></strong>
            </div>
        </div>

        <!-- Sub Project -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="subprj_id">
                    Sub Project Name <span style="color:red">*</span>
                </label>
                <select class="form-control select2"
                    name="subprj_id"
                    id="subprj_id">
                    <?php
                    if (isset($_GET['prid'])) {
                        $spid = $orgrow->sub_prj;
                        $spqr = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE `id`='$spid'");

                        $sprjnm = mysqli_fetch_object($spqr);
                        echo "<option value='" . $orgrow->sub_prj . "'>"
                            . $sprjnm->spname .
                            "</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-12"
                id="errorsubprj_id"
                style="display:none;"
                align="center">

                <strong style="color:red;font-size:12px;"
                    id="subprj_idmsg"></strong>
            </div>
        </div>

        <!-- Head -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="othrhead">
                    Head <span style="color:red">*</span>
                </label>
                <select class="form-control select2"
                    name="othrhead"
                    id="othrhead">
                    <?php
                    if (isset($_GET['prid'])) {

                        $hdid = $other->dd_head;
                        $gethdqr = mysqli_query(
                            $con,
                            "SELECT `id`,`subtypenm`
                            FROM `fin_grouping_subtype`
                            WHERE `id`='$hdid'
                            AND `lnkwith`!='Indivisual'
                            AND `lnkwith`!=''"
                        );
                        $fchhd = mysqli_fetch_object($gethdqr);
                        echo "<option value='" . $fchhd->id . "'>"
                            . $fchhd->subtypenm .
                            "</option>";
                    }
                    ?>
                    <option value="">-- Select Head --</option>
                    <?php
                    $getheadqr = mysqli_query(
                        $con,
                        "SELECT `id`,`subtypenm`
                        FROM `fin_grouping_subtype`
                        WHERE `status`='1'
                        AND `id`!='$hdid'
                        AND `lnkwith`!='Indivisual'
                        AND `lnkwith`!=''"
                    );
                    while ($fthhd = mysqli_fetch_object($getheadqr)) {

                        echo "<option value='" . $fthhd->id . "'>"
                            . $fthhd->subtypenm .
                            "</option>";
                    }
                    ?>

                </select>
                <div class="col-md-12"
                    id="errorothrhead"
                    style="display:none;"
                    align="center">

                    <strong style="color:red;font-size:12px;"
                        id="othrheadmsg"></strong>
                </div>
            </div>
        </div>

        <!-- Beneficiary -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="prtclr">
                    Beneficiary Name <span style="color:red">*</span>
                </label>
                <select class="form-control select2"
                    name="prtclr"
                    id="prtclr"
                    required>
                    <?php
                    if (isset($_GET['prid'])) {

                        $sql = mysqli_query(
                            $con,
                            "SELECT `lnkwith`, `col_nm`
                            FROM `fin_grouping_subtype`
                            WHERE `id`='$other->dd_head'"
                        );

                        $res = mysqli_fetch_object($sql);
                        $lnkwith = $res->lnkwith;
                        $col_nm = $res->col_nm;
                        $prclrid = $other->beneficiary_name;
                        $gtprtclr = mysqli_query(
                            $con,
                            "SELECT `id`, $col_nm
                            FROM $lnkwith
                            WHERE `id`='$prclrid'"
                        );

                        $fthprtclr = mysqli_fetch_object($gtprtclr);
                        echo "<option value='" . $fthprtclr->id . "'>"
                            . $fthprtclr->$col_nm .
                            "</option>";
                    }
                    ?>
                </select>
                <div class="col-md-12"
                    id="errorprtclr"
                    style="display:none;"
                    align="center">
                    <strong style="color:red;font-size:12px;"
                        id="prtclrmsg"></strong>
                </div>
            </div>
        </div>

        <!-- Amount -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="amnt">
                    Amount <span style="color:red">*</span>
                </label>
                <div class="input-group">
                    <span class="input-group-addon">
                        <i class="fa fa-rupee"></i>
                    </span>
                    <input type="text"
                        class="form-control"
                        name="req_amnt"
                        id="req_amnt"
                        value="<?php if (isset($_GET['prid'])) {
                                    echo $other->amount;
                                } ?>"
                        placeholder="9999.99"
                        autocomplete="off"
                        onkeypress="return isNumber(event)">
                </div>
                <div class="col-md-12"
                    id="errorreqst_amt"
                    style="display:none;"
                    align="center">
                    <span style="color:red;font-size:12px;"
                        id="reqst_amtmsg"></span>
                </div>
            </div>
        </div>

        <!-- Payable Branch -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="payable_branch">
                    Payable Branch <span style="color:red">*</span>
                </label>
                <input type="text"
                    class="form-control"
                    name="payable_branch"
                    id="payable_branch"
                    value="<?php if (isset($_GET['prid'])) {
                                echo $other->payable_branch;
                            } ?>"
                    placeholder="Branch Name"
                    autocomplete="off">
                <div class="col-md-12"
                    id="errorpayable_branch"
                    style="display:none;"
                    align="center">
                    <span style="color:red;font-size:12px;"
                        id="payable_branchmsg"></span>
                </div>
            </div>
        </div>

        <!-- Project Value -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="prj_value_amnt">Project Value</label>
                <div class="input-group">
                    <span class="input-group-addon">
                        <i class="fa fa-rupee"></i>
                    </span>
                    <input type="text"
                        class="form-control"
                        name="prj_value_amnt"
                        id="prj_value_amnt"
                        value="<?php if (isset($_GET['prid'])) {
                                    echo $other->prj_value_amnt;
                                } ?>"
                        placeholder="0.00"
                        autocomplete="off"
                        readonly>
                </div>
            </div>
        </div>

        <!-- Project Credit Limit -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="prj_credit_lmt_amnt">Project Credit Limit</label>
                <div class="input-group">
                    <span class="input-group-addon">
                        <i class="fa fa-rupee"></i>
                    </span>
                    <input type="text"
                        class="form-control pointer-cursor"
                        name="prj_credit_lmt_amnt"
                        id="prj_credit_lmt_amnt"
                        onclick="extractDetails('creditLimitview', 'SubPrjCrlView')"
                        data-toggle="modal"
                        data-target="#myModal2"
                        value="<?php if (isset($_GET['prid'])) {
                                    echo $other->prj_credit_lmt_amnt;
                                } ?>"
                        placeholder="0.00"
                        autocomplete="off"
                        readonly>
                    <input type="hidden" class="form-control" name="SprjCrLId" id="SprjCrLId" readonly>
                </div>
            </div>
        </div>

        <!-- Project Dr/Cr Balance -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="prj_drCr_blnc_amnt">Project Dr/Cr Balance</label>
                <div class="input-group">
                    <span class="input-group-addon">
                        <i class="fa fa-rupee"></i>
                    </span>
                    <input type="text"
                        class="form-control pointer-cursor"
                        name="prj_drCr_blnc_amnt"
                        id="prj_drCr_blnc_amnt"
                        onclick="extractDetails('', 'sprjDRCRDtlsview')"
                        data-toggle="modal"
                        data-target="#myModal2"
                        value="<?php if (isset($_GET['prid'])) {
                                    echo $other->prj_drCr_blnc_amnt;
                                } ?>"
                        placeholder="0.00"
                        autocomplete="off"
                        readonly>
                    <input type="hidden" class="form-control" name="sprjDRCRbalance" id="sprjDRCRbalance" readonly>
                    <input type="hidden" class="form-control" name="sprjOveralCollection" id="sprjOveralCollection" readonly>
                    <input type="hidden" class="form-control" name="sprjOveralPaidAmount" id="sprjOveralPaidAmount" readonly>
                    <input type="hidden" class="form-control" name="subprj_Incvalue" id="subprj_Incvalue" readonly>
                    <input type="hidden" class="form-control" name="subprj_Incvalue_SW" id="subprj_Incvalue_SW" readonly>
                </div>
            </div>
        </div>

        <!-- Project Inprocess Amount -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="prj_inprcs_amnt">Project Inprocess Amount</label>
                <div class="input-group">
                    <span class="input-group-addon">
                        <i class="fa fa-rupee"></i>
                    </span>
                    <input type="text"
                        class="form-control pointer-cursor"
                        name="prj_inprcs_amnt"
                        id="prj_inprcs_amnt"
                        onclick="extractDetails('', 'sprjDtlsview')"
                        data-toggle="modal"
                        data-target="#myModal2"
                        value="<?php if (isset($_GET['prid'])) {
                                    echo $other->prj_inprcs_amnt;
                                } ?>"
                        placeholder="0.00"
                        autocomplete="off"
                        readonly>
                    <input type="hidden" class="form-control" name="totPenPayreqSubprjWise" id="totPenPayreqSubprjWise" readonly>
                    <input type="hidden" class="form-control" name="totPenPayAsignSubprjWise" id="totPenPayAsignSubprjWise" readonly>
                    <input type="hidden" class="form-control" name="totPenBankImpSubprjWise" id="totPenBankImpSubprjWise" readonly>
                    <input type="hidden" class="form-control" name="H_PendingChequeEntry" id="H_PendingChequeEntry" readonly>
                    <input type="hidden" class="form-control" name="I_ApprovedChequeEntryNotIssued" id="I_ApprovedChequeEntryNotIssued" readonly>
                </div>
            </div>
        </div>

        <!-- Project Balance Amount -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="prj_blnc_amnt">Project Balance Amount</label>
                <div class="input-group">
                    <span class="input-group-addon">
                        <i class="fa fa-rupee"></i>
                    </span>
                    <input type="text"
                        class="form-control"
                        name="prj_blnc_amnt"
                        id="prj_blnc_amnt"
                        value="<?php if (isset($_GET['prid'])) {
                                    echo $other->prj_blnc_amnt;
                                } ?>"
                        placeholder="0.00"
                        autocomplete="off"
                        readonly>
                </div>
            </div>
        </div>

        <!-- Attachment -->
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="attachment">
                    Attachment
                    <span style="color:blue;">(multiple attachment)</span>
                </label>
                <?php if (isset($_GET['prid'])) { ?>
                    <input type="hidden"
                        name="attchfile[]"
                        value="<?= htmlspecialchars($other->attachment) ?>">

                    <input type="file"
                        class="form-control"
                        name="attach[]"
                        id="attach"
                        multiple>

                    <div class="attachment-preview"
                        style="display:flex; flex-wrap:nowrap; overflow-x:auto; gap:15px; margin-top:15px; padding-bottom:10px;">
                        <?php
                        $attachments = explode(',', $other->attachment);
                        $attachments = array_filter(array_map('trim', $attachments));
                        foreach ($attachments as $attachment) {
                            if (!empty($attachment)) {
                                $fileExtension = strtolower(pathinfo($attachment, PATHINFO_EXTENSION));
                                $isImage = in_array(
                                    $fileExtension,
                                    ['jpg', 'jpeg', 'png', 'gif', 'webp']
                                );
                                $fileUrl = $attachment;
                                echo '<div class="attachment-item"
                                        style="position:relative; width:100px; flex:0 0 auto;">';
                                if ($isImage) {
                                    echo '<img src="' . htmlspecialchars($fileUrl) . '"
                                            style="width:100%; height:auto; border:1px solid #ccc;">';
                                } else {
                                    echo '<a href="' . htmlspecialchars($fileUrl) . '"
                                            target="_blank"
                                            style="display:block; width:100px; word-break:break-word;">'
                                        . htmlspecialchars(basename($attachment)) .
                                        '</a>';
                                }
                                echo '<button type="button" class="btn btn-danger btn-sm remove-attachment"
                                        data-file="' . htmlspecialchars($attachment) . '"
                                        style="position:absolute; top:5px; right:5px; padding:0 6px;">X</button>';
                                echo '</div>';
                            }
                        }
                        ?>
                    </div>
                <?php } else { ?>
                    <input type="file"
                        class="form-control"
                        name="attach[]"
                        id="attach"
                        accept=".jpg,.jpeg,.png,.doc,.pdf,.xlsx,.xls,.csv"
                        multiple>
                <?php } ?>
            </div>
        </div>

        <!-- Remark -->
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="reqmsg">
                    Remark <span style="color:red">*</span>
                </label>
                <textarea class="form-control"
                    name="reqmsg"
                    id="reqmsg"
                    placeholder="Any Remarks"
                    autocomplete="off"
                    rows="3"
                    style="resize:none;"><?php
                                            if (isset($_GET['prid'])) {
                                                $msg = $other->remark;
                                                $parts = explode('|', $msg);
                                                echo trim($parts[0]);
                                            }
                                            ?></textarea>
            </div>
            <div class="col-md-12"
                id="errorreqmsg"
                style="display:none;"
                align="center">
                <span style="color:red;font-size:12px;"
                    id="reqmsgmsg"></span>
            </div>
        </div>
    </div>
</div>

<!-- Form Validation -->
<script type="text/javascript">
    $(document).ready(function() {
        $('.select2').select2();

        // Fetch project values when project changes
        $("#prjid").change(function() {
            var prjid = $(this).val();
            if (prjid != "") {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                    data: {
                        action: 'getProjectReportValueNew',
                        p_id: prjid
                    },
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div></div>')
                    },
                    type: 'POST',
                    success: function(response) {
                        $("#Loader").html('');
                        var parsedResponse = JSON.parse(response);

                        // Populate project-related fields
                        $("#prj_value_amnt").val(parsedResponse.ProjectDtls.project_value);
                        $("#prj_credit_lmt_amnt").val(parsedResponse.ProjectDtls.credit_amount);
                        $("#prj_drCr_blnc_amnt").val(parsedResponse.totals.sprjWiseDRCRBalance);
                        $("#prj_inprcs_amnt").val(parsedResponse.totals.A_GrandTotalPending);
                        $("#prj_blnc_amnt").val(parsedResponse.totals.GrandTotSuprjBalance);

                        // Populate hidden fields for detail modals
                        $("#SprjCrLId").val(parsedResponse.ProjectDtls.CrLimitID);
                        $("#sprjDRCRbalance").val(parsedResponse.totals.sprjWiseDRCRBalance);
                        $("#sprjOveralCollection").val(parsedResponse.ProjectDtls.totalCollAmt);
                        $("#sprjOveralPaidAmount").val(parsedResponse.totals.G_ApprovedAssignment);
                        $("#totPenPayreqSubprjWise").val(parsedResponse.totals.B_PendingRequests);
                        $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment);
                        $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport);
                        $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry);
                        $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued);

                        // Save debug ledger for modal use
                        sessionStorage.setItem("financial_debug_ledger", JSON.stringify(parsedResponse.debug_ledger));
                    }
                });
            } else {
                $("#prj_value_amnt").val('');
                $("#prj_credit_lmt_amnt").val('');
                $("#prj_drCr_blnc_amnt").val('');
                $("#prj_inprcs_amnt").val('');
                $("#prj_blnc_amnt").val('');
            }
        });
    });

    $(document).ready(function() {
        $("#paysbmt").click(function() {
            var request_type = $('#emergency').val();
            var orgnstn = $("#orgnstn").val();
            var othrhead = $("#othrhead").val();
            var prtclr = $("#prtclr").val();
            var prjid = $("#prjid").val();
            var subprj_id = $("#subprj_id").val();
            var reqst_amt = $("#req_amnt").val();
            var reqmsg = $("#reqmsg").val();
            var res_person = $("#res_person").val();
            var pfr_comp_time = $("#pfr_comp_time").val();
            var payable_branch = $("#payable_branch").val();
            var prj_balance = $('#subprj_Incvalue').val();
            var dd_accntno = $("#dd_accntno").val();
            //alert(reqst_amt);
            // Checking for Blank Fields.
            if (orgnstn == "") {
                $("#orgnstnmsg").html("! Select Organisation");
                $("#errororgnstn").show().delay(2000).fadeOut();
                $('select[name="orgnstn"]').next().find('.select2-selection').css("border", "1px solid #ec1313");
                $('#orgnstn').focus();
                return false;
            } else if (prjid == '') {
                $("#prjidmsg").html("! Select The Project Name");
                $("#errorprjid").show().delay(2000).fadeOut();
                $('select[name="prjid"]').next().find('.select2-selection').css("border", "1px solid #ec1313");
                $('#prjid').focus();
                return false;
            } else if (subprj_id == '') {
                $("#subprj_idmsg").html("! Select The Sub Projects");
                $("#errorsubprj_id").show().delay(2000).fadeOut();
                $('#subprj_id').css("border", "1px solid #ec1313");
                $('#subprj_id').focus();
                return false;
            } else if (othrhead == '') {
                $("#othrheadmsg").html("! Please Select Head");
                $("#errorothrhead").show().delay(2000).fadeOut();
                $('select[name="othrhead"]').next().find('.select2-selection').css("border", "1px solid #ec1313");
                $('#othrhead').focus();
                return false;
            } else if (prtclr == '') {
                $("#prtclrmsg").html("! Select The Beneficiary Name");
                $("#errorprtclr").show().delay(2000).fadeOut();
                $('select[name="prtclr"]').next().find('.select2-selection').css("border", "1px solid #ec1313");
                $('#prtclr').focus();
                return false;
            }
            if (dd_accntno == "") {
                $("#dd_accntnomsg").html("! Select Account No");
                $("#errordd_accntno").show().delay(2000).fadeOut();
                $('select[name="dd_accntno"]').next().find('.select2-selection').css("border", "1px solid #ec1313");
                $('#dd_accntno').focus();
                return false;
            }
            if (res_person == '') {
                $("#reqst_permsg").html("! Select PFR Responsible Person");
                $("#errorreqst_per").show().delay(2000).fadeOut();
                $('select[name="res_person"]').next().find('.select2-selection').css("border", "1px solid #ec1313");
                $('#res_person').focus();
                return false;
            } else if (pfr_comp_time == '') {
                $("#reqst_pfrcomptime").html("! Pick The From Date");
                $("#errorreqst_pfrcomptime").show().delay(1000).fadeOut();
                $('#reqst_pfrcomptime').css("border", "1px #ec1313");
                $('#reqst_pfrcomptime').focus();
                return false;
            } else if (reqst_amt == '') {
                $("#reqst_amtmsg").html("! Enter Amount");
                $("#errorreqst_amt").show().delay(2000).fadeOut();
                $('#req_amnt').css("border", "1px solid #ec1313");
                $('#req_amnt').focus();
                return false;
            } else if (Number(reqst_amt) == 0) {
                $("#reqst_amtmsg").html("! Amount should not be 0");
                $("#errorreqst_amt").show().delay(2000).fadeOut();
                $('#req_amnt').css("border", "1px solid #ec1313");
                $('#req_amnt').focus();
                return false;
            } else if (Number(reqst_amt) < 0) {
                $("#reqst_amtmsg").html("! Amount should be greater than 0");
                $("#errorreqst_amt").show().delay(2000).fadeOut();
                $('#req_amnt').css("border", "1px solid #ec1313");
                $('#req_amnt').focus();
                return false;
           // } else if (Number(reqst_amt) > Number(prj_balance)) {
                //$("#reqst_amtmsg").html("! Amount should be less than project balance amount");
                //$("#errorreqst_amt").show().delay(2000).fadeOut();
               // $('#req_amnt').css("border", "1px solid #ec1313");
               // $('#req_amnt').focus();
                //return false;
            } else if (payable_branch == '') {
                $("#payable_branchmsg").html("! Enter Payable Branch");
                $("#errorpayable_branch").show().delay(2000).fadeOut();
                $('#payable_branch').css("border", "1px solid #ec1313");
                $('#payable_branch').focus();
                return false;

            } else if (reqmsg == '') {
                $("#reqmsgmsg").html("! Enter Remark");
                $("#errorreqmsg").show().delay(6000).fadeOut();
                $('#reqmsg').css("border", "1px solid #ec1313");
                $('#reqmsg').focus();
                return false;
            } else {
                // Additional File Validation (Extension and Size Check)
                const allowedExtensions = ['jpeg', 'jpg', 'png', 'pdf', 'xls', 'xlsx', 'doc', 'docx', 'csv'];
                const maxFileSize = 2 * 1024 * 1024; // 2 MB
                const fileInput = document.getElementById('attach');
                const files = fileInput.files;
                let errorMessages = [];

                for (let i = 0; i < files.length; i++) {
                    let file = files[i];
                    let fileExt = file.name.split('.').pop().toLowerCase();

                    // Validate file extension
                    if (!allowedExtensions.includes(fileExt)) {
                        errorMessages.push(`Extension not allowed for file ${file.name}. Allowed types: jpeg, jpg, png, pdf, xls, xlsx, doc, docx, csv.`);
                    }

                    // Validate file size
                    if (file.size > maxFileSize) {
                        errorMessages.push(`File size must be less than or equal to 2 MB for file ${file.name}.`);
                    }
                }

                if (errorMessages.length > 0) {
                    alert(errorMessages.join('\n'));
                    event.preventDefault(); // Stop form from submitting
                    return false; // Prevent the form submission
                }

                return true; // Proceed with form submission
            }
        });
    });
</script>
<!-- End of Form Validation -->


<script type="text/javascript">
    $("#orgnstn").change(function() {
        var organisation = $(this).val();
        if (organisation != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/otherPayment/other_function.php",
                data: {
                    organisation: organisation
                },
                type: 'POST',
                success: function(response) {
                    var resp = JSON.parse(response);
                    $("#prjid").html(resp.tprj);
                }
            });
        }
    });
    $("#prjid").change(function() {
        var prjctid = $(this).val();
        var prid = $("#prid").val();
        if (prjctid != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/otherPayment/other_function.php",
                data: {
                    prjid: prjctid
                },
                type: 'POST',
                success: function(response) {
                    var resp = JSON.parse(response);
                    $("#subprj_id").html(resp.subprjs);
                }
            });
            $.ajax({
                url: '<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php',
                data: {
                    action: "getProjectReportValueNew",
                    p_id: prjctid,
                    pageType: prid,
                    requestType: "Other",
                },

                type: 'POST',
                success: function(response) {
                    $("#Loader").html('');

                    // Parse the JSON response
                    var parsedResponse = JSON.parse(response);
                    //alert(parsedResponse);

                    // ==========================================
                    // 1. PROJECT DETAILS (From ProjectDtls array)
                    // ==========================================
                    $("#subprj_value").val(parsedResponse.ProjectDtls.project_value);
                    $("#prj_value_amnt").val(parsedResponse.ProjectDtls.project_value);
                    $("#SprjCrL").val(parsedResponse.ProjectDtls.credit_amount);
                    $("#prj_credit_lmt_amnt").val(parsedResponse.ProjectDtls.credit_amount);
                    $("#SprjCrLId").val(parsedResponse.ProjectDtls.CrLimitID);
                    $("#sprjOveralCollection").val(parsedResponse.ProjectDtls.totalCollAmt);

                    // ==========================================
                    // 2. THE MAIN TOTALS (From totals array)
                    // ==========================================
                    // Your A, B, C, D metrics
                    $("#totInprcesAmntSubprjwise").val(parsedResponse.totals.A_GrandTotalPending);
                    $("#prj_inprcs_amnt").val(parsedResponse.totals.A_GrandTotalPending);
                    $("#totPenPayreqSubprjWise").val(parsedResponse.totals.B_PendingRequests);
                    $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport);
                    $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment);
                    $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry); //Newly did 16-04-2026
                    $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued); //Newly did 16-04-2026

                    // The Overall Balances
                    $("#subprj_Incvalue").val(parsedResponse.totals.GrandTotSuprjBalance);
                    $("#prj_blnc_amnt").val(parsedResponse.totals.GrandTotSuprjBalance);
                    $("#subprj_Incvalue_SW").val(parsedResponse.totals.GrandTotSuprjBalance_SW);

                    // The Dr/Cr Balances
                    $("#sprjDRCRbalance").val(parsedResponse.totals.sprjWiseDRCRBalance);
                    $("#sprjDRCRbalance_sw").val(parsedResponse.totals.sprjWiseDRCRBalance_sw);
                    $("#prj_drCr_blnc_amnt").val(parsedResponse.totals.sprjWiseDRCRBalance);

                    // Total Paid Amount (Mapped to our new G_ApprovedAssignment variable)
                    $("#sprjOveralPaidAmount").val(parsedResponse.totals.G_ApprovedAssignment);

                    // ==========================================
                    // 3. DEBUG LEDGER SAVING (For Note 2!)
                    // ==========================================
                    // Instead of just saving the supplier arrays, we now save the ENTIRE debug ledger 
                    // to sessionStorage. This way, when the user clicks on A, B, C, or D, you can 
                    // easily pull this data to show them the exact Request IDs in your HTML modal/table!
                    sessionStorage.setItem("financial_debug_ledger", JSON.stringify(parsedResponse.debug_ledger));
                },
                error: function(xhr, status, error) {
                    console.error('AJAX 3 Error:', error);
                }
            });
        }
    });
    $("#prtclr").change(function() {
        var prtclr = $("#prtclr").val();
        var othrhead = $("#othrhead").val();
        if (prtclr != "") {
            $('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment/otherPayment/getbeneficiary_details.php?requesttype=' + "Others" + '&id=' + prtclr + '&subtype=' + othrhead).fadeIn('fast').hide();
        }
    });

    $("#othrhead").change(function() {
        getPrtclr();
    });

    function getPrtclr() {
        var headdid = $("#othrhead").val();
        if (headdid != "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/otherPayment/otherpayreq_function.php",
                data: {
                    othrhead: headdid
                },
                type: 'POST',
                success: function(response) {
                    var rslt = $.trim(response);
                    $("#prtclr").html(rslt);
                }
            });
        } else {
            $("#prtclr").html("<option value=''>Pick A Valid Head</option>");
        }
    }

    $(function() {
        $('#datetimepicker1').datetimepicker({
            format: 'YYYY-MM-DD',
        });
    });
</script>



<script>
    $(document).ready(function() {
        $(".remove-attachment").click(function() {
            var fileToRemove = $(this).data("file");
            var parentDiv = $(this).closest(".attachment-item");

            if (confirm("Are you sure you want to remove this file?")) {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/ddPayment/other_function.php",
                    type: "POST",
                    data: {
                        file: fileToRemove,
                        payreq_id: <?= json_encode($_GET['prid']) ?>,
                        action: "delete_dd_attachment"
                    },
                    success: function(response) {
                        if (response.trim() === "success") {
                            parentDiv.remove();
                            location.reload();
                        } else {
                            alert("Error removing file. Please try again.");
                        }
                    }
                });
            }
        });

        //

    });
    // *************Updated by Abhilash ***************//
    // Fetch Account No when Organisation is selected starts here
    $("#orgnstn").change(function() {
        var organisation = $(this).val();
        if (organisation != '') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/fd_bankbdtl.php",
                data: {
                    organisation: organisation
                },
                type: 'POST',
                success: function(data) {
                    $('#dd_accntno').html(data);
                }
            });
        } else {
            $("#dd_accntno").html("<option value=''>---Select---</option>");
        }
    });

    // Fetch Bank Name, Bank IFSC, CIF No/CRN No when Account No is selected
    $("#dd_accntno").change(function() {
        var bankacno = $(this).val();
        if (bankacno != '') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/fd_bacndtls.php",
                data: {
                    accountno: bankacno
                },
                type: 'POST',
                success: function(data) {
                    var resp = $.trim(data);
                    var str = resp;
                    var dprtinfo = str.split("#");
                    document.getElementById("dd_banknm").value = dprtinfo[0];
                    document.getElementById("dd_bnkifsc").value = dprtinfo[1];
                    document.getElementById("dd_ciforcrno").value = dprtinfo[2];
                }
            });
        }
    });
    // ************* Updated by Abhilash *************** Ends Here
</script>

<script>
    function extractDetails(usrtype, clickedInputField) {

        var p_no = $('#prjid').val();
        var prid = $("#prid").val();

        var action = "";
        var variable1 = '';
        var variable2 = '';
        var variable3 = '';
        var variable4 = '';
        var variable5 = '';
        var variable6 = '';
        var variable7 = '';

        if (clickedInputField != 'getSubdetails') {
            $("#invdtlmodhead").html('Your Request is in the way. Please wait....');
            $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        } else {
            $("#invdtlmodhead3").html('Your Request is in the way. Please wait....');
            $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        }

        if (clickedInputField == 'SubPrjCrlView') {
            action = "SubPrjCrlView";
            variable1 = $('#SprjCrLId').val();
            variable2 = p_no;
            variable3 = $('#subprj_id').val();

        } else if (clickedInputField == 'sprjDtlsview') {
            action = "sprjDtlsview";
            variable1 = p_no;
            variable3 = $("#totInprcesAmntSubprjwise").val();
            variable4 = $("#totPenPayreqSubprjWise").val();
            variable5 = $("#totPenPayAsignSubprjWise").val();
            variable6 = $("#totPenBankImpSubprjWise").val();
            variable2 = $('#H_PendingChequeEntry').val();
            variable7 = $('#I_ApprovedChequeEntryNotIssued').val();

        } else if (clickedInputField == 'sprjDRCRDtlsview') {
            action = "sprjDRCRDtlsview";
            variable1 = p_no;
            variable2 = $('#subprj_id').val();
            variable3 = $('#sprjOveralCollection').val(); //this varible name are not realted to it's name
            variable4 = $('#sprjDRCRbalance').val(); //this varible name are not realted to it's name
            variable5 = $('#sprjOveralPaidAmount').val(); //this varible name are not realted to it's name            

        } else if (clickedInputField == 'getSubdetails') {
            action = "getSubdetails";
            variable1 = p_no;
            variable2 = $('#subprj_id').val();
            variable3 = usrtype;
        }
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: action,
                variable1: variable1,
                variable2: variable2,
                variable3: variable3,
                variable4: variable4,
                variable5: variable5,
                variable6: variable6,
                variable7: variable7,
                pageType: prid,
                requestType: "Other",
            },

            success: function(res) {
                console.log("extractDetails success: Action =", action, "ClickedInput =", clickedInputField, "Response length =", res.length);
                if (clickedInputField == 'getSubdetails') {
                    $("#invdtlmodhead3").html("Details view ");
                    $("#invdtlmodbdy3").empty().html(res);
                } else {
                    $("#invdtlmodbdy").empty().html(res);
                    if (clickedInputField == "SubPrjCrlView") {
                        $("#invdtlmodhead").html('Project Credit Limit Details');
                    } else if (clickedInputField == "sprjDtlsview") {
                        $("#invdtlmodhead").html("Details view of Project's  Inprocess Amount ");
                    } else if (clickedInputField == 'sprjDRCRDtlsview') {
                        $("#invdtlmodhead").html('Project  Wise Debit / Credit Balance ');
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error("extractDetails AJAX error:", status, error);
                alert("AJAX Error: " + error);
            }
        });
    }

    function DetailsViewofThis(Types, category) {
        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
        var prid = $("#prid").val();
        var p_no = $('#prjid').val();
        //alert(splrnm);
        $("#invdtlmodhead3").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                p_no: p_no,
                pageType: prid,
                requestType: "Other",
            },
            success: function(res) {
                $("#invdtlmodbdy3").html(res);
            }
        });
    }

    $(document).ready(function() {
        var prid = $("#prid").val();
        var prjctid = $("#prjid").val();
        if (prid) {
            $.ajax({
                url: '<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php',
                data: {
                    action: "getProjectReportValueNew",
                    p_id: prjctid,
                    pageType: prid,
                    requestType: "Other",
                },

                type: 'POST',
                success: function(response) {
                    $("#Loader").html('');

                    // Parse the JSON response
                    var parsedResponse = JSON.parse(response);

                    // ==========================================
                    // 1. PROJECT DETAILS (From ProjectDtls array)
                    // ==========================================
                    $("#subprj_value").val(parsedResponse.ProjectDtls.project_value);
                    $("#SprjCrL").val(parsedResponse.ProjectDtls.credit_amount);
                    $("#SprjCrLId").val(parsedResponse.ProjectDtls.CrLimitID);
                    $("#sprjOveralCollection").val(parsedResponse.ProjectDtls.totalCollAmt);

                    // ==========================================
                    // 2. THE MAIN TOTALS (From totals array)
                    // ==========================================
                    // Your A, B, C, D metrics
                    $("#totInprcesAmntSubprjwise").val(parsedResponse.totals.A_GrandTotalPending);
                    $("#totPenPayreqSubprjWise").val(parsedResponse.totals.B_PendingRequests);
                    $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport);
                    $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment);
                    $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry); //Newly did 16-04-2026
                    $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued); //Newly did 16-04-2026

                    // The Overall Balances
                    $("#subprj_Incvalue").val(parsedResponse.totals.GrandTotSuprjBalance);
                    $("#subprj_Incvalue_SW").val(parsedResponse.totals.GrandTotSuprjBalance_SW);

                    // The Dr/Cr Balances
                    $("#sprjDRCRbalance").val(parsedResponse.totals.sprjWiseDRCRBalance);
                    $("#sprjDRCRbalance_sw").val(parsedResponse.totals.sprjWiseDRCRBalance_sw);

                    // Total Paid Amount (Mapped to our new G_ApprovedAssignment variable)
                    $("#sprjOveralPaidAmount").val(parsedResponse.totals.G_ApprovedAssignment);

                    // ==========================================
                    // 3. DEBUG LEDGER SAVING (For Note 2!)
                    // ==========================================
                    // Instead of just saving the supplier arrays, we now save the ENTIRE debug ledger 
                    // to sessionStorage. This way, when the user clicks on A, B, C, or D, you can 
                    // easily pull this data to show them the exact Request IDs in your HTML modal/table!
                    sessionStorage.setItem("financial_debug_ledger", JSON.stringify(parsedResponse.debug_ledger));
                },
                error: function(xhr, status, error) {
                    console.error('AJAX 3 Error:', error);
                }
            });
        }
    });
</script>