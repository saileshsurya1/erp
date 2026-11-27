<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../new_header.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
?>

<title> Direct Debit Payment to Ledger</title>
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
                <h4 class="alert-success p-3 fw-bolder text-center"> Direct Debit Payment to Ledger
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
                        <div class="col-lg-12 p-0 m-0">
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="payType" class="required-label">Payment Type</label>
                                <input type="text" id="payType" name="payType" class="form-control" value="Debit to Ledger" readonly>
                                <small class="text-danger error-msg" id="err-payType"></small>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="orgNameId" class="required-label">Organisation Name</label>
                                <select name="orgNameId" id="orgNameId" class="form-control select2">
                                    <option value="">Select Organisation</option>
                                    <?php
                                    $sql = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE `status`='1'");
                                    while ($result = mysqli_fetch_object($sql)) {
                                        echo "<option value='" . $result->id . "'>" . $result->organisation . "</option>";
                                    }
                                    ?>
                                </select>
                                <small class="text-danger error-msg" id="err-orgNameId"></small>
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
                        </div>

                        <div class="col-lg-12 p-0 m-0">
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="headNm" class="required-label">Head Category</label>
                                <select name="headNm" id="headNm" class="form-control select2">
                                    <option value="">Select Head</option>
                                    <?php
                                    $gethdqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1' AND id IN ('1','2','3','11','12','70','73','78','108') ");
                                    while ($fchhd = mysqli_fetch_object($gethdqr)) {
                                        echo "<option value='" . $fchhd->id . "'>" . $fchhd->subtypenm . "</option>";
                                    }
                                    ?>
                                </select>
                                <small class="text-danger error-msg" id="err-headNm"></small>
                                <input type='hidden' id="lnkwith" name="lnkwith" value='' readonly>
                                <input type='hidden' id="col_nm" name="col_nm" value='' readonly>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="prtCulrNm" class="required-label">Payment to be Credit to</label>
                                <select name="prtCulrNm" id="prtCulrNm" class="form-control select2">
                                    <option value="">Select Name</option>
                                </select>
                                <small class="text-danger error-msg" id="err-prtCulrNm"></small>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="res_person" class="required-label">Responsible Person</label>
                                <select name="res_person" id="res_person" class="form-control select2">
                                    <option value="">Select Employee</option>
                                    <?php
                                    $sql = "SELECT `id`,`mstr_ref_id`,`designation`,`fullname` FROM `mstr_emp` WHERE `status`='1' AND id > 0 ORDER BY fullname ASC";
                                    $result = mysqli_query($con, $sql);
                                    while ($row = mysqli_fetch_object($result)) {
                                        if ($row->mstr_ref_id == 0) {
                                            $sql2 = "SELECT `employee_id`,`department_id` FROM `hr_employee_service_register` WHERE `emp_name`='" . $row->id . "'";
                                            $result2 = mysqli_query($con, $sql2);
                                            $row2 = mysqli_fetch_object($result2);
                                            $empcode = $row2->employee_id;
                                            $department_id = $row2->department_id;
                                            $sql3 = "SELECT `dept_name` FROM `hr_department` WHERE `id`='" . $department_id . "'";
                                            $result3 = mysqli_query($con, $sql3);
                                            $row3 = mysqli_fetch_object($result3);
                                        } elseif ($row->mstr_ref_id != 0) {
                                            $sql2 = "SELECT `employee_id`,`department_id` FROM `hr_employee_service_register` WHERE `ref_id`='" . $row->mstr_ref_id . "'";
                                            $result2 = mysqli_query($con, $sql2);
                                            $row2 = mysqli_fetch_object($result2);
                                            $empcode = $row2->employee_id;
                                            $department_id = $row2->department_id;
                                            $sql3 = "SELECT `dept_name` FROM `hr_department` WHERE `id`='" . $department_id . "'";
                                            $result3 = mysqli_query($con, $sql3);
                                            $row3 = mysqli_fetch_object($result3);
                                        }
                                        echo '<option value="' . $row->id . '" title="Emp code :' . $empcode . ', Dept Name :' . $row3->dept_name . '">' . $row->fullname . '/ ' . $row->designation . '</option>';
                                    }
                                    ?>
                                </select>
                                <small class="text-danger error-msg" id="err-res_person"></small>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <div class="form-group mb-2">
                                    <label for="pfrDate" class="required-label">Transction Date</label>
                                    <input type="date" id="pfrDate" name="pfrDate" class="form-control" max="<?php echo date('Y-m-d'); ?>" onkeydown='return false'>
                                    <small class="text-danger error-msg" id="err-pfrDate"></small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 p-0 m-0">
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="reqAmnt" class="required-label">Request Amount</label>
                                <div class="input-group">
                                    <span class="input-group-addon">&#8377;</span>
                                    <input type="text" id="reqAmnt" name="reqAmnt" class="form-control"
                                        placeholder="Enter Amount to Request">
                                </div>
                                <small class="text-danger error-msg" id="err-reqAmnt"></small>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="attachments" class="required-label">Attachment (PDF, Images, Word, Excel)</label>
                                <input type="file" name="attachments[]" id="attachments" multiple
                                    accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.doc,.docx">
                                <small class="text-danger error-attachments" id="err-attachments"></small>
                            </div>


                            <!-- Message and Submit Row -->
                            <div class="col-lg-6 divFildPCl">
                                <label for="userMessage" class="required-label">Message</label>
                                <textarea name="userMessage" id="userMessage" class="form-control"
                                    placeholder="Enter your message"></textarea>
                                <small class="text-danger error-msg" id="err-userMessage"></small>
                            </div>
                        </div>

                       <div class="col-lg-12">
                            <div style="float: right;">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

        </div>
        <div id="Loader"></div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Form validatin Script -->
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

            const requiredFields = ['payType', 'orgNameId', 'spjNm', 'prjNm', 'headNm', 'prtCulrNm', 'res_person', 'pfrDate', 'reqAmnt', 'userMessage'];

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
                formData.append('payTypeHidn', 'Debit to Ledger');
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

                            let errorHtml = '';

                            if (response.errors) {
                                if (Array.isArray(response.errors)) {
                                    errorHtml = '<ul style="text-align:left;">';
                                    response.errors.forEach(err => {
                                        errorHtml += `<li>${err}</li>`;
                                    });
                                    errorHtml += '</ul>';
                                } else if (typeof response.errors === 'object') {
                                    errorHtml = '<ul style="text-align:left;">';
                                    $.each(response.errors, function(key, err) {
                                        errorHtml += `<li>${err}</li>`;
                                    });
                                    errorHtml += '</ul>';
                                }
                            }

                            Swal.fire({
                                position: "top",
                                icon: "error",
                                title: response.message || 'Submission failed',
                                html: errorHtml || 'Something went wrong. Please try again.',
                                showConfirmButton: true
                            });

                            console.error("Server validation errors:", response.errors);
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
        $("#orgNameId").change(function() {
            var orgNameId = $(this).val();
            $('#prjNm').html('<option value=""> Loading...</option>');
            if (orgNameId !== '') {
                $.ajax({
                    type: 'POST',
                    url: 'getDetailsofThis.php',
                    data: {
                        orgNameId: orgNameId,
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
            var orgNameId = $('#orgNameId').val();
            var project_id = $(this).val();

            $('#spjNm').html('<option value="">Loading...</option>');

            if (orgNameId !== '' && project_id !== '') {
                $.ajax({
                    type: 'POST',
                    url: 'getDetailsofThis.php',
                    data: {
                        orgNameId: orgNameId,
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
        $('#headNm').on('change', function() {
            var orgId = $('#orgNameId').val();
            var project_id = $('#prjNm').val();
            var Sbproject_id = $("#spjNm").val();
            var HeadId = $(this).val();

            $('#prtCulrNm').html('<option value="">Loading...</option>');

            if (HeadId !== '') {
                $.ajax({
                    type: 'POST',
                    url: 'getDetailsofThis.php',
                    data: {
                        HeadId: HeadId,
                        action: 'getsubHeadCategory'
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                    },
                    success: function(response) {
                        $("#Loader").html('');
                        var options = '<option value="">Select Name</option>';
                        $.each(response.data, function(index, item) {
                            options += '<option value="' + item.id + '">' + item.number + '</option>';
                        });
                        $('#prtCulrNm').html(options);

                        $("#lnkwith").val(response.meta.lnkwith);
                        $("#col_nm").val(response.meta.col_nm);
                    },
                    error: function() {
                        $('#prtCulrNm').html('<option value="">Error loading Particular list</option>');
                    }
                });
            } else {
                $('#prtCulrNm').html('<option value="">Select Name</option>');
            }
        });

    });
</script>