<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../new_header.php');


$sessionid = $_SESSION['ERP_SESS_ID'];
?>

<title>Debit to PO Payment</title>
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
                <h4 class="alert-success p-3 fw-bolder text-center"> Direct Debit Payment to PO
                    <span class="float-right list_icon mt-1">
                        <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>

        <!-- Payment Request Panel -->
        <div class="row mb-3">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <form name="directPaymentForm" id="directPOForm" enctype="multipart/form-data" method="post">
                    <div class="panel-body" style="padding:8px !important">
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="payType" class="required-label">Payment Type</label>
                            <input type="text" id="payType" name="payType" class="form-control" value="Debit to PO"
                                readonly>
                            <small class="text-danger error-msg" id="err-payType"></small>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="suplrNm" class="required-label">Supplier Name</label>
                            <select name="prtclrNm" id="suplrNm" class="form-control select2">
                                <option value="">Select Supplier</option>
                                <?php
                                $supquery = mysqli_query($con, "SELECT a.id,a.supplier_name FROM prj_supplier a WHERE sup_status='1' AND a.id IS NOT NULL ORDER BY a.supplier_name ASC");
                                while ($res = mysqli_fetch_object($supquery)) {
                                    echo '<option value="' . $res->id . '">' . $res->supplier_name . '</option>';
                                }
                                ?>
                            </select>
                            <small class="text-danger error-msg" id="err-suplrNm"></small>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="prjNm" class="required-label">Project Name</label>
                            <select name="prjNm" id="prjNm" class="form-control select2">
                                <option value="">Select Project</option>
                                <!-- PHP options here -->
                            </select>
                            <small class="text-danger error-msg" id="err-prjNm"></small>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="spjNm" class="required-label">Sub-project Name</label>
                            <select name="spjNm" id="spjNm" class="form-control select2">
                                <option value="">Select Sub-project</option>
                            </select>
                            <small class="text-danger error-msg" id="err-spjNm"></small>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="poList" class="required-label">PO Name</label>
                            <select name="po_Or_joNm" id="poList" class="form-control select2">
                                <option value="">Select PO</option>
                            </select>
                            <small class="text-danger error-msg" id="err-poList"></small>
                        </div>

                        <!-- Input fields with rupee icon -->
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="orgName" class="required-label">Organisation Name</label>
                            <input type="text" id="orgName" name="orgName" class="form-control" disabled>
                            <input type="hidden" id="orgNameId" name="orgNameId" class="form-control" readonly>
                            <small class="text-danger error-msg" id="err-orgName"></small>
                        </div>

                        <!-- Repeating input with rupee icon addon and error msg -->
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="poTotAmnt" class="required-label">PO Total Amount</label>
                            <div class="input-group">
                                <span class="input-group-addon">&#8377;</span>
                                <input type="text" id="poTotAmnt" name="poTotAmnt" class="form-control" disabled>
                            </div>
                            <small class="text-danger error-msg" id="err-poTotAmnt"></small>
                        </div>

                        <!-- Repeat for all amount fields with rupee icon -->
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="lcAmt" >LC Amount</label>
                            <div class="input-group">
                                <span class="input-group-addon">&#8377;</span>
                                <input type="text" id="lcAmt" name="lcAmt" class="form-control" disabled>
                            </div>
                            <small class="text-danger error-msg" id="err-lcAmt"></small>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="chqAmt" >Cheque Amount</label>
                            <div class="input-group">
                                <span class="input-group-addon">&#8377;</span>
                                <input type="text" id="chqAmt" name="chqAmt" class="form-control" disabled>
                            </div>
                            <small class="text-danger error-msg" id="err-chqAmt"></small>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="poCash" class="required-label">PO Cash Amount</label>
                            <div class="input-group">
                                <span class="input-group-addon">&#8377;</span>
                                <input type="text" id="poCash" name="Listvalue" class="form-control" readonly>
                            </div>
                            <small class="text-danger error-msg" id="err-poCash"></small>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="DpoInprocsAmnt" >Debit to PO In-process Amount</label>
                            <div class="input-group">
                                <span class="input-group-addon">&#8377;</span>
                                <input type="text" id="DpoInprocsAmnt" name="InprocsAmnt" class="form-control"
                                    readonly>
                            </div>
                            <small class="text-danger error-msg" id="err-DpoInprocsAmnt"></small>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="DpoPaidAmnt" >Debit to PO Paid Amount</label>
                            <div class="input-group">
                                <span class="input-group-addon">&#8377;</span>
                                <input type="text" id="DpoPaidAmnt" name="PaidAmnt" class="form-control" readonly>
                            </div>
                            <small class="text-danger error-msg" id="err-DpoPaidAmnt"></small>
                        </div>

                        <div class="col-lg-2 col-sm-6 col-xs-12 divFildPCl">
                            <label for="DpoBlnce" class="required-label">Debit to PO Balance</label>
                            <div class="input-group">
                                <span class="input-group-addon">&#8377;</span>
                                <input type="text" id="DpoBlnce" name="Blnce" class="form-control" readonly>
                            </div>
                            <small class="text-danger error-msg" id="err-DpoBlnce"></small>
                        </div>
                        <div class="col-lg-2 col-sm-6 col-xs-12 divFildPCl">
                            <label for="reqAmnt" class="required-label">Request Amount</label>
                            <div class="input-group">
                                <span class="input-group-addon">&#8377;</span>
                                <input type="text" id="reqAmnt" name="reqAmnt" class="form-control"
                                    placeholder="Enter Amount to Request">
                            </div>
                            <small class="text-danger error-msg" id="err-reqAmnt"></small>
                        </div>
                        <div class="col-lg-2 col-sm-6 col-xs-12 divFildPCl">
                            <label for="attachments" class="required-label">Attachment (PDF, Images, Word, Excel)</label>
                            <input type="file" name="attachments[]" id="attachments" multiple
                                accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.doc,.docx">
                            <small class="text-danger error-attachments" id="err-attachments"></small>
                        </div>
                        <div class="col-lg-6 col-sm-6 col-xs-12 divFildPCl" style="padding-top: 25px;">
                            <label for="note" style="color:red"> ** Note :</label>
                            <label for=""> Debit to PO Balance = </label> <label style="color:darkred"> ( </label> PO
                            Cash Amount <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label>
                            Debit to PO In-process Amount + Debit to PO Paid Amount <label style="color: #1cbb0e;"> )
                            </label> <label style="color:darkred"> ) </label>
                        </div>

                        <!-- Message and Submit Row -->
                        <div class="col-lg-10 divFildPCl">
                            <label for="userMessage" class="required-label">Message</label>
                            <textarea name="userMessage" id="userMessage" class="form-control"
                                placeholder="Enter your message"></textarea>
                            <small class="text-danger error-msg" id="err-userMessage"></small>
                        </div>

                        <div class="col-lg-2 divFildPCl" style="margin-top:25px">
                            <button type="submit" class="btn btn-primary w-100" id="submitBtn">Submit</button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
        <div id="Loader"></div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<!-- Form validatin Script -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
            setTimeout(function () {
                if (!window.closed) {
                    var previousPageURLs = sessionStorage.getItem('previousPageURLdrpay');
                    if (previousPageURLs) {
                        window.location.href = previousPageURLs;
                    } else {
                        <?php
                        $redirectUrl = '';
                        if ($previous == 'lst1') {
                            $redirectUrl = 'directPaylist.php';
                        } else if ($previous == 'lst2') {
                            $redirectUrl = 'directPaylistApv.php';
                        } else if ($previous == 'lst3') {
                            $redirectUrl = 'directPaylistMy.php';
                        } else {
                            $redirectUrl = 'directPaylistMy.php';
                        }
                        echo "window.location.href = '" . addslashes($redirectUrl) . "';";
                        ?>
                    }
                }
            }, 500); // Give browser some time before fallback
        }
    }


    $(document).ready(function() {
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

        $('#directPOForm').on('submit', function(e) {
            e.preventDefault();
            if (formSubmitted) return; // Prevent duplicate submission

            let isValid = true;

            const requiredFields = [
                'payType', 'suplrNm', 'prjNm', 'spjNm', 'poList', 'orgName', 'poTotAmnt', 'poCash', 'DpoInprocsAmnt', 'DpoPaidAmnt',
                'DpoBlnce', 'reqAmnt', 'userMessage'
            ];

            requiredFields.forEach(id => {
                const field = $('#' + id);
                const val = field.val()?.trim();
                const errMsg = $('#err-' + id);

                const isInvalidAmount = field.attr('name')?.toLowerCase().includes('amt') && (isNaN(val) || parseFloat(val) < 0);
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

            if (!validateAttachments()) {
                isValid = false;
            }

            // Validate reqAmnt < DpoBlnce and > 0
            const reqAmnt = parseFloat($('#reqAmnt').val());
            const dpoBlnce = parseFloat($('#DpoBlnce').val());

            if (isNaN(reqAmnt) || reqAmnt <= 0) {
                isValid = false;
                const field = $('#reqAmnt');
                $('#err-reqAmnt').text('Requested amount must be greater than 0.');
                field.addClass('is-invalid');
                setTimeout(() => {
                    $('#err-reqAmnt').text('');
                    field.removeClass('is-invalid');
                }, 5000);
            } else if (reqAmnt > dpoBlnce) {
                isValid = false;
                const field = $('#reqAmnt');
                $('#err-reqAmnt').text('Requested amount cannot be greater than Debit to PO balance.');
                field.addClass('is-invalid');
                setTimeout(() => {
                    $('#err-reqAmnt').text('');
                    field.removeClass('is-invalid');
                }, 5000);
            }

            // Final balance check again
            if (!isNaN(dpoBlnce) && dpoBlnce <= 0) {
                isValid = false;
                const field = $('#DpoBlnce');
                $('#err-DpoBlnce').text('Balance must be greater than 0.');
                field.addClass('is-invalid');
                setTimeout(() => {
                    $('#err-DpoBlnce').text('');
                    field.removeClass('is-invalid');
                }, 5000);
            }

            if (isValid) {
                formSubmitted = true; // prevent multiple submissions
                $('#submitBtn').prop('disabled', true); // disable submit button


                const formData = new FormData(this);
                formData.append('formType', 'NewInvEntry');
                formData.append('payTypeHidn', 'Debit to PO');
                // AJAX submission
                $.ajax({
                    url: 'submission_hendling.php', // Replace with your actual PHP handler
                    method: 'POST',
                    data: formData,
                    processData: false, // Important!
                    contentType: false, // Important!
                    beforeSend: function() {
                        $("#Loader").html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
                    },
                    success: function(response) {
                        setTimeout(function() {
                            $("#Loader").html('');
                        }, 1500);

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
                            $("form[name='directPaymentForm']")[0].reset();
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
<!-- Fetching Script Below -->
<script>
    $(document).ready(function() {
        $('#suplrNm').on('change', function() {
            var supplier_id = $(this).val();
            $('#prjNm').html('<option value=""> Loading...</option>');
            if (supplier_id !== '') {
                $.ajax({
                    type: 'POST',
                    url: 'getDetailsofThis.php',
                    data: {
                        supplier_id: supplier_id,
                        action: 'getProject'
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                    },
                    success: function(response) {
                        $("#Loader").html('');
                        var options = '<option value="">Select Project</option>';
                        $.each(response, function(index, item) {
                            options += '<option value="' + item.id + '">' + item.pname + '</option>';
                        });
                        $('#prjNm').html(options);
                    },
                    error: function() {
                        $('#prjNm').html('<option value="">Error loading projects</option>');
                    }
                });
            } else {
                $('#prjNm').html('<option value="">Select Project</option>');
            }
        });
        $('#prjNm').on('change', function() {
            var supplier_id = $('#suplrNm').val();
            var project_id = $(this).val();

            $('#spjNm').html('<option value="">Loading...</option>');

            if (supplier_id !== '' && project_id !== '') {
                $.ajax({
                    type: 'POST',
                    url: 'getDetailsofThis.php',
                    data: {
                        supplier_id: supplier_id,
                        project_id: project_id,
                        action: 'getSubproject'
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                    },
                    success: function(response) {
                        $("#Loader").html('');
                        var options = '<option value="">Select Sub-project</option>';
                        $.each(response, function(index, item) {
                            options += '<option value="' + item.id + '">' + item.spname + '</option>';
                        });
                        $('#spjNm').html(options);
                    },
                    error: function() {
                        $('#spjNm').html('<option value="">Error loading Sub-project list</option>');
                    }
                });
            } else {
                $('#spjNm').html('<option value="">Select Sub-project</option>');
            }
        });
        $('#spjNm').on('change', function() {
            var supplier_id = $('#suplrNm').val();
            var project_id = $('#prjNm').val();
            var Sbproject_id = $(this).val();

            $('#poList').html('<option value="">Loading...</option>');

            if (supplier_id !== '' && project_id !== '' && Sbproject_id !== '') {
                $.ajax({
                    type: 'POST',
                    url: 'getDetailsofThis.php',
                    data: {
                        supplier_id: supplier_id,
                        project_id: project_id,
                        Sbproject_id: Sbproject_id,
                        action: 'getPOList'
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                    },
                    success: function(response) {
                        $("#Loader").html('');
                        var options = '<option value="">Select PO</option>';
                        $.each(response, function(index, item) {
                            options += '<option value="' + item.id + '">' + item.po_number + '</option>';
                        });
                        $('#poList').html(options);
                    },
                    error: function() {
                        $('#poList').html('<option value="">Error loading PO list</option>');
                    }
                });
            } else {
                $('#poList').html('<option value="">Select PO</option>');
            }
        });
        $('#poList').on('change', function() {
            var ponum = $(this).val().trim();
            var payType = $('#payType').val();

            if (ponum !== '') {
                // First AJAX call (getDetailsofThis.php) – can be used if needed
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/reverseMaping/revSmapingSubmission_hendlingSp.php",
                    type: 'POST',
                    data: {
                        action: 'fetchPODetailsAmont',
                        ponum: ponum,
                        payType: payType
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                    },
                    success: function(response) {
                        $("#Loader").html('');
                        if (response.error) {
                            alert("Failed to load PO details Amount.");
                            $("#submitBtn").prop("disabled", true);
                            return;
                        }

                        // Assign values to form fields
                        $('#orgName').val(response.organisation || '');
                        $('#orgNameId').val(response.orgId || '');
                        $('#poTotAmnt').val(response.total_sum_all || '');
                        $('#lcAmt').val(response.lc_amnt || '');
                        $('#chqAmt').val(response.chque_amnt || '');
                        $('#poCash').val(response.po_cash_Amount || '');

                        // Calculations
                        var totPaidPO = parseFloat(response.paid_amt) || 0;
                        var totInpPO = parseFloat(response.inprocess_amt) || 0;
                        var poBalance = parseFloat(response.POCloseingBalance) || 0;

                        $('#DpoInprocsAmnt').val(totInpPO);
                        $('#DpoPaidAmnt').val(totPaidPO);
                        $('#DpoBlnce').val(poBalance);

                        // Enable submit button if all is well
                        $("#submitBtn").prop("disabled", false);
                    },
                    error: function() {
                        alert("Failed to load PO details.");
                        $("#submitBtn").prop("disabled", true);
                    }
                });
            } else {
                // Reset all fields
                $('#poTotAmnt').val('');
                $('#orgName').val('');
                $('#orgNameId').val('');
                $('#lcAmt').val('');
                $('#chqAmt').val('');
                $('#poCash').val('');
                $('#DpoInprocsAmnt').val('');
                $('#DpoPaidAmnt').val('');
                $('#DpoBlnce').val('');
                $("#submitBtn").prop("disabled", true);
            }
        });

    });
</script>