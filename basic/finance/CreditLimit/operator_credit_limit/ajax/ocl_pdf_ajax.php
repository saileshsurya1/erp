<?php
ob_start();

require_once('../../../../config.php');
include_once('../../../../approvalmatrixfunction.php');
include_once("../../../../mpdf/mpdf/vendor/autoload.php");
include_once('../classes/OCLListFunction.php');

if (session_id() == "") {
    session_start();
}

try {
    $session_id = $_SESSION['ERP_SESS_ID'] ?? '';
    if (empty($session_id)) throw new Exception("Session expired. Please login again.");

    $OCLListFunction = new OCLListFunction($con, $session_id);
    $CommonFunction  = new CommonFunction($con);

    $tab      = $_POST['tab'] ?? '';
    $pageName = $_POST['pageName'] ?? '';
    $query    = $OCLListFunction->getOCLBaseQuery($pageName, $tab);

    if (empty($query)) throw new Exception("Query not found.");

    $searchSql = trim($_POST['query'] ?? '');
    $query .= ' ' . $searchSql;

    // ================= FETCH RECORDS =================
    $statement = mysqli_query($con, $query);
    if (!$statement) throw new Exception("Database query failed: " . mysqli_error($con));

    // ================= MPDF CONFIGURATION =================
    $pageSessions = [
        'My_Credit_Limit'      => 'My Credit Limit',
        'All_Credit_Limit'     => 'All Credit Limit',
        'Pending_Credit_Limit' => 'Pending Credit Limit'
    ];
    $mpdf = $CommonFunction->getMPDFObject('L', $pageSessions[$pageName]);

    $menuid    = getMenuById($con, "finance/CreditLimit/operator_credit_limit/pending_credit_limit.php");
    $isPending = ($tab == 'pending');

    // ================= COLUMN HEADERS =================
    $column_headers = ["Sl No.", "Request No.", "Operator Name", "Organisation", "Project", "Sub Project", "From Date", "To Date", "Amount", "Created By", "Created On", "Status", "Status Details", "Stage Remark"];

    // ================= PREPARE DATA =================
    $rows = [];
    if (mysqli_num_rows($statement) > 0) {
        while ($fetch = mysqli_fetch_object($statement)) {
            if ($pageName == "My_Credit_Limit" || $pageName == "All_Credit_Limit") {
                $row = $OCLListFunction->getRowDataAllMy($fetch, $menuid, false, true);
            } elseif ($pageName == "Pending_Credit_Limit") {
                $row = $OCLListFunction->getRowDataPending($fetch, $menuid, $isPending, true);
            } else {
                $row = null;
            }

            if ($row) $rows[] = $row;
        }
    }

    // ================= HTML TABLE =================
?>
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
                        $fetch_data['req_no'],
                        $fetch_data['optr_nm'],
                        $fetch_data['orgn'],
                        $fetch_data['pname'],
                        $fetch_data['spname'],
                        $fetch_data['from_date'],
                        $fetch_data['to_date'],
                        $fetch_data['amount'],
                        strip_tags($fetch_data['raiser']),
                        $fetch_data['created_on'],
                        $fetch_data['status'],
                        $fetch_data['data'],
                        $fetch_data['stg_remark']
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

    // ================= GENERATE PDF =================
    $html = ob_get_clean();

    $css = file_get_contents(__DIR__ . '/../css/pdf.css');
    if ($css === false) throw new Exception("PDF CSS file not found.");

    $mpdf->WriteHTML($css, \Mpdf\HTMLParserMode::HEADER_CSS);
    $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);

    $filename = strtolower($pageName) . '_' . date('dmYHis') . '.pdf';

    $mpdf->Output($filename, 'D');
    exit;
} catch (Throwable $e) {
    while (ob_get_level() > 0) ob_end_clean();

    http_response_code(500);
    header('Content-Type: application/json');

    echo json_encode([
        'status'  => 'error',
        'message' => $e->getMessage()
    ]);
    exit;
}
