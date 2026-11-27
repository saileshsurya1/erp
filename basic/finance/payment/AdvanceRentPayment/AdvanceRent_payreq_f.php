<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../new_header.php');
include('../../../approvalmatrixfunction.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$emp_id = getemployeedetails($con, $_SESSION['ERP_SESS_ID']);
if (preg_match('/^(.*?)\((.*?),(.*?),(.*?)\)$/', $emp_id, $matches)) {
    $empcode = trim($matches[3]);
} else {
    $empcode = 'NA';
}

?>

<title> Advance Rent Payment Request </title>
<style>
    /* Ensure table body has a defined height for scrolling */
    @media screen and (max-width: 430px) {
        #wrapper {
            padding-top: 67px;
        }
    }


    .fixed-table-container {
        max-height: 300px;
        overflow-y: auto;
        border: 1px solid #ccc;
    }

    .fixed-table-container table {
        width: 100%;
        border-collapse: collapse;
    }

    .fixed-table-container thead {
        position: sticky;
        top: 0;
        z-index: 2;
    }

    .fixed-table-container th,
    .fixed-table-container td {
        text-align: center;
        /* Horizontal center alignment */
        vertical-align: middle;
        /* Vertical center alignment */
        padding: 10px;
        /* Adds spacing */
        border: 1px solid #ddd;
        /* Optional: Adds border */
    }

    .required-label::after {
        content: " *";
        color: red;
        font-weight: bold;
    }

    .divFildPCl {
        padding-left: 0px !important;
        padding-bottom: 5px;
    }

    .is-invalid {
        border-color: #dc3545 !important;
        background-color: #f8d7da !important;
    }

    .select2-selection.is-invalid {
        border-color: #dc3545 !important;
        background-color: #f8d7da !important;
    }
</style>


<div id="page-wrapper">
    <section class="col-lg-12 top-sec p-1">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center"> Advance Rent Payment Reqeust
                    <span class="float-right list_icon mt-1">
                        <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>

        <!-- Payment Request Panel -->
        <div class="row mb-3">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <form name="request_form" id="request_form" enctype="multipart/form-data" method="post">
                    <div class="panel-body" style="padding:8px !important">
                        <div class="col-lg-12 p-0 m-0">
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="payreqfor" class="required-label">Payment Type</label>
                                <input type="text" id="payreqfor" name="payreqfor" class="form-control" value="Advance Rent" readonly>
                                <small class="text-danger error-msg" id="err-payreqfor"></small>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="orgNameId" class="required-label">Organisation Name</label>
                                <select class="form-control select2" name="OrgNmid" id="OrgNmid">
                                    <option value="">--- Select Organisation ---</option>
                                    <?php
                                    $orgqr = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `status`='1' AND `id`!='$orgid' ORDER BY `organisation` ASC");
                                    while ($fthorg = mysqli_fetch_object($orgqr)) {
                                        echo "<option value='" . $fthorg->id . "'>" . $fthorg->organisation . "</option>";
                                    }
                                    ?>
                                </select>
                                <small class="text-danger error-msg" id="err-OrgNmid"></small>
                            </div>

                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="RentVendor" class="required-label">Rent Vendor Name</label>
                                <select name="RentVendor" class="form-control select2" id="RentVendor">
                                    <option value="">--Select--</option>
                                    <?php $rnt_type = mysqli_query($con, "SELECT id,companynm FROM prj_creditor f WHERE group_subtype = '73' AND cred_status='1' AND status='1' ");
                                    while ($typ_ftch = mysqli_fetch_object($rnt_type)) {
                                        echo "<option value='" . $typ_ftch->id . "'>" . $typ_ftch->companynm . "</option>";
                                    } ?>
                                </select>
                                <small class="text-danger error-msg" id="err-RentVendor"></small>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="year" class="required-label">Payment Year</label>
                                <select name="year" class="form-control select2" id="year">
                                    <option value="">--Select--</option>
                                    <script type="text/javascript">
                                        var currentYear = new Date().getFullYear();
                                    
                                        for (var i = currentYear; i <= currentYear + 20; i++) {
                                            $('#year').append(
                                                $('<option />').val(i).text(i)
                                            );
                                        }
                                    </script>
                                </select>
                                <small class="text-danger error-msg" id="err-year"></small>
                            </div>
                        </div>

                        <div class="col-lg-12 p-0 m-0">
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="rntType" class="required-label">Rent Type</label>
                                <select name="rntType" class="form-control select2" id="rntType">
                                    <option value="">---Select---</option>
                                    <?php $rnt_type = mysqli_query($con, "SELECT DISTINCT `rent_type` FROM `rent_approval` WHERE `status` = '1'");
                                    while ($typ_ftch = mysqli_fetch_object($rnt_type)) {
                                        echo "<option value='" . $typ_ftch->rent_type . "'>" . $typ_ftch->rent_type . "</option>";
                                    } ?>
                                </select>
                                <small class="text-danger error-msg" id="err-rntType"></small>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="rntPrpse" class="required-label">Rent Purpose</label>
                                <select name="RntPurpose" class="form-control select2" id="RntPurpose">
                                    <option value="">---Select---</option>
                                    <?php $rnt_pr = mysqli_query($con, "SELECT DISTINCT `purpose` FROM `rent_approval` WHERE `status` = '1'");
                                    while ($pr_ftch = mysqli_fetch_object($rnt_pr)) {
                                        echo "<option value='" . $pr_ftch->purpose . "'>" . $pr_ftch->purpose . "</option>";
                                    } ?>
                                </select>
                                <small class="text-danger error-msg" id="err-RntPurpose"></small>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="prjName" class="">Project Name</label>
                                <select name="prjName" class="form-control select2" id="prjName">
                                    <option value="">---Select---</option>
                                    <?php $rnt_pr = mysqli_query($con, "SELECT `pname`, id FROM `prj_project` WHERE `status` = '1'");
                                    while ($pr_ftch = mysqli_fetch_object($rnt_pr)) {
                                        echo "<option value='" . $pr_ftch->id . "'>" . $pr_ftch->pname . "</option>";
                                    } ?>
                                </select>
                                <small class="text-danger error-msg" id="err-prjName"></small>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="attachments" class="required-label">Attachment (PDF, Images, Word, Excel)</label>
                                <input type="file" name="attachments[]" id="attachments" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.doc,.docx">
                                <small class="text-danger error-msg" id="err-attachments"></small>
                            </div>

                        </div>
                        <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12 divFildPCl">
                            <div class="table-responsive fixed-table-container mt-3" id="rent-details-output" style="max-height:512px!important;">
                                <table class="table table-bordered table-fixed thead" style="margin-bottom: 0px;">
                                    <thead>
                                        <tr>
                                            <th class="bg-dark">✔</th>
                                            <th class="bg-dark">Rent Code</th>
                                            <th class="bg-dark">Rent EMI Code</th>
                                            <th class="bg-dark">Rent Month</th>
                                            <th class="bg-dark">Project</th>
                                            <th class="bg-dark">Sub Project</th>
                                            <th class="bg-dark">EMI Amount</th>
                                            <th class="bg-dark">Paid Amount</th>
                                            <th class="bg-dark">In-process Amount</th>
                                            <th class="bg-dark">Balance</th>
                                            <th class="bg-dark">Payment Option</th>
                                            <th class="bg-dark">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody id="table-tbody">
                                        <tr id="empty-row">
                                            <td colspan="13" class="text-danger fw-bolder text-center"> Please select all the fields above to see the Rent EMI Payment Details </td>
                                        </tr>
                                    </tbody>


                                    <tfoot class="tfootStick bg-dark">
                                        <tr>
                                            <th colspan="10" class="text-end">
                                                <small class="required-label text-danger">In above There is only Pending EMI are Present</small><br>
                                                <strong>Grand Total</strong>
                                            </th>
                                            <th colspan="3" class="text-end">
                                                <div class="input-group">
                                                    <span class="input-group-addon" id="grand_totalsIGN">₹</span>
                                                    <input type="text" id="grand_total" name="grand_total" class="form-control text-danger" readonly>
                                                </div>
                                            </th>
                                        </tr>
                                    </tfoot>
                                </table>
                                <small class="text-danger error-msg" id="err-grand_total" style="text-align:right;display:block"></small>
                            </div>
                        </div>

                        <div class="col-lg-10 divFildPCl">
                            <label for="reqmsg" class="required-label">Message</label>
                            <textarea name="reqmsg" id="reqmsg" class="form-control"
                                placeholder="Enter your message"></textarea>
                            <small class="text-danger error-msg" id="err-reqmsg"></small>
                        </div>
                        <div class="col-lg-2 divFildPCl">
                            <button type="submit" class="btn btn-primary w-100" id="submitBtn" style="margin-top: 20px;">Submit</button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
        <div id="Loader"></div>
        <div class="modal fade" id="ajaxBreakdownModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalCenterTitle">Total In-Process Breakdown</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" id="breakdownModalBody">
                        ...
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="myModal69" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title" id="modal69Title">Breakdown Details</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body bg-light" id="modal69Body">
                        <div class="text-center p-4">
                            <div class="spinner-border text-primary" role="status"></div>
                            <p class="mt-2">Fetching records...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Validation and Navigate Back and Form submission -->
<script>
    function navigateBack(event) {
        if (event) event.preventDefault();
        let parentReloaded = false;
        // Try reloading the opener
        if (window.opener && !window.opener.closed) {
            try {
                window.opener.location.reload(true);
                parentReloaded = true;
            } catch (e) {
                console.warn("Could not access or reload opener:", e);
            }
        }

        if (parentReloaded) {
            window.close(); // Only close if reload succeeded
        } else {
            setTimeout(function() {
                if (!window.closed) {
                    var previousPageURLs = sessionStorage.getItem('previousPageURLadvnceRentPay');
                    if (previousPageURLs) {
                        window.location.href = previousPageURLs;
                    } else {
                        <?php
                        $jsCommand = "";
                        if ($previous == 'lst1') {
                            $jsCommand = "window.location.href = 'myAdvanceRentRequest.php';";
                        } else if ($previous == 'lst2') {
                            $jsCommand = "window.location.href = 'allAdvanceRent_payRequest.php';";
                        } else if ($previous == 'lst3') {
                            $jsCommand = "window.location.href = 'pendingAdvanceRent_payRequest.php';";
                        } else if ($previous == 'noti') {
                            $jsCommand = "history.back();";
                        } else {
                            $jsCommand = "window.location.href = 'myAdvanceRentRequest.php';";
                        }
                        echo $jsCommand;
                        ?>
                    }
                }
            }, 500); // Give browser some time before fallback
        }
    }



    $(document).ready(function() {
        $('.select2').select2();

        $('#backButton').on('click', navigateBack);
        document.addEventListener('contextmenu', function(e) {
            // alert('Right Cliks Not Allowed')
            e.preventDefault();
        });

        $('#reqAmnt').on('blur', function() {
            const val = $(this).val().trim();

            if (val === '' || isNaN(val) || parseFloat(val) < 0) {
                $(this).addClass('is-invalid');
                $(this).val(''); // Auto-clear invalid value
                $("#err-reqAmnt").text(`You have entered an invalid number: ${val}`);
            } else {
                $(this).removeClass('is-invalid');
                $("#err-reqAmnt").text('');
            }
        });


        let formSubmitted = false;

        $('#request_form').on('submit', function(e) {
            e.preventDefault();
            if (formSubmitted) return; // Prevent duplicate submission

            let isValid = true;

            const requiredFields = ['OrgNmid', 'year', 'RentVendor', 'rntType', 'RntPurpose', 'attachments', 'reqmsg', 'grand_total'];

            requiredFields.forEach(id => {
                const field = $('#' + id);
                const val = field.val()?.trim();
                const errMsg = $('#err-' + id);

                const isInvalidAmount = field.attr('name')?.toLowerCase().includes('grand_total') && (isNaN(val) || parseFloat(val) < 0);
                const isEmpty = val === '' || val === null;

                if (isEmpty || isInvalidAmount) {
                    isValid = false;
                    errMsg.text('This field is required and must be valid.');
                    field.addClass('is-invalid');

                    if (field.hasClass('select2')) {
                        field.next('.select2-container').find('.select2-selection').addClass('is-invalid');
                    }

                    setTimeout(() => {
                        errMsg.text('');
                        field.removeClass('is-invalid');
                        if (field.hasClass('select2')) {
                            field.next('.select2-container').find('.select2-selection').removeClass('is-invalid');
                        }
                    }, 5000);
                }
            });

            // Table row validation for payment amounts
            $('#table-tbody tr').each(function() {
                const checkbox = $(this).find('.row-check');
                const paymentAmountField = $(this).find('.payment-amount');
                const amountVal = parseFloat(paymentAmountField.val().trim());
                const EmiCodeId = $(this).data('id');
                const errMsg = $('#err-payment-amount-' + EmiCodeId);

                // Check if checkbox is checked and payment amount is provided and greater than zero
                if (checkbox.is(':checked')) {
                    if (amountVal == 0 || amountVal == '') {
                        isValid = false;
                        errMsg.text('Payment amount must be greater than 0.');
                        paymentAmountField.addClass('is-invalid');
                    } else if (isNaN(amountVal) || amountVal <= 0) {
                        isValid = false;
                        errMsg.text('Payment amount must be greater than 0.');
                        paymentAmountField.addClass('is-invalid');
                    } else {
                        errMsg.text('');
                        paymentAmountField.removeClass('is-invalid');
                    }
                }
            });

            // Validate attachments
            if (!validateAttachments()) {
                isValid = false;
            }

            // Validate grand_total amount > 0
            const grand_total = parseFloat($('#grand_total').val());
            if (isNaN(grand_total) || grand_total <= 0) {
                isValid = false;
                const field = $('#grand_totalsIGN');
                $('#err-grand_total').text('Requested amount must be greater than 0.');
                field.addClass('is-invalid');
                setTimeout(() => {
                    $('#err-grand_total').text('');
                    field.removeClass('is-invalid');
                }, 5000);
            }


            if (isValid) {
                formSubmitted = true;
                $('#paysbmt').prop('disabled', true); // disable submit button

                const formData = new FormData(this);
                formData.append('formType', 'NewPayEntry');
                formData.append('Rent_pay_type', '1');
                formData.append('empcode', "<?php echo $empcode ?>");
                // AJAX submission
                $.ajax({
                    url: '<?php echo SITE_URL; ?>/basic/finance/payment/AdvanceRentPayment/SubmissionHendling.php', // Replace with your actual PHP handler
                    method: 'POST',
                    data: formData,
                    processData: false, // Important!
                    contentType: false, // Important!
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>');
                    },
                    success: function(response) {
                        setTimeout(function() {
                            $("#Loader").html('');
                        }, 1500);
                        var msg = response.message;
                        console.log(msg)
                        try {
                            response = JSON.parse(response); // Parse JSON response safely
                        } catch (e) {
                            console.error("Invalid JSON response:", response);
                            Swal.fire({
                                position: "top",
                                icon: "error",
                                title: `Unexpected response from server : ${response}`,
                                showConfirmButton: true
                            }); // Refresh on invalid response
                            return;
                        }

                        var msg = response.message;
                        if (response.status === 'success') {
                            Swal.fire({
                                position: "top",
                                icon: "success",
                                title: msg,
                                showConfirmButton: true,
                                timer: 5000
                            }).then(() => navigateBack()); // Redirect on success

                        } else if (response.status === 'error') {
                            Swal.fire({
                                position: "top",
                                icon: "warning",
                                title: msg,
                                showConfirmButton: true,
                                timer: 5000
                            }).then(() => navigateBack()); // Refresh on error

                            console.log("Server Error Message:", response.errLog);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error submitting form:", xhr.responseText);
                        Swal.fire({
                            position: "top",
                            icon: "error",
                            title: "There was an error submitting the form. Please try again.",
                            showConfirmButton: true
                        }).then(() => navigateBack()); // Refresh on AJAX error
                    }
                });
            }

        });


    });

    function validateAttachments() {
        const files = $('#attachments')[0].files;
        const allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'xls', 'xlsx', 'doc', 'docx'];
        const maxTotalSize = 8 * 1024 * 1024; // 8MB

        let totalSize = 0;
        let isValid = true;
        let errorMsg = "";

        if (files.length === 0) {
            errorMsg = "At least one attachment is required.";
            isValid = false;
        } else {
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const ext = file.name.split('.').pop().toLowerCase();

                if (!allowedExtensions.includes(ext)) {
                    errorMsg = "Invalid file type: " + file.name;
                    isValid = false;
                    break;
                }

                totalSize += file.size;
            }

            if (isValid && totalSize > maxTotalSize) {
                errorMsg = "Total attachment size must not exceed 8MB.";
                isValid = false;
            }
        }

        if (!isValid) {
            $('#err-attachments').text(errorMsg);
            $('#attachments').addClass('is-invalid');
            setTimeout(() => {
                $('#err-attachments').text('');
                $('#attachments').removeClass('is-invalid');
            }, 5000);

        } else {
            $('#err-attachments').text("");
            $('#attachments').removeClass('is-invalid');
        }

        return isValid;
    }
</script>

<!-- Dynamicly call script -->
<script>
    $(document).ready(function() {
        $('#paysbmt').hide();
        $(document).on('change', '#OrgNmid, #year, #RentVendor, #rntType, #RntPurpose, #prjName', function() {

            var org = $('#OrgNmid').val();
            var year = $('#year').val();
            var RentVendor = $('#RentVendor').val();
            var type = $('#rntType').val();
            var purp = $('#RntPurpose').val();
            var prjName = $('#prjName').val();

            if (!org || !year || !RentVendor || !type || !purp) {
                $('#table-tbody').html(`<tr id="empty-row"><td colspan="13" class="text-danger fw-bolder text-center">Please select all the fields above to see the Rent EMI Payment Details </td></tr>`);
                calculateGrandTotal();
                return;
            }
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/NewrentPayment/getRentEmiDetails.php",
                type: 'POST',
                data: {
                    action: 'getRentEmiDetails',
                    payType: 'AdvanceRentpay',
                    OrgNmid: org,
                    year: year,
                    RentVendor: RentVendor,
                    rntType: type,
                    RntPurpose: purp,
                    projectId: prjName
                },
                beforeSend: function() {
                    $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(response) {

                    $("#Loader").html('');
                    $("#empty-row").remove();

                    // IMPORTANT: this keeps all rows
                    $('#table-tbody').empty().append($.trim(response));
                    calculateGrandTotal();
                    $('#paysbmt').show();
                }
            });

        });


        $(document).on('change', '.row-check', function() {

            let id = $(this).data('id');
            let isChecked = this.checked;

            $('input[name="payments[' + id + '][option]"]')
                .prop('disabled', !isChecked)
                .prop('checked', false);

            $('input[name="payments[' + id + '][amount]"]')
                .val('')
                .prop('readonly', true);

            calculateGrandTotal();
        });

        $(document).on('change', '.payment-option', function() {

            let id = $(this).data('id');
            let row = $('tr[data-id="' + id + '"]');
            let balance = parseFloat(row.find('.rent-amount-balance').data('full')) || 0;

            if (this.value === 'full') {
                row.find('.payment-amount').val(balance.toFixed(2)).prop('readonly', true);
            } else {
                row.find('.payment-amount').val('').prop('readonly', false);
            }

            calculateGrandTotal();
        });

        $(document).on('input blur', '.payment-amount', function() {
            calculateGrandTotal();
        });


        function calculateGrandTotal() {
            let total = 0;
            let items = $('.payment-amount');

            if (items.length === 0) {
                $('#grand_total').val('0.00');
                return;
            }

            items.each(function() {
                let val = parseFloat($(this).val());
                if (!isNaN(val)) {
                    total += val;
                }
            });

            $('#grand_total').val(total.toFixed(2));
        }

        $(document).on('blur', '.payment-amount', function() {
            let $input = $(this);
            let rawVal = $input.val();

            // Allow only digits and one decimal point
            rawVal = rawVal.replace(/[^0-9.]/g, '');

            // Remove extra decimal points
            const parts = rawVal.split('.');
            if (parts.length > 2) {
                rawVal = parts[0] + '.' + parts.slice(1).join('');
            }
            // Remove leading zeros (but keep 0.12 type)
            rawVal = rawVal.replace(/^0+(?!\.)/, '');

            // Prepend 0 if starts with '.'
            if (rawVal.startsWith('.')) {
                rawVal = '0' + rawVal;
            }
            let val = parseFloat(rawVal);
            const id = $input.data('id');
            const maxAmount = parseFloat($('tr[data-id="' + id + '"] .rent-amount-balance').data('full'));

            // Handle invalid or negative input
            if (isNaN(val) || val < 0) {
                $input.val('');
            } else if (val > maxAmount) {
                $input.val(maxAmount.toFixed(2));
            } else {
                $input.val(val.toFixed(2));
            }

            calculateGrandTotal(); // Recalculate total if needed
        });

        $(document).on('click', '.view-breakdown-btn', function() {

            let owner_id = $(this).data('owner');
            let rent_emi_code = $(this).data('emicode');
            let rent_emi_id = $(this).data('emiid');
            let edit_id = $(this).data('editid');

            // Show the modal instantly with a loading spinner
            $('#breakdownModalBody').html('<div class="text-center p-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Fetching Breakdown...</p></div>');
            $('#ajaxBreakdownModal').modal('show');

            // Call the backend
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/reverseMaping/getDtlsRentCodeWiseReport.php",
                type: 'POST',
                data: {
                    action: 'getInProcessBreakdown',
                    owner_id: owner_id,
                    rent_emi_code: rent_emi_code,
                    rent_emi_id: rent_emi_id,
                    edit_id: edit_id
                },
                beforeSend: function() {
                    $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(response) {
                    // Inject the beautiful accordion HTML into the modal body
                    $('#breakdownModalBody').html(response);
                    $("#Loader").html('');
                },
                error: function() {
                    $('#breakdownModalBody').html('<div class="alert alert-danger">Failed to fetch data from the server.</div>');
                }
            });
        });

    })
</script>
<script>
    // The onClick function attached to your table rows
    function DetailsViewofThisRent(owner_id, title, type, rent_emi_code) {

        // Update Modal Title
        $('#modal69Title').text(title + ' (Code: ' + rent_emi_code + ')');

        // Show loading state
        $('#modal69Body').html('<div class="text-center p-4"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Fetching records...</p></div>');

        // Make the optimized AJAX Call
        $.ajax({
            url: '<?php echo SITE_URL; ?>/basic/finance/reverseMaping/getDtlsRentCodeWiseReport.php', // UPDATE THIS to your backend PHP file path
            type: 'POST',
            data: {
                action: 'getSpecificBreakdownDetails',
                owner_id: owner_id,
                rent_emi_code: rent_emi_code,
                type: type
            },
            success: function(response) {
                $('#modal69Body').html(response);
            },
            error: function() {
                $('#modal69Body').html('<div class="alert alert-danger">Failed to fetch data from the server.</div>');
            }
        });
    }
</script>