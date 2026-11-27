<?php
ob_start();

require_once('../../../../config.php');
include_once('../../../../approvalmatrixfunction.php');
include_once("../../../../mpdf/mpdf/vendor/autoload.php");
include_once('../classes/BGFunction.php');

if (session_id() == "") {
    session_start();
}

try {
    $session_id = $_SESSION['ERP_SESS_ID'] ?? '';

    if (empty($session_id)) throw new Exception("Session expired. Please login again.");

    $bgFunction = new BGFunction($con, $session_id, false);

    $query      = $_POST['query'] ?? '';
    $tab        = $_POST['tab'] ?? '';
    $pageName   = $_POST['pageName'] ?? '';

    if (empty($query)) throw new Exception("Query not found.");

    // ================= MPDF CONFIGURATION =================

    $mpdf = new \Mpdf\Mpdf([
        'mode'              => 'c',
        'format'            => 'A4-L',
        'default_font_size' => 10,
        'default_font'      => 'Arial',
        'margin_left'       => 8,
        'margin_right'      => 8,
        'margin_top'        => 20,
        'margin_bottom'     => 15,
        'margin_header'     => 8,
        'margin_footer'     => 8
    ]);

    $mpdf->SetHTMLHeader('<div style="text-align:center;color:#8B0000;font-size:16px;font-weight:bold;">BG Details</div>');
    $mpdf->SetFooter('<div style="text-align:center;font-size:9px;">Page {PAGENO}</div>');
    $mpdf->SetWatermarkImage('../watermark.jpg', 0.15, 'F');
    $mpdf->showWatermarkImage = true;
    $mpdf->watermarkImgBehind = true;

    // ================= FETCH BG RECORDS =================
    $statement = mysqli_query($con, $query);

    if (!$statement) throw new Exception("Database query failed: " . mysqli_error($con));

    $total_data = mysqli_num_rows($statement);

    $menuid    = getMenuById($con, "finance/security/bg/pending_bg.php");
    $isPending = ($tab == 'pending');

    // ================= COLUMN HEADERS =================

    $column_headers = ["Sl.No.", "BG Date", "Organisation", "Project", "Sub Project", "Document Number", "BG Amount", "Bank Name", "Department", "Expiry Date", "Prepared By", "Created On", "Sanction ID", "Issued To", "State", "Claim Date", "Status", "Approval Details"];

    // ================= PREPARE DATA =================

    $rows = [];

    if ($total_data > 0) {
        while ($fetch = mysqli_fetch_object($statement)) {
            if ($pageName == "My_BG" || $pageName == "All_BG") {
                $row = $bgFunction->getRowDataAllMy($fetch, $menuid, false, true);
            } elseif ($pageName == "Pending_BG") {
                $row = $bgFunction->getRowDataPending($fetch, $menuid, $isPending, true);
            } else {
                $row = null;
            }

            if ($row) $rows[] = $row;
        }
    }

    // ================= HTML TABLE =================

?>

    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
            font-size: 9px;
        }

        th {
            background-color: #b0ccc9;
            font-weight: bold;
        }
    </style>

    <table>
        <thead>
            <tr>
                <?php foreach ($column_headers as $header) { ?>
                    <th><?php echo htmlspecialchars($header, ENT_QUOTES, 'UTF-8'); ?></th>
                <?php } ?>
            </tr>
        </thead>
        <tbody>
            <?php
            if (count($rows) > 0) {
                $j = 1;

                foreach ($rows as $fetch_data) {
                    $row_data = [
                        $j,
                        $fetch_data['bg_date'] ?? '',
                        $fetch_data['orgn'] ?: 'Not Available',
                        $fetch_data['pname'] ?: 'Not Available',
                        $fetch_data['spname'] ?: 'Not Available',
                        $fetch_data['bgdoc_no'] ?: 'Not Available',
                        $fetch_data['bg_amnt'] ?: 'Not Available',
                        $fetch_data['bg_bnknm'] ?: 'Not Available',
                        $fetch_data['dept_bg'] ?: 'Not Available',
                        $fetch_data['bgexpr_dt'] ?? '',
                        strip_tags($fetch_data['raiser'] ?? 'Not Available'),
                        $fetch_data['created_on'] ?? 'Not Available',
                        $fetch_data['sanction_name'] ?: 'Not Available',
                        $fetch_data['isuedto'] ?: 'Not Available',
                        $fetch_data['stte'] ?: 'Not Available',
                        $fetch_data['bgclaim_dt'] ?? '',
                        strip_tags($fetch_data['status'] ?? ''),
                        strip_tags($fetch_data['data'] ?? '')
                    ];
            ?>
                    <tr>
                        <?php foreach ($row_data as $value) { ?>
                            <td><?php echo htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); ?></td>
                        <?php } ?>
                    </tr>
                <?php
                    $j++;
                }
            } else { ?>
                <tr>
                    <td colspan="<?php echo count($column_headers); ?>" style="color:red;">No Records Found</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

<?php
    $html = ob_get_clean();

    $mpdf->WriteHTML($html);

    $filename = 'BG_Details_' . date('dmYHis') . '.pdf';

    if (ob_get_length()) ob_end_clean();

    $mpdf->Output($filename, 'D');
    exit;
} catch (Throwable $e) {
    if (ob_get_length()) ob_end_clean();

    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => $e->getMessage()
    ]);
    exit;
}
