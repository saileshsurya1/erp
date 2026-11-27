<?php
require_once('../auth.php');
require_once('../config.php');
include_once('../workflownotif.php');
include_once('../approvalmatrixfunction.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
$id = $_POST['id'];
$getModalType = $_POST['getModalType'];
$action = $_POST['action'];
if ($getModalType == 'Banker Update') {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $sql = mysqli_query($con, "SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,a.`id`,a.`companynm`,b.`id`,b.`fullname` FROM `fin_rxil_bankerupdate` x,`fin_bankname` y,`mstr_emp` b,`prj_creditor` a WHERE x.`bank_id`=y.`id` AND x.`created_by`=b.`id` AND x.`financer_id` = a.`id` AND x.`id`=" . $id);
    $fetch = mysqli_fetch_object($sql); ?>
    <div class="panel panel-default" style="margin-bottom: 8px;">
        <div class="panel-heading bg-dark">
            <h5 class="fw-bolder m-0">
                <i class="fa-duotone fa-rectangle-list fa-beat"></i> Banker Update View
            </h5>
        </div>
        <div class="panel-body" style="padding:12px 0px 0px 0px !important">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="arrear">Financer:</label>
                        <?php echo $fetch->companynm; ?>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="arrear_cal">Discount Request No.:</label>
                        <?php
                        $qry = mysqli_query($con, "SELECT discount_req_no FROM fin_rxil_discounting WHERE id=$fetch->request_no");
                        $qry_fetch = mysqli_fetch_object($qry);
                        echo $qry_fetch->discount_req_no; ?>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="arrear_cal">Bank:</label>
                        <?php echo $fetch->bankname; ?>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="arrear">Request Amount:</label>
                        <?php echo '₹' . number_format($fetch->value, 2); ?>
                    </div>
                </div>
                <?php
                $totalLimit = 0;
                $totalLimit1 = 0;
                $qry = mysqli_query($con, "SELECT value FROM fin_rxil_bankerupdate WHERE financer_id=$fetch->financer_id AND status IN(0,2)");
                if ($qry) {
                    while ($row = mysqli_fetch_object($qry)) {
                        $totalLimit += $row->value;
                    }
                    $limit_process = '₹' . number_format($totalLimit, 2);
                } else {
                    $limit_process = '0.00';
                }
                $qry1 = mysqli_query($con, "SELECT limit_used FROM fin_rxil_bankerupdate WHERE financer_id=$fetch->financer_id AND status=1");
                if ($qry) {
                    while ($row1 = mysqli_fetch_object($qry1)) {
                        $totalLimit1 += $row1->limit_used;
                    }
                    $limit_used = '₹' . number_format($totalLimit1, 2);
                } else {
                    $limit_used = '0.00';
                }
                $limitAvilable = $fetch->limit - ($limit_used + $limit_process);
                ?>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="arrear">Limit:</label>
                        <?php echo '₹' . number_format($fetch->limit); ?>
                        <input type="hidden" name="limit" id="limit" value="<?php echo '₹' . number_format($fetch->limit, 2); ?>">

                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="arrear">Limit Used:</label>
                        <?php echo $limit_used; ?>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="arrear">Limit In Process:</label>
                        <?php echo $limit_process; ?>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group text-danger">
                        <label for="arrear">Limit Available:</label>
                        <?php echo $limitAvilable; ?>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="arrear">Date Of Approve:</label>
                        <?php echo date('d-m-Y', strtotime($fetch->date_of_aprve)); ?>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="arrear">Credit Days:</label>
                        <?php echo $fetch->credit_days; ?>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="arrear">Due Date:</label>
                        <?php echo date('d-m-Y', strtotime($fetch->due_date)); ?>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="arrear">Rate Of Interest:</label>
                        <?php echo $fetch->rate_of_interest; ?>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="arrear">Interest Amount:</label>
                        <?php echo '₹' . number_format($fetch->interest_amount, 2); ?>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="arrear">Message:</label>
                        <?php echo $fetch->message; ?>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="creator">Created By:</label>
                        <?php echo $fetch->fullname; ?>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="creator">Created On:</label>
                        <?php echo $date = date('d-m-Y H:i:s', strtotime($fetch->created_on)); ?>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="creator">Status:</label>
                        <?php
                        $stat = $fetch->status;
                        $statusLabels = [
                            0  => ['label' => 'Raised', 'color' => '#ff9600'],
                            1  => ['label' => 'Approved', 'color' => 'green'],
                            2  => ['label' => 'Inprogress', 'color' => '#696cff'],
                            3  => ['label' => 'Recheck', 'color' => '#a74402'],
                            4  => ['label' => 'Hold', 'color' => '#696cff'],
                            6  => ['label' => 'Reject', 'color' => '#ed063ed6'],
                        ];

                        $status = isset($statusLabels[$stat]) ? $statusLabels[$stat]['label'] : '';
                        $color = isset($statusLabels[$stat]) ? $statusLabels[$stat]['color'] : '';

                        echo '<b><span style="color: ' . $color . ';">' . $status . '</span></b>';
                        ?>
                    </div>
                </div>
            </div>
            <!-- Div 12 close -->
        </div>
        <!-- panel body close -->
    </div>
    <!-- panel close -->
    <!-- approval history taril  -->
    <div class="panel panel-default" style="margin-bottom: 8px;">
        <div class="panel-heading bg-dark"><strong>Approval Trail</strong></div>
        <div class="panel-body" id="table-container" style="padding: 5px;">
            <div class="table-responsive">
                <table class="table table-bordered table-fixed thead" id="example2" style="margin-bottom: 0px;">
                    <thead>
                        <tr>
                            <th class="text-center bg-dark vlSp">Sl.NO</th>
                            <th class="text-center bg-dark vlSp">Status</th>
                            <th class="text-center bg-dark vlSp">Action By</th>
                            <th class="text-center bg-dark vlSp">Date</th>
                            <th class="text-center bg-dark vlSp">Message</th>
                            <th class="text-center bg-dark vlSp">IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query_action = mysqli_query($con, "SELECT * FROM fin_rxil_bankerupdate_histry WHERE bankerupdate_id = '$id' ORDER BY id DESC;");
                        $i = 1;
                        while ($fatch = mysqli_fetch_object($query_action)) { ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td class="text-warning2 fw-bolder">
                                    <?php echo $fatch->stage_remark; ?>
                                </td>
                                <td>
                                    <?php $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");

                                    $empdtlsm = mysqli_fetch_object($empdetailsm);
                                    echo $empdtlsm->fullname; ?> </td>
                                <td><?php echo $create = date('d-m-Y H:i:s A', strtotime($fatch->created_on)); ?>
                                </td>
                                <td><?php echo $fatch->message; ?></td>
                                <td><?php echo $fatch->ip_addrs; ?></td>
                            </tr>
                        <?php $i++;
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php
} else if ($action == 'PaymentAssignment') {
    $pmtid = mysqli_real_escape_string($con, $_POST['id']);
    $usrtype = ($_POST['getModalType'] === 'Bill Discounting') ? 2 : $_POST['getModalType'];

    // Fetch transaction type
    $trnscto = $db->shownamefromidAlt("trnscto", "fin_payment_entry", "id=$pmtid");

    // Fetch payment details
    $pdtlqry = mysqli_query($con, " SELECT a.*, b.financer_id AS userid, c.*, d.upload_by, d.upload_dt   FROM fin_payment_entry a INNER JOIN fin_payment_entry_rxil b ON a.id = b.payent_id INNER JOIN fin_banking_imports c ON a.bnkimprt_id = c.id LEFT JOIN fin_statement_preview d ON a.statement_id = d.id   WHERE a.id = $pmtid");

    if (mysqli_num_rows($pdtlqry) > 0) {
        $pdtlrec = mysqli_fetch_assoc($pdtlqry);

        // Extract details
        $payment_mode = strtolower($pdtlrec['payment_mode']);
        $transac_dt = date("d-m-Y", strtotime($pdtlrec['transac_dt'] ?? ''));
        $upload_dt = date("d-m-Y", strtotime($pdtlrec['upload_dt'] ?? ''));

        // Fetch additional details
        $accnm = $db->shownamefromidAlt("accnm", "fin_bankaccount", "id=" . $pdtlrec['bankacc_id']);
        $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=" . $pdtlrec['orgnsn_name']);
        $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=" . $pdtlrec['upload_by']);

        // Fetch user name if user type is 2
        if ($usrtype == 2) {
            $user_name = $db->shownamefromidAlt("companynm", "prj_creditor", "id='" . $pdtlrec['userid'] . "' AND group_subtype='141'");
        }

        // Handle online payments
        if ($payment_mode === 'online') {
            $sqlOn = mysqli_query($con, " SELECT id, makerid, checkid, payment_by  FROM fin_online_payment_details  WHERE request_number = '{$pdtlrec['preqnum']}'  ORDER BY id DESC LIMIT 1 ");

            if (mysqli_num_rows($sqlOn) > 0) {
                $fetchOn = mysqli_fetch_assoc($sqlOn);
                $makerid = $fetchOn['makerid'] ?? '<font color="red">Not Available</font>';
                $checkid = $fetchOn['checkid'] ?? '<font color="red">Not Available</font>';
                $payment_by = $db->shownamefromidAlt('fullname', 'mstr_emp', "id=" . ($fetchOn['payment_by'] ?? ''));
            } else {
                $makerid = $checkid = $payment_by = '<font color="darkred">Request Number & data Not available</font>';
            }
            $paymentMode = 'Online';
        } else {
            $paymentMode = 'Manually/Offline';
        }
    } else {
        echo "No payment details found.";
        exit;
    } ?>

    <div class="panel panel-success" style="margin-bottom:10px;" id="divtoprint">
        <div class="panel-body" style="padding:5px;">
            <table width="100%" class="table table-bordered" style="margin-bottom:2px;">
                <tr>
                    <td colspan="2" class="bg-danger"><strong>Payment Assignment Details</strong></td>
                </tr>
                <tr>
                    <td>
                        <strong>Reference No: </strong><?php echo $pdtlrec['pmt_no']; ?><br>
                        <strong>PR No: </strong><?php echo $pdtlrec['preqnum']; ?><br>
                        <strong>Transaction Type: </strong><?php echo $pdtlrec['transac_type']; ?><br>
                        <strong>Transaction Amount: </strong><?php echo $pdtlrec['transac_amt']; ?><br>
                        <strong>Transaction Date: </strong><?php echo $transac_dt; ?><br>
                        <strong class="text-danger">Payment Mode: <?php echo $paymentMode; ?><br></strong>
                        <strong>Description: </strong><?php echo $pdtlrec['dscrptn']; ?><br>
                        <strong>Bank Name: </strong><?php echo $accnm; ?><br>

                        <?php if ($payment_mode === 'online') { ?>
                            <strong>Maker ID: </strong><?php echo $makerid; ?><br>
                            <strong>Checker ID: </strong><?php echo $checkid; ?><br>
                            <strong>Payment By: </strong><?php echo $payment_by; ?><br>
                        <?php } else { ?>
                            <strong>Statement Uploaded On: </strong><?php echo $upload_dt; ?><br>
                            <strong>Statement Uploaded By: </strong><?php echo $fullname; ?><br>
                        <?php } ?>
                    </td>
                    <td>
                        <strong>Organisation: </strong><?php echo $organisation; ?><br>
                        <strong>Name: </strong><?php echo $user_name; ?><br>
                        <strong>Payee Name: </strong><?php echo $pdtlrec['payee_name']; ?><br>

                        <?php if ($usrtype == 2 && $trnscto == 'Bill_Discounting') {
                            $sqlget = mysqli_query($con, " SELECT p.pname, sp.spname, x.amount, x.other_charge,x.other_reason, x.total_amount, x.message  FROM fin_payment_entry_rxil x  LEFT JOIN prj_project p ON x.prj_id = p.id  LEFT JOIN prj_subproject sp ON x.subprj_id = sp.id  WHERE x.payent_id = '$pmtid'");

                            if (mysqli_num_rows($sqlget) > 0) {
                                $fetchGet = mysqli_fetch_assoc($sqlget);
                                $other_reason = $fetchGet['other_reason'];
                                $other_reasonnUMBER = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$other_reason");
                                
                                echo "<strong>Project Name: </strong>{$fetchGet['pname']}<br>";
                                echo "<strong>Sub-project Name: </strong>{$fetchGet['spname']}<br>";
                                echo "<strong>Request Amount: </strong>{$fetchGet['amount']}<br>";
                                echo "<strong>Other Charges ({$other_reasonnUMBER}): </strong>{$fetchGet['other_charge']}<br>";
                                echo "<strong>Total Assignment Amount: </strong>{$fetchGet['total_amount']}<br>";
                                echo "<strong>Message During Assignment: </strong>{$fetchGet['message']}<br>";
                            } else {
                                echo "<strong class='text-danger'>Payment Details Not Found</strong>";
                            }
                        } ?>
                    </td>
                </tr>
            </table>
        </div>
    </div>
<?php
} else if ($action == 'DirectDebitPayment') {
    $directPayId = $_POST['id'];
    $vnqr = mysqli_query($con, " SELECT x.id AS DirectId, x.*, a.fullname, b.organisation, c.pname, d.spname FROM `fin_direct_payments` x INNER JOIN mstr_emp a ON (x.createdBy = a.id) INNER JOIN prj_organisation b ON (x.orgId = b.id) INNER JOIN prj_project c ON (x.prjid = c.id) INNER JOIN prj_subproject d ON (x.sprjid= d.id) WHERE x.id ='$directPayId'");

    $fetchDirectPay = mysqli_fetch_object($vnqr);

    $DirectId = $fetchDirectPay->DirectId;
    $paymentType = $fetchDirectPay->paymentType;
    $paymentType_code = $fetchDirectPay->paymentType_code;
    $CrbyId = $fetchDirectPay->createdBy;
    $createdDt = $fetchDirectPay->createdDt;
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

    $statusNM = ($status == '0') ? 'Request Raised' : getstatus($con, 'fin_direct_payments_his', 'directPayid', $DirectId, 'dynamicRemark', 'status');
    if ($status == 0 || $status == 2) {
        $data =  payliststatuswith($con, $menuid, $stageNo, $status, $prjId, $sprjId, $CreatorDptId, $reqAmount, $CrbyId, 'fin_direct_payments_his', 'directPayid', 'createdBy', 'status', 'id', $DirectId, 'stageNo');
    } else {
        $data = statuswithother($con, 'fin_direct_payments_his', 'directPayid', $DirectId, $status, 'createdBy', 'status');
    }
    $SpStatusFun  = getStsandStsdtlsStyle($status);
    $ststyle = $SpStatusFun['ststyle'];
    $stsbatch = $SpStatusFun['stsbatch'];
    $detststyle = $SpStatusFun['detststyle']; ?>

    <!-- Payement REquest Details -->
    <div class="panel panel-default" style="margin-bottom: 8px;">
        <div class="panel-heading bg-dark">
            <h5 class="fw-bolder m-0">
                <i class="fa-duotone fa-rectangle-list fa-beat"></i> Payment Request Details of Direct <?php echo $paymentType; ?>
            </h5>
        </div>
        <div class="panel-body">
            <div class="row" style="padding-bottom:3px">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <label class="text-danger">Payment Request No: <?php echo $reqNo; ?></label>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 <?Php echo $detststyle;  ?>">
                            <label>Payment Type: <?php echo $paymentType; ?></label>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <label class="text-danger">Request Amount: <?php echo $db->formatIndianCurrencySP($reqAmount, '1'); ?></label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <label>Request By: <?php echo $fullname; ?></label>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <label>Created On: <?php echo $createdDt; ?></label>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <label>Organisation Name: <?php echo $organisation; ?></label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <label>Project Name: <?php echo $pname; ?></label>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <label>Sub-Project Name: <?php echo $spname; ?></label>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12"><label>Head Name:</label> <?php echo $headName; ?> </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 text-danger"><label>Payment To:</label> <?php echo $partcularNm; ?> </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 <?Php echo $detststyle;  ?>"><label>Status :</label> <?php echo $statusNM; ?></div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 <?Php echo $detststyle;  ?>"><label>Status Details:</label> <?php echo $data; ?></div>
                    </div>
                    <?php if ($paymentType_code == '5') {
                        $sqlDtls = mysqli_query($con, "SELECT y.fullname,x.pfr_comp_date FROM `fin_direct_payments_dtls` x INNER JOIN mstr_emp y ON(x.pfr_res_prsn = y.id) WHERE x.directPayid='$directPayId'");
                        $rowDtsl = mysqli_fetch_object($sqlDtls);
                        $responsiblePersion = $rowDtsl->fullname;
                        $pfr_comp_date = $rowDtsl->pfr_comp_date; ?>
                        <div class="row">
                            <div class="col-lg-4 col-md-3 col-sm-6 col-xs-12"><label>Responsible Persoin:</label> <?php echo $responsiblePersion; ?> </div>
                            <div class="col-lg-4 col-md-3 col-sm-6 col-xs-12"><label>Transction Date:</label> <?php echo date('d-m-Y', strtotime($pfr_comp_date)); ?> </div>
                        </div>
                    <?php } ?>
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
                                    echo '<img src="../finance/DirectPayment/Uploads/' . $directPayId . '/' . $path . '" alt="Image" style="width: 100%; height: 100%; object-fit: cover;">';
                                    echo '</div>';
                                }

                                echo '</div><div class="mt-1">';

                                // Display PDFs
                                if (!empty($pdfs)) {
                                    echo '<label><strong>PDFs:</strong></label><br>';
                                    foreach ($pdfs as $path) {
                                        echo '<a href="../finance/DirectPayment/Uploads/' . $directPayId . '/' . $path . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
                                    }
                                }

                                // Display other docs
                                if (!empty($otherDocs)) {
                                    echo '<label><strong>Other Documents:</strong></label><br>';
                                    foreach ($otherDocs as $path) {
                                        echo '<a href="../finance/DirectPayment/Uploads/' . $directPayId . '/' . $path . '" target="_blank" class="d-block text-primary">' . basename($path) . '</a>';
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
    </div>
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
                                <th class="bg-dark"><?php echo $paymentType; ?> Cash Amount</th>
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
                                <td class="text-danger" colspan="7" style="text-align: right;"><label class="m-0 p-0"><?php echo $db->AmountInWords($reqAmount) ?></label></td>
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
    <!-- Debit to Payment approval history taril  -->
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
        <!-- End of Debit to Payment histtory trail code -->
    <?php
} 
else if ($action == "penaltydetails") {
	$id = $_REQUEST['id'];
    $result1 = mysqli_query($con, "SELECT DISTINCT x.`id` AS mainId, x.`party_name`, x.`penalty_hldr_name`, x.`email`, x.`penalty_for`, x.`total_pnlty_impse`, x.`cost_center`, x.`business_unit`, x.`sub_cost_center`, x.`last_date_of_wave_off`, x.`order_place_date`, x.`expctd_cmpltn_date`, x.`organization_name`, x.`created_by`, x.`created_on`, x.`status`, x.`stage_no`, x.`remark`, x.`request_no`, x.`total_sggstd_mn_amnt`, x.`total_sggstd_mx_amnt`, y1.`fullname` AS raiser1, y2.`fullname` AS raiser2, y2.`uemail`, z.`id`, z.`unit_name` AS bsnss_unit, a.`id`, a.`pname` AS cst_cntr, b.`id`, b.`spname` AS sbcst_cntr, c.`id`, c.`organisation` AS orgn_nm, e.`subtypenm`, f.`wvoff_rqst_amnt`, f.`status` AS wvoff_stts, s.`supplier_name`, s.`supplier_mail`, v.`vendor_name`, v.`vendor_mail`, t.`transport_name`, t.`transport_mail`, cr.`companynm` AS crdtrnm, cr.`cusmail` AS crdtr_mail, fc.`companynm` AS cstmrnm, fc.`cusmail`, j.`pono`, k.`ref_id`, l.`po_no`, m.jon, n.rent_code FROM `prj_penalty_dtls` AS x LEFT JOIN `prj_waveoff` AS f ON x.`id` = f.`pnlty_id` LEFT JOIN `mstr_emp` AS y1 ON x.`created_by` = y1.`id` LEFT JOIN `mstr_emp` AS y2 ON x.`penalty_hldr_name` = y2.`id` LEFT JOIN `module_bsns_unit` AS z ON x.`business_unit` = z.`id` LEFT JOIN `prj_project` AS a ON x.`cost_center` = a.`id` LEFT JOIN `prj_subproject` AS b ON x.`sub_cost_center` = b.`id` LEFT JOIN `prj_organisation` AS c ON x.`organization_name` = c.`id` LEFT JOIN `fin_grouping_subtype` AS e ON x.`party_name` = e.`id` LEFT JOIN `prj_supplier` AS s ON x.`penalty_hldr_name` = s.`id` LEFT JOIN `prj_vendor` AS v ON x.`penalty_hldr_name` = v.`id` LEFT JOIN `prj_transport` AS t ON x.`penalty_hldr_name` = t.`id` LEFT JOIN `prj_creditor` AS cr ON x.`penalty_hldr_name` = cr.`id` LEFT JOIN `fin_customers` AS fc ON x.`penalty_hldr_name` = fc.`id` LEFT JOIN `prj_order` j ON x.`request_no` = j.`id` LEFT JOIN `crmwtp_po_details` k ON x.`request_no` = k.`id` LEFT JOIN `prj_po_order` l ON x.`request_no` = l.`id` LEFT JOIN `prj_joborder_req` m ON x.`request_no` = m.`id` LEFT JOIN `rent_entry_details` n ON x.`request_no` = n.`id` WHERE x.id = $id ORDER BY x.`id` DESC");
    $fetch = mysqli_fetch_object($result1); ?>

    <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">
                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Basic Details
                    </h5>
                </div>
                <div class="panel-body" style="padding:12px 0px 0px 0px !important">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                        <div class="row" style="margin-left: 2px;">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Penalty For:</label>
                                    <?php
                                    echo $fetch->penalty_for;
                                    ?>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Cost Center:</label>
                                    <?php
                                    if ($fetch->penalty_for == 'debtor' || $fetch->penalty_for == 'creditor') {
                                        echo $fetch->cst_cntr;
                                    } else if ($fetch->penalty_for == 'employee') {
                                        echo 'Not Available';
                                    }
                                    ?>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Sub Cost Center:</label>
                                    <?php
                                    if ($fetch->penalty_for == 'debtor' || $fetch->penalty_for == 'creditor') {
                                        echo $fetch->sbcst_cntr;
                                    } else if ($fetch->penalty_for == 'employee') {
                                        echo 'Not Available';
                                    }
                                    ?>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Business Unit:</label>
                                    <?php
                                    if ($fetch->penalty_for == 'debtor' || $fetch->penalty_for == 'creditor') {
                                        echo $fetch->bsnss_unit;
                                    } else if ($fetch->penalty_for == 'employee') {
                                        echo 'Not Available';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="row" style="margin-left: 2px;">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Organisation:</label>
                                    <?php
                                    echo $fetch->orgn_nm;
                                    ?>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Last Date Of Apply Wave Off:</label>
                                    <?php
                                    $dt1 = $fetch->last_date_of_wave_off;
                                    $datefomat = getdateformat($con); // D-M-Y
                                    $dtl = date($datefomat, strtotime($dt1));
                                    echo $dtl;
                                    ?>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Request No:</label>
                                    <?php echo $fetch->mainId; ?>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Created By:</label>
                                    <?php
                                    echo $fetch->raiser1;
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="row" style="margin-left: 2px;">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Created On:</label>
                                    <?php
                                    $dt = $fetch->created_on;
                                    $datefomat = getdateformat($con); // D-M-Y
                                    $dts = date($datefomat, strtotime($dt));
                                    $dtntm = explode(" ", $dt);
                                    echo $dts . " " . $dtntm[1];
                                    ?>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Remark:</label>
                                    <?php echo $fetch->remark; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark" style="position: relative; overflow: hidden;">
                    <?php
                    $header = '';
                    if ($fetch->penalty_for == 'debtor') {
                        $header = 'Debtor Information:';
                    } elseif ($fetch->penalty_for == 'creditor') {
                        $header = 'Creditor Information:';
                    } elseif ($fetch->penalty_for == 'employee') {
                        $header = 'Employee Information:';
                    }
                    if (!empty($header)) {
                        echo '<h5 class="fw-bolder border-bottom m-0">
                                <i class="fa-duotone fa-rectangle-list fa-beat"></i> ' . $header . '
                            </h5>';
                    }
                    ?>
                </div>
                <div class="panel-body" style="padding:12px 0px 0px 0px !important">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Party Type: </label>
                                <?php
                                if ($fetch->penalty_for == 'debtor' || $fetch->penalty_for == 'creditor') {
                                    echo $fetch->subtypenm;
                                } else if ($fetch->penalty_for == 'employee') {
                                    echo 'Employee';
                                } ?>

                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Party Name: </label>
                                <?php
                                if ($fetch->penalty_for == 'debtor') {
                                    echo $fetch->cstmrnm;
                                } elseif ($fetch->penalty_for == 'creditor') {
                                    $type = $fetch->subtypenm;

                                    if ($type == 'MATERIAL SUPPLIER') {
                                        echo $fetch->supplier_name;
                                    } elseif ($type == 'WORK VENDOR') {
                                        echo $fetch->vendor_name;
                                    } elseif ($type == 'TRANSPORTER') {
                                        echo $fetch->transport_name;
                                    } else {
                                        echo $fetch->crdtrnm;
                                    }
                                } elseif ($fetch->penalty_for == 'employee') {
                                    echo $fetch->raiser2;
                                }
                                ?>
                            </div>
                        </div>
                        <?php if ($fetch->penalty_for != 'employee') { ?>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Order Number: </label>
                                    <?php

                                    if ($fetch->penalty_for == 'debtor') {
                                        if ($fetch->party_name == '12') {
                                            echo $fetch->pono;
                                        } elseif (in_array($fetch->party_name, ["11", "70", "143"])) {
                                            echo $fetch->ref_id;
                                        } else{
                                            echo $fetch->request_no;
                                        }
                                    } elseif ($fetch->penalty_for == 'creditor') {
                                        if ($fetch->party_name == '1') {
                                            echo $fetch->po_no;
                                        } elseif ($fetch->party_name == '2') {
                                            echo $fetch->jon;
                                        } elseif ($fetch->party_name == '73') {
                                            echo $fetch->rent_code;
                                        }else{
                                            echo $fetch->request_no;
                                        }
                                    } else {
                                        echo "Not Available";
                                    }
                                    ?>
                                </div>
                            </div>
                        <?php } ?>

                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Penalty Value: </label>
                                <?php echo $fetch->total_pnlty_impse;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Waveoff Value: </label>
                                <?php
                                if (!empty($fetch->wvoff_rqst_amnt)) {
                                    echo $fetch->wvoff_rqst_amnt;
                                } else {
                                    echo "Not Available";
                                }
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="preby">Order Place Date:</label>
                                <?php
                                $dts = $fetch->order_place_date;
                                $datefomat = getdateformat($con); //D-M-Y
                                $dtsl = date($datefomat, strtotime($dts));
                                if (!empty($dts)) {
                                    echo $dtsl;
                                } else {
                                    echo "Not Available";
                                }
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="pdt">Expected Comp. Dt:</label>
                                <?php
                                $dt = $fetch->expctd_cmpltn_date;
                                $datefomat = getdateformat($con); //D-M-Y
                                $dts = date($datefomat, strtotime($dt));
                                if (!empty($dt)) {
                                    echo $dts;
                                } else {
                                    echo "Not Available";
                                } ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="pdt">Email:</label>
                                <?php
                                if ($fetch->penalty_for == 'debtor') {
                                    echo $fetch->cusmail;
                                } elseif ($fetch->penalty_for == 'creditor') {
                                    $type = $type_result->subtypenm;
                                    if ($type == 'MATERIAL SUPPLIER') {
                                        echo $fetch->supplier_mail;
                                    } elseif ($type == 'WORK VENDOR') {
                                        echo $fetch->vendor_mail;
                                    } elseif ($type == 'TRANSPORTER') {
                                        echo $fetch->transport_mail;
                                    } else {
                                        echo $fetch->crdtr_mail;
                                    }
                                } elseif ($fetch->penalty_for == 'employee') {
                                    echo $fetch->uemail;
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Penalty Details</h5>
                </div>
                <?php
                $penaltyDetailsQuery = mysqli_query($con, "SELECT DISTINCT x.`penalty_impse`, x.`dscriptn`, x.`penalty_agnst`, y.`quality`, y.`min_amount` AS quality_min_amount, y.`max_amount` AS quality_max_amount, z.`policy`, z.`min_amount` AS policy_min_amount, z.`max_amount` AS policy_max_amount FROM `prj_penalty_agnst` x LEFT JOIN `fin_quality_details` y ON x.`penalty_no` = y.`id` LEFT JOIN `fin_policy_details` z ON x.`penalty_no` = z.`id` WHERE x.`penlty_id` = $id ORDER BY x.`id`");
                ?>
                <div class="panel-body" style="padding:2px 0px 7px 0px !important">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Penalty Against</th>
                                    <th>Penalty For</th>
                                    <th>Suggested Min Amount</th>
                                    <th>Suggested Max Amount</th>
                                    <th>Penalty Imposed</th>
                                    <th>Comments</th>
                                </tr>
                            </thead>
                            <tbody id="getdetails">
                                <?php
                                $total_min_amount = 0;
                                $total_max_amount = 0;
                                $total_penalty_imposed = 0;
                                while ($penaltyDetails = mysqli_fetch_object($penaltyDetailsQuery)) { ?>
                                    <tr>
                                        <td><?php echo $penaltyDetails->penalty_agnst; ?></td>

                                        <?php if ($penaltyDetails->penalty_agnst == 'policy') { ?>
                                            <td><?php echo $penaltyDetails->policy; ?></td>
                                            <td><?php echo $penaltyDetails->policy_min_amount ? $penaltyDetails->policy_min_amount : 0; ?></td>
                                            <td><?php echo $penaltyDetails->policy_max_amount ? $penaltyDetails->policy_max_amount : 0; ?></td>
                                        <?php } elseif ($penaltyDetails->penalty_agnst == 'quality') { ?>
                                            <td><?php echo $penaltyDetails->quality; ?></td>
                                            <td><?php echo $penaltyDetails->quality_min_amount ? $penaltyDetails->quality_min_amount : 0; ?></td>
                                            <td><?php echo $penaltyDetails->quality_max_amount ? $penaltyDetails->quality_max_amount : 0; ?></td>
                                        <?php } ?>
                                        <td><?php echo $penaltyDetails->penalty_impse ? $penaltyDetails->penalty_impse : 0; ?></td>
                                        <td><?php echo $penaltyDetails->dscriptn; ?></td>
                                    </tr>

                                    <?php
                                    if ($penaltyDetails->penalty_agnst == 'policy') {
                                        $total_min_amount += $penaltyDetails->policy_min_amount ? $penaltyDetails->policy_min_amount : 0;
                                        $total_max_amount += $penaltyDetails->policy_max_amount ? $penaltyDetails->policy_max_amount : 0;
                                    } elseif ($penaltyDetails->penalty_agnst == 'quality') {
                                        $total_min_amount += $penaltyDetails->quality_min_amount ? $penaltyDetails->quality_min_amount : 0;
                                        $total_max_amount += $penaltyDetails->quality_max_amount ? $penaltyDetails->quality_max_amount : 0;
                                    }
                                    $total_penalty_imposed += $penaltyDetails->penalty_impse ? $penaltyDetails->penalty_impse : 0;
                                    ?>
                                <?php } ?>
                            </tbody>
                            <tfoot>
                                <?php
                                // Min Amount
                                $min_amount_clean = preg_replace("/[^0-9.]/", "", $total_min_amount);
                                $min_amount_words = convertToIndianCurrency((float)$min_amount_clean);
                                $min_amount_display = '₹' . number_format($min_amount_clean, 2) . ' (' . $min_amount_words . ' Only /-)';

                                // Max Amount
                                $max_amount_clean = preg_replace("/[^0-9.]/", "", $total_max_amount);
                                $max_amount_words = convertToIndianCurrency((float)$max_amount_clean);
                                $max_amount_display = '₹' . number_format($max_amount_clean, 2) . ' (' . $max_amount_words . ' Only /-)';

                                // Penalty Imposed
                                $penalty_amount_clean = preg_replace("/[^0-9.]/", "", $total_penalty_imposed);
                                $penalty_words = convertToIndianCurrency((float)$penalty_amount_clean);
                                $penalty_display = '₹' . number_format($penalty_amount_clean, 2) . ' (' . $penalty_words . ' Only /-)';
                                ?>
                                <tr>
                                    <td colspan="2"></td>
                                    <td><strong>Total Suggested Min Amount:</strong><br><?php echo $min_amount_display; ?></td>
                                    <td><strong>Total Suggested Max Amount:</strong><br><?php echo $max_amount_display; ?></td>
                                    <td><strong>Total Penalty Imposed:</strong><br><?php echo $penalty_display; ?></td>
                                    <td></td>
                                </tr>
                            </tfoot>

                        </table>
                    </div>
                </div>
            </div>
    
        <!-- approval history taril  -->
        <?php
        $pnltyhistry = mysqli_query($con, "SELECT x.`id`, x.`penalty_id`, x.`message`, x.`hold_days`, x.`hold_end_date`, x.`remarks`, x.`created_by`, x.`created_on`, x.`check_status`, x.`stage_no`, x.`ip_address`, x.`device_id`, y.fullname FROM `prj_penalty_history_dtls` x, `mstr_emp` y  WHERE x.`penalty_id` = " . $id . " AND x.`created_by`= y.`id`  ORDER BY x.`id` DESC");
        if (mysqli_num_rows($pnltyhistry) > 0) { ?>
        <div class="panel tabbed-panel ">
                    <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approval Details</h5>
                </div>
                    <div class="panel-body" id="table-container" style="padding: 5px;">
                        <table class="table table-bordered table-fixed thead" id="example2" style="margin-bottom: 0px;">
                            <thead>
                                <tr class="bg-dark">
                                    <th class="text-center">Sl.NO</th>
                                    <th class="text-center">Stage Remark</th>
                                    <th class="text-center">Action By</th>
                                    <th class="text-center">Message</th>
                                    <th class="text-center">Date & Time</th>
                                    <th class="text-center">Device Id</th>
                                    <th class="text-center">Ip Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                while ($row = mysqli_fetch_object($pnltyhistry)) {
                                    $dt = $row->created_on;
                                    $datefomat = getdateformat($con); //D-M-Y
                                    $dts = date($datefomat, strtotime($dt));
                                    $dtntm = explode(" ", $dt);
                                    if ($row->check_status == '2') {
                                        $status = 'Pending';
                                    } else if ($row->check_status == '4') {
                                        $status = 'Hold';
                                    } else if ($row->check_status == '1') {
                                        $status = 'Approved';
                                    } else if ($row->check_status == '6') {
                                        $status = 'Reject';
                                    } else if ($row->check_status == '3') {
                                        $status = 'Recheck';
                                    }
                                ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i ?></td>
                                        <td class="text-center"><?php echo $row->remarks; ?></td>
                                        <td class="text-center"><?php echo $row->fullname; ?></td>
                                        <td class="text-center"><?php echo $row->message; ?></td>
                                        <td class="text-center"><?php echo $dts . " " . $dtntm[1]; ?></td>
                                        <td class="text-center"><?php echo $row->device_id; ?></td>
                                        <td class="text-center"><?php echo $row->ip_address; ?></td>
                                    </tr>
                                <?php $i++;
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
        <?php } ?>

<?php
}else if ($action == "waveoffdetails") {
	$id = $_REQUEST['id'];
    $sql_fetch = mysqli_query($con, "SELECT DISTINCT x.`id` AS mainId, x.`party_name`, x.`penalty_hldr_name`, x.`email`, x.`penalty_for`, x.`total_pnlty_impse`, x.`cost_center`, x.`business_unit`, x.`sub_cost_center`, x.`last_date_of_wave_off`, x.`order_place_date`, x.`expctd_cmpltn_date`, x.`organization_name`, x.`request_no`, y1.`fullname` AS raiser1, y2.`fullname` AS raiser2, y2.`uemail`, z.`unit_name` AS bsnss_unit, a.`pname` AS cst_cntr, b.`spname` AS sbcst_cntr, c.`organisation` AS orgn_nm, e.`subtypenm`, f.`wvoff_rqst_amnt`, f.`created_by`, f.`created_on`, f.`id`, f.`status`, f.`stage_no`, f.`remark`, f.`totl_sggstd_mn_amnt`, f.`totl_sggstd_mx_amnt`, s.`supplier_name`, s.`supplier_mail`, v.`vendor_name`, v.`vendor_mail`, t.`transport_name`, t.`transport_mail`, cr.`companynm`, cr.`cusmail` AS crd_mail, fc.`companynm`, fc.`cusmail`, j.`pono`, k.`ref_id`, l.`po_no`, m.jon, n.rent_code FROM `prj_waveoff` AS f LEFT JOIN `prj_penalty_dtls` AS x ON x.`id` = f.`pnlty_id` LEFT JOIN `mstr_emp` AS y1 ON x.`created_by` = y1.`id` LEFT JOIN `mstr_emp` AS y2 ON x.`penalty_hldr_name` = y2.`id` LEFT JOIN `module_bsns_unit` AS z ON x.`business_unit` = z.`id` LEFT JOIN `prj_project` AS a ON x.`cost_center` = a.`id` LEFT JOIN `prj_subproject` AS b ON x.`sub_cost_center` = b.`id` LEFT JOIN `prj_organisation` AS c ON x.`organization_name` = c.`id` LEFT JOIN `fin_grouping_subtype` AS e ON x.`party_name` = e.`id` LEFT JOIN `prj_supplier` AS s ON x.`penalty_hldr_name` = s.`id` LEFT JOIN `prj_vendor` AS v ON x.`penalty_hldr_name` = v.`id` LEFT JOIN `prj_transport` AS t ON x.`penalty_hldr_name` = t.`id` LEFT JOIN `prj_creditor` AS cr ON x.`penalty_hldr_name` = cr.`id` LEFT JOIN `fin_customers` AS fc ON x.`penalty_hldr_name` = fc.`id` LEFT JOIN `prj_order` j ON x.`request_no` = j.`id` LEFT JOIN `crmwtp_po_details` k ON x.`request_no` = k.`id` LEFT JOIN `prj_po_order` l ON x.`request_no` = l.`id` LEFT JOIN `prj_joborder_req` m ON x.`request_no` = m.`id` LEFT JOIN `rent_entry_details` n ON x.`request_no` = n.`id` WHERE f.`id` = $id");
    $fetch = mysqli_fetch_object($sql_fetch); ?>

    <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">
                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Basic Details
                    </h5>
                </div>
                <div class="panel-body" style="padding:12px 0px 0px 0px !important">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Penanlty For: </label>
                                <?php
                                echo $fetch->penalty_for;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Cost Center: </label>
                                <?php
                                echo $fetch->cst_cntr; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Sub Cost Center: </label>
                                <?php
                                echo $fetch->sbcst_cntr; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Business Unit: </label>
                                <?php
                                echo $fetch->bsnss_unit
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="preby">Organisation:</label>
                                <?php
                                echo $fetch->orgn_nm ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="pdt">Last Date Of Apply Wave Off:</label>
                                <?php
                                $dt1 = $fetch->last_date_of_wave_off;
                                $datefomat = getdateformat($con); //D-M-Y
                                $dtl = date($datefomat, strtotime($dt1));
                                echo $dtl; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="pdt">Penalty Request No:</label>
                                <?php
                                echo $fetch->mainId;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="preby">Created By:</label>
                                <?php
                                echo $fetch->raiser1;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="pdt">Created On:</label>
                                <?php
                                $dt = $fetch->created_on;
                                $datefomat = getdateformat($con); //D-M-Y
                                $dts = date($datefomat, strtotime($dt));
                                $dtntm = explode(" ", $dt);
                                echo $dts . " " . $dtntm[1]; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="pdt">Remark:</label>
                                <?php
                                echo $fetch->remark;
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark" style="position: relative; overflow: hidden;">
                    <?php
                    $header = '';
                    if ($fetch->penalty_for == 'debtor') {
                        $header = 'Debtor Information:';
                    } elseif ($fetch->penalty_for == 'creditor') {
                        $header = 'Creditor Information:';
                    } elseif ($fetch->penalty_for == 'employee') {
                        $header = 'Employee Information:';
                    }
                    if (!empty($header)) {
                        echo '<h5 class="fw-bolder border-bottom m-0">
                                <i class="fa-duotone fa-rectangle-list fa-beat"></i> ' . $header . '
                            </h5>';
                    }
                    ?>
                </div>
                <div class="panel-body" style="padding:12px 0px 0px 0px !important">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Party Type: </label>
                                <?php
                                if ($fetch->penalty_for == 'debtor' || $fetch->penalty_for == 'creditor') {
                                    echo $fetch->subtypenm;
                                } else if ($fetch->penalty_for == 'employee') {
                                    echo 'Employee';
                                } ?>

                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Party Name: </label>
                                <?php
                                if ($fetch->penalty_for == 'debtor') {
                                    echo $fetch->companynm;
                                } elseif ($fetch->penalty_for == 'creditor') {
                                    $type = $fetch->subtypenm;

                                    if ($type == 'MATERIAL SUPPLIER') {
                                        echo $fetch->supplier_name;
                                    } elseif ($type == 'WORK VENDOR') {
                                        echo $fetch->vendor_name;
                                    } elseif ($type == 'TRANSPORTER') {
                                        echo $fetch->transport_name;
                                    } else {
                                        echo $fetch->companynm;
                                    }
                                } elseif ($fetch->penalty_for == 'employee') {
                                    echo $fetch->raiser2;
                                }
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Order Number: </label>
                                <?php
                                $order_no = 'N/A';
                                if ($fetch->penalty_for == 'debtor') {
                                    if ($fetch->party_name == '12') {
                                        $order_no = $fetch->pono;
                                    } elseif (in_array($fetch->party_name, ["11", "70", "143"])) {
                                        $order_no = $fetch->ref_id;
                                    } else {
                                        echo $fetch->request_no;
                                    }
                                } elseif ($fetch->penalty_for == 'creditor') {
                                    if ($fetch->party_name == '1') {
                                        $order_no = $fetch->po_no;
                                    } elseif ($fetch->party_name == '2') {
                                        $order_no = $fetch->jon;
                                    } elseif ($fetch->party_name == '73') {
                                        $order_no = $fetch->rent_code;
                                    } else {
                                        echo $fetch->request_no;
                                    }
                                } else{
                                    echo "Not Available";
                                }
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Penalty Value: </label>
                                <?php echo $fetch->total_pnlty_impse;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Waveoff Value: </label>
                                <?php
                                if (!empty($fetch->wvoff_rqst_amnt)) {
                                    echo '<span class="fw-bolder text-danger" style="font-size: 15px;">' . $fetch->wvoff_rqst_amnt . '</span>';
                                } else {
                                    echo 'Not Available';
                                }
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="preby">Order Place Date:</label>
                                <?php
                                $dts = $fetch->order_place_date;
                                $datefomat = getdateformat($con); //D-M-Y
                                $dtsl = date($datefomat, strtotime($dts));
                                if (!empty($dts)) {
                                    echo $dtsl;
                                } else {
                                    echo "Not Available";
                                }
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="pdt">Expected Comp. Dt:</label>
                                <?php
                                $dt = $fetch->expctd_cmpltn_date;
                                $datefomat = getdateformat($con); //D-M-Y
                                $dts = date($datefomat, strtotime($dt));
                                if (!empty($dt)) {
                                    echo $dts;
                                } else {
                                    echo "Not Available";
                                } ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="pdt">Email:</label>
                                <?php
                                $email = '';
                                if ($fetch->penalty_for == 'debtor') {
                                    $email = $fetch->cusmail;
                                } elseif ($fetch->penalty_for == 'creditor') {
                                    $type = $fetch->subtypenm;
                                    if ($type == 'MATERIAL SUPPLIER') {
                                        $email = $fetch->supplier_mail;
                                    } elseif ($type == 'WORK VENDOR') {
                                        $email = $fetch->vendor_mail;
                                    } elseif ($type == 'TRANSPORTER') {
                                        $email = $fetch->transport_mail;
                                    } else {
                                        $email = $fetch->crd_mail;
                                    }
                                } elseif ($fetch->penalty_for == 'employee') {
                                    $email = $fetch->uemail;
                                }
                                echo htmlspecialchars($email);
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <div class="panel panel-default" style="margin-bottom: 8px;">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Penalty Details</h5>
                </div>
                <?php
                $penaltyDetailsQuery = mysqli_query($con, "SELECT DISTINCT x.`penalty_impse`, x.`dscriptn`, x.`penalty_agnst`, y.`quality`, y.`min_amount` AS quality_min_amount, y.`max_amount` AS quality_max_amount, z.`policy`, z.`min_amount` AS policy_min_amount, z.`max_amount` AS policy_max_amount FROM `prj_penalty_agnst` x LEFT JOIN `fin_quality_details` y ON x.`penalty_no` = y.`id` LEFT JOIN `fin_policy_details` z ON x.`penalty_no` = z.`id` LEFT JOIN `prj_waveoff` a ON a.`id` = x.`wvoff_id` LEFT JOIN `prj_penalty_dtls` b ON b.`id` = x.`penlty_id` WHERE a.`id` ='$id' ");
                ?>
                <div class="panel-body" style="padding:2px 0px 7px 0px !important">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Penalty Against</th>
                                    <th>Penalty For</th>
                                    <th>Suggested Min Amount</th>
                                    <th>Suggested Max Amount</th>
                                    <th>Penalty Imposed</th>
                                    <th>Comments</th>
                                </tr>
                            </thead>
                            <tbody id="getdetails">
                                <?php
                                $total_min_amount = 0;
                                $total_max_amount = 0;
                                $total_penalty_imposed = 0;
                                while ($penaltyDetails = mysqli_fetch_object($penaltyDetailsQuery)) { ?>
                                    <tr>
                                        <td><?php echo $penaltyDetails->penalty_agnst; ?></td>
                                        <?php if ($penaltyDetails->penalty_agnst == 'policy') { ?>
                                            <td><?php echo $penaltyDetails->policy; ?></td>
                                            <td><?php echo $penaltyDetails->policy_min_amount ? $penaltyDetails->policy_min_amount : 0; ?></td>
                                            <td><?php echo $penaltyDetails->policy_max_amount ? $penaltyDetails->policy_max_amount : 0; ?></td>
                                        <?php } elseif ($penaltyDetails->penalty_agnst == 'quality') { ?>
                                            <td><?php echo $penaltyDetails->quality; ?></td>
                                            <td><?php echo $penaltyDetails->quality_min_amount ? $penaltyDetails->quality_min_amount : 0; ?></td>
                                            <td><?php echo $penaltyDetails->quality_max_amount ? $penaltyDetails->quality_max_amount : 0; ?></td>
                                        <?php } ?>
                                        <td><?php echo $penaltyDetails->penalty_impse ? $penaltyDetails->penalty_impse : 0; ?></td>
                                        <td><?php echo $penaltyDetails->dscriptn; ?></td>
                                    </tr>
                                    <?php
                                    if ($penaltyDetails->penalty_agnst == 'policy') {
                                        $total_min_amount += $penaltyDetails->policy_min_amount ? $penaltyDetails->policy_min_amount : 0;
                                        $total_max_amount += $penaltyDetails->policy_max_amount ? $penaltyDetails->policy_max_amount : 0;
                                    } elseif ($penaltyDetails->penalty_agnst == 'quality') {
                                        $total_min_amount += $penaltyDetails->quality_min_amount ? $penaltyDetails->quality_min_amount : 0;
                                        $total_max_amount += $penaltyDetails->quality_max_amount ? $penaltyDetails->quality_max_amount : 0;
                                    }
                                    $total_penalty_imposed += $penaltyDetails->penalty_impse ? $penaltyDetails->penalty_impse : 0;
                                    ?>
                                <?php } ?>
                            </tbody>
                            <tfoot>
                                <?php
                                // Min Amount
                                $min_amount_clean = preg_replace("/[^0-9.]/", "", $total_min_amount);
                                $min_amount_words = convertToIndianCurrency((float)$min_amount_clean);
                                $min_amount_display = '₹' . number_format($min_amount_clean, 2) . ' (' . $min_amount_words . ' Only /-)';

                                // Max Amount
                                $max_amount_clean = preg_replace("/[^0-9.]/", "", $total_max_amount);
                                $max_amount_words = convertToIndianCurrency((float)$max_amount_clean);
                                $max_amount_display = '₹' . number_format($max_amount_clean, 2) . ' (' . $max_amount_words . ' Only /-)';

                                // Penalty Imposed
                                $penalty_amount_clean = preg_replace("/[^0-9.]/", "", $total_penalty_imposed);
                                $penalty_words = convertToIndianCurrency((float)$penalty_amount_clean);
                                $penalty_display = '₹' . number_format($penalty_amount_clean, 2) . ' (' . $penalty_words . ' Only /-)';
                                ?>
                                <tr>
                                    <td colspan="2"></td>
                                    <td><strong>Total Suggested Min Amount:</strong><br><?php echo $min_amount_display; ?></td>
                                    <td><strong>Total Suggested Max Amount:</strong><br><?php echo $max_amount_display; ?></td>
                                    <td><strong>Total Penalty Imposed:</strong><br><?php echo $penalty_display; ?></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
    
        <!-- approval history taril  -->
        <?php
        $custmrhistry = mysqli_query($con, "SELECT x.*, y.fullname  FROM `prj_waveoff_history_dtls` x, `mstr_emp` y  WHERE x.`waveoff_id` = " . $id . " AND x.`created_by`= y.`id` ORDER BY x.`id` DESC");
        if (mysqli_num_rows($custmrhistry) > 0) {
        ?>
        <div class="panel tabbed-panel panel-success">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center">Approved Trail:</h4>
                        </div>
                    </div>
                    <div class="panel-body" id="table-container" style="padding: 5px;">
                        <table class="table table-bordered table-fixed thead" id="example2" style="margin-bottom: 0px;">
                            <thead>
                                <tr class="bg-dark">
                                    <th class="text-center">Sl.NO</th>
                                    <th class="text-center">Stage Remark</th>
                                    <th class="text-center">Action By</th>
                                    <th class="text-center">Message</th>
                                    <th class="text-center">Date & Time</th>
                                    <th class="text-center">Device Id</th>
                                    <th class="text-center">Ip Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                while ($row = mysqli_fetch_object($custmrhistry)) {
                                    $dt = $row->created_on;
                                    $datefomat = getdateformat($con); //D-M-Y
                                    $dts = date($datefomat, strtotime($dt));
                                    $dtntm = explode(" ", $dt);
                                    if ($row->check_status == '2') {
                                        $status = 'Pending';
                                    } else if ($row->check_status == '4') {
                                        $status = 'Hold';
                                    } else if ($row->check_status == '1') {
                                        $status = 'Approved';
                                    } else if ($row->check_status == '6') {
                                        $status = 'Reject';
                                    } else if ($row->check_status == '3') {
                                        $status = 'Recheck';
                                    }
                                ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i ?></td>
                                        <td class="text-center"><?php echo $row->remarks; ?></td>
                                        <td class="text-center"><?php echo $row->fullname; ?></td>
                                        <td class="text-center"><?php echo $row->message; ?></td>
                                        <td class="text-center"><?php echo $dts . " " . $dtntm[1]; ?></td>
                                        <td class="text-center"><?php echo $row->device_id; ?></td>
                                        <td class="text-center"><?php echo $row->ip_address; ?></td>
                                    </tr>
                                <?php $i++;
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
        <?php } ?>

<?php
}
else {

    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'general_approval/approval_panel/pending_gen_apprvl.php';
    $menuid = getMenuById($con, $url); // provide menu id 
    $sql = mysqli_query($con, "SELECT x.*,x.id as xid,y.id,y.organisation,a.id,a.companynm,b.id,b.fullname,c.pname,d.spname FROM fin_rxil_discounting x,prj_organisation y,mstr_emp b,prj_creditor a,prj_project c,prj_subproject d WHERE x.organ_id=y.id AND x.created_by=b.id AND x.finacer_id = a.id AND x.prj_id=c.id AND x.subprj_id=d.id AND x.`id`=" . $id);
    $fetch = mysqli_fetch_object($sql);

    $qry = mysqli_query($con, "SELECT total_amount FROM fin_rxil_discounting_details WHERE discounting_id=$id");
    $qry_fetch = mysqli_fetch_object($qry);
    $amount = $qry_fetch->total_amount;

    $wholePart = floor($amount);
    $fractionalPart = round(($amount - $wholePart) * 100);

    function numberToWords($number)
    {
        $hyphen      = '-';
        $conjunction = ' and ';
        $separator   = ', ';
        $negative    = 'negative ';
        $decimal     = ' point ';
        $dictionary = [
            0                   => 'Zero',
            1                   => 'One',
            2                   => 'Two',
            3                   => 'Three',
            4                   => 'Four',
            5                   => 'Five',
            6                   => 'Six',
            7                   => 'Seven',
            8                   => 'Eight',
            9                   => 'Nine',
            10                  => 'Ten',
            11                  => 'Eleven',
            12                  => 'Twelve',
            13                  => 'Thirteen',
            14                  => 'Fourteen',
            15                  => 'Fifteen',
            16                  => 'Sixteen',
            17                  => 'Seventeen',
            18                  => 'Eighteen',
            19                  => 'Nineteen',
            20                  => 'Twenty',
            30                  => 'Thirty',
            40                  => 'Forty',
            50                  => 'Fifty',
            60                  => 'Sixty',
            70                  => 'Seventy',
            80                  => 'Eighty',
            90                  => 'Ninety',
            100                 => 'Hundred',
            1000                => 'Thousand',
            1000000             => 'Million',
            1000000000          => 'Billion',
            1000000000000       => 'Trillion',
            1000000000000000    => 'Quadrillion',
            1000000000000000000 => 'Quintillion'
        ];


        if (!is_numeric($number)) {
            return false;
        }

        if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
            // overflow
            trigger_error(
                'numberToWords only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
                E_USER_WARNING
            );
            return false;
        }

        if ($number < 0) {
            return $negative . numberToWords(abs($number));
        }

        $string = $fraction = null;

        if (strpos($number, '.') !== false) {
            list($number, $fraction) = explode('.', $number);
        }

        switch (true) {
            case $number < 21:
                $string = $dictionary[$number];
                break;
            case $number < 100:
                $tens   = ((int) ($number / 10)) * 10;
                $units  = $number % 10;
                $string = $dictionary[$tens];
                if ($units) {
                    $string .= $hyphen . $dictionary[$units];
                }
                break;
            case $number < 1000:
                $hundreds  = $number / 100;
                $remainder = $number % 100;
                $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
                if ($remainder) {
                    $string .= $conjunction . numberToWords($remainder);
                }
                break;
            default:
                $baseUnit = pow(1000, floor(log($number, 1000)));
                $numBaseUnits = (int) ($number / $baseUnit);
                $remainder = $number % $baseUnit;
                $string = numberToWords($numBaseUnits) . ' ' . $dictionary[$baseUnit];
                if ($remainder) {
                    $string .= $remainder < 100 ? $conjunction : $separator;
                    $string .= numberToWords($remainder);
                }
                break;
        }

        if (null !== $fraction && is_numeric($fraction)) {
            $string .= $decimal;
            $words = [];
            foreach (str_split((string) $fraction) as $num) {
                $words[] = $dictionary[$num];
            }
            $string .= implode(' ', $words);
        }

        return $string;
    }

    $words = numberToWords($wholePart);
    if ($fractionalPart > 0) {
        $words .= ' point ' . numberToWords($fractionalPart);
    } ?>

        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-heading bg-dark">
                <h5 class="fw-bolder m-0">
                    <i class="fa-duotone fa-rectangle-list fa-beat"></i> Discounting View
                </h5>
            </div>
            <div class="panel-body" style="padding:12px 0px 0px 0px !important">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                    <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                        <div class="form-group">
                            <label for="arrear">Request No:</label>
                            <?php echo $fetch->discount_req_no; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                        <div class="form-group">
                            <label for="creator">Organisation:</label>
                            <?php echo $fetch->organisation; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                        <div class="form-group">
                            <label for="arrear">Financer:</label>
                            <?php echo $fetch->companynm; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                        <div class="form-group">
                            <label for="arrear">Project:</label>
                            <?php echo $fetch->pname; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                        <div class="form-group">
                            <label for="arrear">Sub Project:</label>
                            <?php echo $fetch->spname; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                        <div class="form-group">
                            <label for="creator">Created On:</label>
                            <?php echo $date = date('d-m-Y H:i:s', strtotime($fetch->created_on)); ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                        <div class="form-group">
                            <label for="creator">Status:</label>
                            <?php
                            $stat = $fetch->status;
                            $statusLabels = [
                                0  => ['label' => 'Raised', 'color' => '#ff9600'],
                                1  => ['label' => 'Approved', 'color' => 'green'],
                                2  => ['label' => 'Inprogress', 'color' => '#696cff'],
                                3  => ['label' => 'Recheck', 'color' => '#a74402'],
                                4  => ['label' => 'Hold', 'color' => '#696cff'],
                                6  => ['label' => 'Reject', 'color' => '#ed063ed6'],
                            ];

                            $status = isset($statusLabels[$stat]) ? $statusLabels[$stat]['label'] : '';
                            $color = isset($statusLabels[$stat]) ? $statusLabels[$stat]['color'] : '';

                            echo '<b><span style="color: ' . $color . ';">' . $status . '</span></b>';
                            ?>
                        </div>
                    </div>

                </div>
                <!-- Div 12 close -->
            </div>
            <!-- panel body close -->
        </div>
        <!-- panel close -->
        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-heading bg-dark">
                <h5 class="fw-bolder m-0">
                    <i class="fa-duotone fa-rectangle-list fa-beat"></i> Limit Details & Invoice Details :
                </h5>
            </div>

            <div class="panel-body" style="padding:5px !important">
                <div class="table-responsive overflowsp">
                    <table class="table table-bordered table-hover overflowsp" style="margin-bottom:3px">
                        <thead class="bg-dark">
                            <tr class="bg-dark">
                                <th class="text-center vlSp">Limit </th>
                                <th class="text-center vlSp">Limit Used</th>
                                <th class="text-center vlSp">Limit In Process</th>
                                <th class="text-center vlSp">Limit Available</th>
                                <th class="text-center vlSp">Request Amount</th>
                                <th class="text-center vlSp">Credit Days</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $totalLimit = 0;
                            $totalLimit1 = 0;
                            $qry = mysqli_query($con, "SELECT request_amount FROM fin_rxil_discounting WHERE finacer_id=$fetch->finacer_id AND status IN(0,2)");
                            if ($qry) {
                                while ($row = mysqli_fetch_object($qry)) {
                                    $totalLimit += $row->request_amount;
                                }
                                $limit_process = '₹' . number_format($totalLimit, 2);
                            } else {
                                $limit_process = '0.00';
                            }
                            $qry1 = mysqli_query($con, "SELECT limit_used FROM fin_rxil_discounting WHERE finacer_id=$fetch->finacer_id AND status=1");
                            if ($qry) {
                                while ($row1 = mysqli_fetch_object($qry1)) {
                                    $totalLimit1 += $row1->limit_used;
                                }
                                $limit_used = '₹' . number_format($totalLimit1, 2);
                            } else {
                                $limit_used = '0.00';
                            }
                            $limitAvilable = $fetch->limit - ($limit_used + $limit_process);
                            ?>
                            <tr>
                                <td class="text-center vlSp"><?php echo '₹' . number_format($fetch->limit, 2); ?></td>
                                <td class="text-center vlSp"><?php echo $limit_used; ?></td>
                                <td class="text-center vlSp"><?php echo $limit_process; ?></td>
                                <td class="text-center  vlSp"><?php echo $limitAvilable; ?></td>
                                <td class="text-center  vlSp"><?php echo '₹' . number_format($fetch->request_amount, 2); ?></td>
                                <td class="text-center  vlSp"><?php echo $fetch->credit_days; ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="table-responsive" style="margin-top:7px">
                    <table class="table table-bordered" border="1" style="margin-bottom:3px">
                        <thead class="bg-dark">
                            <tr>
                                <th>Slno</th>
                                <th>Invoice Type</th>
                                <th>Invoice Name</th>
                                <th>Invoice No</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $qry = mysqli_query($con, "SELECT * FROM fin_rxil_discounting_details WHERE discounting_id=$id");

                            $i = 1;
                            $totalLimit = 0;
                            while ($ftch = mysqli_fetch_object($qry)) {
                                switch ($ftch->invoice_type) {
                                    case '1':
                                        $Type = "Supplier";
                                        break;
                                    case '2':
                                        $Type = "Vendor";
                                        break;
                                    case '3':
                                        $Type = "Transporter";
                                        break;
                                    default:
                                        $Type = "";
                                }

                                // Fetch the invoice name based on invoice type
                                if ($ftch->invoice_type == 1) {
                                    // Query to get Supplier name
                                    $supplier_query = "SELECT x.supplier_name AS name,y.challan_no FROM prj_supplier x JOIN fin_inv_proc_supplier y WHERE x.id = y.suplr_id AND y.suplr_id = '$ftch->invoice_name' AND y.id='$ftch->invoice_no' ORDER BY x.id";
                                    $result = mysqli_query($con, $supplier_query);
                                    if ($row = mysqli_fetch_assoc($result)) {
                                        $invoice_name = $row['name'];
                                        $invoice_no = $row['challan_no'];
                                    } else {
                                        $invoice_name = "Not Found";
                                        $invoice_no = "Not Found";
                                    }
                                } elseif ($ftch->invoice_type == 2) {
                                    // Query to get Vendor name
                                    $vendor_query = "SELECT x.vendor_name AS name,y.invno FROM prj_vendor x JOIN fin_voucher y WHERE x.id = y.vendornm AND y.vendornm = '$ftch->invoice_name' AND y.id='$ftch->invoice_no' ORDER BY x.id DESC";
                                    $result = mysqli_query($con, $vendor_query);
                                    if ($row = mysqli_fetch_assoc($result)) {
                                        $invoice_name = $row['name'];
                                        $invoice_no = $row['invno'];
                                    } else {
                                        $invoice_name = "Not Found";
                                        $invoice_no = "Not Found";
                                    }
                                } elseif ($ftch->invoice_type == 3) {
                                    // Query to get Transporter name
                                    $transporter_query = "SELECT x.transport_name AS name,y.invno FROM prj_transport x JOIN transport_entry y WHERE x.id = y.transporter AND y.transporter = '$ftch->invoice_name' AND y.id='$ftch->invoice_no' ORDER BY x.id DESC";
                                    $result = mysqli_query($con, $transporter_query);
                                    if ($row = mysqli_fetch_assoc($result)) {
                                        $invoice_name = $row['name'];
                                        $invoice_no = $row['invno'];
                                    } else {
                                        $invoice_name = "Not Found";
                                        $invoice_no = "Not Found";
                                    }
                                } else {
                                    $invoice_name = "Unknown";
                                    $invoice_no = "Unknown";
                                }

                                $amount = $ftch->amount;
                                $total_amount += $amount;


                            ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $Type; ?></td>
                                    <td><?php echo $invoice_name; ?></td>
                                    <td><?php echo $invoice_no; ?></td>
                                    <td><?php echo '₹' . number_format($ftch->amount, 2); ?></td>
                                </tr>
                            <?php
                                $i++;
                            }
                            ?>
                            <tr>
                                <td colspan='4' class='fw-bolder'>Total Amount</td>
                                <td class='fw-bolder'>₹<?php echo number_format($total_amount, 2); ?></td>
                            </tr>
                            <tr>
                                <td colspan='5' class='fw-bolder'><?php echo htmlspecialchars(numberToWords($total_amount) . ' Rupees Only', ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>

                        </tbody>
                    </table>
                </div>

            </div>
            <!-- panel body close -->
        </div>
        <!-- panel close -->
        <!-- approval history taril  -->
        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-heading bg-dark"><strong>Approval Trail</strong></div>
            <div class="panel-body" id="table-container" style="padding: 5px;">
                <div class="table-responsive">
                    <table class="table table-bordered table-fixed thead" id="example2" style="margin-bottom: 0px;">
                        <thead>
                            <tr>
                                <th class="text-center bg-dark vlSp">Sl.NO</th>
                                <th class="text-center bg-dark vlSp">Status</th>
                                <th class="text-center bg-dark vlSp">Action By</th>
                                <th class="text-center bg-dark vlSp">Date</th>
                                <th class="text-center bg-dark vlSp">Message</th>
                                <th class="text-center bg-dark vlSp">IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query_action = mysqli_query($con, "SELECT * FROM fin_rxil_discounting_history WHERE discounting_id = '$id' ORDER BY id DESC;");
                            $i = 1;
                            while ($fatch = mysqli_fetch_object($query_action)) {

                            ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td class="text-warning2 fw-bolder">
                                        <?php echo $fatch->stage_remark; ?>
                                    </td>
                                    <td>
                                        <?php $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");

                                        $empdtlsm = mysqli_fetch_object($empdetailsm);
                                        echo $empdtlsm->fullname; ?> </td>
                                    <td><?php echo $create = date('d-m-Y H:i:s A', strtotime($fatch->created_on)); ?>
                                    </td>
                                    <td><?php echo $fatch->message; ?></td>
                                    <td><?php echo $fatch->ip_addrs; ?></td>
                                </tr>
                            <?php $i++;
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php
} ?>

<style>
        /* Ensure table body has a defined height for scrolling */
        @media screen and (max-width: 430px) {
            #wrapper {
                padding-top: 67px;
            }
        }


        .vlSp {
            vertical-align: middle !important;
        }

        .vlSpF {
            vertical-align: middle !important;
            padding: 2px 4px 2px 3px !important;
        }

        .overflowsp {
            max-height: 350px;
            overflow-y: auto;
            position: relative;
        }

        /*Ensure table layout is stable */
        .overflowsp table {
            width: 100%;
            border-collapse: collapse;
        }

        /*Fix thead */
        .overflowsp thead {
            position: sticky;
            top: 0;
            background: white;
            z-index: 10;
        }

        /*Fix tfoot */
        .overflowsp tfoot {
            position: sticky;
            bottom: 0;
            background: white;
            z-index: 10;
        }

        /*Add box-shadow to separate head & foot visually */
        .overflowsp thead th,
        .overflowsp tfoot td {
            box-shadow: 0 2px 2px rgba(0, 0, 0, 0.1);
        }

        /*Optional: Prevent text from wrapping */
        .overflowsp th,
        .overflowsp td {
            white-space: nowrap;
        }
    </style>