<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include('../../new_header.php');
require_once('../dbFunctions.php');
require_once("VendorAjaxScript.php");

$db = new dbFunctions($con);

$sessionid = $_SESSION['ERP_SESS_ID'];

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

?>
<title>Reverse Mapping</title>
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
<?php
if (isset($_GET['payrq'])) {
    $payrqId = $_GET['payrq'];
    $allpayid = $_GET['allpay'];
    $revmpId_get = $_GET['revmpId'];
    $previous = $_GET['prv'];
} else {
    echo "<script>alert('Something Went Wrong please try after Some time or Contact Support Team !') history.back()</script>";
}
?>
<?php

$headtype = $db->shownamefromidAlt('othrhead', 'fin_payment_request_others', "payreq_id='$payrqId'");
if ($headtype == '2') {
    $sub_table = 'prj_vendor';
    $columnNm = 'vendor_name';
    $toShow = 'Vendor Name';
} else if ($headtype == '1') {
    $sub_table = 'prj_supplier';
    $columnNm = 'supplier_name';
    $toShow = 'Supplier Name';
}


$vnqr = mysqli_query($con, " SELECT x.id AS allpayid, x.pay_request_id, x.organisation_id, x.payreq_by_id, x.pr_num, x.payreq_dt, x.payreq_amt, x.current_aprvl_stage, x.payreq_status, y.id AS otherPayid, y.othrhead, y.prjid, y.subprj_id, y.prtclr, y.res_person, y.pfr_comp_time, y.attachments, y.reqmsg, a.organisation, b.pname, c.spname, d.fullname , e.subtypenm, f.$columnNm FROM `fin_all_pay_request` x INNER JOIN fin_payment_request_others y ON x.pay_request_id = y.payreq_id LEFT JOIN prj_organisation a ON x.organisation_id = a.id LEFT JOIN prj_project b ON y.prjid = b.id LEFT JOIN prj_subproject c ON y.subprj_id = c.id LEFT JOIN mstr_emp d ON x.payreq_by_id = d.id LEFT JOIN $sub_table f ON (y.prtclr = f.id) LEFT JOIN fin_grouping_subtype e ON y.othrhead = e.id WHERE x.payreq_status = '1' AND y.othrhead='$headtype' AND x.id='$allpayid' AND x.pay_request_id='$payrqId'");

$fthvndrs = mysqli_fetch_object($vnqr);

$organisation_id = $fthvndrs->organisation_id;
$payreq_by_id = $fthvndrs->payreq_by_id;
$pr_num = $fthvndrs->pr_num;
$payreq_dt = $fthvndrs->payreq_dt;
$created_on = date('d-m-Y', strtotime($payreq_dt));
$payreq_amt = $fthvndrs->payreq_amt;
$otherPayid = $fthvndrs->otherPayid;
$othrhead = $fthvndrs->othrhead;
$prjid = $fthvndrs->prjid;
$subprj_id = $fthvndrs->subprj_id;
$prtclr = $fthvndrs->prtclr;
$res_person = $fthvndrs->res_person;
$pfr_comp_time = $fthvndrs->pfr_comp_time;
$attachments = $fthvndrs->attachments;
$reqmsg = $fthvndrs->reqmsg;
$organisation = $fthvndrs->organisation;
if ($organisation == '') $organisation = 'Not Available';
$pname = $fthvndrs->pname;
$spname = $fthvndrs->spname;
$fullname = $fthvndrs->fullname;
$subtypenm = $fthvndrs->subtypenm;
$particularName = $fthvndrs->$columnNm;
$respersonName = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$res_person");
$pfr_comp_time = date('d-m-Y', strtotime($pfr_comp_time));
?>

<div id="wrapper">
    <div id="page-wrapper">
        <section class="col-lg-12 top-sec p-1">
            <!-- Header -->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                    <h4 class="alert-success p-3 fw-bolder text-center"> Reverse Mapping (<?php echo $subtypenm; ?>) Other Payment Request
                        <span class="float-right list_icon mt-1">
                            <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                        </span>
                    </h4>
                </div>
            </div>

            <!-- Payment Request Panel -->
            <div class="row mb-1">
                <div class="panel panel-default" style="margin-bottom: 8px;">
                    <div class="panel-heading bg-dark text-white py-2 px-3">
                        <h5 class="fw-bold m-0">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Request Details
                        </h5>
                    </div>

                    <div class="panel-body" style="padding:8px !important">
                        <div class="row mb-3">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2">
                                <strong>Payment Request No:</strong> <?php echo $pr_num; ?>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2 text-danger">
                                <strong>Request Amount:</strong> <?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2">
                                <strong>Request By:</strong> <?php echo $fullname; ?>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2">
                                <strong>Created On:</strong> <?php echo $created_on; ?>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2">
                                <strong>Organisation Name:</strong> <?php echo $organisation; ?>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2">
                                <strong>Project Name:</strong> <?php echo $pname; ?>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2">
                                <strong>Sub-Project Name:</strong> <?php echo $spname; ?>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2">
                                <strong>PFR Responsible Person:</strong> <?php echo $respersonName; ?>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2">
                                <strong>PFR Completion Time:</strong> <?php echo $pfr_comp_time; ?>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2 text-danger">
                                <strong>Head Name:</strong> <?php echo $subtypenm; ?>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2 text-danger">
                                <strong>Particular Name:</strong> <?php echo $particularName; ?>
                            </div>
                        </div>

                        <!-- Attachments -->
                        <div class="row">
                            <div class="col-lg-12">
                                <label><strong>Attachments:</strong></label>
                                <div id="imgDiv" style="display: flex; flex-wrap: wrap; gap: 10px;">
                                    <?php
                                    $paths = explode(",", $attachments);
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
                                        // echo '<img src="../payment/uploads/otherpayment/' . $path . '" alt="Image" style="width: 100%; height: 100%; object-fit: cover;">';
                                        echo '<img src="../payment/' . $path . '" alt="Image" style="width: 100%; height: 100%; object-fit: cover;">';
                                        echo '</div>';
                                    }

                                    echo '</div><div class="mt-1">';

                                    // Display PDFs
                                    if (!empty($pdfs)) {
                                        echo '<label><strong>PDFs:</strong></label><br>';
                                        foreach ($pdfs as $path) {
                                            // echo '<a href="../payment/uploads/otherpayment/' . $path . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
                                            echo '<a href="../payment/' . $path . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
                                        }
                                    }

                                    // Display other docs
                                    if (!empty($otherDocs)) {
                                        echo '<label><strong>Other Documents:</strong></label><br>';
                                        foreach ($otherDocs as $path) {
                                            // echo '<a href="../payment/uploads/otherpayment/' . $path . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
                                            echo '<a href="../payment/' . $path . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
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

            <!-- payment request approval history taril  -->
            <div class="row mb-3">
                <div class="panel panel-default" style="margin-bottom: 8px;">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Payment Request Approval Trail
                        </h5>
                    </div>
                    <div class="panel-body" style="padding: 8px;">
                        <div class="table-responsive fixed-table-container ">
                            <table class="table table-bordered table-fixed thead" id="example2" style="margin-bottom: 0px;">
                                <thead>
                                    <tr>
                                        <th class="bg-dark">Sl.NO</th>
                                        <th class="bg-dark">Stage Remark</th>
                                        <th class="bg-dark">Action By</th>
                                        <th class="bg-dark">Message/Instructions</th>
                                        <th class="bg-dark">Date</th>
                                        <th class="bg-dark">Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    $msgqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$payrqId' ORDER BY x.id ASC");
                                    while ($getmsg = mysqli_fetch_object($msgqr)) {
                                        $approveTime = $getmsg->created_on;
                                        $newapproveTime = date('h:i A', strtotime($approveTime));
                                        $newdate = date('d-m-Y', strtotime($approveTime)); // Correct date format
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $getmsg->stage_remark ? $getmsg->stage_remark : 'Not Available'; ?></td>
                                            <td><?php echo $getmsg->fullname; ?></td>
                                            <td><?php echo $getmsg->reqaprvlmsg; ?></td>
                                            <td><?php echo $newdate; ?></td>
                                            <td><?php echo $newapproveTime; ?></td>
                                        </tr>
                                    <?php $i++;
                                    } ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End of histtory trail code -->

            <!-- Reverse mapping Form start hear -->
            <form action="" name="revmappingForm" id="revmappingForm" method="post" class="forms-sample" onkeydown="return event.key != 'Enter';" enctype="multipart/form-data">
                <div class="row mb-1">
                    <!--All fetched data from the reverse mapping table is biggnes form hear -->
                    <?php
                    $sqlREvmap = mysqli_query($con, "SELECT x.id AS revmapId,x.payrqId,x.allpayid,x.otherPayid,x.revmap_pr_num,x.isRequired,x.payreq_amt,x.organisation_id,x.prjid,x.subprj_id,x.status,x.stageNo,x.createdBy,x.createdDt,x.othrhead,x.prtclrId,x.mapto_no,  d.fullname,f.$columnNm FROM `fin_reversMappingsp` x  LEFT JOIN $sub_table f ON (x.prtclrId = f.id) LEFT JOIN mstr_emp d ON x.createdBy = d.id WHERE x.id='$revmpId_get' AND  x.payrqId ='$payrqId' AND allpayid = '$allpayid' AND otherPayid = '$otherPayid' ");
                    if ($sqlREvmap) {
                        $rowRevmap = mysqli_fetch_object($sqlREvmap);
                        $revmapId = $rowRevmap->revmapId;
                        $payrqId = $rowRevmap->payrqId;
                        $allpayid = $rowRevmap->allpayid;
                        $otherPayid = $rowRevmap->otherPayid;
                        $revmap_pr_num = $rowRevmap->revmap_pr_num;
                        $payreq_amt = $rowRevmap->payreq_amt;
                        $organisation_id = $rowRevmap->organisation_id;
                        $prjid = $rowRevmap->prjid;
                        $subprj_id = $rowRevmap->subprj_id;
                        $status = $rowRevmap->status;
                        $stageNo = $rowRevmap->stageNo;
                        $createdBy = $rowRevmap->createdBy;
                        $createdDt = $rowRevmap->createdDt;
                        $createdDt = date("d-m-Y H:i:s", strtotime($createdDt));
                        $othrhead = $rowRevmap->othrhead;
                        $particularNameRevmap = $fthvndrs->$columnNm;
                        $prtclrId = $rowRevmap->prtclrId;
                        $mapto_no = $rowRevmap->mapto_no;
                        $fullname = $rowRevmap->fullname;
                        $isRequired = $rowRevmap->isRequired;
                    }
                    ?>
                    <div class="panel panel-default" style="margin-bottom: 8px;">
                        <div class="panel-heading bg-org">
                            <h5 class="fw-bolder m-0">
                                <i class="fa-duotone fa-rectangle-list fa-beat"></i> Reverse Mapping Details
                            </h5>
                        </div>

                        <input type="hidden" id="revmapId" name="revmapId" value="<?php echo $revmapId; ?>" readonly>
                        <input type="hidden" id="payrqId" name="payrqId" value="<?php echo $payrqId; ?>" readonly>
                        <input type="hidden" id="allpayid" name="allpayid" value="<?php echo $allpayid; ?>" readonly>
                        <input type="hidden" id="organisation_id" name="organisation_id" value="<?php echo $organisation_id; ?>" readonly>
                        <input type="hidden" id="pr_num" name="pr_num" value="<?php echo $pr_num; ?>" readonly>
                        <input type="hidden" id="payreq_amt" name="payreq_amt" value="<?php echo $payreq_amt; ?>" readonly>
                        <input type="hidden" id="otherPayid" name="otherPayid" value="<?php echo $otherPayid; ?>" readonly>
                        <input type="hidden" id="prjid" name="prjid" value="<?php echo $prjid; ?>" readonly>
                        <input type="hidden" id="subprj_id" name="subprj_id" value="<?php echo $subprj_id; ?>" readonly>
                        <input type="hidden" id="othrhead" name="othrhead" value="<?php echo $othrhead; ?>" readonly>
                        <input type="hidden" id="isRequired" name="isRequired" value="<?php echo $isRequired; ?>" readonly>
                        <div class="panel-body" style="padding:8px !important">

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0" style="padding-bottom:3px">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding-left: 0px;">
                                    <label for="revmap_pr_num">Request Number (Reverse Mapping):</label>
                                    <input type="text" id="revmap_pr_num" name="revmap_pr_num" class="form form-control" value="<?php echo $revmap_pr_num; ?>" readonly>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding-left: 0px;">
                                    <label for="createdBynm">Created By:</label>
                                    <input type="text" id="createdBynm" name="createdBynm" class="form form-control" value="<?php echo $fullname; ?>" disabled>
                                    <input type="hidden" id="createdByID" name="createdByID" class="form form-control" value="<?php echo $createdBy; ?>" readonly>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding-left: 0px;">
                                    <label for="createdDt">Created On:</label>
                                    <input type="text" id="createdDt" name="createdDt" class="form form-control" value="<?php echo $createdDt; ?>" readonly>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding-left: 0px;">
                                    <label>Reverse Mapping Amount:</label>
                                    <input type="text" class="form form-control" value="<?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?>" disabled>
                                    <input type="hidden" class="form form-control" id="Revmap_payreq_amt" name="Revmap_payreq_amt" value="<?php echo $payreq_amt; ?>" readonly>
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 " style="padding-left: 0px;">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding-left: 0px;">
                                    <strong><?php echo $toShow;  ?> Name : </strong>
                                    <input type="text" class="form form-control" value="<?php echo $particularName; ?>" disabled>
                                    <input type="hidden" name="prtclrId" id="prtclrid" class="form form-control" value="<?php echo $prtclr; ?>" readonly>
                                </div>
                            </div>

                            <div class="table-responsive fixed-table-container mb-2">
                                <?php if ($othrhead == '2') { ?>
                                    <table class="table table-bordered table-fixed thead" style="margin-bottom: 0px;">
                                        <thead>
                                            <tr>
                                                <th class="bg-dark">Job Order Number</th>
                                                <th class="bg-dark">Job Order Value</th>
                                                <th class="bg-dark">Job Order Cash Value</th>
                                                <th class="bg-dark">Credit Limit Value</th>
                                                <th class="bg-dark">Invoice Value</th>
                                                <th class="bg-dark">Total Paid</th>
                                                <th class="bg-dark">Total Inprocess</th>
                                                <th class="bg-dark">Balance</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <select name="mappingTo_no" id="mappingTo_no" class="form-control select2" onchange="gtinamnt('<?php echo $revmapId; ?>')">
                                                        <option value=''> --- Select Job Order --- </option>
                                                        <?php
                                                        $Sp_id = $subprj_id;
                                                        $p_id = $prjid;
                                                        $v_id = $prtclr;
                                                        $joquery = mysqli_query($con, "SELECT a.jon FROM `prj_joborder_req` a INNER JOIN `prj_joborder_req_dtls` b ON (a.uniqval = b.uniqcode) WHERE a.vendor='$v_id' AND a.proj_id='$p_id' AND b.sub_proj_id='$Sp_id'  AND a.jon !=''  AND a.app_status='1' AND a.block_req_raise !='1' AND a.raise_reqs!='1' AND a.orgn='$organisation_id'  GROUP BY a.jon ");

                                                        if (mysqli_num_rows($joquery) > 0) {
                                                            while ($res = mysqli_fetch_object($joquery)) {
                                                                $jon = $res->jon;
                                                                if ($jon == $mapto_no) $selected  = 'selected';
                                                                else $selected = '';
                                                                echo "<option value='$res->jon' $selected> JO- $res->jon </option>";
                                                            }
                                                        } else {
                                                            echo "<option value=''> --- No Job-Order available --- </option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </td>

                                                <td>
                                                    <input type="text" class="form-control" name="jobodrval" id="jobodrval" placeholder="Job Order Amount" data-toggle="modal" data-target="#myModal2" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" id="joCashValue" name="joCashValue" placeholder="Job Order Cash Amount" data-toggle="modal" data-target="#myModal2" class="form-control" readonly>
                                                </td>

                                                <td>
                                                    <input type="text" class="form-control" name="jobCrlimit" id="jobCrlimit" onclick="extractDetails(2, 'jobCrlimit')" data-toggle="modal" data-target="#myModal2" readonly>
                                                    <input type="hidden" name="jocrlimid" id="jocrlimid">
                                                </td>

                                                <td>
                                                    <input type="text" name="invcval" id="invcval" class="form-control" placeholder="Invoice Value" onclick="extractDetails(2, 'invcval')" data-toggle="modal" data-target="#myModal2" readonly>
                                                </td>

                                                <td>
                                                    <input type="text" name="paidamt" id="paidamt" class="form-control" value="" placeholder="0.00" readonly>
                                                </td>

                                                <td>
                                                    <input type="text" name="prosAmnt" id="prosAmnt" class="form-control" placeholder="Payment Processed" onclick="ImpsDetailsModal('', 'JoWiseDetailsView')" data-toggle="modal" data-target="#myModal2" readonly>
                                                    <input type="hidden" name="bnkingImpPending" id="bnkingImpPending">
                                                    <input type="hidden" name="JoWisPayrqPen" id="JoWisPayrqPen">
                                                    <input type="hidden" name="JoWisPayAssignPen" id="JoWisPayAssignPen">
                                                    <input type="hidden" name="directDbitJo" id="directDbitJo">
                                                </td>

                                                <td>
                                                    <input type="text" name="amtpend_Sw" id="amtpend_Sw" class="form-control" value="" placeholder="0.00" readonly>
                                                    <input type="hidden" name="amtpend" id="amtpend">
                                                </td>
                                            </tr>
                                        </tbody>

                                        <tfoot>
                                            <tr>
                                                <td colspan="7" class="text-danger" style="text-align:right;font-weight:bold">Mapping Amount</td>
                                                <td class="text-danger" style="font-weight:bold"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                <?php } else if ($othrhead == '1') { ?>
                                    <table class="table table-bordered table-fixed thead" style="margin-bottom: 0px;">
                                        <thead>
                                            <tr>
                                                <th class="bg-dark">PO Number</th>
                                                <th class="bg-dark">PO Amount</th>
                                                <th class="bg-dark">LC Amount</th>
                                                <th class="bg-dark">Cheque Amount</th>
                                                <th class="bg-dark">PO Cash </th>
                                                <th class="bg-dark">Total Paid </th>
                                                <th class="bg-dark">Total Inprocess </th>
                                                <th class="bg-dark">Balance </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <select name="mappingTo_no" id="mappingTo_no" class="form-control select2" onchange="gtinamnt('<?php echo $revmapId; ?>')">
                                                        <option value=''> --- Select PO Number --- </option>
                                                        <?php
                                                        $p_id = $prjid;
                                                        $splr_id = $prtclr;

                                                        $joquery = mysqli_query($con, "SELECT po_no FROM `prj_po_order` WHERE `status`='1' AND `po_acceptance_status` = '1' AND `prj_id`='$p_id' AND `supl_name`='$splr_id'  AND org_id ='$organisation_id' ");

                                                        if (mysqli_num_rows($joquery) > 0) {
                                                            while ($res = mysqli_fetch_object($joquery)) {

                                                                if ($res->po_no == $mapto_no) $selected  = 'selected';
                                                                else $selected = '';
                                                                echo "<option value='$res->po_no' $selected> PO- $res->po_no </option>";
                                                            }
                                                        } else {
                                                            echo "<option value=''> --- No PO available --- </option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </td>

                                                <td>
                                                    <input type="text" name="poAmount" id="poAmount" class="form-control" placeholder="PO Amount" readonly>
                                                </td>

                                                <td>
                                                    <input type="text" class="form-control" name="poLCamount" id="poLCamount" placeholder="PO LC Amount" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control" name="poCheqAmount" id="poCheqAmount" placeholder="PO Cheque Amount" readonly>
                                                </td>

                                                <td>
                                                    <input type="text" name="poCash" id="poCash" class="form-control" placeholder="PO Cash Amount" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" name="totPaidPO" id="totPaidPO" class="form-control" placeholder="Total Paid" value="0" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" name="totInpPO" id="totInpPO" class="form-control" placeholder="Total In-process" value="0" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" name="poBalance" id="poBalance" class="form-control" placeholder="PO Balance" readonly>
                                                </td>
                                            </tr>
                                        </tbody>

                                        <tfoot>
                                            <tr>
                                                <td colspan="7" class="text-danger" style="text-align:right;font-weight:bold">Mapping Amount</td>
                                                <td class="text-danger" style="font-weight:bold"><?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                <?php } ?>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                                <div class="col-lg-10 p-0">
                                    <div class="form-group">
                                        <label for="descpp" class="required-label">Description. </label>
                                        <textarea name="descpp" id="descpp" class="form-control" placeholder="Description. ....."></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-2 p-0">
                                    <input type="submit" name="Submit" id="submit" value="UpdateForm" class="btn btn-primary" style="margin-top:45px;float:right;font-weight: 600;">
                                </div>
                                <div class="col-lg-12 text-right" id="errordiv">
                                    <span id="errormsg" class="text-danger text-right"></span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </form>
            <!-- Reverse mapping approval history taril  -->
            <div class="row mb-3">
                <div class="panel panel-default" style="margin-bottom: 8px;">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Reverse Mapping Approval Trail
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
                                    $revmapHisTrail = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_reversMappingsp_history` x, `mstr_emp` y WHERE x.`CreatedBy`=y.`id` AND x.`revmapId`='$revmapId' ORDER BY x.id ASC");
                                    while ($row89 = mysqli_fetch_object($revmapHisTrail)) {
                                        $approveTime = $row89->createdDt;
                                        $newapproveTime = date('h:i A', strtotime($approveTime));
                                        $newdate = date('d-m-Y', strtotime($approveTime)); // Correct date format
                                    ?>
                                        <tr>
                                            <td class="text-center"><?php echo $i; ?></td>
                                            <td class="text-center"><?php echo $row89->remark ? $row89->remark : 'Not Available'; ?></td>
                                            <td class="text-center"><?php echo $row89->fullname; ?></td>
                                            <td class="text-center"><?php echo $row89->descp; ?></td>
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
            <!-- End of Reverse mapping histtory trail code -->

        </section>
    </div>
    <div id="Loader"></div>
    <!-- End of Reverse mapping Form hear -->
</div>

<?php include('../../new_footer.php'); ?>
<?php include("popupfordetilsview.php"); ?>


<!-- Edit page so on load fucntino call  -->
<script>
    $(document).ready(function() {
        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
        gtinamnt('<?php echo $revmapId; ?>');
    });
</script>
<!-- Approval Script section -->
<script>
    let fallbackRedirectUrl = "<?php
                                $redirectUrl = '';
                                if ($previous == 'lst1') {
                                    $redirectUrl = SITE_URL . "/basic/finance/reverseMaping/OthpayReversemapList.php";
                                } else if ($previous == 'lst2') {
                                    $redirectUrl = SITE_URL . "/basic/finance/reverseMaping/reverse_mapFormApvlList.php";
                                } else if ($previous == 'lst3') {
                                    $redirectUrl = SITE_URL . "/basic/finance/reverseMaping/reverse_mapReport.php";
                                } else {
                                    $redirectUrl = SITE_URL . "/basic/index.php";
                                }
                                echo addslashes($redirectUrl);
                                ?>";

    function navigateBack(event) {
        if (event) event.preventDefault();

        var previousPageURLs = sessionStorage.getItem('previousPageURLrevMap');
        if (previousPageURLs) {
            console.log("Redirecting to stored URL:", previousPageURLs);
            window.location.assign(previousPageURLs);
        } else {
            console.log("Redirecting to fallback URL:", fallbackRedirectUrl);
            window.location.assign(fallbackRedirectUrl);
        }
    }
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


    var isSubmitting = false;

    function disableSubmitButton() {
        $("#submit").prop('disabled', true); // Disable the submit button
    }

    function enableSubmitButton() {
        $("#submit").prop('disabled', false); // Enable the submit button
    }

    function showError(msg) {
        $("#errormsg").text(msg).show();
        $("#errordiv").show().delay(6000).fadeOut();
        enableSubmitButton(); // Re-enable submit button if there's an error
    }


    $('#joCashValue').on('click', function(event) {
        // Prevent the default behavior of the input field
        event.preventDefault();
        var joNo = $("#mappingTo_no").val();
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
                    joValue: $("#jobodrval").val(),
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

    $("#submit").click(function(event) {
        event.preventDefault();
        var formType = $(this).val();
        if (isSubmitting) {
            return false; // Exit if already submitting
        }
        var formValid = true; // Assume the form is valid at the start
        var detailstableValidation = 1; // Assume the Details table form is valid at the start

        var descp = $("#descpp").val();
        var mappingTo_no = $("#mappingTo_no").val();
        var mappingAmount = parseFloat('<?php echo $payreq_amt; ?>') || 0;

        if (mappingTo_no === '') {
            showError("! Please Select Required Fileds.");
            $("#mappingTo_no").select2('open');
            showError("! Please Select the Mapping number.");
            return false;
        }

        var HeadType = $("#othrhead").val();
        if (HeadType == '2') {
            var jo_balance = parseFloat($("#amtpend").val()) || 0;
            // Check if values are equal
            if (jo_balance <= 0 || mappingAmount <= 0 || jo_balance < mappingAmount) {
                showError("! Reverse mapping Amount is not matching with the Job order Balance.");
                Swal.fire({
                    icon: 'error',
                    title: 'Exceeded',
                    text: 'Reverse mapping amount must be less than or equal to the Job Order balance ',
                });
                $("#amtpend").focus();
                return false;
            }
        } else if (HeadType == '1') {
            var poBalance = parseFloat($("#poBalance").val()) || 0;
            // Check if values are equal
            if (poBalance <= 0 || mappingAmount <= 0 || poBalance < mappingAmount) {
                showError("! Reverse mapping Amount is not matching with the PO Cash Balance.");
                Swal.fire({
                    icon: 'error',
                    title: 'Exceeded',
                    text: 'Reverse mapping amount must be less than or equal to the PO Balance ',
                });
                $("#poBalance").focus();
                return false;
            }
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Contact Support',
                text: 'Reverse mapping for this Head Not Possible ',
            });
            $("#HeadName").focus();
            return false;
        }

        if (descp === '') {
            showError("! Description Required.");
            $("#descpp").focus();
            return false;
        }

        if (!formValid) {
            enableSubmitButton();
            return false;
        }

        // Form is valid, proceed with submission
        isSubmitting = true; // Lock submission
        disableSubmitButton(); // Disable the submit button

        // Prepare FormData for AJAX submission
        var formData = new FormData($("#revmappingForm")[0]);
        if ($("#submit").val() == 'UpdateForm') {
            formData.append('formType', 'UpdateInvEntry'); // Append formType to the FormData
        } else {
            formData.append('formType', 'NewInvEntry'); // Append formType to the FormData
        }

        $.ajax({
            url: "revSmapingSubmission_hendlingSp.php",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function() {
                $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(response) {
                setTimeout(function() {
                    $("#Loader").html('');
                }, 1000);

                if (typeof response === "string") {
                    response = JSON.parse(response); // Parse the JSON response if it's a string
                }

                const redirectNow = () => {
                    const previousPageURLs = sessionStorage.getItem('previousPageURLrevMap');
                    if (previousPageURLs) {
                        window.location.href = previousPageURLs;
                    } else {
                        <?php
                        $redirectUrl = '';
                        if ($previous == 'lst1') {
                            $redirectUrl = 'OthpayReversemapList.php?tpe=rvmpF';
                        } else if ($previous == 'lst2') {
                            $redirectUrl = 'reverse_mapFormApvlList.php';
                        } else {
                            $redirectUrl = SITE_URL . "/basic/index.php";
                        }
                        echo "window.location.href = '" . addslashes($redirectUrl) . "';";
                        ?>
                    }
                };

                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Submitted',
                        text: response.message,
                        showConfirmButton: true,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        timer: 5000, // auto-close after 5 seconds
                        timerProgressBar: true
                    }).then((result) => {
                        if (result.isConfirmed || result.dismiss === Swal.DismissReason.timer) {
                            redirectNow();
                        }
                    });
                } else if (response.status === 'error') {
                    if (response.msg === '1') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message,
                            showConfirmButton: true,
                            allowOutsideClick: false
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Not Submitted',
                            text: 'An error occurred while processing your request! Please clear your browser history and try again, or contact our support team for assistance.',
                            showConfirmButton: true,
                            allowOutsideClick: false
                        });
                    }
                    console.log(response.message);
                }
            },
            error: function(error) {
                console.error('Error submitting form:', error); // Log errors if any
                Swal.fire({
                    icon: 'error',
                    title: 'There was an error submitting',
                    text: error,
                    timer: 4000,
                    showConfirmButton: true
                });
            }
        });
    });
</script>