<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('function.php');
if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$query = isset($_GET['query']) ? urldecode($_GET['query']) : '';
$history = isset($_GET['history']) ? urldecode($_GET['history']) : '';

if (empty($query)) {
    die("Invalid input.");
}
if (empty($history)) {
    die("Invalid input.");
}
$statement = mysqli_query($con, $query);
$history_statement = mysqli_query($con, $history);

if (!$statement) {
    die("Error in query: " . mysqli_error($con));
}
if (!$history_statement) {
    die("Error in history query: " . mysqli_error($con));
}
$total_data = mysqli_num_rows($statement);
$row = mysqli_fetch_object($statement);

$mpdf = new mPDF('c', 'A4', 11, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h4 align="center">Ledger Linking Details</h4>');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("123.jpg");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
ob_start();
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
<?php
$table     = 'fin_ledger_linking_history';
$fieldname = 'parent_id';
$refid     = $row->id;
$getfield  = "sts_remark";
$statuscol = 'status';
/* function to get status */
$status    = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

$pan_tan      = ($row->pan_tan == '0') ? 'PAN' : 'TAN';
$pan_tan_no   = $row->pan_tan_no;
?>
<div id="page_print">
    <div id="print_body">
        <div class="bold">Request Details :
            <div class="full_page">
                <table border="1">
                    <thead>
                        <tr class="color">
                            <th>Request No</th>
                            <th>Company Name</th>
                            <th><?= $pan_tan; ?></th>
                            <th><?= $pan_tan; ?> Attachment</th>
                            <th>GST Treatment</th>
                            <?php if (!empty($row->gst_no)): ?>
                                <th>GST Number</th>
                            <?php endif;
                            if (!empty($row->gst_no)): ?>
                                <th>GST Attachment</th>
                            <?php endif; ?>
                            <th>Principal Place of Business</th>
                            <th>Contact Person</th>
                            <th>Contact Number</th>
                            <th>Designation</th>
                            <th>Owner / Director / CEO</th>
                            <th>Contact Number</th>
                            <th>From Where</th>
                            <th>Request By</th>
                            <th>Created On</th>
                            <th>Status</th>
                            <?php if (!empty($row->attmt)): ?>
                                <th>Attachment</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?= $row->req_no; ?></td>
                            <td><?= htmlspecialchars($row->comp_name); ?></td>
                            <td><?= htmlspecialchars($pan_tan_no); ?></td>
                            <td><?php echo renderAttachment($row->pantan_attmt); ?>
                            </td>
                            <td><?= htmlspecialchars($row->gst_treat); ?></td>
                            <?php if (!empty($row->gst_no)): ?>
                                <td><?= htmlspecialchars($row->gst_no); ?></td>
                            <?php endif; ?>
                            <td><?php echo renderAttachment($row->gst_attmt); ?>
                            <td><?= htmlspecialchars($row->biz_place); ?></td>
                            <td><?= htmlspecialchars($row->cont_person); ?></td>
                            <td><?= htmlspecialchars($row->conn_no); ?></td>
                            <td><?= htmlspecialchars($row->desig); ?></td>
                            <td><?= htmlspecialchars($row->owner_type); ?></td>
                            <td><?= htmlspecialchars($row->cont_no); ?></td>
                            <td><?= htmlspecialchars($row->from_where); ?></td>
                            <td><?= getAllemployeedetails($con, $row->created_by, 1); ?></td>
                            <td><?= date('d-m-Y H:i:s', strtotime($row->created_on)); ?></td>
                            <td><?= $status; ?></td>
                            <td><?php if (!empty($row->attmt)): echo renderAttachment($row->attmt);
                                endif; ?>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="bold mt-2">Request Details for PAN/TAN:
            <?php
            $tables = [
                'prj_supplier'  => ['company_name' => 'supplier_name', 'gst_no' => 'sup_tin_no', 'pan' => 'supplier_pan', 'tan' => 'supplier_tan', 'phone_num' => 'supplier_contact', 'apv_status' => 'sup_status'],
                'prj_vendor'    => ['company_name' => 'vendor_name', 'gst_no' => 'tin_no', 'pan' => 'vendor_pan', 'tan' => 'vendor_tan', 'phone_num' => 'vendor_contact', 'apv_status' => 'vendor_status'],
                'prj_transport' => ['company_name' => 'transport_name', 'gst_no' => 'gstin', 'pan' => 'pan', 'tan' => 'tsnprt_tan', 'phone_num' => 'transport_contact', 'apv_status' => 'tport_status'],
                'prj_creditor'  => ['company_name' => 'companynm', 'gst_no' => 'gstin', 'pan' => 'pan', 'tan' => 'tan', 'phone_num' => 'workph', 'apv_status' => 'cred_status'],
                'fin_customers' => ['company_name' => 'companynm', 'gst_no' => 'gstin', 'pan' => 'pan', 'tan' => 'tan', 'phone_num' => 'workph', 'apv_status' => 'cust_status'],
            ];
            $dataRows = [];
            $i = 1;

            foreach ($tables as $table => $value) {
                $query = mysqli_query($con, "SELECT f.subtypenm as subtypenm , x.{$value['company_name']} AS company , x.{$value['gst_no']} AS gst_no , x.{$value['phone_num']} AS phone , s.sname as state FROM $table x INNER JOIN fin_grouping_subtype f on f.id = x.group_subtype LEFT JOIN prj_state AS s ON s.id = x.bilstate WHERE {$value['pan']} = '$pan_tan_no' OR {$value['tan']} = '$pan_tan_no' AND x.{$value['apv_status']} = '1'");

                while ($res = mysqli_fetch_object($query)) {
                    $dataRows[] = [
                        'slno'    => $i++,
                        'type'    => $res->subtypenm,
                        'panTan'  => $pan_tan_no,
                        'company' => $res->company,
                        'phone'   => $res->phone,
                        'gst_no'  => $res->gst_no,
                        'state'   => $res->state,
                    ];
                }
            }
            if (!empty($dataRows)) : ?>
                <div class="full_page">
                    <table border="1">
                        <thead>
                            <tr class="color">
                                <th class="text-center">Sl.NO</th>
                                <th class="text-center">Group Type</th>
                                <th class="text-center">Company Name</th>
                                <th class="text-center">GSTIN / UIN</th>
                                <th class="text-center">PAN / TAN</th>
                                <th class="text-center">State</th>
                                <th class="text-center">Phone Number</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dataRows as $item): ?>
                                <tr class="text-center">
                                    <td><?= $item['slno']; ?></td>
                                    <td><?= !empty($item['type']) ? htmlspecialchars($item['type']) : "Not Available"; ?></td>
                                    <td><?= !empty($item['company']) ? htmlspecialchars($item['company']) : "Not Available"; ?></td>
                                    <td><?= !empty($item['gst_no']) ? htmlspecialchars($item['gst_no']) : "Not Available"; ?></td>
                                    <td><?= htmlspecialchars($item['panTan']); ?></td>
                                    <td><?= !empty($item['state']) ? htmlspecialchars($item['state']) : "Not Available"; ?></td>
                                    <td><?= !empty($item['phone']) ? htmlspecialchars($item['phone']) : "Not Available"; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="text-center text-muted mb-2"
                        style="background-color: grey; color: white; padding: 10px; border-radius: 5px;">
                        No matching PAN/TAN records found.
                    </div>
                <?php endif; ?>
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
                                    <td><?= date('d-m-Y H:i:s', strtotime($row->approve_date)); ?></td>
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
    </div>
</div>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('Ledger_Linking_Report.pdf', 'D');
exit();
?>