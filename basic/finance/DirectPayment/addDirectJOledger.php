<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../new_header.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
?>

<title> Direct Debit JO & Ledger Payment</title>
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
                <h4 class="alert-success p-3 fw-bolder text-center"> Direct Debit Payment to JO & Ledger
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
                        <div class="col-lg-12">

                            <!-- ROW 1 -->
                            <div class="row">
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="payType" class="required-label">Payment Type</label>
                                    <input type="text" id="payType" name="payType" class="form-control" value="Debit to JO & Ledger" readonly>
                                    <small class="text-danger error-msg" id="err-payType" style="display: block;"></small>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="VndrNm" class="required-label">Vendor Name</label>
                                    <select name="prtclrNm" id="VndrNm" class="form-control select2">
                                        <option value="">Select Vendor</option>
                                        <?php
                                        $supquery = mysqli_query($con, "SELECT a.id,a.vendor_name FROM prj_vendor a WHERE vendor_status='1' AND a.id IS NOT NULL ORDER BY a.vendor_name ASC");
                                        while ($res = mysqli_fetch_object($supquery)) {
                                            echo '<option value="' . $res->id . '">' . $res->vendor_name . '</option>';
                                        }
                                        ?>
                                    </select>
                                    <small class="text-danger error-msg" id="err-VndrNm" style="display: block;"></small>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="prjNm" class="required-label">Project Name</label>
                                    <select name="prjNm" id="prjNm" class="form-control select2">
                                        <option value="">Select Project</option>
                                        <!-- PHP options here -->
                                    </select>
                                    <small class="text-danger error-msg" id="err-prjNm" style="display: block;"></small>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="spjNm" class="required-label">Sub-project Name</label>
                                    <select name="spjNm" id="spjNm" class="form-control select2">
                                        <option value="">Select Sub-project</option>
                                    </select>
                                    <small class="text-danger error-msg" id="err-spjNm" style="display: block;"></small>
                                </div>
                            </div>

                            <!-- ROW 2 -->
                            <div class="row" style="margin-top: 10px;">
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="orgName" class="required-label">Organisation Name</label>
                                    <input type="text" id="orgName" name="orgName" class="form-control" disabled>
                                    <input type="hidden" id="orgNameId" name="orgNameId" class="form-control" readonly>
                                    <small class="text-danger error-msg" id="err-orgName" style="display: block;"></small>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="joList" class="required-label">Job Order Number</label>
                                    <select name="po_Or_joNm" id="joList" class="form-control select2">
                                        <option value="">Select PO</option>
                                    </select>
                                    <small class="text-danger error-msg" id="err-joList" style="display: block;"></small>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="joTotAmnt" class="required-label">Job Order Value</label>
                                    <div class="input-group">
                                        <span class="input-group-addon">&#8377;</span>
                                        <input type="text" id="joTotAmnt" name="Listvalue" class="form-control" readonly>
                                    </div>
                                    <small class="text-danger error-msg" id="err-joTotAmnt" style="display: block;"></small>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="joCashValue" class="required-label">Job Order Cash Value <span class="text-danger">(Click for Details)</span></label>
                                    <div class="input-group">
                                        <span class="input-group-addon">&#8377;</span>
                                        <input type="text" id="joCashValue" name="joCashValue" placeholder="Job Order Cash Amount" data-toggle="modal" data-target="#myModal2" class="form-control" readonly>
                                    </div>
                                    <small class="text-danger error-msg" id="err-joCashValue" style="display: block;"></small>
                                </div>
                            </div>

                            <!-- ROW 3 -->
                            <!-- Note: I adjusted the column widths here from col-lg-2 to col-lg-3 to ensure they fill the 12-column grid evenly, matching your previous layout. -->
                            <div class="row" style="margin-top: 10px;">
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="InprocsAmnt"> Job Order In-process Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-addon">&#8377;</span>
                                        <input type="text" id="InprocsAmnt" name="InprocsAmnt" class="form-control" readonly>
                                    </div>
                                    <small class="text-danger error-msg" id="err-InprocsAmnt" style="display: block;"></small>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="PaidAmnt"> Job Order Paid Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-addon">&#8377;</span>
                                        <input type="text" id="PaidAmnt" name="PaidAmnt" class="form-control" readonly>
                                    </div>
                                    <small class="text-danger error-msg" id="err-PaidAmnt" style="display: block;"></small>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="Blnce" class="required-label"> Job Order Balance</label>
                                    <div class="input-group">
                                        <span class="input-group-addon">&#8377;</span>
                                        <input type="text" id="Blnce" name="Blnce" class="form-control" readonly>
                                    </div>
                                    <small class="text-danger error-msg" id="err-Blnce" style="display: block;"></small>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="reqAmnt" class="required-label">Request Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-addon">&#8377;</span>
                                        <input type="text" id="reqAmnt" name="reqAmnt" class="form-control" placeholder="Enter Amount to Request">
                                    </div>
                                    <small class="text-danger error-msg" id="err-reqAmnt" style="display: block;"></small>
                                </div>
                            </div>

                            <!-- ROW 4 -->
                            <div class="row" style="margin-top: 10px;">
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="attachments" class="required-label">Attachment (PDF, Images, Word, Excel)</label>
                                    <input type="file" name="attachments[]" id="attachments" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.doc,.docx">
                                    <small class="text-danger error-attachments" id="err-attachments" style="display: block;"></small>
                                </div>
                                <div class="col-lg-9 col-sm-6 col-xs-12 divFildPCl" style="margin-top: 25px; text-align: right;">
                                    <label for="note" style="color:red"> ** Note :</label>
                                    <label for=""> JO Balance = </label> <label style="color:darkred"> ( </label> JO Value <label style="color:red"> - </label> <label style="color: #1cbb0e;">(</label> JO In-process Amount + JO Paid Amount <label style="color: #1cbb0e;"> ) </label><label style="color:darkred">) </label>
                                </div>
                            </div>

                            <!-- ROW 5: Message and Submit -->
                            <div class="row" style="margin-top: 15px;">
                                <div class="col-lg-10 col-md-9 col-sm-12 divFildPCl">
                                    <label for="userMessage" class="required-label">Message</label>
                                    <textarea name="userMessage" id="userMessage" class="form-control" placeholder="Enter your message"></textarea>
                                    <small class="text-danger error-msg" id="err-userMessage" style="display: block;"></small>
                                </div>
                                <div class="col-lg-2 col-md-3 col-sm-12 divFildPCl" style="margin-top:25px">
                                    <button type="submit" class="btn btn-primary w-100" id="submitBtn">Submit</button>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>
            </div>

        </div>
        <div id="Loader"></div>
    </section>
</div>
<div class="modal fade" id="myModal2" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #fafafa;">
            <div class="modal-header">
                <button type="button" class="close clear" data-dismiss="modal" aria-label="Close">&times;</button>
                <h4 class="modal-title" id="invdtlmodhead">Invoice Note Details</h4>
            </div>
            <div class="modal-body" style="padding-top: 0px" id="invdtlmodbdy"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger clear" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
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
            setTimeout(function() {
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

        $('#joCashValue').on('click', function(event) {
            // Prevent the default behavior of the input field
            event.preventDefault();
            var joNo = $("#joList").val();
            // Check if joNo is empty
            if (joNo !== '') {
                // Proceed to show the modal
                $("#invdtlmodbdy").html('Your Request is in the way. Please wait....');
                $("#invdtlmodhead").html('Your Request is in the way. Please wait....');

                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                    data: {
                        action: 'JoValueClassfificatoin',
                        joNo: joNo,
                        joValue: $("#joTotAmnt").val(),
                    },
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                    },
                    cache: false,
                    success: function(html) {
                        $("#Loader").html('');
                        $("#invdtlmodhead").empty().html('Job Order Value Classification Details');
                        $("#invdtlmodbdy").empty().html(html);
                        $("#myModal2").modal('show'); // Show the modal
                    },
                });
            } else {
                alert('Please Select Job Order Number 1st... !');
                $("#invdtlmodbdy").html('Invalid Request');
                $("#invdtlmodhead").html('Please Select Job Order Number first');
                $('#myModal2').modal('hide'); // Close the modal if it's open
            }
        });

        let formSubmitted = false;

        $('#directPOForm').on('submit', function(e) {
            e.preventDefault();
            if (formSubmitted) return; // Prevent duplicate submission

            let isValid = true;

            const requiredFields = ['payType', 'VndrNm', 'prjNm', 'spjNm', 'joList', 'orgName', 'joTotAmnt', 'Blnce', 'reqAmnt', 'userMessage'];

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

            // Validate reqAmnt < Blnce and > 0
            const reqAmnt = parseFloat($('#reqAmnt').val());
            const djoBlnce = parseFloat($('#Blnce').val());

            if (isNaN(reqAmnt) || reqAmnt <= 0) {
                isValid = false;
                const field = $('#reqAmnt');
                $('#err-reqAmnt').text('Requested amount must be greater than 0.');
                field.addClass('is-invalid');
                setTimeout(() => {
                    $('#err-reqAmnt').text('');
                    field.removeClass('is-invalid');
                }, 5000);
            } else if (reqAmnt > djoBlnce) {
                isValid = false;
                const field = $('#reqAmnt');
                $('#err-reqAmnt').text('Requested amount cannot be greater than  JO balance.');
                field.addClass('is-invalid');
                setTimeout(() => {
                    $('#err-reqAmnt').text('');
                    field.removeClass('is-invalid');
                }, 5000);
            }

            // Final balance check again
            if (!isNaN(djoBlnce) && djoBlnce <= 0) {
                isValid = false;
                const field = $('#Blnce');
                $('#err-Blnce').text('Balance must be greater than 0.');
                field.addClass('is-invalid');
                setTimeout(() => {
                    $('#err-Blnce').text('');
                    field.removeClass('is-invalid');
                }, 5000);
            }

            if (isValid) {
                formSubmitted = true; // prevent multiple submissions
                $('#submitBtn').prop('disabled', true); // disable submit button


                const formData = new FormData(this);
                formData.append('formType', 'NewInvEntry');
                formData.append('payTypeHidn', 'Debit to JO & Ledger');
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
                        // var msg = response.message;
                        // console.log(msg)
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
        $('#VndrNm').on('change', function() {
            var vendor_id = $(this).val();
            $('#prjNm').html('<option value=""> Loading...</option>');
            if (vendor_id !== '') {
                $.ajax({
                    type: 'POST',
                    url: 'getDetailsofThis.php',
                    data: {
                        vendor_id: vendor_id,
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
            var vendor_id = $('#VndrNm').val();
            var project_id = $(this).val();

            $('#spjNm').html('<option value="">Loading...</option>');

            if (vendor_id !== '' && project_id !== '') {
                $.ajax({
                    type: 'POST',
                    url: 'getDetailsofThis.php',
                    data: {
                        vendor_id: vendor_id,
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
            var vendor_id = $('#VndrNm').val();
            var project_id = $('#prjNm').val();
            var Sbproject_id = $(this).val();

            $('#joList').html('<option value="">Loading...</option>');

            if (vendor_id !== '' && project_id !== '' && Sbproject_id !== '') {
                $.ajax({
                    type: 'POST',
                    url: 'getDetailsofThis.php',
                    data: {
                        vendor_id: vendor_id,
                        project_id: project_id,
                        Sbproject_id: Sbproject_id,
                        action: 'getJOList'
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                    },
                    success: function(response) {
                        $("#Loader").html('');
                        var options = '<option value="">Select JO</option>';
                        $.each(response, function(index, item) {
                            options += '<option value="' + item.id + '">' + item.jo_number + '</option>';
                        });
                        $('#joList').html(options);
                    },
                    error: function() {
                        $('#joList').html('<option value="">Error loading JO list</option>');
                    }
                });
            } else {
                $('#joList').html('<option value="">Select PO</option>');
            }
        });
        $('#joList').on('change', function() {
            var jonum = $(this).val().trim();
            var payType = $('#payType').val();
            var vendor_id = $('#VndrNm').val();
            var project_id = $('#prjNm').val();
            var Sbproject_id = $('#spjNm').val();

            if (jonum !== '') {
                // First AJAX call - get financial values
                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                    data: {
                        action: 'inv_amnt',
                        j_o_no: jonum,
                        vnd_id: vendor_id,
                        p_no: project_id,
                        Sp_no: Sbproject_id,
                    },
                    beforeSend: function() {
                        $("#Loader").html(`
                    <div id="preloader-background">
                        <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                        <svg id="centre-logo" width="0.833in" height="0.931in">
                            <image x="0px" y="0px" width="70px" height="70px"
                            xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
                        </svg>
                    </div>
                `);
                    },
                    success: function(response) {
                        let parsedResp;
                        try {
                            parsedResp = JSON.parse(response);
                        } catch (e) {
                            alert('Invalid JSON in response');
                            $("#Loader").html('');
                            return;
                        }

                        // Fill in-process and paid amount immediately
                        var inProc = parseFloat(parsedResp.value6) || 0;
                        var paid = parseFloat(parsedResp.value7) || 0;

                        $('#InprocsAmnt').val(inProc);
                        $('#PaidAmnt').val(paid);

                        // Second AJAX - get JO metadata like org/project info
                        $.ajax({
                            type: 'POST',
                            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                            data: {
                                action: 'jo_details',
                                j_no: jonum,
                                p_id: project_id,
                                Sp_id: Sbproject_id,
                                v_id: vendor_id,
                                payType: payType
                            },
                            dataType: 'json',
                            beforeSend: function() {
                                $("#Loader").html(`
                            <div id="preloader-background">
                                <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                                <svg id="centre-logo" width="0.833in" height="0.931in">
                                    <image x="0px" y="0px" width="70px" height="70px"
                                    xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
                                </svg>
                            </div>
                        `);
                            },
                            success: function(response2) {
                                $("#Loader").html('');

                                var joValue = parseFloat(response2.jobOrderValue) || 0;
                                var jobOrderCashValue = parseFloat(response2.jobOrderCashValue) || 0; // 08-05-2026
                                $('#joTotAmnt').val(joValue);
                                $('#joCashValue').val(jobOrderCashValue); // 08-05-2026
                                $('#orgNameId').val(response2.orgId || '');
                                $('#orgName').val(response2.orgNm || '');

                                // Calculate balance
                                var balance = jobOrderCashValue - (inProc + paid);
                                $('#Blnce').val(balance.toFixed(2));
                            },
                            error: function() {
                                $("#Loader").html('');
                                alert("Error loading JO details.");
                            }
                        });
                    },
                    error: function() {
                        $("#Loader").html('');
                        alert("Failed to load JO financial details.");
                    }
                });
            } else {
                // Reset all fields if no JO selected
                $('#joTotAmnt').val('');
                $('#orgName').val('');
                $('#orgNameId').val('');
                $('#InprocsAmnt').val('');
                $('#PaidAmnt').val('');
                $('#Blnce').val('');
                $('#joCashValue').val('');
            }
        });
    });
</script>