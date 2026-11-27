<?php
ob_start();
session_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
// include_once('../../../mpdf/mpdf/mpdf.php');
include_once("../../../mpdf/mpdf/vendor/autoload.php");

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$con) {
        die("Database connection failed");
    }
    // $mpdf = new mPDF('c', 'A4-L', 11, 'Calibri', 10, 10, 10, 10, 5, 5, 'L');
    // $mpdf = new \Mpdf\Mpdf([
    //     'mode' => 'c', 
    //     'format' => 'A4-L', // Note: Make sure your layout targeting '7' uses a valid string format like 'A4'
    //     'default_font_size' => 11, 
    //     'default_font' => 'Calibri',
    //     'margin_left' => 10, 
    //     'margin_right' => 10, 
    //     'margin_top' => 10, 
    //     'margin_bottom' => 10, 
    //     'margin_header' => 5, 
    //     'margin_footer' => 5, 
    //     'orientation' => 'L'
    // ]);
    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'c',
        'format' => 'A4-L',
        'default_font_size' => 11,
        'default_font' => 'Calibri',
        'margin_left' => 10,
        'margin_right' => 10,
        'margin_top' => 10,
        'margin_bottom' => 10,
        'margin_header' => 5,
        'margin_footer' => 5,
        'orientation' => 'L'
    ]);
    $mpdf->setFooter('{PAGENO}');

    $pg_type = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query   = isset($_POST["query"]) ? $_POST["query"] : '';


     function breakLetters($text, $charLimit = 10) {
        $text = trim($text);
        if (strlen($text) < $charLimit) {
            return $text;
        }
        return implode('<br>', str_split($text, $charLimit));
    }
    // Badge helper for the three possible statuses coming from fin_bank_statement_matching_report
    function statusBadge($status)
    {
        if ($status === 'OK') {
            return '<span class="text-success"><i class="fa fa-check-circle"></i> <b>OK</b></span>';
        } elseif ($status === 'WRONG') {
            return '<span class="text-danger"><i class="fa fa-times-circle"></i> <b>WRONG</b></span>';
        }
        return '<span class="text-muted"><i class="fa fa-minus-circle"></i> <b>NA</b></span>';
    }

?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center">Bank Statement Validation And Bu Finance Upload Report PDF</h2>
                <table>
                    <thead class="bg-dark">
                        <tr>
                            <th class="text-center" colspan="8">BU FINANCE UPLOAD</th>
                            <th class="text-center" colspan="7">VALIDATION UPLOAD</th>
                            <th class="text-center" colspan="5">MATCHING RESULT</th>
                        </tr>
                        <tr>
                            <th id="id" class="text-center sorting">SL.NO</th>
                            <th id="bu_id" class="text-center sorting">BU Id</th>
                            <th id="tran_date" class="text-center sorting">Transaction Date</th>
                            <th id="from_acc_no" class="text-center sorting">Account No.</th>
                            <th id="amount_type" class="text-center sorting">Amount Type</th>
                            <th id="amount" class="text-center sorting">Amount</th>
                            <th id="ref" class="text-center sorting">Reference</th>
                            <th id="bu_desc" class="text-center sorting">Description</th>
                            <th id="val_id" class="text-center sorting">Validation Id</th>
                            <th id="val_tran_date" class="text-center sorting">Transaction Date</th>
                            <th id="val_acc_no" class="text-center sorting">Account No.</th>
                            <th id="val_amount_type" class="text-center sorting">Amount Type</th>
                            <th id="val_amount" class="text-center sorting">Amount</th>
                            <th id="val_ref" class="text-center sorting">Reference</th>
                            <th id="val_desc" class="text-center sorting">Description</th>
                            <th id="match_date" class="text-center sorting">Transaction Date</th>
                            <th id="match_acc" class="text-center sorting">Account No.</th>
                            <th id="match_type" class="text-center sorting">Amount Type</th>
                            <th id="match_status" class="text-center sorting">Amount</th>
                            <th id="match_ref" class="text-center sorting">Reference</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        $result = mysqli_query($con, $query);

                        if (!$result) {
                            die("Query failed: " . mysqli_error($con));
                        }

                        $i = 1;
                        $j      = 1;
                        $url    = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_pending";
                        $menuid = getMenuById($con, $url);
                        while ($fetch = mysqli_fetch_object($result)) {

                            //================= BU FINANCE UPLOAD =================
                            $bu_id      = !empty($fetch->bu_id) ? $fetch->bu_id : 'NA';
                            $bu_date      = !empty($fetch->bu_date) ? date('d-m-Y', strtotime($fetch->bu_date)) : 'NA';
                            $bu_account   = "'".$fetch->bu_account."'" ?: 'NA';
                            $bu_type      = $fetch->bu_type ?: 'NA';
                            $bu_amount    = ($fetch->bu_amount !== null && $fetch->bu_amount !== '') ? number_format($fetch->bu_amount, 2) : 'NA';
                            $bu_reference = $fetch->bu_reference ?: 'NA';
                            $bu_dscrptn = $fetch->bu_dscrptn ?: 'NA';

                            //================= VALIDATION UPLOAD =================
                            $validation_id   = $fetch->validation_id ?: 'NA';
                            $validation_date      = !empty($fetch->validation_date) ? date('d-m-Y', strtotime($fetch->validation_date)) : 'NA';
                            $validation_account   = "'".$fetch->validation_account."'" ?: 'NA';
                            $validation_type      = $fetch->validation_type ?: 'NA';
                            $validation_amount    = ($fetch->validation_amount !== null && $fetch->validation_amount !== '') ? number_format($fetch->validation_amount, 2) : 'NA';
                            $validation_reference = $fetch->validation_reference ?: 'NA';
                            $validation_description = $fetch->validation_description ?: 'NA';

                            //================ MATCH RESULT =================
                            $date_status_display      = statusBadge($fetch->date_status);
                            $account_status_display   = statusBadge($fetch->account_status);
                            $type_status_display      = statusBadge($fetch->type_status);
                            $amount_status_display    = statusBadge($fetch->amount_status);
                            $reference_status_display = statusBadge($fetch->reference_status);

                            $validation_reference_formatted = breakLetters($validation_reference,15);
                            $bu_reference_formatted         = breakLetters($bu_reference,15);
                            $validation_description_formatted = breakLetters($validation_description, 15);
                            $bu_dscrptn_formatted         = breakLetters($bu_dscrptn, 15);

                            //================= MATCHING RESULT =================                
                            if ($pg_type == 'all') {
                        ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $bu_id; ?></td>
                                    <td><?php echo $bu_date; ?></td>
                                    <td><?php echo $bu_account; ?></td>
                                    <td><?php echo $bu_type; ?></td>
                                    <td><?php echo $bu_amount; ?></td>
                                    <td><?php echo $bu_reference_formatted; ?></td>
                                    <td><?php echo $bu_dscrptn_formatted; ?></td>
                                    <td><?php echo $validation_id; ?></td>
                                    <td><?php echo $validation_date; ?></td>
                                    <td><?php echo $validation_account; ?></td>
                                    <td><?php echo $validation_type; ?></td>
                                    <td><?php echo $validation_amount; ?></td>
                                    <td><?php echo $validation_reference_formatted; ?></td>
                                    <td><?php echo $validation_description_formatted; ?></td>
                                    <td><?php echo $date_status_display; ?></td>
                                    <td><?php echo $account_status_display; ?></td>
                                    <td><?php echo $type_status_display; ?></td>
                                    <td><?php echo $amount_status_display; ?></td>
                                    <td><?php echo $reference_status_display; ?></td>
                                </tr>
                            <?php
                            }
                            $j++;
                        }

                        if (mysqli_num_rows($result) == 0) {
                            ?>
                            <tr>
                                <td colspan="20">No data available</td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php
    $html = ob_get_contents();
    ob_end_clean();
    $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
    $stylesheet = '<style>
    table {
        border-collapse: collapse !important;
        width: 100%;
        font-family: Arial;
        border: 1px solid #464646ff; 
    }
    th, td {
        border: 1px solid #424242ff !important;  
        padding: 6px;
        font-size: 30px;
    }
    thead th {
        background-color: #bce8f1   !important; 
        color: #000 !important;           
        font-weight: bold;
        text-align: center;
    }
</style>';


    $mpdf->WriteHTML($stylesheet, 1);
    $mpdf->WriteHTML($html, 2);
    $mpdf->Output('Bank_upload_pdf.pdf', 'D');
    exit;
}
?>