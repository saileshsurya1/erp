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
        <h2 colspan="4" align="center">SURYA INTERNATIONAL ENTERPRISE PRIVATE LIMITED</h2>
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
    .cs_dtls{
        text-align: left;
    }
    .prty_dtls{
        text-align: left;
    }
</style>

<div>
    <div>
        <div>
            <?php
            $id = $_GET['id'];
            $sql = "SELECT f.id AS witness_id, f.cs_no, f.party_nm, m.case_id, m.case_no, m.regd_date, ct.case_type, st.sname AS state_name, crt.court_name, p.party_name,p.rspnsble_prsn, p.phone_no, p.prty_email_id, p.prty_addrss, pt.party_type FROM leg_crt_witness AS f LEFT JOIN leg_create_case_dtl AS m ON f.cs_no = m.id LEFT JOIN leg_case_type AS ct ON m.case_typ_id = ct.id LEFT JOIN prj_state AS st ON m.state_id = st.id LEFT JOIN leg_create_court AS crt ON m.court_id = crt.id LEFT JOIN leg_create_party AS p ON f.party_nm = p.id LEFT JOIN leg_party_type AS pt ON p.prty_type = pt.id WHERE f.id = $id ";
            $result = mysqli_query($con, $sql);
            $row = mysqli_fetch_object($result);
            ?>
            <table width="100%">
                <tr>
                    <td align="center" style="font-size:30px; font-weight:bold; padding:15px 0;">
                        <strong>View Witness Details</strong>
                    </td>
                </tr>
            </table>

            <table>
                <tr>
                    <th class="cs_dtls" colspan="4">Case Details:</th>
                </tr>
                <tr>
                    <td>Case Id: <?php echo (!empty($row->case_id)) ? $row->case_id : 'Not Available'; ?></td>
                    <td>Case No: <?php echo (!empty($row->case_no)) ? $row->case_no : 'Not Available'; ?></td>
                    <td>Case Type: <?php echo (!empty($row->case_type)) ? $row->case_type : 'Not Available'; ?></td>
                    <td>State: <?php echo (!empty($row->state_name)) ? $row->state_name : 'Not Available'; ?></td>
                </tr>
                <tr>
                    <td>Court:<?php echo (!empty($row->court_name)) ? $row->court_name : 'Not Available'; ?></td>
                    <td>Registration Date:
                        <?php
                        echo (!empty($row->regd_date) && $row->regd_date != '0000-00-00')
                            ? date('d-m-Y', strtotime($row->regd_date))
                            : 'Not Available';
                        ?>
                    </td>
                </tr>
                <br>
                <tr>
                    <th class="prty_dtls" colspan="4">Party Details:</th>
                </tr>
                <tr>
                    <td>Party Name: <?php echo (!empty($row->party_name)) ? $row->party_name : 'Not Available'; ?></td>
                    <td>Party Type: <?php echo (!empty($row->party_type)) ? $row->party_type : 'Not Available'; ?></td>
                    <td>Responsible Person: <?php echo (!empty($row->rspnsble_prsn)) ? $row->rspnsble_prsn : 'Not Available'; ?></td>
                    <td>Party Phone Number: <?php echo (!empty($row->phone_no)) ? $row->phone_no : 'Not Available'; ?></td>
                </tr>
                <tr>
                    <td>Party Email Id: <?php echo (!empty($row->prty_email_id)) ? $row->prty_email_id : 'Not Available'; ?></td>
                    <td>Party Address: <?php echo (!empty($row->prty_addrss)) ? $row->prty_addrss : 'Not Available'; ?></td>
                </tr>
            </table>
            <br>
            <tr>
                <th colspan="4" style="text-align: left;">Witness Details:</th>
            </tr>
            <table border="1">
                <?php
                $query = "SELECT f.wtnss_type AS wtnsstp, m.id AS witness_id, m.witness_type, f.wtnss_name, f.wtnss_ph_no, f.wtnss_email_id, f.wtnss_addrss, f.created_by, f.created_on, f.attachment, y.fullname FROM leg_crt_witness_dtls AS f INNER JOIN `mstr_emp` AS y ON f.`created_by` = y.`id` LEFT JOIN leg_witness_type AS m ON f.wtnss_type = m.id WHERE f.wtnss_dtls_id = $id";
                $result1 = mysqli_query($con, $query);
                if ($result1 && mysqli_num_rows($result1) > 0) {
                ?>
                    <thead>
                        <tr>
                            <th>Sl.NO</th>
                            <th>Witness Type</th>
                            <th>Witness Name</th>
                            <th>Phone Number</th>
                            <th>Email Id</th>
                            <th>Address</th>
                            <th>Created By</th>
                            <th>Created On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sl = 1;
                        while ($wtnssrow = mysqli_fetch_object($result1)) { ?>
                            <tr>
                                <td><?php echo $sl++; ?></td>
                                <td><?php echo (!empty($wtnssrow->witness_type)) ? $wtnssrow->witness_type : 'Not Available'; ?></td>
                                <td><?php echo (!empty($wtnssrow->wtnss_name)) ? $wtnssrow->wtnss_name : 'Not Available'; ?></td>
                                <td><?php echo (!empty($wtnssrow->wtnss_ph_no)) ? $wtnssrow->wtnss_ph_no : 'Not Available'; ?></td>
                                <td><?php echo (!empty($wtnssrow->wtnss_email_id)) ? $wtnssrow->wtnss_email_id : 'Not Available'; ?></td>
                                <td><?php echo (!empty($wtnssrow->wtnss_addrss)) ? $wtnssrow->wtnss_addrss : 'Not Available'; ?></td>
                                <td><?php echo (!empty(getAllemployeedetails($con, $wtnssrow->created_by, true))) ? getAllemployeedetails($con, $wtnssrow->created_by, true) : 'Not Available'; ?></td>
                                <td>
                                    <?php
                                    echo (!empty($wtnssrow->created_on) && $wtnssrow->created_on != '0000-00-00 00:00:00')
                                        ? date('d-m-Y H:i:s', strtotime($wtnssrow->created_on))
                                        : 'Not Available';
                                    ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                <?php
                } else {
                    echo '<p class="text-center">No witness details found.</p>';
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
$mpdf->Output('view_witness_dtls.pdf', 'D');
exit;
?>