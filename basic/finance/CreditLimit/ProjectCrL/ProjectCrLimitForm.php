<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<?php include_once('../../../workflownotif.php');  ?>
<?php require_once('../../../new_header.php'); ?>
<?php include('../../../approvalmatrixfunction.php'); ?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<title>Project Crdit Limit</title>
<?php
$empid = $_SESSION['ERP_SESS_ID'];
$user_ip = $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;
$previous = $_GET['prv'];

?>
<style>
    /* Ensure table body has a defined height for scrolling */
    @media screen and (max-width: 430px) {
        #wrapper {
            padding-top: 67px;
        }
    }

    .iti {
        position: relative;
        display: block;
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
        vertical-align: middle;
        padding: 10px;
        border: 1px solid #ddd;
    }

    .required-label::after {
        content: " *";
        color: red;
        font-weight: bold;
    }

    .divFildPCl {
        padding-left: 0px !important;
        padding-bottom: 9px;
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
    <section class="top-sec">

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Project Credit Limit Request
                    <span class="float-right list_icon mt-1">
                        <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>


        <div class="panel panel-default">
            <div class="panel-body " style="padding:16px 0px 0px 0px !important">
                <form id="creditForm" class="form-row" method="post">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pb-1">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="name">Project Name</label>
                                <select name="project_id" id="project_id" class="form-control select2">
                                    <?php
                                    $ven = "SELECT id,pname FROM `prj_project` WHERE `status`= '1'";
                                    $ftchmat = mysqli_query($con, $ven);
                                    ?>
                                    <option value="">Select Project</option>
                                    <?php while ($rowm = mysqli_fetch_object($ftchmat)) { ?>
                                        <?php echo "<option value='" . $rowm->id . "'>" . $rowm->pname . "</option>"; ?>
                                    <?php } ?>
                                </select>
                                <div class="col-md-12" id="Prjmsgdiv" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 10px;" id="Prjmsg"></strong>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="Spj_val">Total Project Value</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" id="Totprj_val" name="Totprj_val" placeholder="Project Value" class="form-control" autocomplete="off" value="" readonly>
                                </div>
                                <input type="hidden" name="credit_type" id="credit_type" value="">
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="cr_p">Credit Percentage (%)</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa-solid fa-percent"></i></span>
                                    <input type="text" name="credit_prcntInp" id="credit_prcntInp" placeholder="Enter Credit %" class="form-control" autocomplete="off">
                                </div>
                                <div class="col-md-12" id="jobpmsgdiv" style="display:block;" align="center">
                                    <strong style="color:red;font-size: 10px;" id="err-credit_prcntInp"></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="amount">Credit Amount</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="crLimitAmount" onKeyPress="return 0" id="crLimitAmount" placeholder="Enter Amount" class="form-control" autocomplete="off" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="stdate">From Date</label>
                                <input type="date" name="stdate" id="stdate" class="form-control" autocomplete="off" min="<?php echo date('Y-m-d'); ?>">
                                <strong style="color:red;font-size: 10px;" id="stdateError"></strong>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="endate">To Date (Expiry Date)</label>
                                <input type="date" name="endate" id="endate" class="form-control" autocomplete="off" min="<?php echo date('Y-m-d'); ?>" disabled>
                                <strong style="color:red;font-size: 10px;" id="endateError"></strong>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                            <span class="AlertMessage text-danger" id="AlertMessage"></span>
                        </div>

                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                            <div class="form-group">
                                <label for="amount">Message</label>
                                <textarea name="mymsg" id="mymsg" placeholder="Enter Message" class="form-control" autocomplete="off"></textarea>
                                <strong style="color:red;font-size: 10px;" id="mymsgError"></strong>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                            <div class="form-group text-right" style="margin-top:42px">
                                <input type="submit" name="crdtsbmt" id="crdtsbmt" value="SUBMIT" class="btn btn-success">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div id="Loader"></div>
    </section>
</div>


<script>
    $(document).ready(function() {
        let formSubmitted = false;


        $('#creditForm').on('submit', function(e) {
            e.preventDefault();
            if (typeof formSubmitted !== 'undefined' && formSubmitted) return; // Prevent double submit

            let isValid = true;

            // --- Helper Function for Both Alert and Visual Feedback ---
            const triggerError = (id, message, useSwal = true) => {
                isValid = false;
                if (useSwal) {
                    Swal.fire({
                        icon: "warning",
                        title: message,
                        position: "top",
                        timer: 4000,
                        showConfirmButton: false
                    });
                }
                $(`#${id}`).addClass('is-invalid');
                $(`#err-${id}`).text(message); // Ensure you have spans like <span id="err-id"></span>

                // Specific handling for project_id custom div
                if (id === 'project_id') {
                    $('#Prjmsgdiv').show();
                    $('#Prjmsg').text(message);
                }

                setTimeout(() => {
                    $(`#${id}`).removeClass('is-invalid');
                    $(`#err-${id}`).text('');
                    if (id === 'project_id') $('#Prjmsgdiv').hide();
                }, 5000);
            };

            /* ---------------- 1. Project Selection ---------------- */
            const project_id = $('#project_id').val()?.trim();
            if (!project_id) {
                triggerError('project_id', 'Please select a project.');
                return;
            }

            /* ---------------- 2. Business Logic Validation ---------------- */
            const prjValueRaw = $('#Totprj_val').val()?.trim();
            const prjValue = parseFloat(prjValueRaw) || 0;
            const credit_type = $("#credit_type").val();
            const crAmountRaw = $('#crLimitAmount').val()?.trim();
            const crAmount = parseFloat(crAmountRaw) || 0;
            const creditPctRaw = $('#credit_prcntInp').val()?.trim();
            const creditPct = parseFloat(creditPctRaw) || 0;

            if (credit_type == '3') {
                // Rule: Type 3 but Project Value is present -> Percentage is Required
                if (prjValue > 0) {
                    if (!creditPctRaw || isNaN(creditPct) || creditPct <= 0 || creditPct > 100) {
                        triggerError('credit_prcntInp', 'Project Value is present. Please provide 1-100%.');
                        return;
                    }
                }
                // Rule: Type 3 and No Project Value -> Manual Amount Entry
                else {
                    if (crAmount <= 0) {
                        triggerError('crLimitAmount', 'No Project Value found. Please enter Credit Amount manually.');
                        return;
                    }
                }
            } else {
                // Rule: Not Type 3 -> Standard strict check
                if (prjValue <= 0) {
                    triggerError('Totprj_val', 'Project Value must be greater than 0 for this credit type.');
                    return;
                }
                if (isNaN(creditPct) || creditPct <= 0 || creditPct > 100) {
                    triggerError('credit_prcntInp', 'Credit percentage must be between 1 and 100.');
                    return;
                }
                if (crAmount <= 0 || crAmount > prjValue) {
                    triggerError('crLimitAmount', 'Credit amount must be > 0 and cannot exceed Project Value.');
                    return;
                }
            }

            /* ---------------- 3. Date Validation ---------------- */
            const stdate = $('#stdate').val();
            const endate = $('#endate').val();

            if (!stdate) {
                triggerError('stdate', 'Please select From Date.', false);
                $('#stdateError').text('Please select From Date.'); // Backwards compatibility with your existing IDs
                return;
            }
            if (!endate) {
                triggerError('endate', 'Please select Expiry Date.', false);
                $('#endateError').text('Please select Expiry Date.');
                return;
            }

            const start = new Date(stdate);
            const end = new Date(endate);
            if (end < start) {
                triggerError('endate', 'Expiry Date must be after From Date.');
                return;
            }

            /* ---------------- 4. Message Validation ---------------- */
            const message = $('#mymsg').val()?.trim();
            if (!message) {
                triggerError('mymsg', 'Message is required.');
                return;
            }

            /* ---------------- 5. Final Ajax Submit ---------------- */
            window.formSubmitted = true; // Use window scope to ensure it's tracked
            $('#crdtsbmt').prop('disabled', true);

            const formData = new FormData(this);
            formData.append('formType', 'NewInvEntry');

            $.ajax({
                url: 'submission_hendling.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $("#Loader").html(`
                <div id="preloader-background">
                    <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                    <svg id="centre-logo" width="0.833in" height="0.931in">
                        <image x="0px" y="0px" width="70px" height="70px" xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" />
                    </svg>
                </div>
            `);
                },
                success: function(response) {
                    $("#Loader").html('');
                    let res;
                    try {
                        res = (typeof response === 'string') ? JSON.parse(response) : response;
                    } catch (e) {
                        Swal.fire({
                            icon: "error",
                            title: "Unexpected server response",
                            position: "top"
                        });
                        window.formSubmitted = false;
                        $('#crdtsbmt').prop('disabled', false);
                        return;
                    }

                    Swal.fire({
                        icon: res.status === 'success' ? "success" : "warning",
                        title: res.message,
                        position: "top",
                        timer: 5000,
                        showConfirmButton: true
                    }).then(() => {
                        if (res.status === 'success') {
                            if (typeof navigateBack === "function") navigateBack();
                        } else {
                            window.formSubmitted = false;
                            $('#crdtsbmt').prop('disabled', false);
                        }
                    });

                    if (res.status === 'success') {
                        $('#creditForm')[0].reset();
                    }
                },
                error: function() {
                    $("#Loader").html('');
                    window.formSubmitted = false;
                    $('#crdtsbmt').prop('disabled', false);
                    Swal.fire({
                        icon: "error",
                        title: "Network Error. Please try again.",
                        position: "top"
                    });
                }
            });
        });


        $(document).on('blur', '#credit_prcntInp', function() {
            const $input = $(this);
            const val = $input.val().trim();
            const id = $input.attr('id');
            const $errorBox = $('#err-credit_prcntInp');

            if (val === '' || isNaN(val) || parseFloat(val) < 0) {
                $input.addClass('is-invalid').val('');
                $errorBox.text('Amount must be a valid non-negative number.');

                setTimeout(() => {
                    $input.css("border", "1px solid red");
                    $errorBox.text('');
                }, 5000);
            } else {
                $input.css("border", "1px solid black");
                $errorBox.text('');
            }
            calculateCredit()
        });
    });
</script>

<!-- Dynamic Back Funcation hear -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#backButton').on('click', navigateBack);

        $("#project_id").change(function() {
            var project_id = $("#project_id").val();
            $("#credit_prcntInp").val('');
            $("#stdate").val('');
            $("#endate").val('');
            $("#crLimitAmount").val('');
            if (project_id != "") {
                $.ajax({
                    url: "GetValueAll.php",
                    data: {
                        action: 'getPrjValue',
                        p_id: project_id
                    },
                    type: 'POST',
                    beforeSend: function() {
                        $("#Loader").html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
                    },
                    success: function(response) {
                        var data = (typeof response === "string") ? JSON.parse(response) : response;

                        var projectValue = data.project_value;
                        var creditType = data.credit_type;
                        if (creditType == '3' && (parseFloat(projectValue) == 0 || projectValue == '')) {
                            $("#credit_prcntInp").prop('readonly', true);
                            $("#crLimitAmount").prop('readonly', false);
                            $("#AlertMessage").html('If a Project Value has been declared, the associated credit limit will be automatically marked as expired or rejected.');
                        } else {
                            $("#credit_prcntInp").prop('readonly', false);
                            $("#crLimitAmount").prop('readonly', true);
                            $("#AlertMessage").html('');
                        }

                        $("#Totprj_val").val(projectValue);
                        $("#credit_type").val(creditType);
                        $("#Loader").html('');
                    }
                });
            }
        });

    });

    function navigateBack(event) {
        if (event) event.preventDefault();
        let parentReloaded = false;

        var previousPageURLs = sessionStorage.getItem('previousPageURLsSpjCrl');
        if (previousPageURLs) {
            window.location.href = previousPageURLs;
        } else {
            <?php
            $redirectUrl = '';
            if ($previous == 'lst1') {
                $redirectUrl = 'projectCrList.php';
            } else if ($previous == 'lst2') {
                $redirectUrl = 'projectCrListApv.php';
            } else {
                $redirectUrl = 'MyprojectCrList.php';
            }
            echo "window.location.href = '" . addslashes($redirectUrl) . "';";
            ?>
        }
    }

    function calculateCredit() {
        var prjValue = parseFloat($("#Totprj_val").val() || 0);
        var percent = parseFloat($("#credit_prcntInp").val() || 0);

        var creditAmount = ((prjValue * percent) / 100).toFixed(2);
        $("#crLimitAmount").val(creditAmount);
    }


    $(function() {
        $('#datetimepicker1,#datetimepicker2').datetimepicker({
            format: 'YYYY-MM-DD'
        });
    });
</script>


<!-- Date Funcation -->
<script>
    document.getElementById('stdate').addEventListener('change', function() {
        const stdate = this.value;
        const endate = document.getElementById('endate');

        if (stdate) {
            endate.min = stdate;
            endate.disabled = false;
            endateError.textContent = "";
        } else {
            endate.disabled = true;
            endate.value = "";
            endateError.textContent = "Please select a From Date first.";
        }
    });

    document.getElementById('stdate').addEventListener('change', validateDates);
    document.getElementById('endate').addEventListener('change', validateDates);

    function validateDates() {
        const stdate = document.getElementById('stdate').value;
        const endate = document.getElementById('endate').value;
        const stdateError = document.getElementById('stdateError');
        const endateError = document.getElementById('endateError');

        const today = new Date().toISOString().split('T')[0]; // Get today's date in 'YYYY-MM-DD' format

        // Clear previous error messages
        stdateError.textContent = "";
        endateError.textContent = "";

        if (stdate) {
            // Check if the start date is in the past
            if (new Date(stdate) < new Date(today)) {
                stdateError.textContent = "From Date cannot be in the past.";
            } else if (endate) {
                // If start date is valid, check if it is greater than end date
                if (new Date(stdate) > new Date(endate)) {
                    stdateError.textContent = "From Date cannot be greater than To Date.";
                    endateError.textContent = "To Date must be greater than or equal to From Date.";
                } else {
                    // If both dates are valid, clear any errors
                    stdateError.textContent = "";
                    endateError.textContent = "";
                }
            }
        } else if (endate) {
            // If end date is provided but start date is not, clear the error messages
            stdateError.textContent = "";
            endateError.textContent = "";
        }
    }
</script>

<?php require_once('../../../new_footer.php'); ?>