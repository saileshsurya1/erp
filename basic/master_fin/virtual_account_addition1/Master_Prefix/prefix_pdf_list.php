<?php
ob_start();
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');
require_once('../functions.php');

$session_id    = $_SESSION['ERP_SESS_ID'];
// ====================================================
// Fetching Data From Query
// ====================================================
$query         = "SELECT x.id, x.req_no,x.prefix, b.bankname AS bank_name, z.accnum AS finbnk_accunt, z.branch AS finbnk_brnch, z.ifsc AS finbnk_ifsc, m.fullname AS created_by_name, x.created_on, x.created_by, x.status , a.accntnum AS finbnkacunt_num FROM fin_beneficiary_virtual_prefixdtls x LEFT JOIN fin_bank z ON z.id = x.accuntno_id LEFT JOIN fin_bankname b ON b.id = x.bankid LEFT JOIN fin_bankaccount a ON a.id = (SELECT id FROM fin_bankaccount WHERE bnkname = z.id LIMIT 1) LEFT JOIN mstr_emp m ON m.id = x.created_by";
$query        .= $_POST['query'];
$statement     = mysqli_query($con, $query);
$total_data    = mysqli_num_rows($statement);

$mpdf          = new mPDF('c', 'A4', 11, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h4 align="center">Prefix For Virtual Account Report</h4>');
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
        text-align: center;
    }

    th {
        background-color: #b0ccc9ff;
    }
</style>

<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <table border="1">
                <thead>
                    <tr>
                        <th>Sl No.</th>
                        <th>Request No</th>
                        <th>Prefix</th>
                        <th>Bank Name</th>
                        <th>Account Number</th>
                        <th>Finance Account Number</th>
                        <th>Branch Name</th>
                        <th>IFSC Code</th>
                        <th>Created By</th>
                        <th>Created On</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($total_data > 0) {
                        $i = 1;
                        $output = '';

                        while ($fetch = mysqli_fetch_object($statement)) {

                            $created_on = !empty($fetch->created_on)
                                ? date(getdateformat($con) . ' H:i:s', strtotime($fetch->created_on))
                                : 'Not Available';

                            $status = ($fetch->status == 1) ? 'Active' : 'Inactive';

                            $output .= '<tr>
                                            <td>' . $i . '</td>
                                            <td>' . safe($fetch->req_no) . '</td>
                                            <td>' . safe($fetch->prefix) . '</td>
                                            <td>' . safe($fetch->bank_name) . '</td>
                                            <td>' . safe($fetch->finbnk_accunt) . '</td>
                                            <td>' . safe($fetch->finbnkacunt_num) . '</td>
                                            <td>' . safe($fetch->finbnk_brnch) . '</td>
                                            <td>' . safe($fetch->finbnk_ifsc) . '</td>
                                            <td>' . safe($fetch->created_by_name) . '</td>
                                            <td>' . $created_on . '</td>
                                            <td>' . $status . '</td>
                                        </tr>';

                            $i++;
                        }
                        echo $output;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output('prefix_for_virtual_account_' . date("dmYHis") . '.pdf', 'D');
exit();
?>