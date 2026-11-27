<?php
ob_start();
session_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check database connection
    if (!$con) {
        die("Database connection failed");
    }

    $mpdf = new mPDF('c', 'A4-L', 11, 'Calibri', 10, 10, 10, 10, 5, 5, 'L');
    $mpdf->setFooter('{PAGENO}');


    $mpdf->SetWatermarkImage("123.jpg");
    $mpdf->showWatermarkImage = true;
    $mpdf->watermarkImageAlpha = 0.1;
    $mpdf->watermarkImgBehind = true;
    $mpdf->watermarkImageSize = 28;



    // Log POST parameters
    $pg_type = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query = isset($_POST["query"]) ? $_POST["query"] : '';




    ?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center">All FNF Payment Process List PDF</h2>
                <table>
                    <thead>
                        <tr>
                            <th id="id" class="text-center sorting">SL.NO</th>
                            <th id="gstinsuppliker" class="text-center sorting">Organisation Name</th>
                            <th id="tradename" class="text-center sorting">Request No</th>
                            <th id="invnum" class="text-center sorting">Request By</th>
                            <th id="invtype" class="text-center sorting">Request Date</th>
                            <th id="invdate" class="text-center sorting">Purpose</th> 
                            <th id="invalue" class="text-center sorting">Request To</th>                          
                            <th id="placesup" class="text-center sorting">Project Name</th>
                            <th id="revchar" class="text-center sorting">Total Amount</th>                            
                            <th id="taxval" class="text-center sorting">Beneficiary Name</th>
                            <th id="ingtax" class="text-center sorting">Beneficiary Account</th>
                            <th id="centax" class="text-center sorting">Beneficiary Bank</th> 
                            <th id="statetax" class="text-center sorting">Bank Branch</th>
                            <th id="ces" class="text-center sorting">IFSC Code</th> 
                            <th id="gstrperiod" class="text-center sorting">Beneficiary Sub Type</th>                          
                            <th id="gstrfilldate" class="text-center sorting">Beneficiary Code</th>                       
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
                        $j = 1;
                
                        while ($fetch = mysqli_fetch_object($result)) {

                            $settlement_unique_id = $fetch->settlement_unique_id ?: 'NA';
                            $organisation         = $fetch->organisation ?: 'NA';
                            $pname                = $fetch->pname ?: 'NA';
                            $final_amount         = $fetch->final_amount ?: 'NA';
                            $settlement_remark    = $fetch->settlement_remark ?: 'NA';
                            $account_no           = $fetch->account_no ?: 'NA';
                            $banknm               = $fetch->banknm ?: 'NA';
                            $domtic_ifsc          = $fetch->domtic_ifsc ?: 'NA';
                            $branchnam            = $fetch->branchnam ?: 'NA';
                            $benecode             = $fetch->benecode ?: 'NA';
                            $sub_type             = 'EMPLOYEE ADVANCE';

                            $allowed_ids  = array(1, 5, 10, 25, 50,74);
                            $login_emp_id =  $_SESSION['ERP_SESS_ID'];

                            $empname       = !empty(getAllemployeedetails($con, $fetch->emp_id, true)) ? getAllemployeedetails($con, $fetch->emp_id, true) : "Not Available";
                            $createdby     = !empty(getAllemployeedetails($con, $fetch->created_by, true)) ? getAllemployeedetails($con, $fetch->created_by, true) : "Not Available";
                            $created_on    = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';

                           //====================================                               
                                    ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $organisation; ?></td>
                                    <td><?php echo $settlement_unique_id; ?></td>
                                    <td><?php echo $createdby; ?></td>
                                    <td><?php echo $created_on; ?></td>
                                    <td><?php echo $settlement_remark; ?></td>
                                    <td><?php echo $empname; ?></td>
                                    <td><?php echo $pname; ?></td>
                                    <td><?php echo $final_amount; ?></td>
                                    <td><?php echo $empname; ?></td>
                                    <td><?php echo $account_no; ?></td>
                                    <td><?php echo $banknm; ?></td>
                                    <td><?php echo $branchnam; ?></td>
                                    <td><?php echo $domtic_ifsc; ?></td>
                                    <td><?php echo $sub_type; ?></td>
                                    <td><?php echo $benecode; ?></td>                                   
                                </tr>
                                    <?php                               
                            $i++;
                        }

                        if (mysqli_num_rows($result) == 0) {
                            ?>
                            <tr>
                                <td colspan="25">No data available</td>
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
    $mpdf->Output('Erp GstInput Details_pdf.pdf', 'D');
    exit;
}
?>