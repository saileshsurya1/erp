<?php
session_start();
error_reporting(0);
ini_set('display_errors', 0);
require_once('../../../config.php');
// include_once('../../../approvalmatrixfunction.php');
include_once("../../../mpdf/mpdf/vendor/autoload.php");

global $con;

$logFile = 'pdf_error_log.txt';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'list_slry_prcs') {
    if (!$con) {
        error_log("Database connection failed: " . mysqli_connect_error());
        die("Database connection failed");
    }

    try {
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'c',
            'format' => 'A4-L',
            'default_font_size' => 10,
            'default_font' => 'Calibri',
            'margin_left' => 5,
            'margin_right' => 5,
            'margin_top' => 10,
            'margin_bottom' => 10,
            'margin_header' => 5,
            'margin_footer' => 5,
            'orientation' => 'L'
        ]);
        $mpdf->setFooter('{PAGENO}');

        // Safely handle pagination variables
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 100;
        $page = 1;
        $start = 0;

        if (isset($_GET['page']) && $_GET['page'] > 1) {
            $start = (($_GET['page'] - 1) * $limit);
            $page = (int)$_GET['page'];
        } else if (isset($_SESSION['pgNum'])) {
            if (isset($_GET['start']) && $_GET['start'] == 0) {
                $start = 0;
            } else {
                $start = (($_SESSION['pgNum'] - 1) * $limit);
                $page = $_SESSION['pgNum'];
            }
        }

        $_SESSION['maxRow'] = $limit;
        $_SESSION['pgNum'] = $page;

        // Safely escape GET parameters to prevent SQL injection
        $orgId     = isset($_GET["orgId"]) ? mysqli_real_escape_string($con, $_GET["orgId"]) : '';
        $reqId     = isset($_GET["reqId"]) ? mysqli_real_escape_string($con, $_GET["reqId"]) : '';
        $currMonth = isset($_GET["currMonth"]) ? mysqli_real_escape_string($con, $_GET["currMonth"]) : '';

        // Fixed typo: $whercon to $wherecon
        $wherecon = '';

        if ($orgId != "") {
            $wherecon .= " AND p.org_nm='$orgId' ";
        }
        if ($reqId != '') {
            $wherecon .= " AND r.req_id='$reqId' ";
        }

        // Prevent redeclaration error if this script is included multiple times
        if (!function_exists('getDtlsss')) {
            function getDtlsss($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
            {
                $srchcndtn = mysqli_real_escape_string($con, $srchcndtn);
                $sqlqry = mysqli_query($con, "SELECT `$scrchfld` FROM `$table` WHERE `$tblcndtion`='$srchcndtn'");
                if (!$sqlqry) return 'N/A';

                $returnfld = 'N/A';
                while ($fetchs = mysqli_fetch_object($sqlqry)) {
                    $returnfld = $fetchs->$scrchfld;
                }
                return $returnfld;
            }
        }

        $query = "SELECT r.*, o.id AS org_id, o.organisation, p.created_on, p.month FROM hr_employee_salary_report r JOIN hr_employee_salary_processing p ON r.unique_id = p.id LEFT JOIN prj_organisation o ON p.org_nm=o.id WHERE p.month = '$currMonth' AND p.status = '1' AND p.payment_status = '0' AND p.f_appr = '3' $wherecon ORDER BY p.id DESC";

        $filter_query = $query . ' LIMIT ' . $start . ', ' . $limit;
        $result = mysqli_query($con, $filter_query);
        $total_data = $result ? mysqli_num_rows($result) : 0;

        $reports = [];
        $sl = 1;

        if ($total_data > 0 && $result) {
            $subtypedetails = mysqli_query($con, "SELECT x.`id` FROM `fin_grouping_subtype` x WHERE lnkwith LIKE 'mstr_emp'");
            $subtypeids = [];

            if ($subtypedetails) {
                while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
                    $subtypeids[] = $fetchddd->id;
                }
            }

            while ($row = mysqli_fetch_object($result)) {
                $accountNumber = 'N/A';
                $bankName = 'N/A';
                $bankBranch = 'N/A';
                $ifscCode = 'N/A';
                $accountType = 'N/A';
                $beneCode = 'N/A';
                $fin_grouping_subtype = 'N/A';
                $created_on = ($row->created_on != '') ? date('d-m-Y', strtotime($row->created_on)) : '';

                if ($row->arrear_day == '0.00' && !empty($subtypeids)) {
                    $subtypes = implode(',', $subtypeids);
                    $emp_id_safe = mysqli_real_escape_string($con, $row->emp_id);
                    $sql = "SELECT account_no, beneficiary_nm, banknm, branchnam, accunt_type, domtic_ifsc, swift_code, subtype, benecode 
                            FROM fin_beneficiary_accuntdtls 
                            WHERE subtype IN ($subtypes) AND beneficiary_nm = '$emp_id_safe' AND primry_ac_stus = '1' AND apvl_status = '1'";

                    $beneficiarydetails = mysqli_query($con, $sql);

                    if ($beneficiarydetails && mysqli_num_rows($beneficiarydetails) > 0) {
                        $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);

                        $accountNumber = $beneficiarydtls->account_no ?: 'N/A';
                        $bankName = $beneficiarydtls->banknm ?: 'N/A';
                        $bankBranch = $beneficiarydtls->branchnam ?: 'N/A';
                        $accountType = $beneficiarydtls->accunt_type ?: 'N/A';
                        $beneCode = $beneficiarydtls->benecode ?: 'N/A';

                        if ($accountType == 'Domestic') {
                            $ifscCode = $beneficiarydtls->domtic_ifsc ?: 'N/A';
                        } else if ($accountType == 'International') {
                            $ifscCode = $beneficiarydtls->swift_code ?: 'N/A';
                        }

                        $fin_grouping_subtype = getDtlsss($con, 'subtypenm', 'fin_grouping_subtype', 'id', $beneficiarydtls->subtype);
                    }
                }

                $empName = !empty($row->emp_id) ? getDtlsss($con, 'fullname', 'mstr_emp', 'id', $row->emp_id) : 'N/A';
                $depName = !empty($row->department_id) ? getDtlsss($con, 'dept_name', 'hr_department', 'id', $row->department_id) : 'N/A';

                $month = explode("-", $row->month);
                $month_year = $month[0];
                $mnth_Nm = date('F', mktime(0, 0, 0, (int)$month[1], 10));

                $row->year = $month_year;
                $row->month = $mnth_Nm;
                $row->created_on = $created_on;
                $row->emp_name = $empName;
                $row->department_name = $depName;
                $row->account_no = $accountNumber;
                $row->bank_name = $bankName;
                $row->bank_branch = $bankBranch;
                $row->ifsc_code = $ifscCode;
                $row->account_type = $accountType;
                $row->benecode = $beneCode;
                $row->fin_grouping_subtype = $fin_grouping_subtype;

                $reports[] = $row;
            }
        }

        // Start output buffering exactly where HTML begins
        ob_start();
?>
        <div id="page_print">
            <div id="print_header"></div>
            <div id="print_body">
                <div class="full_page">
                    <h2 align="center">Salary Processing List PDF</h2>
                    <table>
                        <thead>
                            <tr>
                                <th class="text-center">Sl. No.</th>
                                <th id="createdDate" class="text-center sorting">Date</th>
                                <th class="text-center sorting">Year</th>
                                <th class="text-center sorting">Month</th>
                                <th class="text-center sorting">Organisation</th>
                                <th scope="col">REQ. ID</th>
                                <th scope="col">EMPLOYEE NAME</th>
                                <th scope="col">EMP ID</th>
                                <th scope="col">DEPARTMENT</th>
                                <th scope="col">CTC</th>
                                <th scope="col">PAY DAYS</th>
                                <th scope="col">CTC PAY</th>
                                <th scope="col">NET SAL</th>
                                <th scope="col">FDA</th>
                                <th scope="col">NET PAY</th>
                                <th scope="col">Beneficiary Account</th>
                                <th scope="col">Branch Name</th>
                                <th scope="col">Ifsc Code</th>
                                <th scope="col">Beneficiary Sub Type</th>
                                <th scope="col">Beneficiary Code</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($reports)) :
                                $sl = 1;
                                foreach ($reports as $report) :
                                    $empId = !empty($report->employ_id) ? $report->employ_id : 'N/A';
                                    $organisationName = !empty($report->organisation) ? $report->organisation : 'N/A';
                            ?>
                                    <tr>
                                        <td><?= $sl; ?></td>
                                        <td><?= htmlspecialchars($report->created_on); ?></td>
                                        <td><?= htmlspecialchars($report->year); ?></td>
                                        <td><?= htmlspecialchars($report->month); ?></td>
                                        <td><?= htmlspecialchars($organisationName); ?></td>
                                        <td><?= htmlspecialchars($report->req_id); ?></td>
                                        <td><?= htmlspecialchars($report->emp_name); ?></td>
                                        <td><?= htmlspecialchars($empId); ?></td>
                                        <td><?= htmlspecialchars($report->department_name); ?></td>
                                        <td><?= htmlspecialchars($report->ctc); ?></td>
                                        <td><?= htmlspecialchars($report->pay_days); ?></td>
                                        <td><?= htmlspecialchars($report->ctc_pay); ?></td>
                                        <td><?= htmlspecialchars($report->net); ?></td>
                                        <td><?= htmlspecialchars($report->fooding_pay); ?></td>
                                        <td><?= htmlspecialchars($report->net_pay); ?></td>
                                        <td><?= htmlspecialchars($report->account_no); ?></td>
                                        <td><?= htmlspecialchars($report->bank_branch); ?></td>
                                        <td><?= htmlspecialchars($report->ifsc_code); ?></td>
                                        <td><?= htmlspecialchars($report->fin_grouping_subtype); ?></td>
                                        <td><?= htmlspecialchars($report->benecode); ?></td>
                                    </tr>
                                <?php
                                    $sl++;
                                endforeach;
                            else:
                                ?>
                                <tr>
                                    <td colspan="20" class="text-center" align="center">No data available</td>
                                </tr>
                            <?php
                            endif;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
<?php
        $html = ob_get_clean(); // Get contents and clean buffer
        $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');

        // Fixed massive font size
        $stylesheet = '<style>
            table {
                border-collapse: collapse !important;
                width: 100%;
                font-family: Arial, sans-serif;
                border: 1px solid #464646; 
            }
            th, td {
                border: 1px solid #424242 !important;  
                padding: 4px;
                font-size: 9px; /* Reduced from 30px to fit A4 */
            }
            thead th {
                background-color: #bce8f1 !important; 
                color: #000 !important;           
                font-weight: bold;
                text-align: center;
            }
        </style>';

        $mpdf->WriteHTML($stylesheet, 1);
        $mpdf->WriteHTML($html, 2);

        // Aggressively clear ALL output buffers that might contain whitespace or PHP warnings
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        if (headers_sent($filename, $linenum)) {
            die("PDF Error: Headers already sent in <strong>$filename</strong> on line <strong>$linenum</strong>. Please remove any blank spaces, HTML, or BOM from that file.");
        }

        $mpdf->Output('Salary_Processing_List_' . rand(1000000000, 9999999999) . '.pdf', 'D');
        exit;
    } catch (\Throwable $th) {
        // error_log("PDF Generation Error: " . $th->getMessage());
        // Log (optional but highly recommended for debugging)
        $logEntry = "--- Date: " . date('d-m-Y H:i:s');
        $logEntry .= "--- PDF Generation Error: " . $th->getMessage();
        file_put_contents($logFile, $logEntry, FILE_APPEND);

        echo "An error occurred while generating the PDF. Please try again. Error: " . $th->getMessage();
        exit;
    }
} else {
    echo "Invalid request method. Please use GET and action=list_slry_prcs for validation";
}
?>