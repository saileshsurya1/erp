<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');
include('fetch_customers.php');
if (session_id() == "") {
    session_start();
}
$sessionid    = $_SESSION['ERP_SESS_ID'];
$query        = isset($_GET['query']) ? urldecode($_GET['query']) : '';
$history      = isset($_GET['history']) ? urldecode($_GET['history']) : '';
$history_link = isset($_GET['history_link']) ? urldecode($_GET['history_link']) : '';
$type_name    = isset($_GET['type_name']) ? urldecode($_GET['type_name']) : '';
if (empty($query)) {
    die("Invalid input.");
}
if (empty($history)) {
    die("Invalid input.");
}
$statement              = mysqli_query($con, $query);
$history_statement      = mysqli_query($con, $history);
$history_link_statement = mysqli_query($con, $history_link);
if (!$statement) {
    die("Error in query: " . mysqli_error($con));
}
if (!$history_statement) {
    die("Error in history query: " . mysqli_error($con));
}
$total_data   = mysqli_num_rows($statement);
$row          = mysqli_fetch_object($statement);
$pan_tantype  = !empty($row->pan) ? 'PAN' : (!empty($row->tan) ? 'TAN' : '');
$pan_tan      = !empty($row->pan) ? $row->pan : (!empty($row->tan) ? $row->tan : '');
$company_name = !empty($row->company_name)
    ? $row->company_name . ($fetch->gstin || $pan_tan ? " (" : "")
    . (!empty($row->gstin) ? "GSTIN/UIN : {$row->gstin} , " : "")
    . (!empty($pan_tan) ? "{$pan_tantype} : {$pan_tan}" : "") . ($fetch->gstin || $pan_tan ? ")" : "")
    : 'Not Available';
$mpdf = new mPDF('c', 'A4', 11, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h4 align="center">Customer ' . $type_name . ' Details</h4>');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("123.jpg");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
?>
<style>
    h4 {
        color: darkred;
    }

    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
        border: 1px solid black;
        padding: 8px;
    }

    .color {
        background-color: #b0ccc9ff;
    }

    .bold {
        font-weight: bold;
    }

    #stat {
        padding: 10px 0 0 0;
    }

    .pdf,
    .docs {
        color: red;
        text-align: center;
    }
</style>
<?php
$table        = 'fin_customer_blocking_history';
$fieldname    = 'parent_id';
$refid        = $row->id;
$getfield     = "sts_remark";
$statuscol    = 'status';
/* function to get status */
$status       = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

$ext = strtolower(pathinfo($row->attmt, PATHINFO_EXTENSION));
$file = $row->attmt;
?>
<div id="page_print">
    <div id="print_body">
        <div class="bold">Request Details :
            <div class="full_page">
                <table border="1">
                    <thead>
                        <tr class="color">
                            <th>Request No</th>
                            <th>Type</th>
                            <th>Company Name</th>
                            <th>Contact Person</th>
                            <th>Attachment</th>
                            <th>Email</th>
                            <th>Work Phone</th>
                            <th>GST Treatment</th>
                            <th>GSTIN / UIN</th>
                            <th><?php echo $pan_tantype; ?></th>
                            <th>Request By</th>
                            <th>Created On</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?= $row->req_no; ?></td>
                            <td><?= htmlspecialchars($row->subtype_name); ?></td>
                            <td><?= htmlspecialchars($company_name); ?></td>
                            <td><?= htmlspecialchars($row->contact_person); ?></td>
                            <td><?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) : ?>
                                    <a href="uploads/<?= $file; ?>" target="_blank">
                                        <img src="uploads/<?= $file; ?>" height="60" alt="<?= $file; ?>">
                                    </a>

                                <?php elseif ($ext == 'pdf') : ?>
                                    <a href="uploads/<?= $file; ?>" target="_blank" class="pdf">PDF</a>

                                <?php else : ?>
                                    <a href="uploads/<?= $file; ?>" target="_blank" class="docs">DOCS</a>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row->email); ?></td>
                            <td><?= htmlspecialchars($row->contact_number); ?></td>
                            <td><?= htmlspecialchars($row->gst_treatment); ?></td>
                            <td><?= htmlspecialchars($row->gstin); ?></td>
                            <td><?= htmlspecialchars($pan_tan); ?></td>
                            <td><?= strip_tags(getAllemployeedetails($con, $row->created_by)); ?></td>
                            <td><?= date(getdateformat($con) . ' H:i:s', strtotime($row->created_on)); ?></td>
                            <td><?= $status; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="bold" id="stat">Address Details :
            <div class="full_page">
                <table border="1">
                    <thead>
                        <tr class="color">
                            <th>Attention</th>
                            <th>Country</th>
                            <th>Address</th>
                            <th>City</th>
                            <th>State</th>
                            <th>Zip Code</th>
                            <th>Phone Number</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?= htmlspecialchars($row->attention ?? 'Not Available'); ?></td>
                            <td><?= htmlspecialchars($row->country ?? 'Not Available'); ?></td>
                            <td><?= htmlspecialchars($row->address ?? 'Not Available'); ?></td>
                            <td><?= htmlspecialchars($row->city ?? 'Not Available'); ?></td>
                            <td><?= htmlspecialchars($row->state ?? 'Not Available'); ?></td>
                            <td><?= !empty($row->zip_code) ? htmlspecialchars($row->zip_code) : 'Not Available'; ?></td>
                            <td><?= !empty($row->billing_phone) ? htmlspecialchars($row->billing_phone) : 'Not Available'; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="bold" id="stat">Bank Details :
            <div class="full_page">
                <table border="1">
                    <thead>
                        <tr class="color">
                            <th>Account Type</th>
                            <th>Account No</th>
                            <th>Bank Name</th>
                            <th>Branch Name</th>
                            <th>IFSC Code</th>
                            <th>SWIFT Code</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?= htmlspecialchars(!empty($row->account_type) ? $row->account_type : 'Not Available'); ?></td>
                            <td><?= htmlspecialchars(!empty($row->account_no) ? $row->account_no : 'Not Available'); ?></td>
                            <td><?= htmlspecialchars(!empty($row->bank_name) ? $row->bank_name : 'Not Available'); ?></td>
                            <td><?= htmlspecialchars(!empty($row->branch_name) ? $row->branch_name : 'Not Available'); ?></td>
                            <td><?= htmlspecialchars(!empty($row->ifsc) ? $row->ifsc : 'Not Available'); ?></td>
                            <td><?= htmlspecialchars(!empty($row->swift) ? $row->swift : 'Not Available'); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="bold" id="stat">Approval Trail :
            <div class="full_page">
                <table border="1">
                    <thead>
                        <tr class="color">
                            <th>Sl.NO</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Action By</th>
                            <th class="text-center">Message</th>
                            <th class="text-center">Trail Date and Time</th>
                            <th class="text-center">IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1;
                        if (mysqli_num_rows($history_statement) > 0) {
                            while ($row = mysqli_fetch_object($history_statement)) { ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td><?= $row->sts_remark; ?></td>
                                    <td><?= strip_tags(getAllemployeedetails($con, $row->approve_by)); ?></td>
                                    <td><?= $row->msg; ?></td>
                                    <td><?= date(getdateformat($con) . ' H:i:s', strtotime($row->approve_date)); ?></td>
                                    <td><?= $row->appv_ip; ?></td>
                                </tr>
                            <?php }
                        } else { ?>
                            <tr>
                                <td>No Records Found</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php if (mysqli_num_rows($history_link_statement) > 0): ?>
            <div class="bold" id="stat">Blocking/Unblocking Trail :
                <div class="full_page">
                    <table border="1">
                        <thead>
                            <tr class="color">
                                <th>Sl.NO</th>
                                <th class="text-center" colspan='2'>Request No.</th>
                                <th class="text-center">Type</th>
                                <th class="text-center">Action By</th>
                                <th class="text-center">Action Date</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1;
                            while ($row = mysqli_fetch_object($history_link_statement)) : ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td colspan='2'><?= $row->req_no; ?></td>
                                    <td><?= getBlockingType($row->blk_unblk_type); ?></td>
                                    <td><?= strip_tags(getAllemployeedetails($con, $row->created_by)); ?></td>
                                    <td><?= date(getdateformat($con) . ' H:i:s', strtotime($row->created_on)); ?></td>
                                    <td><?= valueToStatus($row->apv_status); ?></td>
                                </tr>
                                <?php
                                $query = "SELECT sts_remark, msg, approve_date, approve_by, appv_ip 
                      FROM fin_customer_blocking_history 
                      WHERE parent_id = '$row->id' 
                      ORDER BY id DESC";
                                $result = mysqli_query($con, $query);
                                if (mysqli_num_rows($result) > 0) :
                                    $a = 1;
                                ?>
                                    <tr class="color">
                                        <td></td>
                                        <td>Sl.NO</td>
                                        <td>Remark</td>
                                        <td>Message</td>
                                        <td>Approved Date</td>
                                        <td>Approved By</td>
                                        <td>IP Address</td>
                                    </tr>
                                    <?php while ($row1 = mysqli_fetch_object($result)) : ?>
                                        <tr>
                                            <td></td>
                                            <td><?= $a++; ?></td>
                                            <td><?= $row1->sts_remark; ?></td>
                                            <td><?= $row1->msg; ?></td>
                                            <td><?= date(getdateformat($con) . ' H:i:s', strtotime($row1->approve_date)); ?></td>
                                            <td><?= strip_tags(getAllemployeedetails($con, $row1->approve_by)); ?></td>
                                            <td><?= $row1->appv_ip; ?></td>
                                        </tr>
                                    <?php endwhile; ?>

                                <?php endif; ?>

                            <?php endwhile; ?>

                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('Customer_' . $type_name . '.pdf', 'D');
exit();
?>