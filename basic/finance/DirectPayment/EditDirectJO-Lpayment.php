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
$vnqr = mysqli_query($con, " SELECT x.id AS DirectId, x.paymentType,x.paymentType_code, x.createdBy as CrbyId, x.createdDt, x.reqNo, x.orgId,x.prjId, x.sprjId, x.paymentTypTo_no, x.paymentLedgerTo, x.paymentLedgerTo_no, x.reqAmount, x.status, x.stageNo,x.attachment, a.fullname, b.organisation, c.pname, d.spname FROM `fin_direct_payments` x INNER JOIN mstr_emp a ON (x.createdBy = a.id) INNER JOIN prj_organisation b ON (x.orgId = b.id) INNER JOIN prj_project c ON (x.prjid = c.id) INNER JOIN prj_subproject d ON (x.sprjid= d.id) WHERE x.id ='$directPayId'");

$fetchDirectPOpay = mysqli_fetch_object($vnqr);

$DirectId = $fetchDirectPOpay->DirectId;
$paymentType = $fetchDirectPOpay->paymentType;
$paymentType_code = $fetchDirectPay->paymentType_code;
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

if ($paymentType_code == '1' || $paymentType_code == '2') { // Not used this in feature may be reuired to use this 
    $paymentToNo = 'PO-' . $paymentTypTo_no;
    $col_nm = 'supplier_name';
} else if ($paymentType_code == '3' || $paymentType_code == '4') {
    $col_nm = 'vendor_name';
    $paymentToNo = 'JO-' . $paymentTypTo_no;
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
                <form name='directPaymentForm' id="directPaymentForm" enctype="multipart/form-data" method="post">
                    <div class="panel-body" style="padding:8px !important">
                        <div class="col-lg-12">

                            <!-- ROW 1 -->
                            <div class="row">
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="payType">Payment Type</label>
                                    <input type="text" id="payType" name="payType" class="form-control" value="<?Php echo $paymentType; ?>" readonly>
                                    <small class="text-danger error-msg" id="err-payType" style="display: block;"></small>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="VndrNm">Vendor Name</label>
                                    <select name="prtclrNm" id="VndrNm" class="form-control select2">
                                        <option value="">Select Vendor</option>
                                        <?php
                                        $supquery = mysqli_query($con, "SELECT a.id,a.vendor_name FROM prj_vendor a WHERE vendor_status='1' AND a.id IS NOT NULL ORDER BY a.vendor_name ASC");
                                        while ($res = mysqli_fetch_object($supquery)) {
                                            $selected = ($res->id == $paymentLedgerTo_no) ? 'selected' : '';
                                            echo '<option value="' . $res->id . '" ' . $selected . '>' . $res->vendor_name . '</option>';
                                        }
                                        ?>
                                    </select>
                                    <small class="text-danger error-msg" id="err-VndrNm" style="display: block;"></small>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="prjNm">Project Name</label>
                                    <select name="prjNm" id="prjNm" class="form-control select2">
                                        <option value="">Select Project</option>
                                        <?php
                                        $query = mysqli_query($con, "SELECT y.pname, y.id  FROM prj_joborder_req x INNER JOIN prj_project y ON x.proj_id = y.id WHERE x.vendor = '$paymentLedgerTo_no' GROUP BY y.id ORDER BY y.pname ASC");
                                        while ($row = mysqli_fetch_assoc($query)) {
                                            $selected = ($row['id'] == $prjId) ? 'selected' : '';
                                            echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['pname'] . '</option>';
                                        } ?>
                                    </select>
                                    <small class="text-danger error-msg" id="err-prjNm" style="display: block;"></small>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="spjNm">Sub-project Name</label>
                                    <select name="spjNm" id="spjNm" class="form-control select2">
                                        <option value="">Select Sub-project</option>
                                        <?php
                                        $query = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE pid = '$prjId' ORDER BY spname ASC");
                                        while ($row = mysqli_fetch_assoc($query)) {
                                            $selected = ($row['id'] == $sprjId) ? 'selected' : '';
                                            echo '<option value="' . $row['id'] . '" ' . $selected . '>' . $row['spname'] . '</option>';
                                        } ?>
                                    </select>
                                    <small class="text-danger error-msg" id="err-spjNm" style="display: block;"></small>
                                </div>
                            </div>

                            <?php
                            // Moved the query here so variables are ready for the next rows
                            $directPayDetilsQ = mysqli_query($con, "SELECT `id`, `directPayid`, `paymentType`, `paymentTypTo_no_val`, `paymentTypTo_no_Inprocs`, `paymentTypTo_no_paid`, `paymentTypTo_no_blnc`, `paymentLedgerTo_no_val`, `LedgerTo_no_Crlim_id`, `paymentLedgerTo_no_Inprocs`, `paymentLedgerTo_no_paid`, `paymentLedgerTo_no_blnc`, `reqAmount` FROM `fin_direct_payments_dtls` WHERE directPayid = '$DirectId'");
                            while ($row87 = mysqli_fetch_object($directPayDetilsQ)) {
                                $paymentTypTo_no_val = $row87->paymentTypTo_no_val;
                                $paymentTypTo_no_Inprocs = $row87->paymentTypTo_no_Inprocs;
                                $paymentTypTo_no_paid = $row87->paymentTypTo_no_paid;
                                $paymentTypTo_no_blnc = $row87->paymentTypTo_no_blnc;
                                $reqAmount = $row87->reqAmount;
                            }
                            ?>

                            <!-- ROW 2 -->
                            <div class="row" style="margin-top: 10px;">
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="orgName">Organisation Name</label>
                                    <input type="text" id="orgName" name="orgName" class="form-control" value="<?php echo $organisation; ?>" disabled>
                                    <input type="hidden" id="orgNameId" name="orgNameId" class="form-control" value="<?php echo $orgId; ?>" readonly>
                                    <small class="text-danger error-msg" id="err-orgName" style="display: block;"></small>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="joList">Job Order Number</label>
                                    <select name="po_Or_joNm" id="joList" class="form-control select2">
                                        <option value="">Select Job Order</option>
                                        <?php
                                        $query = mysqli_query($con, "SELECT a.jon FROM `prj_joborder_req` a INNER JOIN `prj_joborder_req_dtls` b ON (a.uniqval = b.uniqcode) WHERE a.vendor='$paymentLedgerTo_no' AND a.proj_id='$prjId' AND b.sub_proj_id='$sprjId'  AND a.jon !=''  AND a.app_status='1' AND a.block_req_raise !='1' AND a.raise_reqs!='1'  GROUP BY a.jon");
                                        while ($row = mysqli_fetch_assoc($query)) {
                                            $selected = ($row['jon'] == $paymentTypTo_no) ? 'selected' : '';
                                            echo '<option value="' . $row['jon'] . '" ' . $selected . '>' . $row['jon'] . '</option>';
                                        }
                                        ?>
                                    </select>
                                    <small class="text-danger error-msg" id="err-joList" style="display: block;"></small>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="joTotAmnt">Job Order Value</label>
                                    <div class="input-group">
                                        <span class="input-group-addon">&#8377;</span>
                                        <input type="text" id="joTotAmnt" name="Listvalue" class="form-control" value="" readonly>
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
                            <div class="row" style="margin-top: 10px;">
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="InprocsAmnt">Job Order In-process Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-addon">&#8377;</span>
                                        <input type="text" id="InprocsAmnt" name="InprocsAmnt" class="form-control" readonly>
                                    </div>
                                    <small class="text-danger error-msg" id="err-InprocsAmnt" style="display: block;"></small>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="PaidAmnt">Job Order Paid Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-addon">&#8377;</span>
                                        <input type="text" id="PaidAmnt" name="PaidAmnt" class="form-control" readonly>
                                    </div>
                                    <small class="text-danger error-msg" id="err-PaidAmnt" style="display: block;"></small>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="Blnce">Job Order Balance</label>
                                    <div class="input-group">
                                        <span class="input-group-addon">&#8377;</span>
                                        <input type="text" id="Blnce" name="Blnce" class="form-control" readonly>
                                    </div>
                                    <small class="text-danger error-msg" id="err-Blnce" style="display: block;"></small>
                                </div>
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="reqAmnt">Request Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-addon">&#8377;</span>
                                        <input type="text" id="reqAmnt" name="reqAmnt" class="form-control" value="<?php echo $reqAmount; ?>">
                                    </div>
                                    <small class="text-danger error-msg" id="err-reqAmnt" style="display: block;"></small>
                                </div>
                            </div>

                            <!-- ROW 4 -->
                            <div class="row" style="margin-top: 10px;">
                                <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                                    <label for="attachments">Attachment (PDF, Images, Word, Excel)</label>
                                    <input type="file" name="attachments[]" id="attachments" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.doc,.docx">
                                    <small class="text-danger error-attachments" id="err-attachments" style="display: block;"></small>
                                </div>
                                <div class="col-lg-9 col-sm-6 col-xs-12 divFildPCl" style="margin-top: 10px; text-align: right;">
                                    <label for="note" style="color:red"> ** Note :</label>
                                    <label for=""> JO Balance = </label><label style="color:darkred">(</label> JO Cash Value <label style="color:red"> - </label> <label style="color: #1cbb0e;">(</label> JO In-process Amount + JO Paid Amount <label style="color: #1cbb0e;"> ) </label><label style="color:darkred">) </label><br>
                                    <label for="note" style="color:red"> ** Note :</label>
                                    <label for=""> Attachment = </label> <label style="color:darkred"> ( If You want to Update the Attachment then Provide hear,</label> <label style="color:darkred"> Else You can skip attachment Selection) </label>
                                </div>
                            </div>

                            <!-- ROW 5: Attachments Viewer -->
                            <div class="row" style="margin-top: 15px;">
                                <div class="col-lg-12 col-sm-12 col-xs-12 divFildPCl">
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

                            <!-- ROW 6: Message and Submit -->
                            <div class="row" style="margin-top: 20px;">
                                <div class="col-lg-10 col-md-9 col-sm-12 divFildPCl">
                                    <label for="userMessage">Message</label>
                                    <textarea name="userMessage" id="userMessage" class="form-control" placeholder="Enter your message"></textarea>
                                    <small class="text-danger error-msg" id="err-userMessage" style="display: block;"></small>
                                </div>
                                <div class="col-lg-2 col-md-3 col-sm-12 divFildPCl" style="margin-top:25px">
                                    <button type="submit" class="btn btn-primary w-100" id="submitBtn" value="UpdateForm">Submit</button>
                                </div>
                            </div>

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
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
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

        $('#directPaymentForm').on('submit', function(e) {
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
                $('#err-reqAmnt').text('Requested amount cannot be greater than  PO balance.');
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
            var EditId = "<?php echo $directPayId; ?>";

            if (jonum !== '' && EditId !== '') {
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
                        DirectPOEdit: EditId,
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
                                $('#joCashValue').val(jobOrderCashValue); // 08-05-2026
                                $('#joTotAmnt').val(joValue);
                                $('#orgNameId').val(response2.orgId || '');
                                $('#orgName').val(response2.orgNm || '');

                                // Calculate balance
                                var balance = joValue - (inProc + paid);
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
                $('#joCashValue').val('');
                $('#joTotAmnt').val('');
                $('#orgName').val('');
                $('#orgNameId').val('');
                $('#InprocsAmnt').val('');
                $('#PaidAmnt').val('');
                $('#Blnce').val('');
            }
        });
    });
</script>


<!-- Edit on document ready fetch values -->
<script>
    $(document).ready(function() {
        var joNumber = "<?php echo $paymentTypTo_no; ?>";
        var EditId = "<?php echo $directPayId; ?>";
        var vendor_id = "<?php echo $paymentLedgerTo_no; ?>";
        var project_id = "<?php echo $prjId; ?>";
        var Sbproject_id = "<?php echo $sprjId; ?>";
        var payType = "<?Php echo $paymentType; ?>";
        fetchPODetailswithEdit(joNumber, EditId, vendor_id, project_id, Sbproject_id);

        function fetchPODetailswithEdit(jonum, EditId, vendor_id, project_id, Sbproject_id) {
            if (jonum !== '' && EditId !== '') {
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
                        DirectPOEdit: EditId,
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
                history.back();
            }
        }
    })
</script>