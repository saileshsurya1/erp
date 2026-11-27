<?php
ob_start();

require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

include_once("../../mpdf/mpdf/vendor/autoload.php");
include('fetch_creditors.php');

if (session_id() == "") {
    session_start();
}

try {
    $sessionid    = $_SESSION['ERP_SESS_ID'];
    $query        = isset($_GET['query']) ? urldecode($_GET['query']) : '';
    $history      = isset($_GET['history']) ? urldecode($_GET['history']) : '';
    $history_link = isset($_GET['history_link']) ? urldecode($_GET['history_link']) : '';
    $type         = isset($_GET['type']) ? urldecode($_GET['type']) : '';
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
    // =============== MPDF START ===================
    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'c',
        'format' => 'A4',
        'orientation' => 'P',
        'margin_left' => 10,
        'margin_right' => 10,
        'margin_top' => 16,
        'margin_bottom' => 16,
        'margin_header' => 8,
        'margin_footer' => 8,
        'default_font' => 'Arial',
        'default_font_size' => 9,
    ]);

    $mpdf->SetHTMLHeader('<div style="text-align: center; color: #8B0000; font-size: 16px; font-weight: bold;">Creditor ' . $type_name . ' Details</div>');
    $mpdf->SetFooter('<div style="text-align: center; font-size: 9px;">Page {PAGENO}</div>');
    // =============== MPDF END =====================

    $total_data = mysqli_num_rows($statement);
    $row        = mysqli_fetch_object($statement);
    // print_r($row);exit;
    $table     = 'fin_creditor_blacklisting_history';
    $fieldname = 'parent_id';
    $refid     = $row->id;
    $getfield  = "sts_remark";
    $statuscol = 'status';
    /* function to get status */
    $status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

    $pan_tantype = !empty($row->pan) ? 'PAN' : (!empty($row->tan) ? 'TAN' : '');
    $pan_tan     = !empty($row->pan) ? $row->pan : (!empty($row->tan) ? $row->tan : '');
    $dateFormat  = getdateformat($con);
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
    </style>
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
                                <th>Designation</th>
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
                                <td><?= htmlspecialchars(!empty($row->subtype_name) ? $row->subtype_name : 'Not Available'); ?></td>
                                <td><?= htmlspecialchars(!empty($row->company_name)
                                        ? $row->company_name . ($row->gstin_number || $pan_tan ? " (" : "")
                                        . (!empty($row->gstin_number) ? "GSTIN/UIN : {$row->gstin_number} , " : "")
                                        . (!empty($pan_tan) ? "{$pan_tantype} : {$pan_tan}" : "") . ($row->gstin_number || $pan_tan ? ")" : "")
                                        : 'Not Available'); ?></td>
                                <td><?= htmlspecialchars(!empty($row->contact_person) ? $row->contact_person : 'Not Available'); ?></td>
                                <td>
                                    <?php
                                    if (!empty($row->attmt)) {
                                        $file = htmlspecialchars($row->attmt);
                                        $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                        if (in_array($ext, ['jpg', 'jpeg', 'png'])) { ?>
                                            <a href="uploads/<?= $file; ?>" target="_blank">
                                                <img src="uploads/<?= $file; ?>" height="60" alt="<?= $file; ?>">
                                            </a>
                                        <?php } elseif ($ext === 'pdf') { ?>
                                            <a href="uploads/<?= $file; ?>" target="_blank" style="color:#c12f2f;">PDF</a>
                                        <?php } elseif ($ext === 'zip') { ?>
                                            <a href="uploads/<?= $file; ?>" target="_blank" style="color:blue;">DOCX
                                            </a>
                                        <?php } else { ?>
                                            <span>Not Available</span>
                                    <?php }
                                    } else {
                                        echo 'Not Available';
                                    }
                                    ?>
                                </td>
                                <td><?= htmlspecialchars(!empty($row->email) ? $row->email : 'Not Available'); ?></td>
                                <td><?= htmlspecialchars(!empty($row->contact_number) ? $row->contact_number : 'Not Available'); ?></td>
                                <td><?= htmlspecialchars(!empty($row->designation) ? $row->designation : 'Not Available'); ?></td>
                                <td><?= htmlspecialchars(!empty($row->gst_treatment) ? $row->gst_treatment : 'Not Available'); ?></td>
                                <td><?= htmlspecialchars(!empty($row->gstin_number) ? $row->gstin_number : 'Not Available'); ?></td>
                                <td><?= htmlspecialchars($pan_tan); ?></td>
                                <td><?= strip_tags(getAllemployeedetails($con, $row->created_by)); ?></td>
                                <td>
                                    <?= formatDateTime($row->created_on, $dateFormat . ' H:i:s'); ?>
                                </td>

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
                                <td><?= htmlspecialchars(!empty($row->attention) ? $row->attention : 'Not Available'); ?></td>
                                <td><?= htmlspecialchars(!empty($row->country) ? $row->country : 'Not Available'); ?></td>
                                <td><?= htmlspecialchars(!empty($row->address) ? $row->address : 'Not Available'); ?></td>
                                <td><?= htmlspecialchars(!empty($row->city) ? $row->city : 'Not Available'); ?></td>
                                <td><?= fetchState($con, $row->state); ?></td>
                                <td><?= !empty($row->zip_code) ? htmlspecialchars($row->zip_code) : 'Not Available'; ?></td>
                                <td><?= !empty($row->phone_number) ? htmlspecialchars($row->phone_number) : 'Not Available'; ?></td>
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
                                <td><?= htmlspecialchars(!empty($row->accunt_type) ? $row->accunt_type : 'Not Available'); ?></td>
                                <td><?= htmlspecialchars(!empty($row->account_no) ? $row->account_no : 'Not Available'); ?></td>
                                <td><?= htmlspecialchars(!empty($row->banknm) ? $row->banknm : 'Not Available'); ?></td>
                                <td><?= htmlspecialchars(!empty($row->branchnam) ? $row->branchnam : 'Not Available'); ?></td>
                                <td><?= htmlspecialchars(!empty($row->domtic_ifsc) ? $row->domtic_ifsc : 'Not Available'); ?></td>
                                <td><?= htmlspecialchars(!empty($row->swift_code) ? $row->swift_code : 'Not Available'); ?></td>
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
                                        <td><?= (!empty($row->sts_remark) ? $row->sts_remark : 'Not Available'); ?></td>
                                        <td><?= strip_tags(getAllemployeedetails($con, $row->approve_by)); ?></td>
                                        <td><?= (!empty($row->msg) ? $row->msg : 'Not Available'); ?></td>
                                        <td><?= formatDateTime($row->approve_date, $dateFormat . ' H:i:s'); ?></td>
                                        <td><?= (!empty($row->appv_ip) ? $row->appv_ip : 'Not Available'); ?></td>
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
                <div class="bold" id="stat">Blocking / Unblocking / Blacklisting / Whitelisting Trail:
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
                                while ($row = mysqli_fetch_object($history_link_statement)) { ?>
                                    <tr>
                                        <td><?= $i++; ?></td>
                                        <td colspan='2'><?= $row->req_no; ?></td>
                                        <td><?= getBlockingType($row->blk_unblk_type); ?></td>
                                        <td><?= getAllemployeedetails($con, $row->created_by, 1); ?></td>
                                        <td><?= formatDateTime($row->created_on, $dateFormat . ' H:i:s'); ?></td>
                                        <td><?= valueToStatus($row->apv_status); ?></td>
                                    </tr>
                                    <?php
                                    $history_tables = [
                                        "BLOCKING"      => "fin_creditor_blocking_history",
                                        "BLACKLISTING"  => "fin_creditor_blacklisting_history"
                                    ];
                                    $module = $history_tables[$row->module];
                                    $query = "SELECT sts_remark, msg, approve_date, approve_by, appv_ip FROM $module WHERE parent_id = '$row->id' ORDER BY id DESC";
                                    $result = mysqli_query($con, $query);
                                    if (mysqli_num_rows($result) > 0) :
                                        $a = 1;
                                    ?>
                                        <tr>
                                            <td></td>
                                            <td class="color">Sl.NO</td>
                                            <td class="color">Remark</td>
                                            <td class="color">Message</td>
                                            <td class="color">Approved Date</td>
                                            <td class="color">Approved By</td>
                                            <td class="color">IP Address</td>
                                        </tr>
                                        <?php while ($row1 = mysqli_fetch_object($result)) : ?>
                                            <tr>
                                                <td></td>
                                                <td><?= $a++; ?></td>
                                                <td><?= (!empty($row1->sts_remark) ? $row1->sts_remark : 'Not Available'); ?></td>
                                                <td><?= (!empty($row1->msg) ? $row1->msg : 'Not Available'); ?></td>
                                                <td><?= formatDateTime($row1->approve_date, $dateFormat . ' H:i:s'); ?></td>
                                                <td><?= strip_tags(getAllemployeedetails($con, $row1->approve_by)); ?></td>
                                                <td><?= (!empty($row1->appv_ip) ? $row1->appv_ip : 'Not Available'); ?></td>
                                            </tr>
                                <?php endwhile;
                                    endif;
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

<?php
    $html = ob_get_clean();
    $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');

    $mpdf->WriteHTML($html);
    $filename = 'creditor_' . strtolower($type_name) . '_report_' . date('dmYHis') . '.pdf';
    $mpdf->Output($filename, 'D');
    exit;
} catch (Throwable $e) {

    echo json_encode([
        'status'  => 'error',
        'message' => $e->getMessage()
    ]);

    exit;
}
?>