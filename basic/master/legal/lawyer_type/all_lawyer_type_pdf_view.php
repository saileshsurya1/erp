<?php
ob_start();
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');

$mpdf = new mPDF(
    'c',    // mode - default ''
    'A4-L',    // format - A4, for example, default ''
    11,     // font size - default 0
    'Arial',    // default font family
    15,    // margin_left
    15,    // margin right
    15,    // margin top
    15,    // margin bottom
    5,     // margin header
    5,     // margin footer
    'L'
);
$mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: 600;">
        <h2 colspan="4" align="center">All Lawyer Type</h2>
    </div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');
ob_start();

?>
<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <table border="1" style="border-collapse: collapse; font-family: Arial; ">
                <thead>
                    <tr>
                        <th class="text-center" id="sl_no">Sl No.</th>
                        <th class="text-center" id="lawyer_type">Lawyer Type</th>
                        <th class="text-center" id="fullnme">Created By</th>
                        <th class="text-center" id="from_date">Created On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // CONDITION
                    $lawyer_type = mysqli_real_escape_string($con, $_GET['lawyer_type']);
                    $fullname = mysqli_real_escape_string($con, $_GET['fullname']);
                    $altbsurch = mysqli_real_escape_string($con, $_GET['altbsurch']);
                    $query = "";


                    if ($lawyer_type != '') {
                        $query .= " AND x.`lawyer_type` LIKE '%$lawyer_type%'";
                    }
                    if ($fullname != '') {
                        $query .= " AND x.`created_by` LIKE '%$fullname%'";
                    }
                    if ($altbsurch != '') {
                        $query1 .= " AND (DATE_FORMAT(x.created_on, '%d-%m-%Y %H:%i:%s') LIKE '%$altbsurch%' OR x.`lawyer_type` LIKE '%$altbsurch%' OR m.`fullname` LIKE '%$altbsurch%')";
                    }

                    // Date filter
                    $date1 = date("Y-m-d", strtotime($_GET['fdt']));
                    $date2 = date("Y-m-d", strtotime($_GET['tdt']));

                    if (!empty($_GET['fdt']) && !empty($_GET['tdt'])) {
                        $dates = " AND DATE(x.`created_on`) BETWEEN '$date1' AND '$date2'";
                    } elseif (!empty($_GET['fdt'])) {
                        $dates = " AND DATE(x.`created_on`) = '$date1'";
                    } elseif (!empty($_GET['tdt'])) {
                        $dates = " AND DATE(x.`created_on`) = '$date2'";
                    } else {
                        $dates = "";
                    }

                    $result = mysqli_query($con, "SELECT x.`id`, x.`lawyer_type`, x.`created_by`, x.`created_on`, x.`comments`, m.fullname as raiser FROM `leg_lawyer_type` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE 1=1 $query $query1 $dates ORDER BY x.`id` DESC");

                    $total_results = mysqli_num_rows($result);
                    if ($total_results == 0) // Set For Record Not Found 
                    {
                        $Error_message = "NO RECORDS FOUND.";
                    }
                    $i = 1;
                    while ($fetch = mysqli_fetch_object($result)) {
                        $dt1 = $fetch->created_on;
                        $datefomat = getdateformat($con);
                        $dts = date($datefomat, strtotime($dt1));
                        $dtntm = explode(" ", $dt1);
                    ?>
                        <tr>
                            <?php
                            $approver_values = explode(',', $employeeid);
                            ?>
                            <td class="text-center"><?php echo $i; ?></td>
                            <td class="text-center"><?php echo (!empty($fetch->lawyer_type) ? $fetch->lawyer_type : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty(getAllemployeedetails($con, $fetch->created_by, true)) ? getAllemployeedetails($con, $fetch->created_by, true) : 'Not Available'); ?></td>
                            <td class="text-center"><?php echo (!empty($dts . " " . $dtntm[1]) ? $dts . " " . $dtntm[1] : 'Not Available'); ?></td>
                            <?php $i++;
                            ?>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
<?php
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$stylesheet = '<style>
    body {
        font-family: Arial, sans-serif;
    }
    .full_page {
        width: 100%;
        text-align: center; /* Ensure content inside is centered */
    }
    table {
        border-collapse: collapse;
        margin: 0 auto; /* Center the table horizontally */
        width: 80%; /* Adjust as needed */
    }
    th, td {
        border: 1px solid black;
        padding: 8px;
        text-align: center;
    }
    th { 
        background-color: #f9f9f9;
    }
</style>';


$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('All_Lawyer_type.pdf', 'D');
exit;
?>