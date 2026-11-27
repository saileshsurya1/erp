<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../new_header.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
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

<?php
if (isset($_GET['id'])) {
    $directPayId = $_GET['id'];
    $previous = $_GET['prv'];
} else {
    echo "<script>alert('Something Went Wrong please try after Some time or Contact Support Team !') history.back()</script>";
}
?>
<?php
$vnqr = mysqli_query($con, " SELECT x.id AS DirectId, x.paymentType, x.createdBy as CrbyId, x.createdDt, x.reqNo, x.orgId,x.prjId, x.sprjId, x.paymentTypTo_no, x.paymentLedgerTo, x.paymentLedgerTo_no, x.reqAmount, x.status, x.stageNo,x.attachment, a.fullname, b.organisation, c.pname, d.spname FROM `fin_direct_payments` x INNER JOIN mstr_emp a ON (x.createdBy = a.id) INNER JOIN prj_organisation b ON (x.orgId = b.id) INNER JOIN prj_project c ON (x.prjid = c.id) INNER JOIN prj_subproject d ON (x.sprjid= d.id) WHERE x.id ='$directPayId'");

$fetchDirectPOpay = mysqli_fetch_object($vnqr);

$DirectId = $fetchDirectPOpay->DirectId;
$paymentType = $fetchDirectPOpay->paymentType;
$CrbyId = $fetchDirectPOpay->CrbyId;
$createdDt = $fetchDirectPOpay->createdDt;
$reqNo = $fetchDirectPOpay->reqNo;
$orgId = $fetchDirectPOpay->orgId;
$prjId = $fetchDirectPOpay->prjId;
$sprjId = $fetchDirectPOpay->sprjId;
$attachment = $fetchDirectPOpay->attachment;
$paymentTypTo_no = $fetchDirectPOpay->paymentTypTo_no;  // PO number or JO NUmber

$paymentLedgerTo = $fetchDirectPOpay->paymentLedgerTo;  // it will know tthat prj_venodr, prj_supplier
$paymentLedgerTo_no = $fetchDirectPOpay->paymentLedgerTo_no; // table id 

$reqAmount = $fetchDirectPOpay->reqAmount;
$status = $fetchDirectPOpay->status;
$stageNo = $fetchDirectPOpay->stageNo;

$fullname = $fetchDirectPOpay->fullname;
$organisation = $fetchDirectPOpay->organisation;
$pname = $fetchDirectPOpay->pname;
$spname = $fetchDirectPOpay->spname;

if ($paymentType == 'Debit to PO' || $paymentType == 'Debit to PO & Ledger') { // Not used this in feature may be reuired to use this 
    $col_nm = 'supplier_name';
} else if ($paymentType == 'Debit to JO') {
    $col_nm = 'vendor_name';
}


?>

<div id="page-wrapper">
    <section class="col-lg-12 top-sec p-1">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center"> Direct <?Php echo $paymentType; ?>
                    <span class="float-right list_icon mt-1">
                        <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>

        <!-- Payment Request Panel -->
        <div class="row mb-3">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <form name='form' id="directPOForm" enctype="multipart/form-data" method="post">
                    <div class="panel-body" style="padding:8px !important">
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="payType">Payment Type</label>
                            <input type="text" id="payType" name="payType" class="form-control" value="<?Php echo $paymentType; ?>" readonly>
                            <small class="text-danger error-msg" id="err-payType"></small>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="suplrNm">Supplier Name</label>
                            <select name="prtclrNm" id="suplrNm" class="form-control select2">
                                <option value="">Select Supplier</option>
                                <?php
                                $supquery = mysqli_query($con, "SELECT a.id,a.supplier_name FROM prj_supplier a WHERE sup_status='1' AND a.id IS NOT NULL ORDER BY a.supplier_name ASC");
                                while ($res = mysqli_fetch_object($supquery)) {
                                    $selected = ($res->id == $paymentLedgerTo_no) ? 'selected' : '';
                                    echo '<option value="' . $res->id . '" ' . $selected . '>' . $res->supplier_name . '</option>';
                                }
                                ?>
                            </select>
                            <small class="text-danger error-msg" id="err-suplrNm"></small>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="prjNm">Project Name</label>
                            <select name="prjNm" id="prjNm" class="form-control select2">
                                <option value="">Select Project</option>
                                <?php
                                $query = mysqli_query($con, "SELECT x.prj_id as id, y.pname FROM prj_po_order x, prj_project y WHERE x.status='1' AND x.prj_id = y.id AND x.supl_name = '$paymentLedgerTo_no' GROUP BY y.id ORDER BY y.pname ASC");
                                while ($row = mysqli_fetch_assoc($query)) {
                                    $selected = ($row['id'] == $prjId) ? 'selected' : '';
                                    echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['pname'] . '</option>';
                                } ?>
                                <!-- PHP options here -->
                            </select>
                            <small class="text-danger error-msg" id="err-prjNm"></small>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="spjNm">Sub-project Name</label>
                            <select name="spjNm" id="spjNm" class="form-control select2">
                                <option value="">Select Sub-project</option>
                                <?php $query = mysqli_query($con, "SELECT x.sp_id as id, y.spname FROM prj_po_order x, prj_subproject y WHERE x.status='1' AND x.sp_id = y.id AND x.supl_name = '$paymentLedgerTo_no' AND x.prj_id = '$prjId' GROUP BY y.id ORDER BY y.spname ASC");

                                while ($row = mysqli_fetch_assoc($query)) {
                                    $selected = ($row['id'] == $sprjId) ? 'selected' : '';
                                    echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['spname'] . '</option>';
                                } ?>
                            </select>
                            <small class="text-danger error-msg" id="err-spjNm"></small>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="poList">PO Name</label>
                            <select name="po_Or_joNm" id="poList" class="form-control select2">
                                <option value="">Select PO</option>
                                <?php
                                $query = mysqli_query($con, "SELECT po_no FROM `prj_po_order` WHERE `status`='1' AND `po_acceptance_status`='1' AND `prj_id`='$prjId' AND sp_id='$sprjId' AND `supl_name`='$paymentLedgerTo_no'");
                                while ($row = mysqli_fetch_assoc($query)) {
                                    $selected = ($row['po_no'] == $paymentTypTo_no) ? 'selected' : '';
                                    echo '<option value="' . $row['po_no'] . '" ' . $selected . '>' . $row['po_no'] . '</option>';
                                }
                                ?>
                            </select>
                            <small class="text-danger error-msg" id="err-poList"></small>
                        </div>

                        <!-- Input fields with rupee icon -->
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="orgName">Organisation Name</label>
                            <input type="text" id="orgName" name="orgName" class="form-control" value="<?php echo $organisation; ?>" disabled>
                            <input type="hidden" id="orgNameId" name="orgNameId" class="form-control" value="<?php echo $orgId; ?>" readonly>
                            <small class="text-danger error-msg" id="err-orgName"></small>
                        </div>
                        <?php
                        $directPayDetilsQ = mysqli_query($con, "SELECT `id`, `directPayid`, `paymentType`, `paymentTypTo_no_val`, `paymentTypTo_no_Inprocs`, `paymentTypTo_no_paid`, `paymentTypTo_no_blnc`, `paymentLedgerTo_no_val`, `LedgerTo_no_Crlim_id`, `paymentLedgerTo_no_Inprocs`, `paymentLedgerTo_no_paid`, `paymentLedgerTo_no_blnc`, `reqAmount` FROM `fin_direct_payments_dtls` WHERE directPayid = '$DirectId'");
                        while ($row87 = mysqli_fetch_object($directPayDetilsQ)) {
                            $paymentTypTo_no_val = $row87->paymentTypTo_no_val;
                            $paymentTypTo_no_Inprocs = $row87->paymentTypTo_no_Inprocs;
                            $paymentTypTo_no_paid = $row87->paymentTypTo_no_paid;
                            $paymentTypTo_no_blnc = $row87->paymentTypTo_no_blnc;
                            $reqAmount = $row87->reqAmount;
                        } ?>
                        <!-- Repeating input with rupee icon addon and error msg -->
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="poTotAmnt">PO Total Amount</label>
                            <div class="input-group">
                                <span class="input-group-addon">&#8377;</span>
                                <input type="text" id="poTotAmnt" name="poTotAmnt" class="form-control" value="" disabled>
                            </div>
                            <small class="text-danger error-msg" id="err-poTotAmnt"></small>
                        </div>

                        <!-- Repeat for all amount fields with rupee icon -->
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="lcAmt">LC Amount</label>
                            <div class="input-group">
                                <span class="input-group-addon">&#8377;</span>
                                <input type="text" id="lcAmt" name="lcAmt" class="form-control" disabled>
                            </div>
                            <small class="text-danger error-msg" id="err-lcAmt"></small>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="chqAmt">Cheque Amount</label>
                            <div class="input-group">
                                <span class="input-group-addon">&#8377;</span>
                                <input type="text" id="chqAmt" name="chqAmt" class="form-control" disabled>
                            </div>
                            <small class="text-danger error-msg" id="err-chqAmt"></small>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="poCash">PO Cash Amount</label>
                            <div class="input-group">
                                <span class="input-group-addon">&#8377;</span>
                                <input type="text" id="poCash" name="Listvalue" class="form-control" readonly>
                            </div>
                            <small class="text-danger error-msg" id="err-poCash"></small>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="DpoInprocsAmnt">Debit to PO In-process Amount</label>
                            <div class="input-group">
                                <span class="input-group-addon">&#8377;</span>
                                <input type="text" id="DpoInprocsAmnt" name="InprocsAmnt" class="form-control" readonly>
                            </div>
                            <small class="text-danger error-msg" id="err-DpoInprocsAmnt"></small>
                        </div>

                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="DpoPaidAmnt">Debit to PO Paid Amount</label>
                            <div class="input-group">
                                <span class="input-group-addon">&#8377;</span>
                                <input type="text" id="DpoPaidAmnt" name="PaidAmnt" class="form-control" readonly>
                            </div>
                            <small class="text-danger error-msg" id="err-DpoPaidAmnt"></small>
                        </div>

                        <div class="col-lg-2 col-sm-6 col-xs-12 divFildPCl">
                            <label for="DpoBlnce">Debit to PO Balance</label>
                            <div class="input-group">
                                <span class="input-group-addon">&#8377;</span>
                                <input type="text" id="DpoBlnce" name="Blnce" class="form-control" readonly>
                            </div>
                            <small class="text-danger error-msg" id="err-DpoBlnce"></small>
                        </div>
                        <div class="col-lg-2 col-sm-6 col-xs-12 divFildPCl">
                            <label for="reqAmnt">Request Amount</label>
                            <div class="input-group">
                                <span class="input-group-addon">&#8377;</span>
                                <input type="text" id="reqAmnt" name="reqAmnt" class="form-control" value="<?php echo $reqAmount; ?>">
                            </div>
                            <small class="text-danger error-msg" id="err-reqAmnt"></small>
                        </div>
                        <div class="col-lg-2 col-sm-6 col-xs-12 divFildPCl">
                            <label for="attachments">Attachment (PDF, Images, Word, Excel)</label>
                            <input type="file" name="attachments[]" id="attachments" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.doc,.docx">
                            <small class="text-danger error-attachments" id="err-attachments"></small>
                        </div>
                        <div class="col-lg-6 col-sm-6 col-xs-12 divFildPCl" style="padding-top: 25px;">
                            <label for="note" style="color:red"> ** Note :</label>
                            <label for=""> Debit to PO Balance = </label> <label style="color:darkred"> ( </label> PO Cash Amount <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Debit to PO In-process Amount + Debit to PO Paid Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label><br>
                            <label for="note" style="color:red"> ** Note :</label>
                            <label for=""> Attachment = </label> <label style="color:darkred"> ( If You want to Update the Attachment then Provide hear, Else You can skip attachment Selection) </label>
                        </div>
                        <div class="col-lg-6 col-sm-6 col-xs-12 divFildPCl">
                            <label><strong>Attachments:</strong></label>
                            <div id="imgDiv" style="display: flex; flex-wrap: wrap; gap: 10px;">
                                <?php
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
                                        echo '<a href="Uploads/' . $directPayId . '/' . $path . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a> | ';  
                                    }
                                }

                                // Display other docs
                                if (!empty($otherDocs)) {
                                    echo '<label><strong>Other Documents:</strong></label><br>';
                                    foreach ($otherDocs as $path) {
                                        echo '<a href="Uploads/' . $directPayId . '/' . $path . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a> | ';  
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <!-- Message and Submit Row -->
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
                                $revmapHisTrail = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_direct_payments_his` x, `mstr_emp` y WHERE x.`createdBy`=y.`id` AND x.`directPayid`='$DirectId' ORDER BY x.id DESC");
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

<script>
    $(document).ready(function() {
        $('#backButton').on('click', navigateBack);
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
        });
        document.addEventListener('contextmenu', function(e) {
            // alert('Right Cliks Not Allowed')
            e.preventDefault();
        });
    });

    function navigateBack(event) {
        if (event) event.preventDefault();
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
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Form validatin Script -->
<script>
    $(document).ready(function() {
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
                'payType', 'suplrNm', 'prjNm', 'spjNm', 'poList', 'orgName', 'poTotAmnt',
                'poCash', 'DpoInprocsAmnt', 'DpoPaidAmnt',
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
                if ($("#submitBtn").val() == 'UpdateForm') {
                    formData.append('formType', 'UpdateInvEntry'); // Append formType to the FormData
                    formData.append('DirectPOEdit', "<?php echo $DirectId; ?>"); // Append formType to the FormData
                    formData.append('reqNo', "<?php echo $reqNo; ?>"); // Append formType to the FormData
                } else {
                    formData.append('formType', 'NewInvEntry'); // Append formType to the FormData
                }

                // AJAX submission
                $.ajax({
                    url: 'submission_hendling.php', // Replace with your actual PHP handler
                    method: 'POST',
                    data: formData,
                    processData: false, // Important for FormData
                    contentType: false, // Important for FormData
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
                            response = JSON.parse(response); // Safe JSON parsing
                        } catch (e) {
                            console.error("Invalid JSON response:", response);
                            Swal.fire({
                                position: "top-center",
                                icon: "error",
                                title: "Unexpected response from the server: " + response,
                                showConfirmButton: true
                            }).then(() => navigateBack());
                            return;
                        }

                        var msg = response.message;

                        if (response.status === 'success') {
                            $("form[name='form']")[0].reset();
                            Swal.fire({
                                position: "top-center",
                                icon: "success",
                                title: msg,
                                showConfirmButton: true,
                                timer: 5000
                            }).then(() => navigateBack());

                        } else if (response.status === 'error') {
                            Swal.fire({
                                position: "top-center",
                                icon: "warning",
                                title: msg,
                                showConfirmButton: true,
                                timer: 5000
                            }).then(() => location.reload());

                            if (response.errLog) {
                                console.error("Server Error Message:", response.errLog);
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error submitting form:", xhr.responseText);
                        Swal.fire({
                            position: "top-center",
                            icon: "error",
                            title: "There was an error submitting the form. Please try again.",
                            showConfirmButton: true
                        }).then(() => location.reload());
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
            var EditId = "<?php echo $directPayId; ?>";

            if (ponum !== '') {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/reverseMaping/revSmapingSubmission_hendlingSp.php",
                    type: 'POST',
                    data: {
                        action: 'fetchPODetailsAmont',
                        ponum: ponum,
                        payType: payType,
                        DirectPOEdit: EditId,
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

<!-- Edit on document ready fetch values -->
<script>
    $(document).ready(function() {
        var poNumber = "<?php echo $paymentTypTo_no; ?>";
        var EditId = "<?php echo $directPayId; ?>";
        var payType = "<?Php echo $paymentType; ?>";
        fetchPODetailswithEdit(poNumber, EditId);

        function fetchPODetailswithEdit(ponum, EditId) {
            if (ponum !== '' && EditId !== '') {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/reverseMaping/revSmapingSubmission_hendlingSp.php",
                    type: 'POST',
                    data: {
                        action: 'fetchPODetailsAmont',
                        ponum: ponum,
                        payType: payType,
                        DirectPOEdit: EditId,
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
                history.back();
            }
        }
    })
</script>