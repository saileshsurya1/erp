<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
date_default_timezone_set('Asia/Kolkata');
$datetime = date('Y-m-d H:i:s');
require_once '../../../new_header.php';
include_once "../../../erp_reports/all_activity/function.php";
?>
<title>Add Transport Credit Limit : Suryam Group</title>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<style>
    #page-wrapper {

        padding: 40px 15px 0px 15px;

    }

    .required-label::after {
        content: " *";
        color: red;
        font-weight: bold;
    }

    .divFildPCl {
        padding-bottom: 10px;
    }

    .is-invalid {
        border-color: #dc3545 !important;
        background-color: #f8d7da !important;
    }

    .select2-selection.is-invalid {
        border-color: #dc3545 !important;
        background-color: #f8d7da !important;
    }

    .textb {
        color: blue;
        font-weight: bold;
    }

    .amount-words {
        font-size: 11px;
        color: #0d6efd;
        font-weight: 600;
        margin-top: 3px;
        min-height: 16px;
    }
</style>
<div id="page-wrapper">
    <section class="top-sec">

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <section class="top-sec mb-4">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 mt-0">
                        <h4 class="alert-success fw-bolder p-3 text-center"><?php if (isset($_GET['id'])) {
                                                                                echo "Update Transport Credit Limit ";
                                                                            } else {
                                                                                echo "Add Transport Credit Limit ";
                                                                            } ?>
                            <span class="float-right list_icon">
                                <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                            </span>
                        </h4>
                    </div>
                </section>
                <div class="panel panel-default">

                    <div class="panel-body">



                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                            <form name="trns_crdt_lmt_Form" method="POST" enctype="multipart/form-data" id="trns_crdt_lmt_Form">
                                <div class="row">
                                    <div class="col-lg-3 col-sm-6 divFildPCl">
                                        <label class="required-label">Transporter Name</label>
                                        <select class="form-control select2" name="trns_crdt_lmt_reqfor" id="trns_crdt_lmt_reqfor" required>
                                            <option value="">--- Select ---</option>
                                            <?php
                                            $sql = "SELECT DISTINCT id,transport_name FROM prj_transport WHERE status = '1' AND unique_id != ''  ORDER BY transport_name ASC";

                                            $res = mysqli_query($con, $sql);
                                            while ($row = mysqli_fetch_assoc($res)) {
                                                echo '<option value="' . htmlspecialchars($row['id']) . '">'
                                                    . htmlspecialchars($row['transport_name']) .
                                                    '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 divFildPCl">
                                        <label class="required-label">From Date</label>
                                        <input type="date" class="form-control" id="from_date" name="from_date" min="<?php echo date('Y-m-d'); ?>" onkeydown="return false">
                                    </div>
                                    <div class="col-lg-3 col-sm-6 divFildPCl">
                                        <label class="required-label">Expiry Date</label>
                                        <input type="date" class="form-control" id="exp_date" name="exp_date" onkeydown="return false">
                                    </div>
                                    <div class="col-lg-3 col-sm-6 divFildPCl">
                                        <label class="required-label">Request Amount</label>
                                        <input type="text" inputmode="decimal" class="form-control" id="reqAmnt" name="reqAmnt" value="" placeholder="0.00" autocomplete="off">
                                        <div class="amount-words" id="amountWords"></div>
                                    </div>
                                    <div class="col-lg-6 col-sm-6 divFildPCl">
                                        <label class="required-label">Message</label>
                                        <textarea type="text" class="form-control" id="msg" name="message"></textarea>
                                        <input type="hidden" id="org_id" name="org_id">
                                        <input type="hidden" id="prj_id" name="prj_id">
                                        <input type="hidden" id="sub_id" name="subprj_id">
                                        <input type="hidden" name="request_by" id="request_by" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>">
                                        <input type="hidden" name="request_date" id="request_date" value="<?php echo date('Y-m-d'); ?>">
                                    </div>

                                    <div class="col-lg-6 col-sm-6">
                                        <input type="submit" name="sbmt" id="paysbmt" value="SUBMIT" class="btn btn-success mr-2" style="float:right; margin-top:30px;">
                                    </div>


                                </div>
                            </form>

                        </div>

                    </div>
                </div>
            </div>
        </div>

    </section>
</div>

<!-- /#page-wrapper -->

<?php require_once('../../../new_footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Select 2 and numeric type validation -->
<script>
    $(document).ready(function() {
        
    $('.select2').select2();
        
        let request_by = $('#request_by').val();
        //alert(request_by);
        if (!request_by) return;
        if (request_by) {
            $.ajax({
                url: "check_duplicate_credit_limit.php",
                type: "POST",
                data: {
                    request_by: request_by,
                },
                dataType: "json",
                success: function(response) {
                    if (response) {
                        $('#org_id').val(response.org_nm);
                        $('#prj_id').val(response.prj_id);
                        $('#sub_id').val(response.subprj_id);
                    } else {
                        $('#org_id').val('');
                        $('#prj_id').val('');
                        $('#sub_id').val('');
                    }
                }
            });
        }
    });

    function updateAmountWords(val) {
        let n = parseFloat(val);
        if (!isNaN(n) && n > 0) {
            $('#amountWords').text('₹ ' + n.toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }));
        } else {
            $('#amountWords').text('');
        }
    }

    // Pre-fill on page load (edit mode)
    updateAmountWords($('#reqAmnt').val());

    $('#reqAmnt').on('input', function() {
        let val = this.value.replace(/[^0-9.]/g, '');
        let parts = val.split('.');
        if (parts.length > 2) {
            val = parts[0] + '.' + parts.slice(1).join('');
        }
        if (parts[1] !== undefined && parts[1].length > 2) {
            val = parts[0] + '.' + parts[1].substring(0, 2);
        }
        this.value = val;
        updateAmountWords(val);
    });
</script>
<!-- Select 2 and numeric type validation -->
<!-- Form Validation -->
<script>
    function validateTransportCreditForm() {

        let isValid = true;
        $('.is-invalid').removeClass('is-invalid');

        function invalidate(el) {
            if (el.hasClass('select2')) {
                el.next('.select2-container')
                    .find('.select2-selection')
                    .addClass('is-invalid');
            } else {
                el.addClass('is-invalid');
            }
            isValid = false;
        }

        let transporter = $('#trns_crdt_lmt_reqfor').val();
        let fromDate = $('#from_date').val();
        let expDate = $('#exp_date').val();
        let reqAmount = parseFloat($('#reqAmnt').val());
        let msg = $('#msg').val();

        /* REQUIRED CHECK */
        if (!transporter) invalidate($('#trns_crdt_lmt_reqfor'));
        if (!fromDate) invalidate($('#from_date'));
        if (!expDate) invalidate($('#exp_date'));
        if (!$('textarea[name="message"]').val()) invalidate($('textarea[name="message"]'));
        if (isNaN(reqAmount) || reqAmount === '') invalidate($('#reqAmnt'));

        if (!isValid) {
            Swal.fire('Validation Error', 'Please fill all required fields.', 'warning');
            return false;
        }

        /* DATE VALIDATION */

        let today = new Date();
        today.setHours(0, 0, 0, 0);
        let from = new Date(fromDate);

        // From date cannot be before today
        if (from < today) {
            invalidate($('#from_date'));
            Swal.fire('Invalid Date', 'From Date cannot be before today.', 'warning');
            return false;
        }

        // Expiry must be greater than From date
        if (expDate <= fromDate) {
            invalidate($('#exp_date'));
            Swal.fire('Invalid Date', 'Expiry Date must be greater than From Date.', 'warning');
            return false;
        }

        /* AMOUNT VALIDATION */

        if (!isNaN(reqAmount) && reqAmount <= 0) {
            invalidate($('#reqAmnt'));
            Swal.fire('Invalid Amount', 'Request amount must be greater than zero.', 'warning');
            return false;
        }

        return true;
    }
</script>
<!-- Form Validation -->
<!-- Remove danger alert -->
<script>
    $(document).on('change input', 'select, input, textarea', function() {
        $(this).removeClass('is-invalid');
        if ($(this).hasClass('select2')) {
            $(this).next('.select2-container').find('.select2-selection').removeClass('is-invalid');
        }
    });


    $(document).on('select2:select', '.select2', function() {
        $(this).next('.select2-container').find('.select2-selection').removeClass('is-invalid');
    });
</script>
<!-- Remove danger alert -->
<!-- Form Submission -->
<script>
    $(document).ready(function() {

        // Submit button click
        $('#paysbmt').on('click', function(e) {
            e.preventDefault();

            // Step 1: validation
            if (!validateTransportCreditForm()) {
                return false;
            }

            // Step 2: confirmation
            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you want to submit this Transport Credit Limit Request?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Submit',
                cancelButtonText: 'No, Go Back',
                reverseButtons: true
            }).then((result) => {

                if (result.isConfirmed) {

                    // ✅ Correct form ID
                    var form = $('#trns_crdt_lmt_Form');
                    var formData = new FormData(form[0]);

                    $.ajax({
                        url: "submit_creditLimit.php",
                        type: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        dataType: 'json',
                        beforeSend: function() {
                            $('#paysbmt').prop('disabled', true);
                        },
                        success: function(res) {
                            $('#paysbmt').prop('disabled', false);

                            if (res.status === 'success') {
                                Swal.fire({
                                    title: 'Success',
                                    text: res.message,
                                    icon: 'success',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    window.location.href =
                                        "TransportCrList.php?page_type=mylist";
                                });
                            } else {
                                Swal.fire('Error', res.message, 'error');
                            }
                        },
                        error: function(xhr) {
                            $('#paysbmt').prop('disabled', false);
                            Swal.fire('AJAX Error', xhr.responseText, 'error');
                        }
                    });

                }
            });
        });

    });
</script>
<!-- Form Submission -->

<!-- Date With Transporter validation -->

<script>
    let duplicateFound = false;
    $(document).ready(function() {
        $('#from_date').on('change', function() {
            let fromDate = $(this).val();
            $('#exp_date').attr('min', fromDate);
            $('#exp_date').val(''); // reset expiry if from changes
        });

        $('#exp_date').on('change', function() {

            let transport_id = $('#trns_crdt_lmt_reqfor').val();
            let fromdt = $('#from_date').val();
            let expdt = $('#exp_date').val();

            if (!transport_id || !fromdt || !expdt) return;

            $.ajax({
                url: "check_duplicate_credit_limit.php",
                type: "POST",
                data: {
                    transport_id: transport_id,
                    fromdt: fromdt,
                    expdt: expdt
                },
                dataType: "json",
                success: function(response) {

                    if (response.exists) {

                        $('#exp_date').addClass('is-invalid');

                        Swal.fire({
                            icon: 'error',
                            title: 'Duplicate Credit Limit',
                            text: response.message
                        });

                    } else {
                        $('#exp_date').removeClass('is-invalid');
                    }
                }
            });

        });


    });
</script>

<!-- Date With Transporter validation -->