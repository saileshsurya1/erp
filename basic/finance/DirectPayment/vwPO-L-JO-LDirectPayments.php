<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include('../../new_header.php');
require_once('../dbFunctions.php');
$db = new dbFunctions($con);

$sessionid = $_SESSION['ERP_SESS_ID'];

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
?>
<title>Debit to JO Payment</title>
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
</style>
<link rel="stylesheet" href="custome_sty_Srp.css">

<div id="wrapper">
    <?php
    if (isset($_GET['id'])) {
        $directPayId = $_GET['id'];
        $previous = $_GET['prv'];
    } else {
        echo "<script>alert('Something Went Wrong please try after Some time or Contact Support Team !') history.back()</script>";
    }
    ?>
    <?php
    $vnqr = mysqli_query($con, " SELECT x.id AS DirectId, x.*, a.fullname, b.organisation, c.pname, d.spname FROM `fin_direct_payments` x INNER JOIN mstr_emp a ON (x.createdBy = a.id) INNER JOIN prj_organisation b ON (x.orgId = b.id) INNER JOIN prj_project c ON (x.prjid = c.id) INNER JOIN prj_subproject d ON (x.sprjid= d.id) WHERE x.id ='$directPayId'");

    $fetchDirectPay = mysqli_fetch_object($vnqr);

    $DirectId = $fetchDirectPay->DirectId;
    $paymentType = $fetchDirectPay->paymentType;
    $paymentType_code = $fetchDirectPay->paymentType_code;
    $CrbyId = $fetchDirectPay->createdBy;
    $createdDt = date('d-m-Y h:i:s A', strtotime($fetchDirectPay->createdDt));
    $reqNo = $fetchDirectPay->reqNo;
    $orgId = $fetchDirectPay->orgId;
    $prjId = $fetchDirectPay->prjId;
    $sprjId = $fetchDirectPay->sprjId;
    $attachment = $fetchDirectPay->attachment;
    $paymentTypTo_no = $fetchDirectPay->paymentTypTo_no;  // PO number or JO NUmber

    $paymentLdrHdId = $fetchDirectPay->paymentLdrHdId;  // it will know tthat prj_venodr, prj_supplier
    $paymentLedgerTo = $fetchDirectPay->paymentLedgerTo;  // it will know tthat prj_venodr, prj_supplier
    $paymentLedgerTo_no = $fetchDirectPay->paymentLedgerTo_no; // table id 

    $reqAmount = $fetchDirectPay->reqAmount;
    $status = $fetchDirectPay->status;
    $stageNo = $fetchDirectPay->stageNo;

    $fullname = $fetchDirectPay->fullname;
    $organisation = $fetchDirectPay->organisation;
    $pname = $fetchDirectPay->pname;
    $spname = $fetchDirectPay->spname;
    $CreatorDptId = getdeptid($con, $CrbyId);

    $headName = $db->shownamefromidAlt('subtypenm', 'fin_grouping_subtype', "id=$paymentLdrHdId");
    $col_nm = $db->shownamefromidAlt('col_nm', 'fin_grouping_subtype', "id=$paymentLdrHdId");
    $partcularNm = $db->shownamefromidAlt("$col_nm", "$paymentLedgerTo", "id=$paymentLedgerTo_no");

    if ($paymentType_code == '1' || $paymentType_code == '2') { // Not used this in feature may be reuired to use this 
        $paymentToNo = 'PO-' . $paymentTypTo_no;
    } else if ($paymentType_code == '3' || $paymentType_code == '4') {
        $paymentToNo = 'JO-' . $paymentTypTo_no;
    }

    $url = "finance/DirectPayment/directPaylist.php";
    $menuid = getMenuById($con, $url);
    $deptid = getdeptid($con, $CrbyId);

    $group_idFrmHis = getDbResult($con, 'group_id', ' fin_direct_payments_his ', "directPayid = '$DirectId' ORDER BY id DESC LIMIT 1");
    $statusNM = ($status == '0') ? 'Request Raised' : getstatus($con, 'fin_direct_payments_his', 'directPayid', $DirectId, 'dynamicRemark', 'status');
    if ($status == 0 || $status == 2) {
        $data = payliststatuswith($con, $menuid, $stageNo, $status, $prjId, $sprjId, $CreatorDptId, $reqAmount, $CrbyId, 'fin_direct_payments_his', 'directPayid', 'createdBy', 'status', 'id', $DirectId, 'stageNo', $orgId, 'group_id', $group_idFrmHis, 'fin_direct_payments', 'status', 'stageNo');
    } else {
        $data = statuswithother($con, 'fin_direct_payments_his', 'directPayid', $DirectId, $status, 'createdBy', 'status');
    }
    $SpStatusFun  = getStsandStsdtlsStyle($status);
    $ststyle = $SpStatusFun['ststyle'];
    $stsbatch = $SpStatusFun['stsbatch'];
    $detststyle = $SpStatusFun['detststyle'];
    ?>

    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center"> Direct <?php echo $paymentType; ?> Payment Request
                    <span class="float-right list_icon mt-1">
                        <!--1= pdf download & 2= Excel-->
                        <a href="vwPO-L-JO-LDirectPayPDFdown.php?id=<?Php echo $DirectId; ?>" id="downBtn" target="_blank"><i class="fa-solid fa-file-pdf fa-lg" style="color: #9d0202;"></i></a>
                        <a href="vwPO-L-JO-LDirectPayEXLdown.php?id=<?Php echo $DirectId; ?>" id="downBtn" target="_blank"><i class="fa-solid fa-file-csv fa-lg" style="color: #1e0080;"></i></a>
                        <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <!-- Payement REquest Details -->
        <div class="row">
            <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">
                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Payment Request Details
                    </h5>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <label class="text-danger">Payment Request No: <?php echo $reqNo; ?></label>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 <?Php echo $detststyle;  ?>">
                            <label>Payment Type: <?php echo $paymentType; ?></label>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <label class="text-danger">Request Amount: <?php echo $db->formatIndianCurrencySP($reqAmount, '1'); ?></label>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <label>Request By: <?php echo $fullname; ?></label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <label>Created On: <?php echo $createdDt; ?></label>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <label>Organisation Name: <?php echo $organisation; ?></label>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <label>Project Name: <?php echo $pname; ?></label>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <label>Sub-Project Name: <?php echo $spname; ?></label>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12"><label>Head Name:</label> <?php echo $headName; ?> </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 text-danger"><label>Payment To:</label> <?php echo $partcularNm; ?> </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 <?Php echo $detststyle;  ?>"><label>Status :</label> <?php echo $statusNM; ?></div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 <?Php echo $detststyle;  ?>"><label>Status Details:</label> <?php echo $data; ?></div>
                    </div>
                    <!-- Attachments -->
                    <div class="row">
                        <?php if ($paymentType_code == '5') {
                            $sqlDtls = mysqli_query($con, "SELECT y.fullname,x.pfr_comp_date FROM `fin_direct_payments_dtls` x INNER JOIN mstr_emp y ON(x.pfr_res_prsn = y.id) WHERE x.directPayid='$directPayId'");
                            $rowDtsl = mysqli_fetch_object($sqlDtls);
                            $responsiblePersion = $rowDtsl->fullname;
                            $pfr_comp_date = $rowDtsl->pfr_comp_date; ?>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12"><label>Responsible Persoin:</label> <?php echo $responsiblePersion; ?> </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12"><label>Transction Date:</label> <?php echo date('d-m-Y', strtotime($pfr_comp_date)); ?> </div>
                        <?php } ?>
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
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
                    <!-- End Attachments -->
                </div>
            </div>
        </div>

        <!-- Debit to Payment PO Form start hear -->
        <form action="" name="directPaymentForm" id="directPaymentForm" method="post" class="forms-sample" onkeydown="return event.key != 'Enter';" enctype="multipart/form-data">
            <div class="row">
                <!-- Payment Request Details table code -->
                <div class="panel panel-default" style="margin-bottom: 8px;">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Payment Reqeust Details Report
                        </h5>
                    </div>
                    <div class="panel-body" style="padding: 5px;">
                        <div class="table-responsive fixed-table-container ">
                            <table class="table table-bordered table-fixed thead" id="example23" style="margin-bottom: 0px;">

                                <?php if (in_array($paymentType_code, ['1', '2', '3', '4'])) { ?>
                                    <thead>
                                        <tr>
                                            <th class="bg-dark">Sl.NO</th>
                                            <th class="bg-dark"><?php echo $paymentType; ?> Number</th>
                                            <th class="bg-dark"><?php echo $paymentType; ?> Value</th>
                                            <?php if ($paymentType_code == '3' || $paymentType_code == '4') { ?>
                                                <th class="bg-dark">Job Order Cash Value</th>
                                            <?php } ?>
                                            <th class="bg-dark">In-process Amount</th>
                                            <th class="bg-dark">Paid Amount</th>
                                            <th class="bg-dark">Balance Amount</th>
                                            <th class="bg-dark">Request Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 1;
                                        $directPayDetilsQ = mysqli_query($con, "SELECT * FROM `fin_direct_payments_dtls` WHERE directPayid = '$DirectId'");
                                        while ($row87 = mysqli_fetch_object($directPayDetilsQ)) {
                                            $paymentTypTo_no_val = $row87->paymentTypTo_no_val;
                                            $paymentTypTo_no_Inprocs = $row87->paymentTypTo_no_Inprocs;
                                            $paymentTypTo_no_paid = $row87->paymentTypTo_no_paid;
                                            $paymentTypTo_no_blnc = $row87->paymentTypTo_no_blnc;
                                            $reqAmount = $row87->reqAmount; ?>
                                            <tr>
                                                <td class="text-center"><?php echo $i; ?></td>
                                                <td class="text-center"><?php echo $paymentToNo; ?></td>
                                                <td class="text-center"><?php echo $db->formatIndianCurrencySP($paymentTypTo_no_val, 1); ?></td>
                                                <?php if ($paymentType_code == '3' || $paymentType_code == '4') { ?>
                                                    <td class="text-center"> <span id="joCashValue">0</span></td>
                                                <?php } ?>
                                                <td class="text-center"><?php echo $db->formatIndianCurrencySP($paymentTypTo_no_Inprocs, 1); ?></td>
                                                <td class="text-center"><?php echo $db->formatIndianCurrencySP($paymentTypTo_no_paid, 1); ?></td>
                                                <td class="text-center"><?php echo $db->formatIndianCurrencySP($paymentTypTo_no_blnc, 1); ?></td>
                                                <td class="text-center text-danger"><?php echo $db->formatIndianCurrencySP($reqAmount, 1); ?></td>
                                            </tr>
                                        <?php $i++;
                                        } ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td class="text-danger" colspan="8" style="text-align: right;"><label class="m-0 p-0"><?php echo $db->AmountInWords($reqAmount) ?></label></td>
                                        </tr>
                                    </tfoot>
                                <?php } else if ($paymentType_code == '5') { ?>
                                    <thead>
                                        <tr>
                                            <th class="bg-dark">Sl.NO</th>
                                            <th class="bg-dark">Head Type</th>
                                            <th class="bg-dark"><?php echo $paymentType; ?> Name</th>
                                            <th class="bg-dark">Request Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center"><?php echo 1; ?></td>
                                            <td class="text-center"><?php echo $headName; ?></td>
                                            <td class="text-center"><?php echo $partcularNm; ?></td>
                                            <td class="text-center text-danger"><?php echo $db->formatIndianCurrencySP($reqAmount, 1); ?></td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td class="text-danger" colspan="4" style="text-align: right;"><label class="m-0 p-0"><?php echo $db->AmountInWords($reqAmount) ?></label></td>
                                        </tr>
                                    </tfoot>
                                <?php }  ?>


                            </table>
                        </div>
                    </div>
                </div>
                <!--end of payment request details table code  -->
                <?Php
                $group_idFrmHis = getDbResult($con, 'group_id', ' fin_direct_payments_his ', "directPayid = '$DirectId' ORDER BY id DESC LIMIT 1");

                // Authorize User
                $approver = checkbutton($con, $menuid, $stageNo, $status, $prjId, $sprjId, $deptid, $reqAmount, 'fin_direct_payments_his', 'directPayid', $DirectId, 'createdBy', 'status', $CrbyId, 'stageNo', $orgId, 'group_id', $group_idFrmHis);
                $approvers_array = explode(",", $approver);

                $cntapprvrs = count($approvers_array);

                $hldatvCount = mysqli_query($con, "SELECT y.createdBy as HoldByid FROM fin_direct_payments x JOIN ( SELECT y1.* FROM fin_direct_payments_his y1 JOIN ( SELECT directPayid, MAX(id) AS max_id FROM fin_direct_payments_his GROUP BY directPayid ) latest_y ON y1.id = latest_y.max_id ) y ON x.id = y.directPayid WHERE x.status = '4' AND y.status = '4' AND x.id = '$DirectId' ");
                $HoldByid = '';
                if ($hldatvCount && mysqli_num_rows($hldatvCount) > 0) {
                    $row = mysqli_fetch_assoc($hldatvCount);
                    $HoldByid = $row['HoldByid'];
                }
                // print_r($approvers_array);
                // echo "<br>";
                // echo $sessionid; 

                // Only show the panel if:
                // 1. User is an approver, AND
                // 2. Status is not 1 or 6, OR
                // 3. Status is 4 and held by this user
                if (in_array($sessionid, $approvers_array) && (
                    ($status != 1 && $status != 6 && $status != 4) ||
                    ($status == 4 && $HoldByid == $sessionid)
                )) {
                ?>
                    <div class="panel panel-default" style="margin-bottom: 10px !important;">
                        <!-- Reverse mapping Approvals -->
                        <div class="panel-heading clearfix p-1 bg-dark">
                            <div class="pull-left">
                                <div class="nav nav-pills">
                                    <ul class="nav nav-tabs ">
                                        <?php if ($cntapprvrs != 0 && $status != 1 && $status != 6 && $status != 4) { ?>
                                            <li class="btn btn-success mr-1" onclick="callme('approve')">Approve</li>
                                            <li class="btn btn-warning mr-1" onclick="callme('recheck')">Recheck</li>
                                            <li class="btn btn-danger mr-1" onclick="callme('reject')">Reject</li>
                                            <li class="btn btn-info mr-1" onclick="callme('hold')">Hold</li>
                                        <?php } elseif ($status == 4 && $HoldByid == $sessionid) { ?>
                                            <li class="btn btn-primary mr-1" onclick="callme('release')">Release</li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="panel-body p-1">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 ">
                                <div class="tab-content p-0" id="tab_cntent">
                                    <?php if ($status != 4) { ?>
                                        <div class="tab-pane fade active in" id="approvel-pills">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <label for="approve">
                                                        <h5 class="fw-bolder m-0">Approver Message</h5>
                                                    </label>
                                                    <textarea class="form-control" name="appr_msg" id="appr_msg"
                                                        rows="3" style="resize: none;"
                                                        placeholder="Mention Description"></textarea>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <button type="submit" name="approve_submit" id="approve_Submit"
                                                        onclick="return aprve()" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } elseif ($status == 4 && $HoldByid == $sessionid) { ?>
                                        <div class="tab-pane fade active in" id="release-pills">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <label for="cancel_rf">
                                                        <h5 class="fw-bolder m-0">Release Message</h5>
                                                    </label>
                                                    <textarea class="form-control" name="release_msg" id="release_msg"
                                                        rows="3" style="resize: none;" required></textarea>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <button type="submit" name="release_Submit" id="release_Submit"
                                                        onclick="return rels()" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>


            </div>
        </form>
        <!-- End of Debit to Payment PO  Form hear -->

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

    </div>

    <div id="Loader"></div>
</div>
<?php include('../../new_footer.php'); ?>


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


        fetchJODetails();

    });

    function fetchJODetails() {
    $.ajax({
        type: 'POST',
        url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
        data: {
            action: 'jo_details',
            j_no: "<?php echo $paymentTypTo_no; ?>",
            p_id: "<?php echo $prjId;?>",
            Sp_id: "<?php echo $sprjId; ?>",
            v_id: "<?php echo $paymentLedgerTo_no;?>",
            payType: ''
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
            var jobOrderCashValue = parseFloat(response2.jobOrderCashValue) || 0; 
            $("#joCashValue").text(jobOrderCashValue);
        },
        error: function() {
            $("#Loader").html('');
            alert("Error loading JO details.");
        }
    });
}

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
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Approval Script section -->

<script>
    function formSubmit(FormType) {
        var formElement = document.querySelector("form[name='directPaymentForm']");
        var formData = new FormData(formElement); // Use form element to populate FormData

        var DirectId = "<?php echo $DirectId; ?>";
        var CrbyId = "<?php echo $CrbyId; ?>";
        var reqNo = "<?php echo $reqNo; ?>";
        var orgId = "<?php echo $orgId; ?>";
        var prjId = "<?php echo $prjId; ?>";
        var sprjId = "<?php echo $sprjId; ?>";
        var reqAmount = "<?php echo $reqAmount; ?>";
        var status = "<?php echo $status; ?>";
        var stageNo = "<?php echo $stageNo; ?>";

        formData.append('actionType', 'formVerification');
        formData.append('formType', FormType);
        formData.append('DirectId', DirectId);
        formData.append('CrbyId', CrbyId);
        formData.append('reqNo', reqNo);
        formData.append('orgId', orgId);
        formData.append('prjId', prjId);
        formData.append('sprjId', sprjId);
        formData.append('reqAmount', reqAmount);
        formData.append('status', status);
        formData.append('stageNo', stageNo);

        console.log([...formData]); // Log FormData content (converts FormData into an array to visualize)
        $.ajax({
            url: 'submission_hendling.php', // URL to handle the form
            type: 'POST',
            data: formData,
            contentType: false, // Important for file upload
            processData: false, // Important for file upload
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
                    }).then(() => navigateBack()); // Refresh on invalid response
                    return;
                }

                var msg = response.message;

                if ((typeof response === 'object' && response.status == 'session_expired') ||
                    (typeof response === 'string' && response.indexOf('"status":"session_expired"') !== -1)) {
                    window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                    return;
                }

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


    function callme(type) {
        $.ajax({
            url: "modals.php",
            method: "POST",
            data: {
                type: type
            },
            success: function(data) {
                var $tabContent = $('#tab_cntent');
                $tabContent.empty();
                var obj = JSON.parse(data);
                $tabContent.html(obj['pgHtml']);
            }

        });
    }

    function aprve() {
        var msg = $('#appr_msg').val().trim();
        if (msg === '') {
            alert('Please provide the Message !')
            $("#appr_msg").css("border", 'red');
            $('#appr_msg').css("border", "1px solid red");
            $('#appr_msg').focus();
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Approve ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the default action if user cancels
        } else {
            event.preventDefault();
            formSubmit('ApproveSubmit')
        }
    }


    function cencel() {
        var msg = $('#cancel_rf').val().trim();
        if (msg === '') {
            $("#cancel_rf").css("border", 'red');
            $("#cancel_rf").css("border", "1px solid red");
            $('#cancel_rf').focus();
            alert('Please provide a reject reason.');
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Reject ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the form submission if user cancels
        } else {
            event.preventDefault();
            formSubmit('CancelSubmit') // Submit the form if user confirms
        }
    }

    function reck() {
        var msg = $('#rechk_msg').val().trim();
        if (msg === '') {
            alert('Please provide the Message !')
            $("#rechk_msg").css("border", 'red');
            $('#rechk_msg').css("border", "1px solid red");
            $('#rechk_msg').focus();
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Recheck ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the default action if user cancels
        } else {
            event.preventDefault();
            formSubmit('RecheckSubmit')
        }
    }

    function hold() {
        var hold_days = $("#hold_days").val();
        var msg = $('#hold_msg').val().trim();
        if (hold_days == "") {
            $("#hold_days").css('border', '1px solid red');
            $("#hold_days").focus();
            return false;
        }
        if (msg === '') {
            $("#hold_msg").css("border", "1px solid red");
            $('#hold_msg').focus();
            alert('Please provide a Hold reason.');
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Hold ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the form submission if user cancels
        } else {
            event.preventDefault();
            formSubmit('HoldSubmit') // Submit the form if user confirms
        }
    }

    function rels() {
        var msg = $('#release_msg').val().trim();
        if (msg === '') {
            $("#hold_msg").css("border", "1px solid red");
            $('#hold_msg').focus();
            alert('Please provide a Release reason.');
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Release ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the form submission if user cancels
        } else {
            event.preventDefault();
            formSubmit('ReleaseSubmit') // Submit the form if user confirms
        }
    }
</script>