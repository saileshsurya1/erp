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
</style>
<?php
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}
$directPayId = $_GET['id'];
$dledger = mysqli_query($con, " SELECT x.id AS DirectId, x.paymentType,x.paymentLdrHdId,x.paymentType_code, x.createdBy as CrbyId, x.createdDt, x.reqNo, x.orgId,x.prjId, x.sprjId, x.paymentTypTo_no, x.paymentLedgerTo, x.paymentLedgerTo_no, x.reqAmount, x.status, x.stageNo,x.attachment, a.fullname, b.organisation, c.pname, d.spname FROM `fin_direct_payments` x INNER JOIN mstr_emp a ON (x.createdBy = a.id) INNER JOIN prj_organisation b ON (x.orgId = b.id) INNER JOIN prj_project c ON (x.prjid = c.id) INNER JOIN prj_subproject d ON (x.sprjid= d.id) WHERE x.id ='$directPayId'");
$fetchdledger = mysqli_fetch_object($dledger);
?>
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
                                <label for="payType">Payment Type</label>
                                <input type="text" id="payType" name="payType" class="form-control" value="<?php echo $fetchdledger->paymentType; ?>" readonly="">
                                <input type="hidden" name="directPayId" id="directPayId" value="<?php echo isset($fetchdledger->DirectId) ? $fetchdledger->DirectId : ''; ?>">
                                <small class="text-danger error-msg" id="err-payType"></small>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <label for="orgnm">Organization</label>
                            <div class="form-group mb-2">
                                <select name="orgnm" id="orgnm" class="form-control select2">
                                    <option value="">Select Organization</option>
                                    <?php
                                    $sql = mysqli_query($con, "SELECT id, organisation FROM prj_organisation WHERE `status`='1'");
                                    while ($result = mysqli_fetch_object($sql)) {
                                        $selected = ($fetchdledger->orgId == $result->id) ? "selected" : "";
                                        echo "<option value='" . $result->id . "' $selected>" . $result->organisation . "</option>";
                                    }
                                    ?>
                                </select>
                                <small class="text-danger error-msg" id="err-orgnm"></small>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <div class="form-group mb-2">
                                <label for="prjNm">Project Name</label>
                                <select name="prjNm" id="prjNm" class="form-control select2">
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
                        </div>
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <div class="form-group mb-2">
                                <label for="spjNm">Sub-project Name</label>
                                <select name="spjNm" id="spjNm" class="form-control select2">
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
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <div class="form-group mb-2">
                                <label for="hname">Head Name</label>
                                <select class="form-control select2" name="othrhead" id="othrhead">
                                    <option value="">---Select Head---</option>
                                    <?php
                                    $gethdqr = mysqli_query($con, "SELECT `id`, `subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1'");
                                    while ($fchhd = mysqli_fetch_object($gethdqr)) {
                                        $selected = ($fetchdledger->paymentLdrHdId == $fchhd->id) ? "selected" : "";
                                        echo "<option value='" . $fchhd->id . "' $selected>" . $fchhd->subtypenm . "</option>";
                                    }
                                    ?>
                                </select>
                                <input type="hidden" id="linkedwith" name="linkedwith" value="<?php echo $fetchdledger->paymentLedgerTo ?>">
                                <small class="text-danger error-msg" id="err-othrhead"></small>
                            </div>
                        </div>
                        <!-- Input fields with rupee icon -->
                        <div class="col-lg-3 col-sm-6 col-xs-12 divFildPCl">
                            <div class="form-group mb-2">
                                <label for="ptcrt">Payment to be Credit to</label>
                                <select name="ptcrt" id="ptcrt" class="form-control select2">
                                    <?php
                                    $headid = $fetchdledger->paymentLdrHdId;
                                    $ptcrt_selected = $fetchdledger->paymentLedgerTo_no;
                                    $headQry = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$headid'");
                                    $fchRes = mysqli_fetch_object($headQry);
                                    $lnkwith = $fchRes->lnkwith;
                                    $col_nm = $fchRes->col_nm;

                                    if ($col_nm != '') {
                                        if (in_array($headid, [1, 2, 3, 10, 38, 65, 66, 67, 78])) {
                                            $where = "";
                                        } else {
                                            $where = " WHERE group_subtype=$headid";
                                        }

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
                                <label for="res_person">PFR Responsible Person<span style="color:red">*</span></label>
                                <select class="form-control select2" name="res_person" id="res_person">
                                    <option value="">--- Select Person ---</option>
                                    <?php
                                    $responsiblePersonId = getDtls($con, 'pfr_res_prsn', 'fin_direct_payments_dtls', 'directPayid', $fetchdledger->DirectId); // update if correct column is different
                                    $sql = "SELECT `id`,`mstr_ref_id`,`designation`,`fullname` FROM `mstr_emp` WHERE `status`='1' AND id > 0 ORDER BY fullname ASC";
                                    $result = mysqli_query($con, $sql);
                                    while ($row = mysqli_fetch_object($result)) {
                                        if ($row->mstr_ref_id == 0) {
                                            $sql2 = "SELECT `employee_id`,`department_id` FROM `hr_employee_service_register` WHERE `emp_name`='" . $row->id . "'";
                                        } else {
                                            $sql2 = "SELECT `employee_id`,`department_id` FROM `hr_employee_service_register` WHERE `ref_id`='" . $row->mstr_ref_id . "'";
                                        }
                                        $result2 = mysqli_query($con, $sql2);
                                        $row2 = mysqli_fetch_object($result2);
                                        $empcode = !empty($row2->employee_id) ? $row2->employee_id : '';
                                        $department_id = !empty($row2->department_id) ? $row2->department_id : '';

                                        $sql3 = "SELECT `dept_name` FROM `hr_department` WHERE `id`='" . $department_id . "'";
                                        $result3 = mysqli_query($con, $sql3);
                                        $row3 = mysqli_fetch_object($result3);
                                        $dept_name = !empty($row3->dept_name) ? $row3->dept_name : '';

                                        $selected = ($row->id == $responsiblePersonId) ? "selected" : "";
                                        echo '<option value="' . $row->id . '" ' . $selected . ' title="Emp code :' . $empcode . ', Dept Name :' . $dept_name . '">' . $row->fullname . '/ ' . $row->designation . '</option>';
                                    }
                                    ?>
                                </select>
                                <small class="text-danger error-msg" id="err-res_person"></small>
                            </div>
                        </div>
                        <!-- Repeat for all amount fields with rupee icon -->
                        <div class="col-lg-3 col-sm-6 col-xs-12">
                            <div class="form-group mb-2">
                                <label for="pfrDate">PFR Completetion Date</label>
                                <?php $date = getDtls($con, 'pfr_comp_date', 'fin_direct_payments_dtls', 'directPayid', $fetchdledger->DirectId); ?>
                                <input type="date" id="pfrDate" name="pfrDate" class="form-control" value="<?php echo $date; ?>">
                                <small class="text-danger error-msg" id="err-pfrDate"></small>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-xs-12">
                            <div class="form-group mb-2">
                                <label for="reqAmt">Request Amount</label>
                                <div class="input-group">
                                    <span class="input-group-addon">₹</span>
                                    <input type="text" id="reqAmt" name="reqAmt" class="form-control" value="<?php echo $fetchdledger->reqAmount; ?>">
                                </div>
                                <small class="text-danger error-msg" id="err-reqAmt"></small>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6 col-xs-12">
                            <div class="form-group mb-2">
                                <label for="attachments">Attachment (PDF, Images, Word, Excel)</label>
                                <input type="file" name="attachments[]" id="attachments" multiple="" accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.doc,.docx">
                                <small class="text-danger error-attachments" id="err-attachments"></small>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                            <label><strong>Attachments:</strong></label>
                            <div id="imgDiv" style="display: flex; flex-wrap: wrap; gap: 10px;">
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
                        <!-- Message and Submit Row -->
                        <div class="col-lg-12 col-sm-6 col-xs-12">
                            <div class="form-group mb-2">
                                <label for="userMessage">Message</label>
                                <textarea name="userMessage" id="userMessage" class="form-control" placeholder="Enter your message"></textarea>
                                <small class="text-danger error-msg" id="err-userMessage"></small>
                            </div>
                        </div>
                        <div class="col-lg-1 float-right d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary w-100 me-2" id="submitBtn">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div id="Loader"></div>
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
                                    <th class="bg-dark text-center">Sl.NO</th>
                                    <th class="bg-dark text-center">Stage Remark</th>
                                    <th class="bg-dark text-center">Action By</th>
                                    <th class="bg-dark text-center">Message/Instructions</th>
                                    <th class="bg-dark text-center">Date</th>
                                    <th class="bg-dark text-center">Time</th>
                                    <th class="bg-dark text-center">IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                $revmapHisTrail = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_direct_payments_his` x, `mstr_emp` y WHERE x.`createdBy`=y.`id` AND x.`directPayid`='" . $_GET['id'] . "' ORDER BY x.id DESC");
                                while ($row89 = mysqli_fetch_object($revmapHisTrail)) {
                                    $approveTime = $row89->createdDt;
                                    $newapproveTime = date('h:i A', strtotime($approveTime));
                                    $newdate = date('d-m-Y', strtotime($approveTime)); // Correct date format
                                ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i; ?></td>
                                        <td class="text-center"><?php echo $row89->dynamicRemark ? $row89->dynamicRemark : 'Not Available'; ?></td>
                                        <td class="text-center"><?php echo $row89->fullname; ?></td>
                                        <td class="text-justify"><?php echo $row89->message; ?></td>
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
    </section>
    <div id="Loader"></div>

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
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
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
        // Submit form
        $('#submitBtn').click(function(e) {
            e.preventDefault();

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
            for (let i = 0; i < fileInputs.length; i++) {
                let fileExt = fileInputs[i].name.split('.').pop().toLowerCase();
                if (!allowedTypes.includes(fileExt)) {
                    $('#err-attachments').text('Invalid file type uploaded.');
                    isValid = false;
                    break;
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