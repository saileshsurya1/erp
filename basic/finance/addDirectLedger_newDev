<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
require_once('../dbFun.php');
require_once '../../new_header.php';
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>Direct Debit Payment: Suryam Group</title>
<link rel="stylesheet" href="custome_sty_Srp.css">
<style>
    .error-msg {
        min-height: 16px;
        display: block;
    }
    /*sreedhar style for requried*/
    .required-label::after {
        content: " *";
        color: red;
        font-weight: bold;
    }
</style>
<div id="page-wrapper" class="menu-close-wrapper" style="min-height: 235px;">
    <section class="col-lg-12 top-sec p-1" data-select2-id="select2-data-11-wh0e">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center"> Direct Debit Payment to Ledger <span class="float-right list_icon mt-1">
                        <a href="" id="backButton">
                            <i class="fa-duotone fa-square-left fa-xl"></i>
                        </a>
                    </span>
                </h4>
            </div>
        </div>
        <!-- Payment Request Panel -->
        <div class="row mb-3">
            <div class="panel panel-default" style="margin-bottom: 8px;" data-select2-id="select2-data-10-m1ji">
                <form name="directPaymentForm" id="directLedgerForm" enctype="multipart/form-data" method="post">
                    <div class="panel-body" style="padding:8px !important">
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <div class="form-group mb-2">
                                <label for="payType" class="required-label">Payment Type</label>
                                <input type="text" id="payType" name="payType" class="form-control" value="Debit to Ledger" readonly="">
                                <small class="text-danger error-msg" id="err-payType"></small>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="orgnm" class="required-label">Organization</label>
                            <div class="form-group mb-2">
                                <select name="orgnm" id="orgnm" class="form-control select2">
                                    <option value="">Select Organization</option>
                                    <?php
                                    $sql = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE `status`='1'");
                                    while ($result = mysqli_fetch_object($sql)) {
                                        echo "<option value='" . $result->id . "'>" . $result->organisation . "</option>";
                                    }
                                    ?>
                                </select>
                                <small class="text-danger error-msg" id="err-orgnm"></small>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <div class="form-group mb-2">
                                <label for="prjNm" class="required-label">Project Name</label>
                                <select name="prjNm" id="prjNm" class="form-control select2">
                                    <!-- PHP options here -->
                                </select>
                                <small class="text-danger error-msg" id="err-prjNm"></small>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <div class="form-group mb-2">
                                <label for="spjNm" class="required-label">Sub-project Name</label>
                                <select name="spjNm" id="spjNm" class="form-control select2">
                                </select>
                                <small class="text-danger error-msg" id="err-spjNm"></small>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <div class="form-group mb-2">
                                <label for="hname" class="required-label">Head Name</label>
                                <select class="form-control select2" name="othrhead" id="othrhead">
                                    <option value="">---Select Head---</option>
                                    <?php
                                    $gethdqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1' AND id IN ('1','2','3') ");
                                    while ($fchhd = mysqli_fetch_object($gethdqr)) {
                                        echo "<option value='" . $fchhd->id . "'>" . $fchhd->subtypenm . "</option>";
                                    }
                                    ?>
                                </select>
                                <input type="hidden" id="linkedwith" name="linkedwith">
                                <small class="text-danger error-msg" id="err-othrhead"></small>
                            </div>
                        </div>
                        <!-- Input fields with rupee icon -->
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <div class="form-group mb-2">
                                <label for="ptcrt" class="required-label">Payment to be Credit to</label>
                                <select name="ptcrt" id="ptcrt" class="form-control select2">
                                </select>
                                <small class="text-danger error-msg" id="err-ptcrt"></small>
                            </div>
                        </div>
                        <!-- <div class="col-lg-3 col-sm-6 col-xs-12">
                                <div class="form-group mb-2">
                                    <label for="inpramt">Inprocess Amount</label>
                                    <div class="input-group">
                                    <span class="input-group-addon">₹</span>
                                    <input type="text" id="inpramt" name="inpramt" class="form-control" readonly>
                                    </div>
                                    <small class="text-danger error-msg" id="err-lcAmt"></small>
                                </div>
                                </div>
                            <div class="col-lg-3 col-sm-6 col-xs-12">
                                <div class="form-group mb-2">
                                    <label for="paidAmt">Paid Amount</label>
                                    <div class="input-group">
                                    <span class="input-group-addon">₹</span>
                                    <input type="text" id="paid_amt" name="paid_amt" class="form-control" readonly>
                                    </div>
                                    <small class="text-danger error-msg" id="err-paidAmt"></small>
                                </div>
                            </div> -->
                        <!-- Repeating input with rupee icon addon and error msg -->
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <div class="form-group mb-2">
                                <label for="res_person" class="required-label">Responsible Person<span style="color:red">*</span></label>
                                <select class="form-control select2" name="res_person" id="res_person">
                                    <option value="">--- Select Person ---</option>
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
                        </div>
                        <!-- Repeat for all amount fields with rupee icon -->
                        <div class="col-lg-3 col-sm-6 col-xs-12">
                            <div class="form-group mb-2">
                                <label for="pfrDate" class="required-label">Transction Date</label>
                                <input type="date" id="pfrDate" name="pfrDate" class="form-control" max="<?php echo date('Y-m-d'); ?>">
                                <small class="text-danger error-msg" id="err-pfrDate"></small>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-xs-12">
                            <div class="form-group mb-2">
                                <label for="reqAmt" class="required-label">Request Amount</label>
                                <div class="input-group">
                                    <span class="input-group-addon">₹</span>
                                    <input type="text" id="reqAmt" name="reqAmt" class="form-control">
                                </div>
                                <small class="text-danger error-msg" id="err-reqAmt"></small>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6 col-xs-12">
                            <div class="form-group mb-2">
                                <label for="attachments" class="required-label">Attachment (PDF, Images, Word, Excel)</label>
                                <input type="file" name="attachments[]" id="attachments" multiple="" accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.doc,.docx">
                                <small class="text-danger error-attachments" id="err-attachments"></small>
                            </div>
                        </div>
                        <!-- Message and Submit Row -->
                        <div class="col-lg-12 col-sm-6 col-xs-12">
                            <div class="form-group mb-2">
                                <label for="userMessage" class="required-label">Message</label>
                                <textarea name="userMessage" id="userMessage" class="form-control" placeholder="Enter your message"></textarea>
                                <small class="text-danger error-msg" id="err-userMessage"></small>
                            </div>
                        </div>
                        <div class="col-lg-1 float-right d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary w-100 me-2" id="submitBtn">Submit</button>
                        </div>
                        <div class="col-lg-1 float-right">
                            <button type="reset" class="btn btn-secondary w-100" id="resetBtn" style="background: red;color: #fff;">Reset</button>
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
    });
</script>
<script>
    $(document).ready(function() {
        $(document).ajaxStart(function() {
            $("#Loader").html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');
        }).ajaxStop(function() {
            $("#Loader").html('');
        });
        $("#orgnm").change(function() {
            $("#prjNm").html('<option value="">Select Project</option>');
            var orgid = $(this).val();
            if (orgid != "") {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/DirectPayment/directLedger_ajax.php",
                    data: {
                        orgid: orgid,
                        type: 'orgnm'
                    },
                    type: 'POST',
                    success: function(response) {
                        var rslt = $.trim(response);
                        $("#prjNm").html(rslt);
                    }
                });
            }
        });
        $("#othrhead").change(function() {
            $("#ptcrt").html('<option value="">Select A Particular Name</option>');
            var headdid = $(this).val();
            if (headdid == "166") {
                $("#showContentIndGst").show();
            } else {
                $("#showContentIndGst").hide();
            }
            if (headdid != "") {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/DirectPayment/directLedger_ajax.php",
                    data: {
                        othrhead: headdid,
                        type: 'head'
                    },
                    type: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        $("#ptcrt").html(response.options);
                        $("#linkedwith").val(response.linkedwith);
                    }
                });

            }
        });
        $("#prjNm").change(function() {
            $("#spjNm").html('<option value="">Select Sub Project</option>');
            var prjid = $(this).val();
            if (prjid != "") {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/DirectPayment/directLedger_ajax.php",
                    data: {
                        prjid: prjid,
                        type: 'prjid'
                    },
                    type: 'POST',
                    success: function(response) {
                        var rslt = $.trim(response);
                        $("#spjNm").html(rslt);
                    }
                });
            }
        });
        $('#resetBtn').click(function() {
            // Reset the form fields
            $('#directLedgerForm')[0].reset();

            // Clear Select2 selections
            $('.select2').val('').trigger('change');

            // Reset readonly input fields (if they were dynamically populated)
            $('#inpramt').val('');
            $('#paid_amt').val('');

            // Clear dynamically populated dropdowns
            $('#prjNm').html('<option value="">Select Project</option>');
            $('#spjNm').html('<option value="">Select Sub Project</option>');
            $('#ptcrt').html('<option value="">Select A Particular Name</option>');

            // Clear error messages
            $('.error-msg').text('');
            $('.error-attachments').text('');
            $('#responseMsg').text('');
        });
        // Submit form
        $('#submitBtn').click(function(e) {
            e.preventDefault();
            if ($(this).prop('disabled')) return;
            let isValid = true;
            $('.error-msg').text('');
            $('.error-attachments').text('');

            const requiredFields = ['#orgnm', '#prjNm', '#spjNm', '#othrhead', '#ptcrt', '#res_person', '#pfrDate', '#reqAmt', '#userMessage'];
            requiredFields.forEach(function(field) {
                if ($(field).val().trim() === '') {
                    $('#err-' + field.replace('#', '')).text('This field is required.');
                    isValid = false;
                }
            });

            let reqAmt = $('#reqAmt').val().trim();
            if (reqAmt !== '' && (!$.isNumeric(reqAmt) || parseFloat(reqAmt) <= 0)) {
                $('#err-reqAmt').text('Enter a valid positive amount.');
                isValid = false;
            }

            let fileInputs = $('#attachments')[0].files;
            let allowedTypes = ['pdf', 'jpg', 'jpeg', 'png', 'xls', 'xlsx', 'doc', 'docx'];

            if (fileInputs.length === 0) {
                $('#err-attachments').text('Please upload at least one file.');
                isValid = false;
            } else {
                for (let i = 0; i < fileInputs.length; i++) {
                    let fileExt = fileInputs[i].name.split('.').pop().toLowerCase();
                    if (!allowedTypes.includes(fileExt)) {
                        $('#err-attachments').text('Invalid file type uploaded.');
                        isValid = false;
                        break;
                    }
                }
            }

            if (!isValid) {
                const firstError = $('.error-msg:contains("required"):first');
                if (firstError.length) {
                    $("html, body").animate({
                        scrollTop: firstError.offset().top - 100
                    }, 500);
                }
                return;
            }
            $('#submitBtn').prop('disabled', true).text('Submitting...');
            let formData = new FormData($('#directLedgerForm')[0]);

            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/DirectPayment/insert_directLedger.php",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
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
        });
    });
</script>