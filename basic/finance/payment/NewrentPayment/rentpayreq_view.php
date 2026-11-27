<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include('../../../new_header.php');
require_once('../../dbFunctions.php');
$db = new dbFunctions($con);

$sessionid = $_SESSION['ERP_SESS_ID'];

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
?>
<title>Rent Payment : Suryam Group</title>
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
<link rel="stylesheet" href="../../DirectPayment/custome_sty_Srp.css">

<div id="wrapper">
    <?php
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        echo "<script>alert('Invalid Request: ID Missing'); history.back();</script>";
        exit;
    }

    $payreqId = $_GET['id'];
    $previous = isset($_GET['prv']) ? $_GET['prv'] : '';

    // 2. Date function
    function DateFormate($date, $type)
    {
        $dateTime = ($type == '1') ? 'd-m-Y h:i:s A' : 'd-m-Y';
        return !empty($date) ? date($dateTime, strtotime($date)) : 'Not Available';
    }

    $sql = "SELECT x.id as payreqId, x.reqbyid, x.payreqfor, x.created_on, y.id as allpayId,  y.organisation_id, y.pr_num, y.payreq_amt, y.current_aprvl_stage,  y.payreq_status, z.organisation, m.fullname, y.bank_payment_sts, y.payment_status 
            FROM `fin_payment_request` x 
            INNER JOIN fin_all_pay_request y ON (x.id = y.pay_request_id) 
            INNER JOIN prj_organisation z ON (y.organisation_id = z.id) 
            INNER JOIN mstr_emp m ON (m.id = x.reqbyid) 
            WHERE x.payreqfor IN ('Rent', 'Advance Rent') AND x.id = '$payreqId'";

    $mainSql = mysqli_query($con, $sql);

    if ($mainSql && mysqli_num_rows($mainSql) > 0) {
        $mainPayRow = mysqli_fetch_assoc($mainSql);

        $payreqId         = $mainPayRow['payreqId'];
        $allpayId         = $mainPayRow['allpayId'];
        $payreqfor        = $mainPayRow['payreqfor'];
        $created_on       = DateFormate($mainPayRow['created_on'], 1);
        $organisation_id  = $mainPayRow['organisation_id'];
        $pr_num           = $mainPayRow['pr_num'];
        $payreq_amt       = $mainPayRow['payreq_amt'];
        $stageNo          = $mainPayRow['current_aprvl_stage'];
        $status           = $mainPayRow['payreq_status'];
        $bank_payment_sts = $mainPayRow['bank_payment_sts'];
        $payment_status   = $mainPayRow['payment_status'];
        $organisation     = $mainPayRow['organisation'];
        $reqbyFullanme    = $mainPayRow['fullname'];
        $CrbyId           = $mainPayRow['reqbyid'];
    } else {
        echo "<script>alert('No Data Found for ID: $payreqId'); history.back();</script>";
        exit;
    }

    $pdfDownLoadLink = '';
    $excelDownLoadLink = '';

    if ($payreqfor == 'Advance Rent') {
        $url = "finance/payment/AdvanceRentPayment/pendingAdvanceRent_payRequest.php";
        $subDtlsquery = mysqli_query($con, "SELECT x.id as AdrentPayid, x.rentVendor, x.paymentYear, x.rentType, x.rentPurpose, x.attachment, y.id as rentAdpayDtlsId, y.rentEmiDtlsId, y.rentCode, y.rentEmiCode, y.prjId, y.sprjId, y.TotalEmiAmount, y.paidAmount, y.inpAmount, y.paymentType, y.reqAmount, a.pname, b.spname, c.companynm, r.month FROM `fin_payment_request_Advance_rent` x INNER JOIN fin_payment_request_Advance_rentdtls y ON (x.id = y.AdvnceRentPay) INNER JOIN prj_creditor c ON (c.id = x.rentVendor AND c.group_subtype='73') INNER JOIN prj_project a ON (a.id = y.prjId) INNER JOIN prj_subproject b ON (b.id = y.sprjId) INNER JOIN rent_emi_details r ON (r.id = y.rentEmiDtlsId) WHERE x.payreqid = '$payreqId'");

        $rentPaydetlsArray = [];

        if (mysqli_num_rows($subDtlsquery) > 0) {
            $isFirstRow = true;

            while ($row = mysqli_fetch_assoc($subDtlsquery)) {
                if ($isFirstRow) {
                    $AdrentPayid  = $row['AdrentPayid'];
                    $rentVendor   = $row['rentVendor'];
                    $paymentYear  = $row['paymentYear'];
                    $rentType     = $row['rentType'];
                    $rentPurpose  = $row['rentPurpose'];
                    $attachment   = $row['attachment'] ?? '';
                    $companynm    = $row['companynm'];
                    $isFirstRow = false;
                }

                $monthNum   = $row['month'];
                $dateObj   = DateTime::createFromFormat('!m', $monthNum);
                $monthName = $dateObj->format('F');

                $balanceAmont = $row['TotalEmiAmount'] - ($row['paidAmount'] + $row['inpAmount']);
                if ($row['paymentType'] == 0) $paytypeNm = 'Partial';
                if ($row['paymentType'] == 1) $paytypeNm = 'Full';
                // 2. Store specific detail columns in the array
                $rentPaydetlsArray[] = [
                    'rentAdpayDtlsId' => $row['rentAdpayDtlsId'],
                    'rentEmiDtlsId'   => $row['rentEmiDtlsId'],
                    'rentCode'        => $row['rentCode'],
                    'rentEmiCode'     => $row['rentEmiCode'],
                    'monthName'       => $monthName,
                    'prjId'           => $row['prjId'],
                    'sprjId'          => $row['sprjId'],
                    'TotalEmiAmount'  => $row['TotalEmiAmount'],
                    'paidAmount'      => $row['paidAmount'],
                    'inpAmount'       => $row['inpAmount'],
                    'balanceAmont'    => $balanceAmont,
                    'paymentType'     => $row['paymentType'],
                    'reqAmount'       => $row['reqAmount'],
                    'paytypeNm'       => $paytypeNm,
                    'pname'           => $row['pname'],
                    'spname'          => $row['spname']
                ];
            }

            $pdfDownLoadLink = SITE_URL . "/basic/finance/payment/AdvanceRentPayment/AdvRent-Rent_PayPDFdown.php?id=" . $payreqId;
            $excelDownLoadLink = SITE_URL . "/basic/finance/payment/AdvanceRentPayment/AdvRent-Rent_PayPDFdown.php?id=" . $payreqId;
        } else {
            echo "<script>alert('No Data Found for ID: $payreqId'); history.back();</script>";
            exit;
        }
    } else if ($payreqfor == 'Rent') {
        $url = "finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php";
        // echo "SELECT x.id as AdrentPayid, y.client AS rentVendor, x.year AS paymentYear, x.type AS rentType, x.purpose AS rentPurpose, x.attachments AS attachment, y.id as rentAdpayDtlsId, y.rentEmiDtlsId, y.rnt_code AS rentCode, y.rent_emi_code AS rentEmiCode, y.p_id AS prjId, y.sp_id AS sprjId, r.tot_EMI_Value AS TotalEmiAmount, y.prenset_paidAmnt AS paidAmount, y.prenset_inprocessAmnt as inpAmount, y.paymentType, y.rate AS reqAmount, a.pname, b.spname, c.companynm, r.month FROM `fin_payment_request_rent` x INNER JOIN fin_payment_request_rent_details y ON (x.id = y.last_rnt_req_id) INNER JOIN prj_creditor c ON (c.id = y.client AND c.group_subtype='73') INNER JOIN prj_project a ON (a.id = y.p_id) INNER JOIN prj_subproject b ON (b.id = y.sp_id) INNER JOIN rent_emi_details r ON (r.id = y.rentEmiDtlsId) WHERE x.payreq_id = '$payreqId'";
        $subDtlsquery = mysqli_query($con, "SELECT x.id as AdrentPayid, y.client AS rentVendor, x.year AS paymentYear, x.type AS rentType, x.purpose AS rentPurpose, x.attachments, y.id as rentAdpayDtlsId, y.rentEmiDtlsId, y.rnt_code AS rentCode, y.rent_emi_code AS rentEmiCode, y.p_id AS prjId, y.sp_id AS sprjId, r.tot_EMI_Value AS TotalEmiAmount, y.prenset_paidAmnt AS paidAmount, y.prenset_inprocessAmnt as inpAmount, y.paymentType, y.rate AS reqAmount, a.pname, b.spname, c.companynm, x.month FROM `fin_payment_request_rent` x INNER JOIN fin_payment_request_rent_details y ON (x.id = y.last_rnt_req_id) INNER JOIN prj_creditor c ON (c.id = y.client AND c.group_subtype='73') INNER JOIN prj_project a ON (a.id = y.p_id) INNER JOIN prj_subproject b ON (b.id = y.sp_id) INNER JOIN rent_emi_details r ON (r.id = y.rentEmiDtlsId) WHERE x.payreq_id = '$payreqId'");

        $rentPaydetlsArray = [];

        if (mysqli_num_rows($subDtlsquery) > 0) {
            $isFirstRow = true;

            while ($row = mysqli_fetch_assoc($subDtlsquery)) {
                if ($isFirstRow) {
                    $AdrentPayid  = $row['AdrentPayid'];
                    $rentVendor   = $row['rentVendor'];
                    $paymentYear  = $row['paymentYear'];
                    $rentType     = $row['rentType'];
                    $rentPurpose  = $row['rentPurpose'];
                    $attachment   = $row['attachment'] ?? '';
                    $companynm    = $row['companynm'];
                    $isFirstRow = false;
                }

                $monthNum   = $row['month'];
                $dateObj   = DateTime::createFromFormat('!m', $monthNum);
                $monthName = $dateObj->format('F');

                $balanceAmont = $row['TotalEmiAmount'] - ($row['paidAmount'] + $row['inpAmount']);
                if ($row['paymentType'] == 0) $paytypeNm = 'Partial';
                if ($row['paymentType'] == 1) $paytypeNm = 'Full';
                // 2. Store specific detail columns in the array
                $rentPaydetlsArray[] = [
                    'rentAdpayDtlsId' => $row['rentAdpayDtlsId'],
                    'rentEmiDtlsId'   => $row['rentEmiDtlsId'],
                    'rentCode'        => $row['rentCode'],
                    'rentEmiCode'     => $row['rentEmiCode'],
                    'partyName'       => $row['companynm'],
                    'prjId'           => $row['prjId'],
                    'sprjId'          => $row['sprjId'],
                    'TotalEmiAmount'  => $row['TotalEmiAmount'],
                    'paidAmount'      => $row['paidAmount'],
                    'inpAmount'       => $row['inpAmount'],
                    'balanceAmont'    => $balanceAmont,
                    'paymentType'     => $row['paymentType'],
                    'reqAmount'       => $row['reqAmount'],
                    'paytypeNm'       => $paytypeNm,
                    'pname'           => $row['pname'],
                    'spname'          => $row['spname']
                ];
            }

            $pdfDownLoadLink = SITE_URL . "/basic/finance/payment/rentPayment/rent_view_pdf.php?view_id=" . $payreqId;
            $excelDownLoadLink = SITE_URL . "/basic/finance/payment/rentPayment/rent_view_excel.php?view_id=" . $payreqId;
        } else {
            echo "<script>alert('No Data Found for ID: $payreqId'); history.back();</script>";
            exit;
        }
    }

    $menuid = getMenuById($con, $url);
    $CreatorDptId = getdeptid($con, $CrbyId);

    $sql = "SELECT group_id  FROM fin_payreq_aprvl_msg  WHERE payreqid = ?  ORDER BY id ASC  LIMIT 1";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $payreqId);
    $stmt->execute();
    $result = $stmt->get_result();
    $group_idFrmHis = $result->fetch_assoc()['group_id'] ?? 0;

    $statusNM = ($status == '0') ? 'Request Raised' : getstatus($con, 'fin_payreq_aprvl_msg', 'payreqid', $payreqId, 'stage_remark', 'payreq_status');
    if ($status == '0' || $status == '2' || $status == '4') {
        $approver = checkbutton($con, $menuid, $stageNo, $status, $project_id = '', $subproj_id = '', $CreatorDptId, $payreq_amt, 'fin_payreq_aprvl_msg', 'payreqid', $payreqId, 'stat_msg_by', 'payreq_status', $CrbyId, 'reqaprvstg', $organisation_id, 'group_id', $group_idFrmHis);
    }
    if ($status == 0 || $status == 2) {
        $data =  payliststatuswith($con, $menuid, $stageNo, $status, $project_id = '', $subproj_id = '', $CreatorDptId, $payreq_amt, $CrbyId, 'fin_payreq_aprvl_msg', 'payreqid', 'stat_msg_by', 'payreq_status', 'id', $payreqId, 'reqaprvstg', $organisation_id, 'group_id', $group_idFrmHis, 'fin_all_pay_request', 'payreq_status', 'current_aprvl_stage');
    } else {
        $data = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $payreqId, $status, 'stat_msg_by', 'payreq_status');
    }
    $parallel_stageremark = getapprovalremark($con, $menuid, 'fin_payreq_aprvl_msg', $payreqId, $stageNo, 'payreqid', 'reqaprvstg', 'payreq_status', $payreq_amt);

    $SpStatusFun  = getStsandStsdtlsStyle($status);
    $ststyle = $SpStatusFun['ststyle'];
    $stsbatch = $SpStatusFun['stsbatch'];
    $detststyle = $SpStatusFun['detststyle'];
    ?>

    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center"> <?php echo $payreqfor; ?> Payment Request
                    <span class="float-right list_icon mt-1">
                        <!--1= pdf download & 2= Excel-->
                        <a href="<?php echo $pdfDownLoadLink; ?>" id="downBtn" target="_blank"><i class="fa-solid fa-file-pdf fa-lg" style="color: #9d0202;"></i></a>
                        <a href="<?Php echo $excelDownLoadLink; ?>" id="downBtn" target="_blank"><i class="fa-solid fa-file-csv fa-lg" style="color: #1e0080;"></i></a>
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
                            <label class="text-danger">Payment Request No: <?php echo $pr_num; ?></label>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <label>Payment Type: <?php echo $payreqfor; ?></label>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <label class="text-danger">Request Amount: <?php echo $db->formatIndianCurrencySP($payreq_amt, '1'); ?></label>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <label>Organisation Name: <?php echo $organisation; ?></label>
                        </div>
                    </div>

                    <div class="row">
                        <?php
                        if ($payreqfor == 'Advance Rent') { ?>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 text-danger"><label>Rent Vendor(Creditor) :</label> <?php echo $companynm; ?> </div>
                        <?php } else if ($payreqfor == 'Rent') { ?>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 text-danger"><label>Rent Month :</label> <?php echo $monthName; ?> </div>
                        <?php } ?>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <label>Rent Type: <?php echo $rentType; ?></label>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <label>Rent Purpose: <?php echo $rentPurpose; ?></label>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <label>Rent Year:</label> <?php echo $paymentYear; ?>
                        </div>

                    </div>


                    <div class="row">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <label>Created On: <?php echo $created_on; ?></label>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <label>Request By: <?php echo $reqbyFullanme; ?></label>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 <?Php echo $detststyle;  ?>"><label>Status :</label> <?php echo $statusNM; ?></div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 <?Php echo $detststyle;  ?>"><label>Status Details:</label> <?php echo $data; ?> / <?php echo $parallel_stageremark; ?></div>
                    </div>
                    <!-- Attachments -->
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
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
                                        $extension = strtolower($fileInfo['extension'] ?? '');
                                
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
                                    echo '<img src="../uploads/AdvanceRentPayment/' . $AdrentPayid . '/' . $path . '" alt="Image" style="width: 100%; height: 100%; object-fit: cover;">';
                                    echo '</div>';
                                }

                                echo '</div><div class="mt-1">';

                                // Display PDFs
                                if (!empty($pdfs)) {
                                    echo '<label><strong>PDFs:</strong></label><br>';
                                    foreach ($pdfs as $path) {
                                        echo '<a href="../uploads/AdvanceRentPayment/' . $AdrentPayid . '/' . $path . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
                                    }
                                }

                                // Display other docs
                                if (!empty($otherDocs)) {
                                    echo '<label><strong>Other Documents:</strong></label><br>';
                                    foreach ($otherDocs as $path) {
                                        echo '<a href="../uploads/AdvanceRentPayment/' . $AdrentPayid . '/' . $path . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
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


        <form action="" name="advanceRentPayment" id="advanceRentPayment" method="post" class="forms-sample" onkeydown="return event.key != 'Enter';" enctype="multipart/form-data">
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

                                <?php if ($payreqfor == 'Advance Rent') { ?>
                                    <thead>
                                        <tr>
                                            <th class="bg-dark">✔</th>
                                            <th class="bg-dark">Rent Code</th>
                                            <th class="bg-dark">Rent EMI Code</th>
                                            <th class="bg-dark">Rent Month</th>
                                            <th class="bg-dark">Project</th>
                                            <th class="bg-dark">Sub Project</th>
                                            <th class="bg-dark">EMI Amount</th>
                                            <th class="bg-dark">Paid Amount</th>
                                            <th class="bg-dark">In-process Amount</th>
                                            <th class="bg-dark">Balance</th>
                                            <th class="bg-dark">Request Type</th>
                                            <th class="bg-dark">Request Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 1;
                                        foreach ($rentPaydetlsArray as $rowData) { ?>
                                            <tr>
                                                <td class="text-center"><?php echo $i; ?></td>
                                                <td class="text-center"><?php echo $rowData['rentCode']; ?></td>
                                                <td class="text-center"><?php echo $rowData['rentEmiCode']; ?></td>
                                                <td class="text-center"><?php echo $rowData['monthName']; ?></td>
                                                <td class="text-center"><?php echo $rowData['pname']; ?></td>
                                                <td class="text-center"><?php echo $rowData['spname']; ?></td>
                                                <td class="text-center"><?php echo $db->formatIndianCurrencySP($rowData['TotalEmiAmount'], 1); ?></td>
                                                <td class="text-center"><?php echo $db->formatIndianCurrencySP($rowData['paidAmount'], 1); ?></td>
                                                <td class="text-center"><?php echo $db->formatIndianCurrencySP($rowData['inpAmount'], 1); ?></td>
                                                <td class="text-center"><?php echo $db->formatIndianCurrencySP($rowData['balanceAmont'], 1); ?></td>
                                                <td class="text-center"><?php echo $rowData['paytypeNm']; ?></td>
                                                <td class="text-center"><?php echo $db->formatIndianCurrencySP($rowData['reqAmount'], 1); ?></td>
                                            </tr>
                                        <?php
                                            $i++;
                                        }
                                        ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td class="text-danger" colspan="10" style="text-align: right;"><label class="m-0 p-0"><?php echo $db->AmountInWords($payreq_amt) ?></label></td>
                                            <td class="text-danger" colspan="2" style="text-align: right;"><label class="m-0 p-0"><?php echo $db->formatIndianCurrencySP($payreq_amt, 1); ?></label></td>
                                        </tr>
                                    </tfoot>
                                <?php } else if ($payreqfor == 'Rent') { ?>
<thead>
                                        <tr>
                                            <th class="bg-dark">✔</th>
                                            <th class="bg-dark">Rent Code</th>
                                            <th class="bg-dark">Rent EMI Code</th>
                                            <th class="bg-dark">Rent Party</th>
                                            <th class="bg-dark">Project</th>
                                            <th class="bg-dark">Sub Project</th>
                                            <th class="bg-dark">EMI Amount</th>
                                            <th class="bg-dark">Paid Amount</th>
                                            <th class="bg-dark">In-process Amount</th>
                                            <th class="bg-dark">Balance</th>
                                            <th class="bg-dark">Request Type</th>
                                            <th class="bg-dark">Request Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 1;
                                        foreach ($rentPaydetlsArray as $rowData) { ?>
                                            <tr>
                                                <td class="text-center"><?php echo $i; ?></td>
                                                <td class="text-center"><?php echo $rowData['rentCode']; ?></td>
                                                <td class="text-center"><?php echo $rowData['rentEmiCode']; ?></td>
                                                <td class="text-center"><?php echo $rowData['partyName']; ?></td>
                                                <td class="text-center"><?php echo $rowData['pname']; ?></td>
                                                <td class="text-center"><?php echo $rowData['spname']; ?></td>
                                                <td class="text-center"><?php echo $db->formatIndianCurrencySP($rowData['TotalEmiAmount'], 1); ?></td>
                                                <td class="text-center"><?php echo $db->formatIndianCurrencySP($rowData['paidAmount'], 1); ?></td>
                                                <td class="text-center"><?php echo $db->formatIndianCurrencySP($rowData['inpAmount'], 1); ?></td>
                                                <td class="text-center"><?php echo $db->formatIndianCurrencySP($rowData['balanceAmont'], 1); ?></td>
                                                <td class="text-center"><?php echo $rowData['paytypeNm']; ?></td>
                                                <td class="text-center"><?php echo $db->formatIndianCurrencySP($rowData['reqAmount'], 1); ?></td>
                                            </tr>
                                        <?php
                                            $i++;
                                        }
                                        ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td class="text-danger" colspan="10" style="text-align: right;"><label class="m-0 p-0"><?php echo $db->AmountInWords($payreq_amt) ?></label></td>
                                            <td class="text-danger" colspan="2" style="text-align: right;"><label class="m-0 p-0"><?php echo $db->formatIndianCurrencySP($payreq_amt, 1); ?></label></td>
                                        </tr>
                                    </tfoot>
                                <?php }  ?>


                            </table>
                        </div>
                    </div>
                </div>
                <!--end of payment request details table code  -->
                <?Php
                // $approvers_array = explode(",", $approver);
                $approvers_array = explode(",", $approver ?? '');
                $cntapprvrs = count($approvers_array);

                $hldatvCount = mysqli_query($con, "SELECT y.stat_msg_by as HoldByid FROM fin_all_pay_request x JOIN ( SELECT y1.* FROM fin_payreq_aprvl_msg y1 JOIN ( SELECT allpayreqid, MAX(id) AS max_id FROM fin_payreq_aprvl_msg GROUP BY allpayreqid ) latest_y ON y1.id = latest_y.max_id ) y ON x.id = y.allpayreqid WHERE x.payreq_status = '4' AND y.payreq_status = '4' AND x.pay_request_id = '$payreqId' ");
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
                if (in_array($sessionid, $approvers_array) && (($status != 1 && $status != 6 && $status != 4) || ($status == 4 && $HoldByid == $sessionid))) { ?>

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
        <!-- hear will be come bank approval  -->
        <input type="hidden" id="apprvid" value="<?php echo $sessionid; ?>">
        <input type="hidden" id="payment_req_id" value="<?php echo $_GET['id']; ?>">

        <?php
        // Optimization: Fetch only once and handle data
        $sql1 = mysqli_query($con, "SELECT `first_approver`,`sec_approver`,`third_approver`,`repayment_apprv` FROM `fin_payment_reqst_aprv` WHERE id='1'");
        $fetchqapprv1 = mysqli_fetch_object($sql1);

        $first  = explode(",", $fetchqapprv1->first_approver);
        $second = explode(",", $fetchqapprv1->sec_approver);
        $third  = explode(",", $fetchqapprv1->third_approver);

        $show = "0";
        $payrquest_status = $mainPayRow['payreq_status'];

        if (in_array($sessionid, $first) && $bank_payment_sts == "0" && $payment_status == "0" && $payrquest_status == '1') {
            $show = '1';
            $apprvstg = "2";
            $rejstg = "4";
        } elseif (in_array($sessionid, $second) && $bank_payment_sts == "2" && $payrquest_status == '1') {
            $show = '1';
            $apprvstg = "3";
            $rejstg = "5";
        } elseif (in_array($sessionid, $third) && $bank_payment_sts == "3" && $payrquest_status == '1') {
            $show = '1';
            $apprvstg = "1";
            $rejstg = "6";
        }

        include '../banking_payment_approval_trail.php';

        if ($show == "1") { ?>
            <div class="row">
                <div class="panel panel-default" style="margin-bottom: 8px;">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0 text-white">
                            <i class="fa-duotone fa-bank fa-beat"></i> Banking Review Section
                        </h5>
                    </div>
                    <div class="panel-body text-center" style="padding: 20px;">
                        <strong style="color:red;font-size: 10px;" class="reqaprvlmsgmsg"></strong>
                        <div class="mt-3">
                            <button type="button" class="btn btn-success mr-2" data-toggle="modal" data-target="#apprvbtn">
                                <i class="fa fa-check"></i> Approve
                            </button>
                            <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#rejbtn">
                                <i class="fa fa-times"></i> Reject
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="apprvbtn" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document" style="width: 600px;">
                    <div class="modal-content">
                        <div class="modal-header bg-success">
                            <h4 class="modal-title text-white">Confirm Approval</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <form id="approveForm" method="POST">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Bank Account</label>
                                    <?php if (in_array($sessionid, $first) && $bank_payment_sts == "0") { ?>
                                        <select class="form-control select2" name="bankacc_id" id="bankacc_id" style="width:100%">
                                            <option value="">--- Select Bank ---</option>
                                            <?php
                                            $banksnqr = mysqli_query($con, "SELECT x.id, x.accnum, y.bankname FROM fin_bank x INNER JOIN fin_bankname y ON x.nickname=y.id WHERE x.`orgname`='$organisation_id' AND x.`status`='1'");
                                            while ($fthbanksn = mysqli_fetch_object($banksnqr)) {
                                                echo "<option value='$fthbanksn->id'>$fthbanksn->bankname / $fthbanksn->accnum</option>";
                                            } ?>
                                        </select>
                                    <?php } else {
                                        $msgqr1 = mysqli_query($con, "SELECT x.bank_id, y.accnum, z.bankname FROM fin_all_payment_finapprv x INNER JOIN fin_bank y ON x.bank_id=y.id INNER JOIN fin_bankname z ON z.id = y.nickname WHERE x.payreq_id='$prid'");
                                        $getbank = mysqli_fetch_object($msgqr1);
                                        $bnk_display = ($getbank) ? $getbank->bankname . " / " . $getbank->accnum : "NA";
                                        $bnkid = $getbank->bank_id ?? "0";
                                    ?>
                                        <input type="hidden" name="bankacc_id" value="<?php echo $bnkid; ?>">
                                        <input type="text" readonly class="form-control" value="<?php echo $bnk_display; ?>">
                                    <?php } ?>
                                </div>
                                <div class="form-group">
                                    <label>Approve Message</label>
                                    <textarea name="apprvmesg" id="apprvmesg" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <input type="hidden" id="appstg" value="<?php echo $apprvstg; ?>">
                                <button type="button" onclick="updtsts(1)" class="btn btn-success">Submit Approval</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="rejbtn" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document" style="width: 600px;">
                    <div class="modal-content">
                        <div class="modal-header bg-danger">
                            <h4 class="modal-title text-white">Confirm Rejection</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Reject Message</label>
                                <textarea name="rejmesg" id="rejmesg" class="form-control" rows="3"></textarea>
                                <input type="hidden" id="rejappstg" value="<?php echo $rejstg; ?>">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" onclick="updtsts(2)" class="btn btn-danger">Confirm Reject</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>

        <?php
        if (in_array($bank_payment_sts, ["4", "5", "6"]) && $fetchqapprv1->repayment_apprv == $sessionid) { ?>
            <div class="row">
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0 text-white">
                            <i class="fa-duotone fa-rotate-left fa-beat"></i> Repayment Review Section
                        </h5>
                    </div>
                    <div class="panel-body text-center" style="padding: 20px;">
                        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#repapprvbtn">
                            <i class="fa fa-check"></i> Process Repayment
                        </button>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="repapprvbtn" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document" style="width: 600px;">
                    <div class="modal-content">
                        <div class="modal-header bg-success">
                            <h4 class="modal-title text-white">Repayment Approval</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Repayment Message</label>
                                <textarea id="rep_apprvmesg" class="form-control" rows="3"></textarea>
                                <input type="hidden" id="rep_appstg" value="0">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" onclick="updtsts(3)" class="btn btn-success">Approve Repayment</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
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
                                $revmapHisTrail = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$payreqId' ORDER BY x.id ASC");
                                while ($row89 = mysqli_fetch_object($revmapHisTrail)) {
                                    $approveTime = $row89->created_on;
                                    $newapproveTime = date('h:i A', strtotime($approveTime));
                                    $newdate = date('d-m-Y', strtotime($approveTime)); ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i; ?></td>
                                        <td class="text-center"><?php echo $row89->stage_remark ? $row89->stage_remark : 'Not Available'; ?></td>
                                        <td class="text-center"><?php echo $row89->fullname; ?></td>
                                        <td class="text-center"><?php echo $row89->reqaprvlmsg; ?></td>
                                        <td class="text-center"><?php echo $newdate; ?></td>
                                        <td class="text-center"><?php echo $newapproveTime; ?></td>
                                        <td class="text-center"><?php echo $row89->ipaddress; ?></td>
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
<?php include('../../../new_footer.php'); ?>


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
    });

    function navigateBack(event) {
        if (event) event.preventDefault();
        var paymentType = "<?php echo $payreqfor; ?>";
        if (paymentType == 'Advance Rent') {
            setTimeout(function() {
                var previousPageURLs = sessionStorage.getItem('previousPageURLadvnceRentPay');
                if (previousPageURLs) {
                    window.location.href = previousPageURLs;
                } else {
                    <?php
                    $jsCommand = "";
                    if ($previous == 'lst1') {
                        $jsCommand = "window.location.href = 'myAdvanceRentRequest.php';";
                    } else if ($previous == 'lst2') {
                        $jsCommand = "window.location.href = 'allAdvanceRent_payRequest.php';";
                    } else if ($previous == 'lst3') {
                        $jsCommand = "window.location.href = 'pendingAdvanceRent_payRequest.php';";
                    } else if ($previous == 'noti') {
                        $jsCommand = "history.back();";
                    } else if ($previous == 'lst9') {
                        $jsCommand = "window.location.href = '../finalrequest.php';";
                    } else {
                        $jsCommand = "window.location.href = 'myAdvanceRentRequest.php';";
                    }
                    echo $jsCommand;
                    ?>
                }
            }, 500);
        } else {
            setTimeout(function() {
                var previousPageURLs = sessionStorage.getItem('previousPageURLPmtV');
                if (previousPageURLs) {
                    window.location.href = previousPageURLs;
                } else {
                    <?php
                    $jsCommand = "";
                    if ($previous == 'lst1') {
                        $jsCommand = "window.location.href = '../mngmypayreq.php';";
                    } else if ($previous == 'lst2') {
                        $jsCommand = "window.location.href = '../rent_mngpayrequest.php';";
                    } else if ($previous == 'lst3') {
                        $jsCommand = "window.location.href = '../../Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php';";
                    } else if ($previous == 'noti') {
                        $jsCommand = "history.back();";
                    } else if ($previous == 'lst9') {
                        $jsCommand = "window.location.href = '../finalrequest.php';";
                    } else {
                        $jsCommand = "window.location.href = '../mngmypayreq.php';";
                    }
                    echo $jsCommand;
                    ?>
                }
            }, 500);
        }


    }
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Approval Script section -->
<!-- form submisison script below-->
<script>
    function formSubmit(FormType) {
        var formElement = document.querySelector("form[name='advanceRentPayment']");
        var formData = new FormData(formElement); // Use form element to populate FormData

        var payreqId = "<?php echo $payreqId; ?>";
        var allpayId = "<?php echo $allpayId; ?>";
        var payreqfor = "<?php echo $payreqfor; ?>";
        var organisation_id = "<?php echo $organisation_id; ?>";
        var pr_num = "<?php echo $pr_num; ?>";
        var payreq_amt = "<?php echo $payreq_amt; ?>";
        var stageNo = "<?php echo $stageNo; ?>";
        var status = "<?php echo $status; ?>";
        var CrbyId = "<?php echo $CrbyId; ?>";
        var AdrentPayid = "<?php echo $AdrentPayid; ?>";

        formData.append('actionType', 'formVerification');
        formData.append('formType', FormType);
        formData.append('payreqId', payreqId);
        formData.append('allpayId', allpayId);
        formData.append('payreqfor', payreqfor);
        formData.append('organisation_id', organisation_id);
        formData.append('pr_num', pr_num);
        formData.append('payreq_amt', payreq_amt);
        formData.append('stageNo', stageNo);
        formData.append('status', status);
        formData.append('CrbyId', CrbyId);
        formData.append('AdrentPayid', AdrentPayid);

        console.log([...formData]); // Log FormData content (converts FormData into an array to visualize)
        $.ajax({
            url: 'SubmissionHendling.php', // URL to handle the form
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
                if (response.status === 'success') {
                    $("form[name='advanceRentPayment']")[0].reset();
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
            url: "../../DirectPayment/modals.php",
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
            $("#appr_msg").css("border", 'red');
            $('#appr_msg').css("border", "1px solid red");
            $('#appr_msg').focus();
            Swal.fire({
                position: "top",
                icon: "error",
                title: `Please provide the Approval Message`,
                showConfirmButton: true
            });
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
            Swal.fire({
                position: "top",
                icon: "error",
                title: `Please provide the Cancel Message`,
                showConfirmButton: true
            });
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
            Swal.fire({
                position: "top",
                icon: "error",
                title: `Please provide the Recheck Message`,
                showConfirmButton: true
            });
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
            Swal.fire({
                position: "top",
                icon: "error",
                title: `Please provide the Hold reason Message`,
                showConfirmButton: true
            });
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
            Swal.fire({
                position: "top",
                icon: "error",
                title: `Please provide the Release Message`,
                showConfirmButton: true
            });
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
<!--end of Fom submission and approval script above -->



<!--Old Script I have get from old View page as per Live-->
<script type="text/javascript">
    // Form Validation
    $('.openpomodal').on('click', function() {
        var poid = $(this).data("poid");
        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/podeatilsreturn.php",
            data: {
                poid: poid
            },
            cache: false,
            beforeSend: function() {
                $('.loader').show(); // Assuming that you have some loader defined
            },
            success: function(html) {
                $("#poopenmodal").find(".modal-body").empty();
                $("#poopenmodal").find(".modal-body").append(html);
            },
        });
    });

    function alertfunction() {
        e.preventDefault();
        $('#paymentalertmodal').modal('show');
    }

    function updtsts(val) {
        if (val == "1") {
            var apprvmesg = $('#apprvmesg').val();
            var apprvstg = $('#appstg').val();
        }
        if (val == "2") {
            var apprvmesg = $('#rejmesg').val();
            var apprvstg = $('#rejappstg').val();
        }
        if (val == "3") {
            var apprvmesg = $('#rep_apprvmesg').val();
            var apprvstg = "0";
        }

        if (val == "1" && apprvmesg == "") {
            alert('Message can not be empty.');
            $('#apprvmesg').focus();
        } else if (val == "2" && apprvmesg == "") {
            alert('Message can not be empty.');
            $('#rejmesg').focus();
        } else if (val == "3" && apprvmesg == "") {
            alert('Message can not be empty.');
            $('#rep_apprvmesg').focus();
        } else {
            var stsval = val;
            var apprvr = $('#apprvid').val();
            var reqid = $('#payment_req_id').val();
            var bankid = $('#bankacc_id').val();
            var req_type = "1";
            var redireurl = 'payment/finalrequest.php';
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/update_status.php",
                method: "POST",
                data: {
                    stsval: stsval,
                    apprvmesg: apprvmesg,
                    reqid: reqid,
                    apprvr: apprvr,
                    bankid: bankid,
                    apprvstg: apprvstg,
                    req_type: req_type,
                },
                success: function(data) {
                    alert("Success");
                    window.location.href = "<?php echo SITE_URL; ?>/basic/finance/" + redireurl;
                }
            })
        }
    }
</script>