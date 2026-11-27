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
        <h2 colspan="4" align="center">View Create Party</h2>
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
    .sbhdng{
        text-align: left;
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

                $sql_fetch = mysqli_query($con, "SELECT x.*,pt.party_type AS party_type_name,emp.fullname AS created_by_name,sub.subtypenm AS creditor_type_name,supp.supplier_name,vend.vendor_name,trans.transport_person,cred.prmcontact FROM leg_create_party x LEFT JOIN leg_party_type pt ON pt.id = x.prty_type LEFT JOIN mstr_emp emp ON emp.id = x.created_by LEFT JOIN fin_grouping_subtype sub ON sub.id = x.creditor_type LEFT JOIN prj_supplier supp ON supp.id = x.creditor_name LEFT JOIN prj_vendor vend ON vend.id = x.creditor_name LEFT JOIN prj_transport trans ON trans.id = x.creditor_name LEFT JOIN prj_creditor cred ON cred.id = x.creditor_name WHERE x.id = $id");

                if ($fetch = mysqli_fetch_object($sql_fetch)) {
                    $dt = $fetch->created_on;
                    $formattedDate = date("d-m-Y H:i:s", strtotime($dt));
                ?>
                    <thead>
                        <tr>
                            <th colspan="4" style="text-align: center;">SURYA INTERNATIONAL ENTERPRISE PRIVATE LIMITED</th>
                        </tr>
                        <tr>
                            <th class="sbhdng" colspan="4">Basic:</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Party Type:</strong> <?php echo htmlspecialchars($fetch->party_type_name); ?></td>
                            <td><strong>Party Name:</strong> <?php echo htmlspecialchars($fetch->party_name); ?></td>
                            <td><strong>Responsible Person:</strong> <?php echo htmlspecialchars($fetch->rspnsble_prsn); ?></td>
                            <td><strong>Govt. Id No.:</strong> <?php echo htmlspecialchars($fetch->gvtId_no); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Phone Number:</strong> <?php echo htmlspecialchars($fetch->phone_no); ?></td>
                            <td><strong>Email Id:</strong> <?php echo htmlspecialchars($fetch->prty_email_id); ?></td>
                            <td><strong>Address:</strong> <?php echo htmlspecialchars($fetch->prty_addrss); ?></td>
                            <td><strong>Party Description:</strong> <?php echo htmlspecialchars($fetch->prty_dscrption); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Created By:</strong> <?php echo htmlspecialchars(getAllemployeedetails($con, $fetch->created_by, true)); ?></td>
                            <td><strong>Created On:</strong> <?php echo $formattedDate; ?></td>
                            <td><strong>Is he our exiting party:</strong> <?php echo htmlspecialchars($fetch->existing_prty); ?></td>
                            <td><strong>Creditor Type:</strong> <?php echo htmlspecialchars($fetch->creditor_type_name ?: 'Not Available'); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Creditor Name:</strong>
                                <?php
                                $crdtr_type = $fetch->creditor_type_name;
                                if ($crdtr_type == 'MATERIAL SUPPLIER') {
                                    echo $fetch->supplier_name ?: 'Not Available';
                                } elseif ($crdtr_type == 'WORK VENDOR') {
                                    echo $fetch->vendor_name ?: 'Not Available';
                                } elseif ($crdtr_type == 'TRANSPORTER') {
                                    echo $fetch->transport_person ?: 'Not Available';
                                } else {
                                    echo $fetch->prmcontact ?: 'Not Available';
                                }
                                ?>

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
$mpdf->Output('All_Party_type.pdf', 'D');
exit;
?>