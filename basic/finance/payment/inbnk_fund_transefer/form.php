<?php
require_once('../../../auth.php');
require_once('../../../config.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<style>
    .text-danger-inf {
        color: #ff0500;
    }

    .err_msg {
        height: 18px;
    }
</style>
<!-- Payment Request Panel -->
<div class="row mb-3">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Internal Fund Transfer</h4>
    </div>
    <div class="panel panel-default">
        <div class="panel-body">
            <!-- Transfer From -->
            <div class="row border rounded p-3 mb-3" style="background: #f8f9fa;">
                <h5 class="mb-3 text-primary"><i class="fa fa-arrow-circle-left"></i> Transfer From</h5>
                <div class="col-lg-3 col-md-3 col-sm-6 mb-3">
                    <div class="form-group">
                        <label>Organization <span class="text-danger-inf">*</span></label>
                        <select name="from_org" id="from_org" class="form-control select2">
                            <option value="">Select</option>
                            <?php
                            $sql = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE `status`='1'");
                            while ($result = mysqli_fetch_object($sql)) {
                                echo "<option value='" . $result->id . "'>" . $result->organisation . "</option>";
                            }
                            ?>
                        </select>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-from_org"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 mb-3">
                    <div class="form-group">
                        <label>Project <span class="text-danger-inf">*</span></label>
                        <select name="from_project" id="from_project" class="form-control select2"></select>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-from_project"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 mb-3">
                    <div class="form-group">
                        <label>Sub Project <span class="text-danger-inf">*</span></label>
                        <select name="from_subproject" id="from_subproject" class="form-control select2"></select>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-from_subproject"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mb-3">
                    <div class="form-group">
                        <label>Account Type <span class="text-danger-inf">*</span></label>
                        <select class="form-control" name="acc_type_form" id="acc_type_form">
                            <option value="">--Select Account Type--</option>
                            <option value="1">Bank Account</option>
                            <option value="2">Working Capital Account</option>
                        </select>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-acc_type_form"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 mb-3">
                    <div class="form-group">
                        <label>Bank Name<span class="text-danger-inf small">* (Based on Organization)</span></label>
                        <select name="from_bank_name_details" id="from_bank_name_details" class="form-control select2">
                            <option value="">SELECT</option>
                        </select>
                        <div class="text-info small mt-1">Note:- master -> finance -> bank account (fin_bank)</div>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-from_bank_name_details"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 mb-3">
                    <div class="form-group">
                        <label>Main Bank Name <span class="text-danger-inf">*</span></label>
                        <select name="from_bank" id="from_bank" class="form-control select2" readonly>
                        </select>
                        <div class="text-info small mt-1">Note:- master -> finance -> manage bank (fin_bankname)</div>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-from_bank"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mb-3">
                    <div class="form-group">
                        <label>Account Name <span class="text-danger-inf">*</span></label>
                        <select name="from_account_name" id="from_account_name" class="form-control select2"></select>
                        <div class="text-info small mt-1">Note:- finance -> payment assign -> manage bank account (fin_bankaccount)</div>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-from_account_name"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mb-3">
                    <div class="form-group">
                        <label>Account Number <span class="text-danger-inf">*</span></label>
                        <input type="text" name="from_account_number" id="from_account_number" class="form-control" readonly>
                        <div class="text-info small mt-1">Note:- finance -> payment assign -> manage bank account (fin_bankaccount)</div>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-from_account_number"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mb-3">
                    <div class="form-group">
                        <label>Available Balance <span class="text-danger-inf">*</span></label>
                        <input type="text" name="from_available_balance" id="from_available_balance" class="form-control" readonly>
                        <input type="hidden" name="from_type" value="Debit">
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-from_available_balance"></small>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Transfer To -->
            <div class="row border rounded p-3 mb-3" style="background: #f8f9fa;">
                <h5 class="mb-3 text-success"><i class="fa fa-arrow-circle-right"></i> Transfer To</h5>
                <div class="col-lg-3 col-sm-6 mb-3">
                    <div class="form-group">
                        <label>Organization <span class="text-danger-inf">*</span></label>
                        <select name="to_org" id="to_org" class="form-control select2">
                            <option value="">Select</option>
                            <?php
                            $sql = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE `status`='1'");
                            while ($result = mysqli_fetch_object($sql)) {
                                echo "<option value='" . $result->id . "'>" . $result->organisation . "</option>";
                            }
                            ?>
                        </select>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-to_org"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mb-3">
                    <div class="form-group">
                        <label>Project <span class="text-danger-inf">*</span></label>
                        <select name="to_project" id="to_project" class="form-control select2"></select>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-to_project"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mb-3">
                    <div class="form-group">
                        <label>Sub Project <span class="text-danger-inf">*</span></label>
                        <select name="to_subproject" id="to_subproject" class="form-control select2"></select>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-to_subproject"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mb-3">
                    <div class="form-group">
                        <label>Account Type <span class="text-danger-inf">*</span></label>
                        <select class="form-control" name="acc_type_to" id="acc_type_to">
                            <option value="">--Select Account Type--</option>
                            <option value="1">Bank Account</option>
                            <option value="2">Working Capital Account</option>
                        </select>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-acc_type_to"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mb-3">
                    <div class="form-group">
                        <label>Bank Name <span class="text-danger-inf small">* (Based on Organization)</span></label>
                        <select name="to_bank_name_details" id="to_bank_name_details" class="form-control select2">
                            <option value="">SELECT</option>
                        </select>
                        <div class="text-info small mt-1">Note:- master -> finance -> bank account (fin_bank)</div>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-to_bank_name_details"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mb-3">
                    <div class="form-group">
                        <label>Main Bank Name <span class="text-danger-inf">*</span></label>
                        <select name="to_bank" id="to_bank" class="form-control select2" readonly>
                        </select>
                        <div class="text-info small mt-1">Note:- master -> finance -> manage bank (fin_bankname)</div>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-to_bank"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mb-3">
                    <div class="form-group">
                        <label>Account Name <span class="text-danger-inf">*</span></label>
                        <select name="to_account_name" id="to_account_name" class="form-control select2"></select>
                        <div class="text-info small mt-1">Note:- finance -> payment assign -> manage bank account (fin_bankaccount)</div>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-to_account_name"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mb-3">
                    <div class="form-group">
                        <label>Account Number <span class="text-danger-inf">*</span></label>
                        <input type="text" name="to_account_number" id="to_account_number" class="form-control" readonly>
                        <div class="text-info small mt-1">Note:- finance -> payment assign -> manage bank account (fin_bankaccount)</div>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-to_account_number"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mb-3">
                    <div class="form-group">
                        <label>Available Balance <span class="text-danger-inf">*</span></label>
                        <input type="text" name="to_available_balance" id="to_available_balance" class="form-control" readonly>
                        <input type="hidden" name="to_type" value="Credit">
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-to_available_balance"></small>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Transaction Details -->
            <div class="row border rounded p-3" style="background: #fff;">
                <h5 class="mb-3 text-dark"><i class="fa fa-info-circle"></i> Transaction Details</h5>

                <div class="col-lg-3 col-sm-6">
                    <div class="form-group">
                        <label>Transfer Amount <span class="text-danger-inf">*</span></label>
                        <input type="text" name="transfer_amount" id="transfer_amount" class="form-control" placeholder="Enter amount">
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-transfer-amount"></small>
                        </div>
                    </div>
                </div>
                <!-- <div class="col-lg-3 col-sm-6">
          <div class="form-group">
            <label>Inprocess Amount <span class="text-danger-inf">*</span></label>
            <input type="text" name="inprocess_amt" id="inprocess_amt" class="form-control" placeholder="Enter amount">
            <small class="text-danger-inf" id="err-inprocess_amt"></small>
          </div>
        </div> -->
                <div class="col-lg-3 col-sm-6">
                    <div class="form-group">
                        <label>Transfer Amount In Words <span class="text-danger-inf">*</span></label>
                        <input type="text" name="transfer_amount_words" id="transfer_amount_words" class="form-control" placeholder="Amount in words" readonly>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-transfer-amount-words"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="form-group">
                        <label>Responsible Person <span class="text-danger-inf">*</span></label>
                        <select name="res_prn" id="res_prn" class="form-control select2">
                            <option value="">SELECT</option>
                            <?php
                            $sqlemp = "SELECT x.ref_id, x.position, x.employee_id, y.id, y.fullname AS name, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.status = '1' UNION SELECT x.ref_id, x.position, x.employee_id, y.id, y.fullname AS name, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.status = '1' ORDER BY id ASC";
                            $empqr = mysqli_query($con, $sqlemp);
                            while ($data = mysqli_fetch_object($empqr)) {
                                if ($data->id == '0') {
                                    $optionName = "Other";
                                } else {
                                    $optionName = $data->name . " (" . $data->dept_name . ", " . $data->position . ", " . $data->employee_id . ")";
                                }
                            ?>
                                <option value="<?php echo $data->id; ?>"> <?php echo $optionName; ?></option>
                            <?php } ?>
                        </select>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-response-person"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="form-group">
                        <label>Attachments <span class="text-danger-inf">*</span></label>
                        <input type="file" name="attachment[]" id="attachment_file" class="form-control" multiple>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-attachment"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-group">
                        <label>Purpose Description <span class="text-danger-inf">*</span></label>
                        <textarea name="purpose_description" id="purpose_description" class="form-control" placeholder="Enter your message"></textarea>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-purpose"></small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-group">
                        <label>Remarks <span class="text-danger-inf">*</span></label>
                        <textarea name="remarks" id="remarks" class="form-control" placeholder="Enter your message"></textarea>
                        <div class="err_msg">
                            <small class="text-danger-inf" id="err-remarks"></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $(document).ajaxStart(function() {
            $("#Loader").html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');
        }).ajaxStop(function() {
            $("#Loader").html('');
        });
        // from ajax
        $("#from_project, #from_subproject, #from_bank,#from_bank_name_details, #from_account_name").prop("disabled", true);
        $("#from_org").change(function() {
            $("#from_project").html('<option value="">Select Project</option>').prop("disabled", true);
            $("#from_subproject").html('<option value="">Select Sub Project</option>').prop("disabled", true);
            $("#acc_type_form").prop('selectedIndex', 0).trigger('change');
            $("#from_bank").html('').prop("disabled", true);
            $("#from_bank_name_details").html('<option value="">Select Bank details name</option>').prop("disabled", true);
            $("#from_account_name").html('').prop("disabled", true);
            $("#from_account_number").val('').prop("disabled", true);
            $("#from_available_balance").val('').prop("disabled", true);
            var orgid = $(this).val();
            if (orgid != "") {
                $("#from_project").prop("disabled", false);
                //$("#from_bank").prop("disabled", false);
                $("#from_bank_name_details").prop("disabled", false);
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
                    data: {
                        orgid: orgid,
                        type: 'orgnm'
                    },
                    type: 'POST',
                    success: function(response) {
                        var rslt = $.trim(response);
                        $("#from_project").html(rslt);
                    }
                });
            }
        });
        $("#from_project").change(function() {
            $("#from_subproject").html('<option value="">Select Sub Project</option>').prop("disabled", true);
            var prjid = $(this).val();
            if (prjid != "") {
                $("#from_subproject").prop("disabled", false);
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
                    data: {
                        prjid: prjid,
                        type: 'prjid'
                    },
                    type: 'POST',
                    success: function(response) {
                        var rslt = $.trim(response);
                        $("#from_subproject").html(rslt);
                    }
                });
            }
        });

        $("#acc_type_form").change(function() {
            var acctypeid = $(this).val();
            var orgid = $("#from_org").val();
            if (acctypeid != "" && orgid != '') {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
                    type: "POST",
                    data: {
                        orgid: orgid,
                        actype: acctypeid,
                        type: "bankdetails"
                    },
                    success: function(response) {
                        $("#from_bank_name_details").html($.trim(response));
                    }
                });
            }
        });



        // $("#from_bank").change(function() {
        //   $("#from_bank_name_details").html('<option value="">Select Bank details name</option>').prop("disabled", true);
        //   var bnkid = $(this).val();
        //   var orgid = $("#from_org").val();
        //   $("#from_account_name").html('').prop("disabled", true);
        //   $("#from_available_balance").val('').prop("disabled", true);
        //   $("#from_account_number").val('').prop("disabled", true);
        //   if (bnkid != "") {
        //     $("#from_bank_name_details").prop("disabled", false);
        //     $.ajax({
        //       url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
        //       data: {
        //         bnkid: bnkid,
        //         orgid: orgid,
        //         type: 'bank_name_details'
        //       },
        //       type: 'POST',
        //       success: function(response) {
        //         var rslt = $.trim(response);
        //         $("#from_bank_name_details").html(rslt);
        //       }
        //     });
        //   }
        // });
        $("#from_bank_name_details").change(function() {
            $("#from_bank").html('').prop("disabled", true);
            $("#from_account_name").html('<option value="">Select Account Name</option>').prop("disabled", true);
            $("#from_available_balance").val('').prop("disabled", true);
            $("#from_account_number").val('').prop("disabled", true);
            var bnknmid = $(this).val();
            var orgid = $("#from_org").val();
            var acc_type_form = $("#acc_type_form").val();

            if (bnknmid !== "") {
                $("#from_account_name").prop("disabled", false);
                $("#from_bank").html('').prop("disabled", false);
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        bnknmid: bnknmid,
                        orgid: orgid,
                        acc_type_: acc_type_form,
                        type: "bank_names"
                    },
                    success: function(response) {
                        // Fill account name dropdown
                        $("#from_account_name").html(response.accountOptions);

                        // Show the bank name too (if you have a #to_bank dropdown or field)
                        if (response.bankName) {
                            $("#from_bank").html(response.bankName); // for dropdown
                        }
                    }
                });
            }
        });
        $("#from_account_name").change(function() {
            $("#from_available_balance").val('').prop("disabled", true);
            $("#from_account_number").val('').prop("disabled", true);
            var accnm = $(this).val();
            var acc_type_form = $("#acc_type_form").val();
            if (accnm !== "") {
                $("#from_available_balance").prop("disabled", false);
                $("#from_account_number").prop("disabled", false);
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        accnm: accnm,
                        acc_type_: acc_type_form,
                        type: 'accnm'
                    },
                    success: function(response) {
                        $("#from_available_balance").val(response.update_amt);
                        $("#from_account_number").val(response.accntnum);
                    }
                });
            }
        });

        //end from ajax
        // to ajax 
        $("#to_project, #to_subproject, #to_bank,#to_bank_name_details, #to_account_name")
            .prop("disabled", true);
        $("#to_org").change(function() {
            $("#to_project").html('<option value="">Select Project</option>').prop("disabled", true);
            $("#to_subproject").html('<option value="">Select Sub Project</option>').prop("disabled", true);
            $("#acc_type_to").prop('selectedIndex', 0).trigger('change');
            $("#to_bank").html('').prop("disabled", true);
            $("#to_bank_name_details").html('<option value="">Select Bank details name</option>').prop("disabled", true);
            $("#to_account_name").html('').prop("disabled", true);
            $("#to_account_number").val('').prop("disabled", true);
            $("#to_available_balance").val('').prop("disabled", true);
            var orgid = $(this).val();
            if (orgid != "") {
                $("#to_project").prop("disabled", false);
                //$("#to_bank").prop("disabled", false);
                $("#to_bank_name_details").prop("disabled", false);
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
                    data: {
                        orgid: orgid,
                        type: 'orgnm'
                    },
                    type: 'POST',
                    success: function(response) {
                        var rslt = $.trim(response);
                        $("#to_project").html(rslt);
                    }
                });
            }
        });

        $("#acc_type_to").change(function() {
            var acctypeid = $(this).val();
            var orgid = $("#to_org").val();
            if (acctypeid != "" && orgid != '') {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
                    type: "POST",
                    data: {
                        orgid: orgid,
                        actype: acctypeid,
                        type: "bankdetails"
                    },
                    success: function(response) {
                        $("#to_bank_name_details").html($.trim(response));
                    }
                });
            }
        });

        $("#to_project").change(function() {
            $("#to_subproject").html('<option value="">Select Sub Project</option>').prop("disabled", true);
            var prjid = $(this).val();
            if (prjid != "") {
                $("#to_subproject").prop("disabled", false);
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
                    data: {
                        prjid: prjid,
                        type: 'prjid'
                    },
                    type: 'POST',
                    success: function(response) {
                        var rslt = $.trim(response);
                        $("#to_subproject").html(rslt);
                    }
                });
            }
        });
        // $("#to_bank").change(function() {
        //   $("#to_bank_name_details").html('<option value="">Select Bank details name</option>').prop("disabled", true);
        //   var bnkid = $(this).val();
        //   var orgid = $("#to_org").val();
        //   $("#to_account_name").html('').prop("disabled", true);
        //   $("#to_available_balance").val('').prop("disabled", true);
        //   $("#to_account_number").val('').prop("disabled", true);
        //   if (bnkid != "") {
        //     $("#to_bank_name_details").prop("disabled", false);
        //     $.ajax({
        //       url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
        //       data: {
        //         bnkid: bnkid,
        //         orgid: orgid,
        //         type: 'bank_name_details'
        //       },
        //       type: 'POST',
        //       success: function(response) {
        //         var rslt = $.trim(response);
        //         $("#to_bank_name_details").html(rslt);
        //       }
        //     });
        //   }
        // });
        $("#to_bank_name_details").change(function() {
            $("#to_bank").html('').prop("disabled", true);
            $("#to_account_name").html('<option value="">Select Account Name</option>').prop("disabled", true);
            $("#to_available_balance").val('').prop("disabled", true);
            $("#to_account_number").val('').prop("disabled", true);
            var bnknmid = $(this).val();
            var orgid = $("#to_org").val();
            var acc_type_to = $("#acc_type_to").val();
            if (bnknmid !== "") {
                $("#to_account_name").prop("disabled", false);
                $("#to_bank").html('').prop("disabled", false);
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        bnknmid: bnknmid,
                        orgid: orgid,
                        acc_type_: acc_type_to,
                        type: "bank_names"
                    },
                    success: function(response) {
                        // Fill account name dropdown
                        $("#to_account_name").html(response.accountOptions);

                        // Show the bank name too (if you have a #to_bank dropdown or field)
                        if (response.bankName) {
                            $("#to_bank").html(response.bankName); // for dropdown
                        }
                    }
                });
            }
        });
        $("#to_account_name").change(function() {
            $("#to_available_balance").val('').prop("disabled", true);
            $("#to_account_number").val('').prop("disabled", true);
            var accnm = $(this).val();
            var acc_type_to = $("#acc_type_to").val();
            if (accnm !== "") {
                $("#to_available_balance").prop("disabled", false);
                $("#to_account_number").prop("disabled", false);
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        accnm: accnm,
                        acc_type_: acc_type_to,
                        type: 'accnm'
                    },
                    success: function(response) {
                        $("#to_available_balance").val(response.update_amt);
                        $("#to_account_number").val(response.accntnum);
                    }
                });
            }
        });

        // end to ajax
        document.getElementById("transfer_amount").addEventListener("input", function(e) {
            let value = e.target.value;

            // Allow only digits and one decimal point
            if (!/^\d*\.?\d{0,2}$/.test(value)) {
                // Remove last character if invalid
                e.target.value = value.slice(0, -1);
            }
        });
        //
        function numberToWordsIndian(num) {
            const ones = ["", "One", "Two", "Three", "Four", "Five", "Six", "Seven", "Eight", "Nine",
                "Ten", "Eleven", "Twelve", "Thirteen", "Fourteen", "Fifteen", "Sixteen",
                "Seventeen", "Eighteen", "Nineteen"
            ];
            const tens = ["", "", "Twenty", "Thirty", "Forty", "Fifty", "Sixty", "Seventy", "Eighty", "Ninety"];

            function inWords(n) {
                if (n < 20) return ones[n];
                if (n < 100) return tens[Math.floor(n / 10)] + (n % 10 ? " " + ones[n % 10] : "");
                if (n < 1000) return ones[Math.floor(n / 100)] + " Hundred" + (n % 100 ? " " + inWords(n % 100) : "");
                if (n < 100000) return inWords(Math.floor(n / 1000)) + " Thousand" + (n % 1000 ? " " + inWords(n % 1000) : "");
                if (n < 10000000) return inWords(Math.floor(n / 100000)) + " Lakh" + (n % 100000 ? " " + inWords(n % 100000) : "");
                return inWords(Math.floor(n / 10000000)) + " Crore" + (n % 10000000 ? " " + inWords(n % 10000000) : "");
            }

            if (num === 0) return "Zero";

            return inWords(num);
        }

        document.getElementById("transfer_amount").addEventListener("input", function() {
            let amount = this.value.replace(/[^0-9.]/g, ''); // allow numbers and decimal
            let parts = amount.split(".");

            // Limit to 2 decimal places
            if (parts[1]) parts[1] = parts[1].slice(0, 2);
            this.value = parts.join(".");

            let rupees = parseInt(parts[0]) || 0;
            let paise = parseInt(parts[1]) || 0;

            let words = "";
            if (rupees > 0) {
                words += numberToWordsIndian(rupees) + " Rupees";
            }
            if (paise > 0) {
                words += (words ? " and " : "") + numberToWordsIndian(paise) + " Paise";
            }
            if (words) {
                words += " Only";
            }

            document.getElementById("transfer_amount_words").value = words;
        });
        //
        // Submit form
        $("#request_form").on("submit", function(e) {
            e.preventDefault(); // stop default submission

            let isValid = true;
            let errorMsg = "";

            // Example validations (you can add more)
            if ($("#from_org").val() === "") {
                $("#err-from_org").text("Please select From Organization");
                isValid = false;
            } else {
                $("#err-from_org").text("");
            }
            if ($("#from_project").val() === "") {
                $("#err-from_project").text("Please select From Project");
                isValid = false;
            } else {
                $("#err-from_project").text("");
            }
            if ($("#from_subproject").val() === "") {
                $("#err-from_subproject").text("Please select From Sub Project");
                isValid = false;
            } else {
                $("#err-from_subproject").text("");
            }
            // if ($("#from_bank").val() === "") {
            //   $("#err-from_bank").text("Please select From Bank Name");
            //   isValid = false;
            // } else {
            //   $("#err-from_bank").text("");
            // }
            if ($("#acc_type_form").val() === "") {
                $("#err-acc_type_form").text("Please select From Account type");
                isValid = false;
            } else {
                $("#err-acc_type_form").text("");
            }


            if ($("#from_bank_name_details").val() === "") {
                $("#err-from_bank_name_details").text("Please select From Bank Name");
                isValid = false;
            } else {
                $("#err-from_bank_name_details").text("");
            }
            if ($("#from_account_name").val() === "") {
                $("#err-from_account_name").text("Please select From Account Name");
                isValid = false;
            } else {
                $("#err-from_account_name").text("");
            }
            if ($("#from_account_number").val() === "") {
                $("#err-from_account_number").text("Please select From Account Number");
                isValid = false;
            } else {
                $("#err-from_account_number").text("");
            }
            if ($("#from_available_balance").val() === "") {
                $("#err-from_available_balance").text("Please select From Available Balance");
                isValid = false;
            } else {
                $("#err-from_available_balance").text("");
            }
            if ($("#to_org").val() === "") {
                $("#err-to_org").text("Please select To Organization");
                isValid = false;
            } else {
                $("#err-to_org").text("");
            }
            if ($("#to_project").val() === "") {
                $("#err-to_project").text("Please select to Project");
                isValid = false;
            } else {
                $("#err-to_project").text("");
            }
            if ($("#to_subproject").val() === "") {
                $("#err-to_subproject").text("Please select To Sub Project");
                isValid = false;
            } else {
                $("#err-to_subproject").text("");
            }
            // if ($("#to_bank").val() === "") {
            //   $("#err-to_bank").text("Please select To Bank Name");
            //   isValid = false;
            // } else {
            //   $("#err-to_bank").text("");
            // }

            if ($("#acc_type_to").val() === "") {
                $("#err-acc_type_to").text("Please select From Account type");
                isValid = false;
            } else {
                $("#err-acc_type_to").text("");
            }
            if ($("#to_bank_name_details").val() === "") {
                $("#err-to_bank_name_details").text("Please select To Bank Name");
                isValid = false;
            } else {
                $("#err-to_bank_name_details").text("");
            }
            if ($("#to_account_name").val() === "") {
                $("#err-to_account_name").text("Please select To Account Name");
                isValid = false;
            } else {
                $("#err-to_account_name").text("");
            }
            if ($("#to_account_number").val() === "") {
                $("#err-to_account_number").text("Please select To Account Number");
                isValid = false;
            } else {
                $("#err-to_account_number").text("");
            }
            if ($("#to_available_balance").val() === "") {
                $("#err-to_available_balance").text("Please select To Available Balance");
                isValid = false;
            } else {
                $("#err-to_available_balance").text("");
            }
            if ($("#transfer_amount").val() === "") {
                $("#err-transfer-amount").text("Please enter Transfer Amount");
                isValid = false;
            } else {
                $("#err-transfer-amount").text("");
            }

            if ($("#res_prn").val() === "") {
                $("#err-response-person").text("Please select Responsible Person");
                isValid = false;
            } else {
                $("#err-response-person").text("");
            }
            // Validate Attachment File (required + allowed file types)
            let fileInput = $("#attachment_file")[0];
            let allowedExtensions = ["jpg", "jpeg", "png", "gif", "pdf", "xls", "xlsx", "csv"];
            let hasInvalidFile = false;

            if (!fileInput || fileInput.files.length === 0) {
                $("#err-attachment").text("Attachment is required.");
                isValid = false;
            } else {
                for (let i = 0; i < fileInput.files.length; i++) {
                    let ext = fileInput.files[i].name.split('.').pop().toLowerCase();
                    if (!allowedExtensions.includes(ext)) {
                        hasInvalidFile = true;
                        break;
                    }
                }

                if (hasInvalidFile) {
                    $("#err-attachment").text("Only JPG, JPEG, PNG, PDF, XLS, XLSX, CSV files are allowed.");
                    isValid = false;
                } else {
                    $("#err-attachment").text("");
                }
            }

            // Optional: Purpose and Remarks (if required)
            if ($("#purpose_description").val().trim() === "") {
                $("#err-purpose").text("Please enter purpose description");
                isValid = false;
            } else {
                $("#err-purpose").text("");
            }

            if ($("#remarks").val().trim() === "") {
                $("#err-remarks").text("Please enter remarks");
                isValid = false;
            } else {
                $("#err-remarks").text("");
            }
            //Extra Validation: Same Account Not Allowed
            if ($("#from_account_name").val() !== "" && $("#to_account_name").val() !== "" &&
                $("#from_account_name").val() === $("#to_account_name").val()) {
                $("#err-to_account_name").text("From and To accounts cannot be the same.");
                isValid = false;
            }
            let fromBalance = parseFloat($("#from_available_balance").val()) || 0;
            let toBalance = parseFloat($("#to_available_balance").val()) || 0;
            let transferAmountVal = $("#transfer_amount").val().trim();
            let transferAmount = parseFloat(transferAmountVal);
            //Extra Validation: From Balance >= Transfer Amount
            // if (transferAmount > 0 && fromBalance < transferAmount && fromBalance > 0) {
            //   $("#err-from_available_balance").text("Insufficient balance for this transfer amount.");
            //   isValid = false;
            // }
            if (transferAmountVal === "") {
                $("#err-transfer-amount").text("Transfer amount required.");
                isValid = false;
            } else if (isNaN(transferAmount) || transferAmount <= 0) {
                $("#err-transfer-amount").text("Transfer amount must be greater than 0.");
                isValid = false;
            } else {
                $("#err-transfer-amount").text(""); // clear error
            }
            // If validation fails
            if (!isValid) {
                return false;
            }
            // Create FormData object for file upload
            let formData = new FormData(this);
            // Send via AJAX
            $.ajax({
                url: "inbnk_fund_transefer/internal_transfer_process.php",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $("#paysbmt").prop("disabled", true).text("Submitting...");
                },
                success: function(response) {
                    try {
                        let res = JSON.parse(response);
                        if (res.status === "success") {
                            alert("Transfer request submitted successfully!");
                            window.location.href = "inbnk_fund_transefer/my_list.php";
                        } else {
                            alert("Error: " + res.message);
                        }
                    } catch (e) {
                        alert("Unexpected response: " + response);
                    }
                },
                error: function(xhr) {
                    alert("AJAX Error: " + xhr.status + " " + xhr.statusText);
                },
                complete: function() {
                    $("#paysbmt").prop("disabled", false).text("Submit");
                }
            });
        });
    });
</script>