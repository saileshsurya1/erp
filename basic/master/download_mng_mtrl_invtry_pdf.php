<?php 
    ob_start();
    require_once('../auth.php');
    require_once('../config.php');
    include_once('../approvalmatrixfunction.php');
    include_once("../mpdf/mpdf/mpdf.php");

    $sessionid = $_SESSION['ERP_SESS_ID'];

    if (!isset($_GET['query']) || empty(trim($_GET['query']))) {
        die('No query provided.');
    }

    $query = $_GET['query'];

    if (!$con) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    $mpdf = new mPDF(
        'c',    // mode
        '',     // format
        9,      // font size
        'Calibri', // font family
        15, 15, 16, 16, 9, 9, // margins
        'P'     // portrait
    );

    $pageHeading = "Manage Stock Entry";
    $filename = "Manage Stock Entry.pdf";

    $mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="12" align="center">'. $pageHeading .'</h2>
        </div>');
    $mpdf->SetHTMLFooter('
        <div style="text-align: center;">
            Page {PAGENO} of {nbpg}
        </div>');
?>

<html>
    <head>
        <style>
            table {
                border-collapse: collapse;
                width: 100%;
            }

            th, td {
                border: 1px solid black;
                padding: 5px;
                text-align: center;
            }

            .status-0 { color: #fc9003; }
            .status-1 { color: #19A519; }
            .status-2 { color: #960000; }
            .status-3 { color: #fc6b03; }
            .status-4 { color: #0394fc; }
            .status-6 { color: #fc0303; }
        </style>
    </head>
    <body>
        <table>
            <thead>
                <tr>
                    <th>Sl No</th>
                    <th>Transaction Date</th>
                    <th>Project Name</th>
                    <th>Sub Project</th>
                    <th>Organisation Name</th>
                    <th>Godown Name</th>
                    <th>Material Name</th>
                    <th>UOM</th>
                    <th>Quantity</th>
                    <th>Rate/Unit</th>
                    <th>GST</th>
                    <th>Created By</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $result = mysqli_query($con, $query);
                    if (!$result) {
                        die("Query failed: " . mysqli_error($con));
                    }
                    $i = 1;
                    while ($fetch = mysqli_fetch_object($result)) {
                        $trsn_dt = $fetch->transac_date;
                        $trsn_dts = date("d-m-Y", strtotime($trsn_dt));
                        $crt_dt = $fetch->transac_createdAt;
                        $crt_dts = date('d-m-Y H:i:s', strtotime($crt_dt));
                        $emp_host = $fetch->transac_createdBy;
                        $emp_name = getAllemployeedetails($con, $emp_host);
                ?>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo !empty($trsn_dt) ? $trsn_dt : 'Not Available'; ?></td>
                        <td><?php echo !empty($fetch->pname) ? $fetch->pname : 'Not Available'; ?></td>
                        <td><?php echo !empty($fetch->spname) ? $fetch->spname : 'Not Available'; ?></td>
                        <td><?php echo !empty($fetch->organisation) ? $fetch->organisation : 'Not Available'; ?></td>
                        <td><?php echo !empty($fetch->inventory_name) ? $fetch->inventory_name : 'Not Available'; ?></td>
                        <td><?php echo !empty($fetch->material_name) ? $fetch->material_name : 'Not Available'; ?></td>
                        <td><?php echo !empty($fetch->uom) ? $fetch->uom : 'Not Available'; ?></td>
                        <td><?php echo !empty($fetch->transac_receivedQty) ? $fetch->transac_receivedQty : 'Not Available'; ?></td>
                        <td><?php echo !empty($fetch->openingStock_rate) ? $fetch->openingStock_rate : 'Not Available'; ?></td>
                        <td><?php echo !empty($fetch->openingStock_gst) ? $fetch->openingStock_gst : 'Not Available'; ?></td>
                        <td><?php echo !empty($emp_name) ? $emp_name : 'Not Available'; ?></td>
                        <td><?php echo !empty($crt_dts) ? $crt_dts : 'Not Available'; ?></td>
                <?php
                    }

                    if (mysqli_num_rows($result) == 0) {
                        echo '<tr><td colspan="13">No Records Found</td></tr>';
                    }
                ?>
            </tbody>
        </table>
    </body>
</html>
<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output($filename, 'D');
exit;
?>