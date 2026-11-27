<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once '../../../new_header.php';
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include_once "../../../erp_reports/all_activity/function.php";
?>
<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $edit_data = mysqli_query($con, "SELECT x.*,x.financer_id as xfinancer,y.* FROM `fin_rxil_financer` x,`fin_rxil_financer_dtls` y WHERE x.id=y.financer_id AND x.`id`=" . $id);

    $edit_value = mysqli_fetch_object($edit_data);
}


function formatDate($date, $format)
{
    return date($format, strtotime($date));
}
//For data update
if (isset($_POST['updatesbmt'])) {

    // Debug output (optional)
    // echo "<pre>"; print_r($_POST); exit;

    mysqli_begin_transaction($con);

    try {
        $id = $_GET['id'];
        $financer = $_POST['financer'];
        $organisation = $_POST['orgnz_id'];

        $check_query = mysqli_query($con, "SELECT * FROM fin_rxil_financer 
                                           WHERE financer_id = '$financer' AND orgnz_id = '$organisation' 
                                           AND status != 6 AND id != '$id'");
        if (mysqli_num_rows($check_query) > 0) {
            echo "<script>alert('This financer is already associated with the selected organization.'); window.history.back();</script>";
            exit;
        }

        $from_date = isset($_POST['from_date']) ? formatDate($_POST['from_date'], 'Y-m-d') : null;
        $to_date = isset($_POST['to_date']) ? formatDate($_POST['to_date'], 'Y-m-d') : null;
        $message = $_POST['description'];
        $total_amount = floatval(str_replace(['₹', ',', ' '], '', $_POST['totalAmount']));
        $created_by = $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');
        $status = 0;
        $stage = 0;
        $ip_addrs = $_SERVER['REMOTE_ADDR'];

        // Update main financer record
        $update_qry = "UPDATE `fin_rxil_financer` 
                       SET `financer_id`='$financer', `orgnz_id`='$organisation', `valid_dt`='$from_date', 
                           `valid_upto`='$to_date', `total_amount`='$total_amount', `created_dt`='$created_on', 
                           `created_by`='$created_by', `status`='$status', `stage_no`='$stage' 
                       WHERE `id` = '$id'";
        if (!mysqli_query($con, $update_qry)) {
            throw new Exception("Error updating fin_rxil_financer: " . mysqli_error($con));
        }

        // Insert history record
        $histry_qry = "INSERT INTO `fin_rxil_financer_histry`(`financer_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`, `ip_addrs`) 
                       VALUES ('$id', '$created_by', '0', '0', '0', '$message', 'Updated', '$created_on', '$ip_addrs')";
        if (!mysqli_query($con, $histry_qry)) {
            throw new Exception("Error inserting into fin_rxil_financer_histry: " . mysqli_error($con));
        }

        // Optional history update (unclear logic)
        $expnmsg_sql = "UPDATE fin_rxil_financer_histry SET app_status = '94' WHERE financer_id = '$id'";
        mysqli_query($con, $expnmsg_sql);

        // Delete old bank details
        $delete_details = "DELETE FROM `fin_rxil_financer_dtls` WHERE `financer_id` = '$id'";
        if (!mysqli_query($con, $delete_details)) {
            throw new Exception("Error deleting old details: " . mysqli_error($con));
        }

        // Insert new bank limits
        foreach ($_POST['bank_id'] as $index => $bank_id) {
            $limit_val = str_replace(['₹', ',', ' '], '', $_POST['limit_val'][$index]);
            $valid_fm = $_POST['valid_fm'][$index];
            $valid_to = $_POST['valid_to'][$index];

            if (!empty($bank_id) && is_numeric($limit_val)) {
                $insert_detail_qry = "INSERT INTO `fin_rxil_financer_dtls`(`financer_id`, `bank_id`, `limit_val`) 
                                      VALUES ('$id', '$bank_id', '$limit_val')";
                if (!mysqli_query($con, $insert_detail_qry)) {
                    throw new Exception("Error inserting bank detail: " . mysqli_error($con));
                }
            }
        }

        // Commit all
        mysqli_commit($con);

        // Approver logic
        $menuurl = "finance/RXIL/financer/mng_financer.php";
        $menuid = getMenuById($con, $menuurl);
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $deptid = getdeptid($con, $sessionid);
        $reqamount = $_POST['totalAmount'];
        $employeeid = getapprover($con, $menuid, $stage, $status, '', '', $deptid, $reqamount, $sessionid, 'fin_rxil_financer_histry', 'financer_id', $id, 'app_status', 'stage_no');

        $status_type = "Updated";
        $notmsg = "Financer Req No " . $id . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'] . " Pending for approval In First Stage";
        saveNotice($con, $id, "Financer Request", '0', "finance/RXIL/financer/financer_view.php?id=$id", $reqamount, $notmsg, $employeeid, $_SESSION['ERP_SESS_ID'], $created_on);

        // All Activity Details Santosh
        $module = "Finance";
        $sub_module = "Bill Discounting";
        $sub_sub_module = "Financer";
        $sub_sub_module2 = "Update Financer";
        $sts_dtls = "Updated"; // put action status details
        $module_dtls = "finance/RXIL/financer/financer_view.php?id=" . $id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_addrs, $sessionid , $sub_sub_module, $sub_sub_module2);
        // End

        echo "<script>alert('Bank Limit No $id updated successfully.'); window.location.replace('mng_financer.php');</script>";
    } catch (Exception $e) {
        mysqli_rollback($con);
        error_log("Error: " . $e->getMessage());
        echo "<script>alert('An error occurred: " . addslashes($e->getMessage()) . "');</script>";
    }
}
?>


<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Update Financer
                    <span class="float-right list_icon mt-1">
                        <a onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form class="form-row" method="POST" enctype="" action="">
                            <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="organization">Financer</label>
                                        <select name="financer" class="form-control select2" id="financer">
                                            <option value="">--Select Financer--</option>
                                            <?php
                                            // $financer_list = mysqli_query($con, "SELECT x.financer_id, x.id, y.lnkwith, y.subtypenm, y.id as sub_id FROM fin_rxil_financer x INNER JOIN fin_grouping_subtype y ON x.financer_id = y.id WHERE y.grptypnm = 3 AND y.mstr_tbl_id = 13 AND x.status=1");

                                            //$financer_list = mysqli_query($con, "SELECT x.financer_id, x.id, y.companynm, y.id as cre_id FROM fin_rxil_financer x INNER JOIN prj_creditor y ON x.financer_id = y.id WHERE y.group_subtype=141");
                                            $financer_list = mysqli_query($con, "SELECT id, companynm, dprtmnt, pan, bilphone FROM prj_creditor WHERE group_subtype=141");

                                            while ($financer = mysqli_fetch_object($financer_list)) { ?>
                                                <option value="<?php echo $financer->id; ?>"
                                                    <?php if ($edit_value->xfinancer == $financer->id) {
                                                        echo "selected";
                                                    } ?>>
                                                    <?php echo htmlspecialchars($financer->companynm) . ' (' . htmlspecialchars($financer->dprtmnt) . ', ' . htmlspecialchars($financer->bilphone) . ', ' . htmlspecialchars($financer->pan) . ')'; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                        <small id="financer_error" style="color: red; display: none;">Please select a financer.</small>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="organization">Organization</label>
                                        <select name="orgnz_id" id="orgnz_id" class="form-control select2">
                                            <option value="">---Select Organisation---</option>
                                            <?php
                                            $organisation_list = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1' ORDER BY `organisation` ASC");

                                            while ($org = mysqli_fetch_object($organisation_list)) { ?>
                                                <option value="<?php echo $org->id; ?>" <?php if ($edit_value->orgnz_id == $org->id) {
                                                                                            echo "selected";
                                                                                        } ?>><?php echo $org->organisation; ?></option>
                                            <?php } ?>
                                        </select>
                                        <small id="organ_error" style="color: red; display: none;">Please select an organisation.</small>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group date">
                                        <label for="valid_dt">Valid From</label>
                                        <div class="form-group">
                                            <input type="text" name="from_date" class="form-control" id="from_date" value="<?php echo isset($edit_value->valid_dt) ? date('d-m-Y', strtotime($edit_value->valid_dt)) : ''; ?>">
                                            <small id="fromdt_error" style="color: red; display: none;">Please select from date.</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group date">
                                        <label for="valid_dt">Valid Upto</label>
                                        <div class="form-group">
                                            <input type="text" name="to_date" class="form-control" id="to_date" value="<?php echo isset($edit_value->valid_upto) ? date('d-m-Y', strtotime($edit_value->valid_upto)) : ''; ?>">
                                            <small id="todt_error" style="color: red; display: none;">Please select to date.</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <h5 class="border-bottom fw-bolder">Bank & Limit Details :</h5>
                                    <div id="field-container">
                                        <!-- Initial Row for Bank and Limit Fields -->
                                        <div class="row bank-limit-row">
                                            <div class="col-lg-3">
                                                <div class="form-group">
                                                    <label for="bank_id">Bank Name</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="form-group">
                                                    <label for="limit">Limit</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="limit">Valid From</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="limit">Valid To</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-primary" onclick="addField()">+</button>
                                                </div>
                                            </div>
                                        </div>

                                        <?php
                                        $qry = mysqli_query($con, "SELECT * FROM fin_rxil_financer_dtls WHERE financer_id=$id");
                                        while ($ftch_req = mysqli_fetch_object($qry)) {
                                        ?>
                                            <div class="row bank-limit-row">
                                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="bank_id[]" class="form-control bank-dropdown select2">
                                                            <!-- <option value="">---Select Bank---</option> -->
                                                            <?php
                                                            $bank_list = mysqli_query($con, "SELECT x.bank_id, y.bankname, y.id AS yid 
                                                                                FROM fin_rxil_financer_dtls x
                                                                                JOIN fin_bankname y ON x.bank_id = y.id WHERE x.id=$ftch_req->id 
                                                                                GROUP BY y.bankname 
                                                                                ORDER BY y.bankname ASC");

                                                            while ($bnk = mysqli_fetch_object($bank_list)) { ?>
                                                                <option value="<?php echo $bnk->yid; ?>" <?php if ($ftch_req->bank_id == $bnk->yid) echo "selected"; ?>>
                                                                    <?php echo $bnk->bankname; ?>
                                                                </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <input type="text" name="limit_val[]" class="form-control limit_val limit-input" value="<?php echo '₹' . number_format($ftch_req->limit_val, 2); ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <input type="text" name="valid_fm[]" class="form-control valid_fm  limit-input" value="" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <input type="text" name="valid_to[]" class="form-control valid_to limit-input" value="" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1">
                                                    <button type="button" class="btn btn-danger" onclick="removeField(this)">&#10006;</button>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <div class="row">
                                                    <div class="col-lg-3">
                                                        <label for="totalAmount">Total Amount</label>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <input type="text" name="totalAmount" id="totalAmount" class="form-control" value="<?php echo '₹' . number_format($edit_value->total_amount, 2); ?>" readonly>
                                                        <small id="total_error" style="color: red; display: none;"></small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                                    <h5 class="border-bottom fw-bolder"></h5>
                                    <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="description">Message :</label>
                                            <textarea name="description" id="description" class="form-control" rows="2"></textarea>
                                            <small id="message_error" style="color: red; display: none;">Please enter your message here...</small>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <input type="submit" name="updatesbmt" id="updatesbmt" class="btn btn-success mr-2" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
                                    </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<script>
    $(function() {
        function initializeDatePicker(selector) {
            $(selector).datetimepicker({
                allowInputToggle: true,
                showClose: true,
                showClear: true,
                showTodayButton: true,
                format: 'DD-MM-YYYY',
                icons: {
                    time: 'fa fa-clock',
                    date: 'fa fa-calendar',
                    up: 'fa fa-chevron-up',
                    down: 'fa fa-chevron-down',
                    previous: 'fa fa-chevron-left',
                    next: 'fa fa-chevron-right',
                    today: 'fa fa-calendar-day',
                    clear: 'fa fa-trash',
                    close: 'fa fa-times'
                },
            });
        }

        initializeDatePicker('#from_date');
        initializeDatePicker('#to_date');

        $('#from_date').on('dp.change', function(e) {
            if (e.date) {
                $('#to_date').data("DateTimePicker").minDate(e.date);
            } else {
                $('#to_date').data("DateTimePicker").minDate(false);
            }
        });

        var toDate = $('#to_date').val();
        if (toDate) {
            var parsedDate = moment(toDate, 'DD-MM-YYYY');
            if (parsedDate.isValid()) {
                $('#to_date').data('DateTimePicker').minDate(parsedDate);
            }
        }
    });

    function blockManualInput(id) {
        document.getElementById(id).addEventListener('keypress', function(event) {
            event.preventDefault(); // Blocks keyboard input
        });

        document.getElementById(id).addEventListener('keydown', function(event) {
            event.preventDefault(); // Blocks arrow keys and other keyboard interactions
        });

        document.getElementById(id).addEventListener('paste', function(event) {
            event.preventDefault(); // Blocks pasting text
        });
    }

    // Apply to both From Date and To Date
    blockManualInput('from_date');
    blockManualInput('to_date');
</script>
<script>
    //let bankIdCounter = 0;

    function addField() {
        const container = document.getElementById('field-container');
        const newRow = document.createElement('div');
        newRow.className = 'row bank-limit-row';

        const rowCount = document.querySelectorAll('.bank-limit-row').length;

        newRow.innerHTML = `
        <div class="col-lg-3">
            <div class="form-group">
                <select name="bank_id[${rowCount}]" class="form-control bank-dropdown select2">
                    <option value="">---Bank---</option>
                </select>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="form-group">
                <input type="text" name="limit_val[${rowCount}]" class="form-control limit_val limit-input" placeholder="Limit in INR format" readonly>
            </div>
            <input type="hidden" name="hid_limit[${rowCount}]" value="" class="form-control">
        </div>
        <div class="col-lg-2">
            <div class="form-group">
                <input type="text" name="valid_fm[${rowCount}]" class="form-control valid_fm limit-input" readonly>
            </div>
        </div>
        <div class="col-lg-2">
            <div class="form-group">
                <input type="text" name="valid_to[${rowCount}]" class="form-control valid_to limit-input" readonly>
            </div>
        </div>
        <div class="col-lg-2">
            <div class="form-group">
                <button type="button" class="btn btn-danger" onclick="removeField(this)">&#10006;</button>
            </div>
        </div>
    `;

        container.appendChild(newRow);

        initializeSelect2(); // Initialize Select2 for the new field
        get_bank($(newRow).find('select')); // Optional: populate bank list
        calculateTotalAmount(); // Optional: recalculate totals
        updateSerialNumbers(); // Update names after new addition
    }

    function removeField(button) {
        const row = button.closest('.bank-limit-row');
        row.remove(); // Remove the clicked row

        updateSerialNumbers(); // Update all names after removal
        calculateTotalAmount(); // Optional: recalculate totals
    }

    function updateSerialNumbers() {
        const rows = document.querySelectorAll('.bank-limit-row');

        rows.forEach((row, index) => {
            row.setAttribute('data-index', index); // Optional: helpful for debugging

            // Bank select
            const bankSelect = row.querySelector('select[name^="bank_id"]');
            if (bankSelect) {
                if ($(bankSelect).hasClass("select2-hidden-accessible")) {
                    $(bankSelect).select2('destroy');
                }

                bankSelect.name = `bank_id[${index}]`;
                $(bankSelect).select2();
            }

            // Limit input
            const limitInput = row.querySelector('input[name^="limit_val"]');
            if (limitInput) limitInput.name = `limit_val[${index}]`;

            const hiddenLimit = row.querySelector('input[name^="hid_limit"]');
            if (hiddenLimit) hiddenLimit.name = `hid_limit[${index}]`;

            // Date fields
            const validFrom = row.querySelector('input[name^="valid_fm"]');
            if (validFrom) validFrom.name = `valid_fm[${index}]`;

            const validTo = row.querySelector('input[name^="valid_to"]');
            if (validTo) validTo.name = `valid_to[${index}]`;
        });
    }

    function initializeSelect2() {
        $('.select2').select2();

        $('select[name^="bank_id"]').change(function() {
            const selectedBank = $(this).val();
            const allBanks = $('select[name^="bank_id"]').map(function() {
                return $(this).val();
            }).get();

            if (selectedBank && allBanks.filter(b => b === selectedBank).length > 1) {
                alert("This bank has already been selected. Please choose another one.");

                // Clear only the relevant fields in the current row
                const currentRow = $(this).closest('.bank-limit-row');
                currentRow.find('select[name^="bank_id"]').val('');
                currentRow.find('input, select').not('[name^="bank_id"]').val(''); // clears other fields in the row

                calculateTotalAmount();
            }
        });
    }

    $("#orgnz_id").change(function() {
        get_bank($('select[name^="bank_id"]'));
        clearSelections();
    });

    function clearSelections() {
        $('.limit_val').each(function() {
            $(this).val('₹ 0.00');
        });
        $('.valid_fm').each(function() {
            $(this).val('0000-00-00');
        });
        $('.valid_to').each(function() {
            $(this).val('0000-00-00');
        });
        $('.bnknm').each(function() {
            $(this).html('<option value="">Select</option>');
            $(this).select2('destroy').select2();
        });

        $('#totalAmount').val('₹ 0.00');
    }

    function get_bank($dropdown) {
        var orgname = $('#orgnz_id').val();
        if (orgname) {
            $.ajax({
                url: "financer_function.php",
                type: "POST",
                data: {
                    orgname: orgname
                },
                dataType: "json",
                success: function(response) {
                    $dropdown.each(function() {
                        var bankDropdown = $(this);
                        bankDropdown.empty();
                        bankDropdown.append('<option value="">--Select Bank--</option>');

                        if (response.length > 0) {
                            response.forEach(function(bank) {
                                bankDropdown.append(
                                    `<option value="${bank.id}">${bank.name}</option>`
                                );
                            });
                        } else {
                            console.error("No bank available for the selected organization.");
                            $('select[name^="bank_id"]').each(function() {
                                $(this).empty().append('<option value="">--No Bank Available--</option>');
                            });
                            setLimitAndTotalToZero($dropdown);
                        }
                    });
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                }
            });
        } else {
            setLimitAndTotalToZero($dropdown);
        }
    }

    $(document).on('change', 'select[name^="bank_id"]', function() {
        get_limit($(this));
    });

    // function get_limit($bankDropdown) {
    //     var bank_nm = $bankDropdown.val();
    //     var organisation = $('select[name="orgnz_id"]').val(); 
    //     if (bank_nm && organisation) {
    //         $.ajax({
    //             url: "financer_function.php",
    //             type: "POST",
    //             data: { bank_nm: bank_nm, organisation: organisation }, // Sending both bank_nm and organisation
    //             dataType: "json",
    //             success: function (response) {
    //                 var $limitField = $bankDropdown.closest('.bank-limit-row').find('input[name^="limit_val"]');
    //                 if (response.limit_val !== undefined) {
    //                     var formattedLimit = formatCurrency(response.limit_val);
    //                     $limitField.val(formattedLimit);
    //                 } else {
    //                     console.warn("No limit found for the selected bank.");
    //                     setLimitAndTotalToZero($bankDropdown);
    //                 }
    //                 calculateTotalAmount();
    //             },
    //             error: function (xhr, status, error) {
    //                 console.error("AJAX Error:", status, error);
    //             }
    //         });
    //     } else {
    //         setLimitAndTotalToZero($bankDropdown);
    //     }
    // }


    function get_limit($bankDropdown) {
        var bank_nm = $bankDropdown.val();
        var organisation = $('select[name="orgnz_id"]').val();

        if (bank_nm && organisation) {
            $.ajax({
                url: "financer_function.php",
                type: "POST",
                data: {
                    bank_nm: bank_nm,
                    organisation: organisation
                },
                dataType: "json",
                success: function(response) {
                    var $row = $bankDropdown.closest('.bank-limit-row');
                    var $limitField = $row.find('input[name^="limit_val"]');
                    var $validFromField = $row.find('input[name^="valid_fm"]');
                    var $validToField = $row.find('input[name^="valid_to"]');

                    if (response.limit_val !== undefined) {
                        var formattedLimit = formatCurrency(response.limit_val);
                        $limitField.val(formattedLimit);
                    } else {
                        console.warn("No limit found for the selected bank.");
                        setLimitAndTotalToZero($bankDropdown);
                    }

                    if (response.valid_fm !== undefined) {
                        $validFromField.val(response.valid_fm);
                    }
                    if (response.valid_to !== undefined) {
                        $validToField.val(response.valid_to);
                    }

                    calculateTotalAmount();
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                }
            });
        } else {
            setLimitAndTotalToZero($bankDropdown);
        }
    }

    $(document).ready(function() {
        $('select.bank-dropdown').each(function() {
            var $this = $(this);
            if ($this.val()) { // If a bank is pre-selected
                get_limit($this);
            }
        });
    });

    function calculateTotalAmount() {
        var total = 0;
        $('input[name^="limit_val"]').each(function() {
            var limit = parseFloat($(this).val().replace(/[^\d.-]/g, '') || 0);
            total += limit;
        });
        console.log("Total Amount: " + total);
        var formattedTotal = formatCurrency(total);
        $('#totalAmount').val(formattedTotal);
    }

    function setLimitAndTotalToZero($dropdown) {
        var $row = $dropdown.closest('.bank-limit-row');
        var $limitField = $row.find('input[name^="limit_val"]');
        var $valid_fm = $row.find('input[name^="valid_fm"]');
        var $valid_to = $row.find('input[name^="valid_to"]');

        $limitField.val(formatCurrency(0));
        $valid_fm.val('0000-00-00');
        $valid_to.val('0000-00-00');

        calculateTotalAmount();
    }


    // Calculate and update total amount based on limit values
    // function calculateTotalAmount() {
    //     var total = 0;
    //     $('input[name="limit_val[]"]').each(function () {
    //         var limit = parseFloat($(this).val().replace(/[^\d.-]/g, '') || 0);
    //         total += limit;
    //     });
    //     console.log("Total Amount: " + total);
    //     var formattedTotal = formatCurrency(total);
    //     $('#totalAmount').val(formattedTotal);
    // }

    function formatCurrency(amount) {
        amount = amount.toString().replace(/[^0-9.-]+/g, '');

        var number = parseFloat(amount);

        if (!isNaN(number)) {
            return number.toLocaleString('en-IN', {
                style: 'currency',
                currency: 'INR'
            });
        } else {
            return '₹0';
        }
    }
    // function formatCurrency(amount) {
    //     return "₹ " + parseFloat(amount).toFixed(2);
    // }
</script>
<script>
    $(document).ready(function() {
        $("#updatesbmt").click(function(event) {
            var financer = $("#financer").val();
            var organisation = $("#orgnz_id").val();
            var from_date = $("#from_date").val();
            var to_date = $("#to_date").val();
            var description = $("#description").val();

            let hasError = false;

            // Validate financer field
            if (!financer) {
                $('#financer_error').show();
                hasError = true;
            } else {
                $('#financer_error').hide();
            }

            // Validate organisation field
            if (!organisation) {
                $('#organ_error').show();
                hasError = true;
            } else {
                $('#organ_error').hide();
            }

            // Validate from_date field
            if (!from_date) {
                $('#fromdt_error').show();
                hasError = true;
            } else {
                $('#fromdt_error').hide();
            }

            // Validate to_date field
            if (!to_date) {
                $('#todt_error').show();
                hasError = true;
            } else {
                $('#todt_error').hide();
            }

            // Validate description field
            if (!description) {
                $('#message_error').show();
                hasError = true;
            } else {
                $('#message_error').hide();
            }

            // Validate all bank dropdowns (including dynamically added ones)
            const bankDropdowns = $('select[name^="bank_id"]');
            bankDropdowns.each(function(index) {
                var dropdown = $(this);
                var bankError = dropdown.siblings('.bank_error'); // Using class instead of ID

                if (!bankError.length) {
                    bankError = $('<small class="bank_error" style="color: red; display: none;">Please select a bank.</small>');
                    dropdown.parent().append(bankError);
                }

                if (!dropdown.val()) {
                    bankError.show();
                    hasError = true;
                } else {
                    bankError.hide();
                }
            });

            // Validate total amount
            const totalAmountEl = document.getElementById('totalAmount');
            const totalError = document.getElementById('total_error');
            let totalAmount = parseFloat((totalAmountEl?.value || "0").replace(/[^0-9.]/g, ""));
            if (totalAmount === 0) {
                totalError.style.display = 'inline';
                totalError.textContent = 'Total amount cannot be 0';
                hasError = true; // Corrected here (was wrongly using isValid)
            } else {
                totalError.style.display = 'none';
            }

            // If there's an error, prevent form submission
            if (hasError) {
                event.preventDefault();
            }
        });
    });
</script>