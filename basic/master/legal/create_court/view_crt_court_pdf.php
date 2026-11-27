<?php
require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include_once('../../../approvalmatrixfunction.php');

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
        <h2 colspan="4" align="center">View Create Court Details</h2>
    </div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');
ob_start();
?>
<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
        border: 2px;
        padding: 4px;
        font-family: Arial, sans-serif;
        font-size: 15px;
        vertical-align: top;
    }

    th {
        font-weight: bold;
    }

    td {
        white-space: nowrap;
    }
</style>

<div>
    <div>
        <div>
            <table>
                <?php
                $id = $_GET['id'];
                $sql_fetch = mysqli_query($con, "SELECT lc.*, ct.court_type, st.sname AS state_name, dt.distname AS district_name, emp.fullname AS created_by_name FROM leg_create_court lc LEFT JOIN leg_court_type ct ON ct.id = lc.crt_court_type LEFT JOIN prj_state st ON st.id = lc.state LEFT JOIN prj_district dt ON dt.id = lc.district LEFT JOIN mstr_emp emp ON emp.id = lc.created_by WHERE lc.id = $id");

                if ($fetch = mysqli_fetch_object($sql_fetch)) {
                    $dt = $fetch->created_on;
                    $formattedDate = date("d-m-Y H:i:s", strtotime($dt));
                ?>
                    <thead>
                        <tr>
                            <th colspan="4" style="text-align: center;">SURYA INTERNATIONAL ENTERPRISE PRIVATE LIMITED</th>
                        </tr>
                        <tr>
                            <th colspan="4" style="text-align: center;">View Create Court Details</th>
                        </tr>
                        <tr>
                            <th colspan="4" style="text-align: left;">Basic Details:</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Court Type: <?php echo htmlspecialchars($fetch->court_type); ?></td>
                            <td>Court Name: <?php echo htmlspecialchars($fetch->court_name); ?></td>
                            <td>State Name: <?php echo htmlspecialchars($fetch->state_name); ?></td>
                            <td>District Name: <?php echo htmlspecialchars($fetch->district_name); ?></td>
                        </tr>
                        <tr>
                            <td>Phone Number:<?php echo htmlspecialchars($fetch->phone_no); ?></td>
                            <td>Email Id:<?php echo htmlspecialchars($fetch->email_id); ?></td>
                            <td>Address:<?php echo htmlspecialchars($fetch->address); ?></td>
                            <td>Court Description:<?php echo htmlspecialchars($fetch->crt_dscrption); ?></td>
                        </tr>
                        <tr>
                            <td>Created By:<?php echo htmlspecialchars(getAllemployeedetails($con, $fetch->created_by, true)); ?></td>
                            <td>Created On:<?php echo $formattedDate; ?></td>
                        </tr>
                    </tbody>
                <?php
                } else {
                    echo "<tr><td colspan='4'>No record found.</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</div>


<?php

$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); // By Jitendra
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('view_create_court_dtls.pdf', 'D');
exit;
?>