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

    .case-desc {
        word-wrap: break-word;
        white-space: pre-wrap;
        max-width: 300px;
        /* adjust as needed */
        text-align: justify;
    }

    .case-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .sub-heading {
        font-size: 16px;
        font-weight: bold;
        margin-top: 15px;
        border-bottom: 1px solid #000;
        /* underline */
        display: inline-block;
        padding-bottom: 3px;
        text-align: left;
    }
</style>

<div>
    <div>
        <div>
            <?php
            $id = $_GET['id'];
            $sql = "SELECT x.*, t.case_type, m.fullname, s.court_name, l.lawyer_name, p.sname, party.party_name, party.party_type, party.respn_prsn, party.crt_phone_no, party.crt_email_id, party.crt_addrss, dep.dependent, dep.depdant_name, dep.phone_no, dep.dpnd_mail, dep.dpnd_addrss, oth.dtls_name, oth.descript FROM leg_create_case_dtl x LEFT JOIN leg_case_type t ON x.case_typ_id = t.id LEFT JOIN leg_create_court s ON x.court_id = s.id LEFT JOIN leg_create_lawyer l ON x.assign_lawyer_id = l.id LEFT JOIN mstr_emp m ON x.created_by = m.id LEFT JOIN prj_state p ON x.state_id = p.id LEFT JOIN (SELECT create_ref_id, GROUP_CONCAT(party_name SEPARATOR ', ') AS party_name, GROUP_CONCAT(party_type SEPARATOR ', ') AS party_type, GROUP_CONCAT(respn_prsn SEPARATOR ', ') AS respn_prsn, GROUP_CONCAT(crt_phone_no SEPARATOR ', ') AS crt_phone_no, GROUP_CONCAT(crt_email_id SEPARATOR ', ') AS crt_email_id, GROUP_CONCAT(crt_addrss SEPARATOR ', ') AS crt_addrss FROM leg_create_case_party GROUP BY create_ref_id) AS party ON party.create_ref_id = x.id LEFT JOIN (SELECT create_ref_id, GROUP_CONCAT(dependent SEPARATOR ', ') AS dependent, GROUP_CONCAT(depdant_name SEPARATOR ', ') AS depdant_name, GROUP_CONCAT(phone_no SEPARATOR ', ') AS phone_no, GROUP_CONCAT(crt_email_id SEPARATOR ', ') AS dpnd_mail, GROUP_CONCAT(crt_addrss SEPARATOR ', ') AS dpnd_addrss FROM leg_depend_dtl GROUP BY create_ref_id) AS dep ON dep.create_ref_id = x.id LEFT JOIN (SELECT create_ref_id, GROUP_CONCAT(dtls_name SEPARATOR ', ') AS dtls_name, GROUP_CONCAT(descript SEPARATOR ', ') AS descript FROM leg_dtls_desc GROUP BY create_ref_id) AS oth ON oth.create_ref_id = x.id WHERE x.id = '$id'";
            $result = mysqli_query($con, $sql);
            $row = mysqli_fetch_object($result);
            ?>
            <table width="100%">
                <tr>
                    <td align="center" style="font-size:18px; font-weight:bold; padding:6px 0;">
                        <strong>View Create Case Details</strong>
                    </td>
                </tr>
            </table>
            <table class="case-table">
                <tr>
                    <th class="sub-heading" colspan="4">Case Details:</th>
                </tr>
                <tr>
                    <td><strong>Case No:</strong> <?php echo (!empty($row->case_no)) ? $row->case_no : 'Not Available'; ?></td>
                    <td><strong>Case Id:</strong> <?php echo (!empty($row->case_id)) ? $row->case_id : 'Not Available'; ?></td>
                    <td><strong>Registration Date:</strong>
                        <?php
                        echo (!empty($row->regd_date) && $row->regd_date != '0000-00-00')
                            ? date('d-m-Y', strtotime($row->regd_date))
                            : 'Not Available';
                        ?>
                    </td>
                    <td><strong>Case Type:</strong> <?php echo (!empty($row->case_type)) ? $row->case_type : 'Not Available'; ?></td>
                </tr>
                <tr>
                    <td><strong>Case Year:</strong> <?php echo (!empty($row->case_year)) ? $row->case_year : 'Not Available'; ?></td>
                    <td><strong>Section Name:</strong> <?php echo (!empty($row->section_name)) ? $row->section_name : 'Not Available'; ?></td>
                    <td><strong>State Name:</strong> <?php echo (!empty($row->sname)) ? $row->sname : 'Not Available'; ?></td>
                    <td><strong>Court:</strong> <?php echo (!empty($row->court_name)) ? $row->court_name : 'Not Available'; ?></td>
                </tr>
                <tr>
                    <td><strong>Pationer Id:</strong> <?php echo (!empty($row->petner_id)) ? $row->petner_id : 'Not Available'; ?></td>
                    <td><strong>Pationer Name:</strong> <?php echo (!empty($row->petner_name)) ? $row->petner_name : 'Not Available'; ?></td>
                    <td><strong>Assign Lawyer:</strong> <?php echo (!empty($row->lawyer_name)) ? $row->lawyer_name : 'Not Available'; ?></td>
                    <td><strong>1st Hearing Date:</strong>
                        <?php
                        echo (!empty($row->hearing_date) && $row->hearing_date != '0000-00-00')
                            ? date('d-m-Y', strtotime($row->hearing_date))
                            : 'Not Available';
                        ?>
                    </td>
                </tr>
                <tr>
                    <td><strong>Created By:</strong> <?php echo (!empty(getAllemployeedetails($con, $row->created_by, true))) ? getAllemployeedetails($con, $row->created_by, true) : 'Not Available'; ?></td>
                    <td><strong>Created On:</strong> <?php echo (!empty(date('d-m-Y H:i:s A', strtotime($row->created_on)))) ? date('d-m-Y H:i:s A', strtotime($row->created_on)) : 'Not Available'; ?></td>
                    <td><strong>Remark:</strong> <?php echo (!empty($row->remark)) ? $row->remark : 'Not Available'; ?></td>    
                </tr>
                <tr>
                    <td colspan="6" class="case-desc"><strong>Description:</strong></td>
                </tr>
                <tr>
                    <td colspan="6" class="desc-text">
                        <?php echo nl2br(htmlspecialchars($row->case_desc)); ?>
                    </td>
                </tr>
                <br>
                <tr>
                    <th class="sub-heading" colspan="4">Party Details:</th>
                </tr>
                <tr>
                    <td><strong>Party Name:</strong> <?= $row->party_name ?: 'Not Available'; ?></td>
                    <td><strong>Party Type:</strong> <?= $row->party_type ?: 'Not Available'; ?></td>
                    <td><strong>Responsible Person:</strong> <?= $row->respn_prsn ?: 'Not Available'; ?></td>
                    <td><strong>Phone:</strong> <?= $row->crt_phone_no ?: 'Not Available'; ?></td>
                </tr>
                <tr>
                    <td><strong>Email:</strong> <?= $row->crt_email_id ?: 'Not Available'; ?></td>
                    <td colspan="3"><strong>Address:</strong> <?= $row->crt_addrss ?: 'Not Available'; ?></td>
                </tr>

                <tr>
                    <th class="sub-heading" colspan="4">Dependent Details:</th>
                </tr>
                <tr>
                    <td><strong>Dependent:</strong> <?= $row->dependent ?: 'Not Available'; ?></td>
                    <td><strong>Name:</strong> <?= $row->depdant_name ?: 'Not Available'; ?></td>
                    <td><strong>Phone:</strong> <?= $row->phone_no ?: 'Not Available'; ?></td>
                    <td><strong>Email:</strong> <?= $row->dpnd_mail ?: 'Not Available'; ?></td>
                </tr>
                <tr>
                    <td colspan="4"><strong>Address:</strong> <?= $row->dpnd_addrss ?: 'Not Available'; ?></td>
                </tr>

                <tr>
                    <th class="sub-heading" colspan="4">Other Details:</th>
                </tr>
                <tr>
                    <td><strong>Details Name:</strong> <?= $row->dtls_name ?: 'Not Available'; ?></td>
                    <td colspan="3"><strong>Description:</strong> <?= $row->descript ?: 'Not Available'; ?></td>
                </tr>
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
$mpdf->Output('view_crt_case_dtls.pdf', 'D');
exit;
?>