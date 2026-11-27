<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../new_header.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<title>Direct Debit Payaments</title>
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
        padding: 5px;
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

<?php
if (isset($_GET['id'])) {
    $directPayId = $_GET['id'];
    $previous = $_GET['prv'];
} else {
    echo "<script>alert('Something Went Wrong please try after Some time or Contact Support Team !') history.back()</script>";
}
?>
<?php
$dledger = mysqli_query($con, " SELECT x.id AS DirectId,x.reqNo, x.paymentType,z.pfr_comp_date,z.pfr_res_prsn,x.paymentLdrHdId,x.paymentType_code, x.createdBy as CrbyId, x.createdDt, x.reqNo, x.orgId,x.prjId, x.sprjId, x.paymentTypTo_no, x.paymentLedgerTo, x.paymentLedgerTo_no, x.reqAmount, x.status, x.stageNo,x.attachment, a.fullname, b.organisation, c.pname, d.spname FROM `fin_direct_payments` x INNER JOIN fin_direct_payments_dtls z ON (x.id = z.directPayid) INNER JOIN mstr_emp a ON (x.createdBy = a.id) INNER JOIN prj_organisation b ON (x.orgId = b.id) INNER JOIN prj_project c ON (x.prjid = c.id) INNER JOIN prj_subproject d ON (x.sprjid= d.id) WHERE x.id ='$directPayId'");
$fetchdledger = mysqli_fetch_object($dledger);
?>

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
                <form name='directPaymentForm' id="directPaymentForm" enctype="multipart/form-data" method="post">
                    <div class="panel-body" style="padding:8px !important">
                        <div class="col-lg-12 col-sm-12 col-xs-12 p-0 m-0" style="padding-bottom: 5px !important;">
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="payType">Payment Type</label>
                                <input type="text" id="payType" name="payType" class="form-control" value="<?php echo $fetchdledger->paymentType; ?>" readonly>
                                <small class="text-danger error-msg" id="err-payType"></small>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="orgNameId">Organisation Name</label>
                                <select name="orgNameId" id="orgNameId" class="form-control select2">
                                    <option value="">Select Organisation</option>
                                    <?php
                                    $sql = mysqli_query($con, "SELECT id, organisation FROM prj_organisation WHERE `status`='1'");
                                    while ($result = mysqli_fetch_object($sql)) {
                                        $selected = ($fetchdledger->orgId == $result->id) ? "selected" : "";
                                        echo "<option value='" . $result->id . "' $selected>" . $result->organisation . "</option>";
                                    }
                                    ?>
                                </select>
                                <small class="text-danger error-msg" id="err-orgNameId"></small>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="prjNm">Project Name</label>
                                <select name="prjNm" id="prjNm" class="form-control select2">
                                    <option value="">Select Project</option>
                                    <?php
                                    $getPrj = mysqli_query($con, "SELECT id, pname FROM prj_project WHERE `status`='1' AND id='" . $fetchdledger->prjId . "'");
                                    while ($row = mysqli_fetch_object($getPrj)) {
                                        $selected = ($fetchdledger->prjId == $row->id) ? "selected" : "";
                                        echo "<option value='$row->id' $selected>$row->pname</option>";
                                    }
                                    ?>
                                </select>
                                <small class="text-danger error-msg" id="err-prjNm"></small>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="spjNm">Sub-project Name</label>
                                <select name="spjNm" id="spjNm" class="form-control select2">
                                    <option value="">Select Sub-project</option>
                                    <?php
                                    $getSubPrj = mysqli_query($con, "SELECT id,spname FROM `prj_subproject` WHERE `id`='" . $fetchdledger->sprjId . "'");
                                    while ($row = mysqli_fetch_object($getSubPrj)) {
                                        $selected = ($fetchdledger->sprjId == $row->id) ? "selected" : "";
                                        echo "<option value='$row->id' $selected>$row->spname</option>";
                                    }
                                    ?>
                                </select>
                                <small class="text-danger error-msg" id="err-spjNm"></small>
                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-xs-12 p-0 m-0" style="padding-bottom: 5px !important;">
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="headNm" class="required-label">Head Category</label>
                                <select name="headNm" id="headNm" class="form-control select2">
                                    <option value="">Select Head</option>
                                    <?php
                                    $gethdqr = mysqli_query($con, "SELECT `id`, `subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1' AND id IN ('1','2','3','11','12','70','73','78','108')");
                                    while ($fchhd = mysqli_fetch_object($gethdqr)) {
                                        $selected = ($fetchdledger->paymentLdrHdId == $fchhd->id) ? "selected" : "";
                                        echo "<option value='" . $fchhd->id . "' $selected>" . $fchhd->subtypenm . "</option>";
                                    }
                                    ?>
                                </select>
                                <small class="text-danger error-msg" id="err-headNm"></small>
                                <input type='hidden' id="lnkwith" name="lnkwith" value='<?php echo $fetchdledger->paymentLedgerTo ?>' readonly>
                                <input type='hidden' id="col_nm" name="col_nm" value='' readonly>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="prtCulrNm" class="required-label">Payment to be Credit to</label>
                                <select name="prtCulrNm" id="prtCulrNm" class="form-control select2">
                                    <option value="">Select Name</option>
                                    <?php
                                    $headid = $fetchdledger->paymentLdrHdId;
                                    $ptcrt_selected = $fetchdledger->paymentLedgerTo_no;
                                    $headQry = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$headid'");
                                    $fchRes = mysqli_fetch_object($headQry);
                                    $lnkwith = $fchRes->lnkwith;
                                    $col_nm = $fchRes->col_nm;

                                    if ($col_nm != '') {
                                        $qury = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith $where");
                                        while ($row = mysqli_fetch_object($qury)) {
                                            $selected = ($ptcrt_selected == $row->id) ? "selected" : "";
                                            echo "<option value='{$row->id}' $selected>{$row->$col_nm}</option>";
                                        }
                                    } else {
                                        echo "<option value='0'>NA</option>";
                                    }
                                    ?>
                                </select>
                                <small class="text-danger error-msg" id="err-prtCulrNm"></small>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="res_person" class="required-label">Responsible Person</label>
                                <select name="res_person" id="res_person" class="form-control select2">
                                    <option value="">Select Employee</option>
                                    <?php
                                    $sql = "SELECT id, fullname FROM mstr_emp WHERE status='1' ORDER BY fullname ASC";
                                    $result = mysqli_query($con, $sql);
                                    while ($row = mysqli_fetch_object($result)) {
                                        $selected = ($row->id == $fetchdledger->pfr_res_prsn) ? "selected" : "";
                                        echo '<option value="' . $row->id . '" ' . $selected . '>' . $row->fullname . '</option>';
                                    }
                                    ?>
                                </select>

                                <small class="text-danger error-msg" id="err-res_person"></small>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <div class="form-group mb-2">
                                    <label for="pfrDate" class="required-label">Transction Date</label>
                                    <input type="date" id="pfrDate" name="pfrDate" class="form-control" value="<?php echo $fetchdledger->pfr_comp_date; ?>" max="<?php echo date('Y-m-d'); ?>">
                                    <small class="text-danger error-msg" id="err-pfrDate"></small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-sm-12 col-xs-12 p-0 m-0" style="padding-bottom: 5px !important;">
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="reqAmnt" class="required-label">Request Amount</label>
                                <div class="input-group">
                                    <span class="input-group-addon">&#8377;</span>
                                    <input type="text" id="reqAmnt" name="reqAmnt" class="form-control" placeholder="Enter Amount to Request" value="<?php echo $fetchdledger->reqAmount; ?>">
                                </div>
                                <small class="text-danger error-msg" id="err-reqAmnt"></small>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                <label for="attachments" class="required-label">Attachment (PDF, Images, Word, Excel)</label>
                                <input type="file" name="attachments[]" id="attachments" multiple
                                    accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.doc,.docx">
                                <small class="text-danger error-attachments" id="err-attachments"></small>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                <label><strong>Attachments:</strong></label>
                                <div id="imgDiv" style="display: flex; flex-wrap: wrap; gap: 5px;">
                                    <?php
                                    $attachment = $fetchdledger->attachment;
                                    $paths = explode("#", $attachment);
                                    $images = [];
                                    $pdfs = [];
                                    $otherDocs = [];

                                    foreach ($paths as $path) {
                                        $path = trim($path);
                                        if (!empty($path)) {
                                            $fileInfo = pathinfo($path);
                                            $extension = strtolower($fileInfo['extension']);

                                            if (in_array($extension, ['jpeg', 'jpg', 'png', 'gif'])) {
                                                $images[] = $path;
                                            } elseif ($extension === 'pdf') {
                                                $pdfs[] = $path;
                                            } elseif (in_array($extension, ['xls', 'xlsx', 'doc', 'docx'])) {
                                                $otherDocs[] = $path;
                                            }
                                        }
                                    }

                                    // Display images
                                    foreach ($images as $path) {
                                        echo '<div style="width: 150px; height: 100px; border: 1px solid #ccc; border-radius: 5px; overflow: hidden;">';
                                        echo '<img src="Uploads/' . $directPayId . '/' . $path . '" alt="Image" style="width: 100%; height: 100%; object-fit: cover;">';
                                        echo '</div>';
                                    }

                                    echo '</div><div class="mt-1">';

                                    // Display PDFs
                                    if (!empty($pdfs)) {
                                        echo '<label><strong>PDFs:</strong></label><br>';
                                        foreach ($pdfs as $path) {
                                            echo '<a href="Uploads/' . $directPayId . '/' . $path . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
                                        }
                                    }

                                    // Display other docs
                                    if (!empty($otherDocs)) {
                                        echo '<label><strong>Other Documents:</strong></label><br>';
                                        foreach ($otherDocs as $path) {
                                            echo '<a href="Uploads/' . $directPayId . '/' . $path . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-10 divFildPCl">
                            <label for="userMessage">Message</label>
                            <textarea name="userMessage" id="userMessage" class="form-control" placeholder="Enter your message"></textarea>
                            <small class="text-danger error-msg" id="err-userMessage"></small>
                        </div>

                        <div class="col-lg-2 divFildPCl" style="margin-top:25px">
                            <button type="submit" class="btn btn-primary w-100" id="submitBtn" value="UpdateForm">Submit</button>
                        </div>

                    </div>
                </form>
            </div>

        </div>
        <!-- Debit to Payment approval history taril  -->
        <div class="row">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">
                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Approval Trail
                    </h5>
                </div>
                <div class="panel-body" style="padding: 5px;">
                    <div class="table-responsive fixed-table-container ">
                        <table class="table table-bordered table-fixed thead" id="example23" style="margin-bottom: 0px;">
                            <thead>
                                <tr>
                                    <th class="bg-dark">Sl.NO</th>
                                    <th class="bg-dark">Stage Remark</th>
                                    <th class="bg-dark">Action By</th>
                                    <th class="bg-dark">Message/Instructions</th>
                                    <th class="bg-dark">Date</th>
                                    <th class="bg-dark">Time</th>
                                    <th class="bg-dark">IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                $revmapHisTrail = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_direct_payments_his` x, `mstr_emp` y WHERE x.`createdBy`=y.`id` AND x.`directPayid`='$directPayId' ORDER BY x.id DESC");
                                while ($row89 = mysqli_fetch_object($revmapHisTrail)) {
                                    $approveTime = $row89->createdDt;
                                    $newapproveTime = date('h:i A', strtotime($approveTime));
                                    $newdate = date('d-m-Y', strtotime($approveTime)); // Correct date format
                                ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i; ?></td>
                                        <td class="text-center"><?php echo $row89->dynamicRemark ? $row89->dynamicRemark : 'Not Available'; ?></td>
                                        <td class="text-center"><?php echo $row89->fullname; ?></td>
                                        <td class="text-center"><?php echo $row89->message; ?></td>
                                        <td class="text-center"><?php echo $newdate; ?></td>
                                        <td class="text-center"><?php echo $newapproveTime; ?></td>
                                        <td class="text-center"><?php echo $row89->ip_address; ?></td>
                                    </tr>
                                <?php $i++;
                                } ?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of Debit to Payment histtory trail code -->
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


        let formSubmitted = false;

        $('#directPaymentForm').on('submit', function(e) {
            e.preventDefault();
            if (formSubmitted) return; // Prevent duplicate submission

            let isValid = true;

            const requiredFields = ['payType', 'orgNameId', 'prjNm', 'spjNm', 'headNm', 'prtCulrNm', 'res_person', 'pfrDate', 'reqAmnt', 'userMessage'];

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

            if (isNaN(reqAmnt) || reqAmnt <= 0) {
                isValid = false;
                const field = $('#reqAmnt');
                $('#err-reqAmnt').text('Requested amount must be greater than 0.');
                field.addClass('is-invalid');
                setTimeout(() => {
                    $('#err-reqAmnt').text('');
                    field.removeClass('is-invalid');
                }, 5000);
            }


            if (isValid) {
                formSubmitted = true; // prevent multiple submissions
                $('#submitBtn').prop('disabled', true); // disable submit button

                const formData = new FormData(this);

                formData.append('formType', 'UpdateInvEntry'); // Append formType to the FormData
                formData.append('DirectPOEdit', "<?php echo $directPayId; ?>"); // Append formType to the FormData
                formData.append('reqNo', "<?php echo $fetchdledger->reqNo; ?>"); // Append formType to the FormData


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

        if (files.length != 0) {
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
            if (orgNameId !== '' && orgNameId != '0') {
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