<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<?php include_once('../../../workflownotif.php');  ?>
<?php require_once('../../../new_header.php'); ?>
<?php include('../../../approvalmatrixfunction.php');
require_once('../../dbFun.php');
$db = new Dbfun($con);

?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<title>Edit Project Credit Limit</title>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$user_ip = $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;

$cr_limit_id = isset($_GET['id']) ? $_GET['id'] : '';
$previous = $_GET['prv'];

if (!$cr_limit_id) {
    echo "<script>alert('Invalid Request');</script>";
    echo '<script>history.back()</script>';
    exit;
}

// Fetch project credit limit details
$qry = mysqli_query($con, "SELECT * FROM `project_cr_limit` WHERE `id` = '$cr_limit_id'");
$data = mysqli_fetch_object($qry);
$projectid9 = $data->project_id;

if (($data->status != 0 || $data->status != 3) && $sessionid != $data->created_by) {
?><script>
        alert('In Valid Request Or not authorized Person for this Action');
        history.back()
    </script>
<?php
    exit;
}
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
    <section class="col-lg-12 top-sec p-1">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center"> Project Credit Limit Request Edit
                    <span class="float-right list_icon mt-1">
                        <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row mb-3">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <form name="creditForm" id="creditForm" enctype="multipart/form-data" method="post">
                    <div class="panel-body" style="padding:8px !important">
                        <input type="hidden" name="cr_limit_id" id="cr_limit_id" value="<?php echo $cr_limit_id; ?>" readonly>

                        <div class="col-lg-12 p-0">
                            <!-- Project Name -->
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="prjNm">Project Name</label>
                                <select name="prjNm" id="prjNm" class="form-control select2">
                                    <option value="">Select Project</option>
                                    <?php
                                    $ven = "SELECT id,pname FROM `prj_project` WHERE `status`= '1'";
                                    $ftchmat = mysqli_query($con, $ven);
                                    while ($rowm = mysqli_fetch_object($ftchmat)) {
                                        echo "<option value='{$rowm->id}' " . ($rowm->id == $data->project_id ? 'selected' : '') . ">{$rowm->pname}</option>";
                                    }
                                    ?>
                                </select>
                                <small class="text-danger error-msg" id="err-prjNm"></small>
                            </div>
                            <!-- Project Total Value -->
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="PrjTotValue">Project Total Value</label>
                                <div class="input-group">
                                    <span class="input-group-addon">&#8377;</span>
                                    <input type="text" id="PrjTotValue" name="PrjTotValue" class="form-control" value="" readonly>
                                </div>
                                <small class="text-danger error-msg" id="err-PrjTotValue"></small>
                                <input type="hidden" name="credit_type" id="credit_type" value="">
                            </div>
                            <!-- Credit Limit Percentage -->
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="credit_prcntInp">Credit Limit Percentage (%)</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa-solid fa-percent"></i></span>
                                    <input type="text" id="credit_prcntInp" name="credit_prcntInp" class="form-control" value="<?php echo $data->credit_prcnt; ?>">
                                </div>
                                <small class="text-danger error-msg" id="err-credit_prcntInp"></small>
                            </div>
                            <!-- Credit Limit Amount -->
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="crLimitAmount">Credit Limit Amount</label>
                                <div class="input-group">
                                    <span class="input-group-addon">&#8377;</span>
                                    <input type="text" id="crLimitAmount" name="crLimitAmount" class="form-control" value="<?php echo $data->credit_amount; ?>">
                                </div>
                                <small class="text-danger error-msg" id="err-crLimitAmount"></small>
                            </div>
                        </div>

                        <div class="col-lg-12 p-0">
                            <!-- From Date -->
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="stdate">From Date</label>
                                <input type="date" name="stdate" id="stdate" class="form-control" autocomplete="off" min="<?php echo date('Y-m-d', strtotime($data->created_dt)); ?>" value="<?php echo $data->form_date; ?>">
                                <small class="text-danger error-msg" id="err-stdate"></small>
                            </div>
                            <!-- To Date -->
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="endate">To Date (Expiry Date)</label>
                                <input type="date" name="endate" id="endate" class="form-control" autocomplete="off" min="<?php echo date('Y-m-d'); ?>" value="<?php echo $data->exp_date; ?>">
                                <small class="text-danger error-msg" id="err-endate"></small>
                            </div>
                            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                <span class="AlertMessage text-danger" id="AlertMessage"></span>
                            </div>
                        </div>


                        <div class="col-lg-12 p-0">
                            <!-- Message -->
                            <div class="col-lg-10 divFildPCl">
                                <label for="userMessage">Message</label>
                                <textarea name="userMessage" id="userMessage" class="form-control" placeholder="Enter your message"></textarea>
                                <small class="text-danger error-msg" id="err-userMessage"></small>
                            </div>
                            <!-- Submit Button -->
                            <div class="col-lg-2 divFildPCl" style="margin-top:25px">
                                <button type="submit" class="btn btn-primary w-100" id="submitBtn">Submit</button>
                            </div>
                        </div>


                    </div>
                </form>
            </div>
        </div>
        <div class="row mb-3">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-head  clearfix  bg-dark">
                    <h5 class=" fw-bolder ml-1">Action History</h5>
                </div>
                <div class="panel-body p-2">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive" style="max-height: 187px; overflow-y: auto;">
                        <table id="approvalHistoryTable" class="table table-bordered">
                            <thead style="background-color: gainsboro; position: sticky; top: 0; z-index: 1;">
                                <tr>
                                    <th class="text-center">Sl. No</th>
                                    <!--<th class="text-center">Status</th>-->
                                    <th class="text-center">Remark</th>
                                    <th class="text-center">Approved By</th>
                                    <th class="text-center">Message</th>
                                    <th class="text-center">Approved Date</th>
                                    <th class="text-center">IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1;
                                $qry_history = mysqli_query($con, "SELECT * FROM `project_cr_limit_history` WHERE `ref_id` = '$cr_limit_id'");
                                while ($history = mysqli_fetch_object($qry_history)) {

                                    $approve_by = $history->approve_by;
                                    $fullanme = $db->shownamefromidAlt('fullname', 'mstr_emp', "id=$approve_by");
                                    $status = $history->status;
                                    if ($status == 1) {
                                        $messg = "Finally Approved";
                                        $color = "Green";
                                    } else if ($status == 0) {
                                        $messg =  "Pending";
                                        $color = "#ffb019";
                                    } else if ($status == 6) {
                                        $messg = "Rejected";
                                        $color = "darkred";
                                    } else if ($status == 4) {
                                        $messg = "Hold";
                                        $color = "#fb506e";
                                    } else if ($status == 3) {
                                        $messg = "Rechecked";
                                        $color = "#fb506e";
                                    } else {
                                        $messg = "passed";
                                        $color = "darkblue";
                                    }
                                ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i; ?></td>
                                        <!--<td class="text-center" style="color:<?php echo $color; ?>"><b><i><?php echo $messg; ?></i></b></td>-->
                                        <td class="text-center"><?php echo $history->remark; ?></td>
                                        <td class="text-center"><?php echo $fullanme; ?></td>
                                        <td class="text-center"><?php echo $history->msg; ?></td>
                                        <td class="text-center"><?php echo date('d-m-Y H:i:s', strtotime($history->approve_date)); ?></td>
                                        <td class="text-center"><?php echo $history->appv_ip; ?></td>
                                    </tr>
                                <?php $i++;
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div id="Loader"></div>

    </section>
</div>

<!-- Validation and submisison part goes hear -->
<script>
    $(document).ready(function() {

        // --- Percentage field validation + auto calculation ---
        $(document).on('blur', '#credit_prcntInp', function() {
            const $input = $(this);
            const val = $input.val().trim();
            const $errorBox = $('#err-credit_prcntInp');

            if (val === '' || isNaN(val) || parseFloat(val) < 0 || parseFloat(val) > 100) {
                $errorBox.text('Percentage must be between 0 and 100.');
                $("#crLimitAmount").val(0);
                $input.addClass('is-invalid');
                setTimeout(() => {
                    $errorBox.text('');
                    $input.removeClass('is-invalid');
                }, 5000);
            } else {
                $errorBox.text('');
                $input.removeClass('is-invalid');
                calculateCredit();
            }
        });

        // --- Form Submit Validation ---
        let formSubmitted = false;

        $('#creditForm').on('submit', function(e) {
            e.preventDefault();
            if (formSubmitted) return;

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
                $(`#err-${id}`).text(message);

                setTimeout(() => {
                    $(`#${id}`).removeClass('is-invalid');
                    $(`#err-${id}`).text('');
                }, 5000);
            };

            /* ---------------- 1. Project Selection ---------------- */
            const prjNm = $('#prjNm').val()?.trim();
            if (!prjNm) {
                triggerError('prjNm', 'Please select a project.');
                return;
            }

            /* ---------------- 2. Business Logic (Credit Type & Values) ---------------- */
            const prjValueRaw = $('#PrjTotValue').val()?.trim();
            const prjValue = parseFloat(prjValueRaw) || 0;
            const credit_type = $("#credit_type").val();
            const crAmtRaw = $('#crLimitAmount').val()?.trim();
            const crAmt = parseFloat(crAmtRaw) || 0;
            const creditPctRaw = $('#credit_prcntInp').val()?.trim();
            const creditPct = parseFloat(creditPctRaw) || 0;

            if (credit_type == '3') {
                // Rule: Type 3 but Project Value is present -> Percentage Required
                if (prjValue > 0) {
                    if (!creditPctRaw || isNaN(creditPct) || creditPct <= 0 || creditPct > 100) {
                        triggerError('credit_prcntInp', 'Project Value exists. Please provide a percentage (1-100%).');
                        return;
                    }
                }
                // Rule: Type 3 and No Project Value -> Manual Amount Entry
                else {
                    if (crAmt <= 0) {
                        triggerError('crLimitAmount', 'No Project Value found. Enter Credit Amount manually.');
                        return;
                    }
                }
            } else {
                // Rule: Not Type 3 -> Standard strict check
                if (prjValue <= 0) {
                    triggerError('PrjTotValue', 'Project Value must be greater than 0.');
                    return;
                }
                if (isNaN(creditPct) || creditPct <= 0 || creditPct > 100) {
                    triggerError('credit_prcntInp', 'Credit percentage must be between 1 and 100.');
                    return;
                }
                if (crAmt <= 0 || crAmt > prjValue) {
                    triggerError('crLimitAmount', 'Credit amount must be > 0 and ≤ Project Value.');
                    return;
                }
            }

            /* ---------------- 3. Dates ---------------- */
            const stdate = $('#stdate').val();
            const endate = $('#endate').val();

            if (!stdate) {
                triggerError('stdate', 'Please select From Date.', false);
                return;
            }
            if (!endate) {
                triggerError('endate', 'Please select Expiry Date.', false);
                return;
            }

            const start = new Date(stdate);
            const end = new Date(endate);
            if (end < start) {
                triggerError('endate', 'Expiry Date must be after From Date.');
                return;
            }

            /* ---------------- 4. Message ---------------- */
            const message = $('#userMessage').val()?.trim();
            if (!message) {
                triggerError('userMessage', 'Message is required.');
                return;
            }

            /* ---------------- 5. Final Submit ---------------- */
            formSubmitted = true;
            $('#submitBtn').prop('disabled', true);

            const formData = new FormData(this);
            formData.append('formType', 'UpdateInvEntry');

            $.ajax({
                url: 'submission_hendling.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $("#Loader").html(`<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="70" height="70"><image width="70" height="70" xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png"/></svg></div>`);
                },
                success: function(response) {
                    setTimeout(() => $("#Loader").html(''), 1500);
                    let res;
                    try {
                        res = (typeof response === 'string') ? JSON.parse(response) : response;
                    } catch (e) {
                        Swal.fire({
                            icon: "error",
                            title: "Unexpected server response"
                        });
                        formSubmitted = false;
                        $('#submitBtn').prop('disabled', false);
                        return;
                    }

                    Swal.fire({
                        icon: res.status === 'success' ? "success" : "warning",
                        title: res.message,
                        position: "top",
                        timer: 5000,
                        showConfirmButton: true
                    }).then(() => {
                        if (typeof navigateBack === "function") navigateBack();
                    });

                    if (res.status === 'success') {
                        $('#creditForm')[0].reset();
                    } else {
                        formSubmitted = false;
                        $('#submitBtn').prop('disabled', false);
                    }
                },
                error: function() {
                    setTimeout(() => $("#Loader").html(''), 1500);
                    formSubmitted = false;
                    $('#submitBtn').prop('disabled', false);
                    Swal.fire({
                        icon: "error",
                        title: "Error submitting form. Try again."
                    });
                }
            });
        });


        // --- Credit Calculation ---
        function calculateCredit() {
            var prjValue = parseFloat($("#PrjTotValue").val() || 0);
            var percent = parseFloat($("#credit_prcntInp").val() || 0);

            var creditAmount = ((prjValue * percent) / 100).toFixed(2);
            $("#crLimitAmount").val(creditAmount);
        }
    });
</script>

<!-- Backbutton Script -->
<script>
    // Back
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


    $(document).ready(function() {
        $('#backButton').on('click', navigateBack);

        function isDateInPast(date) {
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            return new Date(date) < today;
        }
    });
</script>

<!-- Dynamic get details value and filed goes hear -->
<script type="text/javascript">
    $(document).ready(function() {
        var project_id9 = '<?php echo $projectid9; ?>';

        if (project_id9 != '') {
            $.ajax({
                url: "GetValueAll.php",
                data: {
                    action: 'getPrjValue',
                    p_id: project_id9
                },
                type: 'POST',
                beforeSend: function() {
                    $("#Loader").html(`<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="70" height="70"><image width="70" height="70" xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png"/></svg></div>`);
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
                    setTimeout(() => $("#Loader").html(''), 1500);
                }
            });
        }


        $("#prjNm").change(function() {
            var project_id = $("#prjNm").val();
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
                        $("#Loader").html(`<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="70" height="70"><image width="70" height="70" xlink:href="https://erpsurya.co.in/basic/settings/images/logo2.png"/></svg></div>`);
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
                        setTimeout(() => $("#Loader").html(''), 1500);
                    }
                });
            }
        });


    });

    $(function() {
        $('#datetimepicker1,#datetimepicker2').datetimepicker({
            format: 'YYYY-MM-DD'
        });
    });
</script>

<!-- Date validation part and DAte logic goes hear -->
<script>
    const stdateInput = document.getElementById('stdate');
    const endateInput = document.getElementById('endate');
    const stdateError = document.getElementById('err-stdate');
    const endateError = document.getElementById('err-endate');

    stdateInput.addEventListener('change', function() {
        const stdate = this.value;

        if (stdate) {
            endateInput.min = stdate; // Ensure end date can't be before start
            endateInput.disabled = false;
            endateError.textContent = "";
        } else {
            endateInput.disabled = true;
            endateInput.value = "";
            endateError.textContent = "Please select a From Date first.";
        }

        validateDates();
    });

    endateInput.addEventListener('change', validateDates);

    function validateDates() {
        const stdate = stdateInput.value;
        const endate = endateInput.value;

        stdateError.textContent = "";
        endateError.textContent = "";

        const today = new Date().toISOString().split('T')[0];

        // Check start date validity
        if (stdate && new Date(stdate) < new Date(today)) {
            stdateError.textContent = "From Date cannot be in the past.";
            return;
        }

        // Check end date validity
        if (stdate && endate && new Date(endate) < new Date(stdate)) {
            stdateError.textContent = "From Date cannot be greater than To Date.";
            endateError.textContent = "Expiry Date must be after or equal to From Date.";
        }
    }
</script>
<?php require_once('../../../new_footer.php'); ?>