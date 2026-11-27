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
<title>Reverse Mapping Not Required</title>
<style>
    /* Ensure table body has a defined height for scrolling */
    @media screen and (max-width: 430px) {
        #wrapper {
            padding-top: 67px;
        }
    }


    .fixed-table-container {
        max-height: 550px;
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
        vertical-align: middle !important;
        /* Vertical center alignment */
        padding: 5px !important;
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

    .btn-smC {
        padding: 0px 10px;
        font-size: 9px;
        line-height: 1.5;
        border-radius: 10px;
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
                    <h4 class="alert-success p-3 fw-bolder text-center"> Reverse Mapping Not Required (<?php echo $subtypenm; ?>) Other Payment Request
                        <span class="float-right list_icon mt-1">
                            <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                        </span>
                    </h4>
                </div>
            </div>

            <!-- Payment Request Panel -->
            <div class="row mb-3">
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
                <div class="row mb-3">
                    <!--All fetched data from the reverse mapping table is biggnes form hear -->
                    <?php
                    $sqlREvmap = mysqli_query($con, "SELECT x.id AS revmapId,x.payrqId,x.allpayid,x.otherPayid,x.revmap_pr_num,x.payreq_amt,x.organisation_id,x.prjid,x.subprj_id,x.status,x.stageNo,x.createdBy,x.createdDt,x.othrhead,x.prtclrId,x.mapto_no, x.isRequired,x.attachment,  d.fullname,f.$columnNm FROM `fin_reversMappingsp` x  LEFT JOIN $sub_table f ON (x.prtclrId = f.id) LEFT JOIN mstr_emp d ON x.createdBy = d.id WHERE x.id='$revmpId_get' AND  x.payrqId ='$payrqId' AND allpayid = '$allpayid' AND otherPayid = '$otherPayid' ");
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
                        $attachmentNotReq = $rowRevmap->attachment;
                    }
                    ?>
                    <div class="panel panel-default" style="margin-bottom: 8px;">
                        <div class="panel-heading bg-org">
                            <h5 class="fw-bolder m-0">
                                <i class="fa-duotone fa-rectangle-list fa-beat"></i> Reverse Mapping Not Required Request Details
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
                        <input type="hidden" name="prtclrId" id="prtclrid" class="form form-control" value="<?php echo $prtclr; ?>" readonly>
                        <input type="hidden" name="isRequired" id="isRequired" value="<?php echo $isRequired; ?>" readonly>

                        <div class="panel-body" style="padding:8px !important">

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0" style="padding-bottom:3px">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding-left: 0px;">
                                    <label for="revmap_pr_num">Request Number :</label>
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
                                    <label>Reverse Mapping not Required Amount:</label>
                                    <input type="text" class="form form-control" value="<?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?>" disabled>
                                    <input type="hidden" class="form form-control" id="Revmap_payreq_amt" name="Revmap_payreq_amt" value="<?php echo $payreq_amt; ?>" readonly>
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 " style="padding-left: 0px;">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding-left: 0px;">
                                    <strong><?php echo $toShow;  ?> Name : </strong>
                                    <input type="text" class="form form-control" value="<?php echo $particularName; ?>" disabled>
                                </div>
                                <?Php
                                if ($isRequired == '0') { ?>
                                    <div class="col-lg-9 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding: 15px 0px 0px 0px;">
                                        <strong style="color: #9d0202;"> Reason of Reverse mapping Not Required : </strong> <?php echo $db->shownamefromidAlt('descp', 'fin_reversMappingsp_history', "revmapId='$revmapId' AND CreatedBy='$createdBy' AND status='0' ORDER BY id DESC LIMIT 1");; ?>
                                    </div>
                                <?php } ?>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 0px;">
                                <label><strong>Attachments:</strong></label>
                                <div class="imgDiv" id="imgDiv<?php echo $i; ?>" style="display: flex; flex-wrap: nowrap; gap: 10px;">
                                    <?php
                                    $attachmentArry = array_filter(explode("#", $attachmentNotReq));
                                    $images = $pdfs = $otherDocs = [];

                                    foreach ($attachmentArry as $path) {
                                        $path = trim($path);
                                        if (!$path) continue;

                                        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                                        if (in_array($ext, ['jpeg', 'jpg', 'png', 'gif'])) {
                                            $images[] = $path;
                                        } elseif ($ext === 'pdf') {
                                            $pdfs[] = $path;
                                        } elseif (in_array($ext, ['xls', 'xlsx', 'doc', 'docx'])) {
                                            $otherDocs[] = $path;
                                        }
                                    }

                                    /* ------------------ IMAGE PREVIEWS ------------------ */
                                    foreach ($images as $imgIndex => $img) {
                                        $safeId = 'img_' . $i . '_' . $imgIndex;
                                        $fileNameJs = htmlspecialchars(json_encode($img), ENT_QUOTES, 'UTF-8');
                                        echo '<div id="' . $safeId . '" style="position:relative;width:130px;height:130px;border:1px solid #ccc;border-radius:5px;overflow:hidden;text-align:center;">';
                                        echo '<img src="Uploads/' . htmlspecialchars($revmpId_get) . '/' . htmlspecialchars($img) . '" alt="Image" style="width:100%;height:80%;object-fit:cover;">';
                                        echo '<button type="button" class="btn btn-smC btn-danger mt-1" onclick="removeAttachment(\'' . $safeId . '\', \'exeistAttacment\', ' . $fileNameJs . ', ' . (int)$i . ')">Remove</button>';
                                        echo '</div>';
                                    }
                                    ?>
                                </div>

                                <div class="mt-1">
                                    <?php
                                    /* ------------------ PDF FILES ------------------ */
                                    if ($pdfs) {
                                        echo '<label><strong>PDFs:</strong></label><br>';
                                        foreach ($pdfs as $pdfIndex => $pdf) {
                                            $safeId = 'pdf_' . $i . '_' . $pdfIndex;
                                            $filename = basename(trim($pdf));
                                            $displayName = (strlen($filename) > 18) ? substr($filename, 0, 18) . '...' : $filename;
                                            $fileNameJs = htmlspecialchars(json_encode($pdf), ENT_QUOTES, 'UTF-8');
                                            echo '<div id="' . $safeId . '" style="display:flex;align-items:center;gap:10px;margin-bottom:5px;">';
                                            echo '<a href="Uploads/' . htmlspecialchars($revmpId_get) . '/' . htmlspecialchars($pdf) . '" target="_blank" class="text-primary">' . htmlspecialchars($displayName) . '</a>';
                                            echo '<button type="button" class="btn btn-smC btn-danger" onclick="removeAttachment(\'' . $safeId . '\', \'exeistAttacment\', ' . $fileNameJs . ', ' . (int)$i . ')">Remove</button>';
                                            echo '</div>';
                                        }
                                    }

                                    /* ------------------ OTHER DOCUMENTS ------------------ */
                                    if ($otherDocs) {
                                        echo '<label><strong>Other Documents:</strong></label><br>';
                                        foreach ($otherDocs as $docIndex => $doc) {
                                            $safeId = 'doc_' . $i . '_' . $docIndex;
                                            $Storepath = 'Uploads/' . $revmpId_get . '/';
                                            $filename = basename(trim($doc));
                                            $displayName = (strlen($filename) > 18) ? substr($filename, 0, 18) . '...' : $filename;
                                            $fileNameJs = htmlspecialchars(json_encode($doc), ENT_QUOTES, 'UTF-8');
                                            echo '<div id="' . $safeId . '" style="display:flex;align-items:center;gap:10px;margin-bottom:5px;">';
                                            echo '<a href="' . htmlspecialchars($Storepath . $doc) . '" target="_blank" class="text-primary" title="' . htmlspecialchars($filename) . '">' . htmlspecialchars($displayName) . '</a>';
                                            echo '<button type="button" class="btn btn-smC btn-danger" onclick="removeAttachment(\'' . $safeId . '\', \'exeistAttacment\', ' . $fileNameJs . ', ' . (int)$i . ')">Remove</button>';
                                            echo '</div>';
                                        }
                                    }
                                    ?>
                                </div>

                                <input type="hidden" id="exeistAttacment" class="form-control exeistAttacment" name="exeistAttacment" value="<?php echo htmlspecialchars(implode(',', $attachmentArry)); ?>">
                                <input type="hidden" id="removed_files_<?php echo $i; ?>" name="removed_files" value="">
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                                <div class="col-lg-2">
                                    <label for="descpp" class="required-label">Attachment </label>
                                    <input type="file" id="attachment0" class="form-control attachment" name="attachment[]" accept=".pdf,.jpeg,.jpg,.png,.jpj,.image" capture="environment" multiple>
                                    <small class="text-danger error-msg" id="err-attachment1"></small>
                                </div>
                                <div class="col-lg-8 ">
                                    <div class="form-group">
                                        <input type="hidden" name="revMapreq" id="revMapreq" value="0" readonly>
                                        <label for="descpp" class="required-label text-danger"> Reason of Reverse mapping Not required (Description). </label>
                                        <textarea name="descpp" id="descpp" class="form-control" placeholder="Description. ....."></textarea>
                                        <small class="text-danger error-msg" id="err-descpp"></small>
                                    </div>
                                </div>
                                <div class="col-lg-2 ">
                                    <input type="submit" name="NotReqSubmit" id="NotReqSubmit" value="Update" class="btn btn-primary" style="margin-top:45px;float:right;font-weight: 600;">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </form>
            <!-- End of Reverse mapping Form hear -->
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
</div>

<?php include('../../new_footer.php'); ?>
<?php require_once('../SecurityPurposeScript.php'); ?>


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
            e.preventDefault();
        });
    });


    var isSubmitting = false;

    function SubmitTheForm() {
        var formData = new FormData($("#revmappingForm")[0]);
        if ($("#NotReqSubmit").val() == 'Update') {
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
                $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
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
    }
</script>
<script>
    $(document).on("click", "#NotReqSubmit", function(e) {
        e.preventDefault();
        let isValid = true;
        if (isSubmitting) {
            return false; // Exit if already submitting
        }
        $("#NotReqSubmit").prop('disabled', true);

        function showError2(fieldId, errorId, message) {
            const field = document.getElementById(fieldId);
            const errorDiv = document.getElementById(errorId);
            field.classList.add("is-invalid");
            errorDiv.textContent = message;

            setTimeout(() => {
                field.classList.remove("is-invalid");
                errorDiv.textContent = "";
            }, 3000);
            isValid = false;
        }

        // Validate description
        const desc = $("#descpp").val().trim();
        if (desc === "") {
            showError2("descpp", "err-descpp", "Description is required");
        }

        // Validate attachment
        const fileInput = document.getElementById("attachment0");
        if (fileInput.files.length != 0) {
            for (let i = 0; i < fileInput.files.length; i++) {
                const file = fileInput.files[i];
                const fileSizeMB = file.size / 1024 / 1024;
                if (fileSizeMB > 2) {
                    showError2("attachment0", "err-attachment1", "Each file must be less than 2MB");
                    break;
                }
            }
        }

        if (isValid) {
            isSubmitting = true;
            SubmitTheForm();
        } else {
            $("#NotReqSubmit").prop('disabled', false);
        }
    });
</script>
<!-- Remove button  -->
<script>
    function removeAttachment(divId, inputId, fileName, rowId) {
        // Remove the visual element
        const div = document.getElementById(divId);
        if (div) div.remove();

        // Remove from existing attachment hidden input
        const input = document.getElementById(inputId);
        if (input && input.value) {
            const files = input.value.split(',').map(f => f.trim()).filter(f => f !== '');
            const updated = files.filter(f => f !== fileName);
            input.value = updated.join(',');
        }

        // Update removed_files tracker
        const removedField = document.getElementById('removed_files_' + rowId);
        if (removedField) {
            const current = removedField.value ? removedField.value.split(',') : [];
            if (!current.includes(fileName)) {
                current.push(fileName);
                removedField.value = current.join(',');
            }
        }
    }
</script>