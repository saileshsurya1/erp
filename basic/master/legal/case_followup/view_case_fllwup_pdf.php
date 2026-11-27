<?php
ob_start();
require_once('../../../auth.php');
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
<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <div class="section-title align-center">View Case Follow-up Details</div>
            <table class="details-table">
                <?php
                $sessionid = $_SESSION['ERP_SESS_ID'];
                $id = $_GET['id'];

                $result = mysqli_query($con, "SELECT x.*, t.case_type, m.fullname, s.court_type, l.lawyer_name, p.sname, a.party_name, a.respn_prsn, a.crt_phone_no, a.crt_addrss AS prtyaddrss, a.crt_email_id AS prtymailid, b.party_type, c.dependent, c.depdant_name, c.phone_no, c.crt_email_id, c.crt_addrss, d.court_name, e.dtls_name, e.descript, f.wtnss_type AS wtnsstp, m2.id AS witness_id, m2.witness_type, f.wtnss_name, f.wtnss_ph_no, f.wtnss_email_id, f.wtnss_addrss, f.created_by, f.created_on as createdOn, x.created_on, f.attachment, y.fullname AS witness_creator FROM `leg_create_case_dtl` x LEFT JOIN `leg_case_type` t ON x.`case_typ_id` = t.`id` LEFT JOIN `leg_court_type` s ON x.`court_id` = s.`id` LEFT JOIN `leg_create_lawyer` l ON x.`assign_lawyer_id` = l.`id` LEFT JOIN `mstr_emp` m ON x.`created_by` = m.`id` LEFT JOIN `prj_state` p ON x.`state_id` = p.`id` LEFT JOIN `leg_create_court` d ON x.`court_id` = d.`id` AND d.`status` ='1' LEFT JOIN `leg_create_case_party` a ON a.`create_ref_id` = x.`id` LEFT JOIN `leg_create_party` h ON a.party_id = h.id LEFT JOIN `leg_party_type` b ON h.prty_type = b.id LEFT JOIN `leg_depend_dtl` c ON c.`create_ref_id` = x.`id` LEFT JOIN `leg_dtls_desc` e ON e.`create_ref_id` = x.`id` LEFT JOIN `leg_crt_witness` g ON g.`cs_no` = x.`id` AND g.status = '1' LEFT JOIN `leg_crt_witness_dtls` f ON f.`wtnss_dtls_id` = g.`id` LEFT JOIN `mstr_emp` y ON f.`created_by` = y.`id` LEFT JOIN `leg_witness_type` m2 ON f.wtnss_type = m2.id LEFT JOIN `leg_case_followup_dtls` k ON x.`id` = k.`cs_fllwup_no` WHERE x.`id` = '$id'");
                $fetch = mysqli_fetch_object($result);
                $main_fetch = $fetch;
                $getDate = function ($dt) use ($con) {
                    return (!empty($dt)) ? date(getdateformat($con), strtotime($dt)) : 'Not Available';
                };
                $dt = $fetch->created_on;
                $datefomat = getdateformat($con);
                $dts = date($datefomat, strtotime($dt));
                $dtntm = explode(" ", $dt);
                ?>
                <tr>
                    <th class="cs_dtls" colspan="4">Case Details:</th>
                </tr>
                <tr>
                    <td><strong>Case No: <strong><?php echo (!empty($fetch->case_no)) ? $fetch->case_no : 'Not Available'; ?></td>
                    <td><strong>Case Id: <strong><?php echo (!empty($fetch->case_id)) ? $fetch->case_id : 'Not Available'; ?></td>
                    <td><strong>Registration Date:<strong>
                                <?php
                                echo (!empty($fetch->regd_date) && $fetch->regd_date != '0000-00-00')
                                    ? date('d-m-Y', strtotime($fetch->regd_date))
                                    : 'Not Available';
                                ?>
                    </td>
                    <td><strong>Case Year:<strong> <?php echo (!empty($fetch->case_year)) ? $fetch->case_year : 'Not Available'; ?></td>
                </tr>
                <tr>
                    <td><strong>Case Type:<strong> <?php echo (!empty($fetch->case_type)) ? $fetch->case_type : 'Not Available'; ?></td>
                    <td><strong>Section Name:<strong> <?php echo (!empty($fetch->section_name)) ? $fetch->section_name : 'Not Available'; ?></td>
                    <td><strong>State Name:<strong> <?php echo (!empty($fetch->sname)) ? $fetch->sname : 'Not Available'; ?></td>
                    <td><strong>Court:<strong><?php echo (!empty($fetch->court_name)) ? $fetch->court_name : 'Not Available'; ?></td>
                </tr>
                <tr>
                    <td><strong>Assign Lawyer:<strong> <?php echo (!empty($fetch->lawyer_name)) ? $fetch->lawyer_name : 'Not Available'; ?></td>
                    <td><strong>Pationer Id:<strong> <?php echo (!empty($fetch->petner_id)) ? $fetch->petner_id : 'Not Available'; ?></td>
                    <td><strong>Pationer Name:<strong> <?php echo (!empty($fetch->petner_name)) ? $fetch->petner_name : 'Not Available'; ?></td>
                    <td><strong>1st Hearing Date:<strong>
                                <?php
                                $dth = $fetch->hearing_date;
                                $dateformat = getdateformat($con);
                                $dthrng = $dth && strtotime($dth) ? date($dateformat, strtotime($dth)) : "Not Available";
                                echo $dthrng;
                                ?>
                    </td>
                </tr>
                <tr>
                    <td><strong>Created By:<strong> <?php echo (!empty(getAllemployeedetails($con, $fetch->created_by, true))) ? getAllemployeedetails($con, $fetch->created_by, true) : 'Not Available'; ?></td>
                    <td><strong>Created On:<strong>
                        <?php
                        $dt = $fetch->created_on;
                        $datefomat = getdateformat($con); //D-M-Y
                        $dts = date($datefomat, strtotime($dt));
                        $dtntm = explode(" ", $dt);
                        echo $dts . " " . $dtntm[1];
                        ?>
                    </td>
                </tr>
                <tr>
                    <th class="prty_dtls" colspan="4">Responsible Parties:</th>
                </tr>
                <?php
                // Reset pointer to start reading result again
                mysqli_data_seek($result, 0);
                
                // Arrays to hold multiple values
                $partyNames = [];
                $partyTypes = [];
                $responsiblePersons = [];
                $partyPhones = [];
                $partyEmails = [];
                $partyAddresses = [];
                
                // Collect all party details
                while ($row = mysqli_fetch_assoc($result)) {
                    if (!empty($row['party_name'])) $partyNames[] = $row['party_name'];
                    if (!empty($row['party_type'])) $partyTypes[] = $row['party_type'];
                    if (!empty($row['respn_prsn'])) $responsiblePersons[] = $row['respn_prsn'];
                    if (!empty($row['crt_phone_no'])) $partyPhones[] = $row['crt_phone_no'];
                    if (!empty($row['crt_email_id'])) $partyEmails[] = $row['crt_email_id'];
                    if (!empty($row['prtyaddrss'])) $partyAddresses[] = $row['prtyaddrss'];
                }
                
                // Remove duplicates
                $partyNames = array_unique($partyNames);
                $partyTypes = array_unique($partyTypes);
                $responsiblePersons = array_unique($responsiblePersons);
                $partyPhones = array_unique($partyPhones);
                $partyEmails = array_unique($partyEmails);
                $partyAddresses = array_unique($partyAddresses);
                ?>
                
                <tr>
                    <td><strong>Party Name:<strong> <?php echo !empty($partyNames) ? implode(', ', $partyNames) : 'Not Available'; ?></td>
                    <td><strong>Party Type:<strong> <?php echo !empty($partyTypes) ? implode(', ', $partyTypes) : 'Not Available'; ?></td>
                    <td><strong>Responsible Person:<strong> <?php echo !empty($responsiblePersons) ? implode(', ', $responsiblePersons) : 'Not Available'; ?></td>
                    <td><strong>Party Phone Number:<strong> <?php echo !empty($partyPhones) ? implode(', ', $partyPhones) : 'Not Available'; ?></td>
                </tr>
                <tr>
                    <td><strong>Party Email Id:<strong> <?php echo !empty($partyEmails) ? implode(', ', $partyEmails) : 'Not Available'; ?></td>
                    <td colspan="3"><strong>Party Address:<strong> <?php echo !empty($partyAddresses) ? implode('; ', $partyAddresses) : 'Not Available'; ?></td>
                </tr>


                <br>
                <tr>
                    <th class="wtnss_dtls" colspan="4">Witness Details:</th>
                </tr>
                <?php
                $sl = 1;
                $witnessNames = [];
                $witnessTypes = [];
                $phoneNumbers = [];
                $emailIds = [];
                $addresses = [];
                
                // ✅ Reset pointer before starting this loop
                mysqli_data_seek($result, 0);
                
                while ($fetch = mysqli_fetch_object($result)) {
                    if (!empty($fetch->wtnss_name)) $witnessNames[] = $fetch->wtnss_name;
                    if (!empty($fetch->witness_type)) $witnessTypes[] = $fetch->witness_type;
                    if (!empty($fetch->wtnss_ph_no)) $phoneNumbers[] = $fetch->wtnss_ph_no;
                    if (!empty($fetch->wtnss_email_id)) $emailIds[] = $fetch->wtnss_email_id;
                    if (!empty($fetch->wtnss_addrss)) $addresses[] = $fetch->wtnss_addrss;
                }
                
                $witnessNames = array_unique($witnessNames);
                $witnessTypes = array_unique($witnessTypes);
                $phoneNumbers = array_unique($phoneNumbers);
                $emailIds = array_unique($emailIds);
                $addresses = array_unique($addresses);
                ?>
                <tr>
                    <td><strong>Witness Name:</strong> <?php echo !empty($witnessNames) ? implode(', ', $witnessNames) : 'Not Available'; ?></td>
                    <td><strong>Witness Type:</strong> <?php echo !empty($witnessTypes) ? implode(', ', $witnessTypes) : 'Not Available'; ?></td>
                    <td><strong>Phone Number:</strong> <?php echo !empty($phoneNumbers) ? implode(', ', $phoneNumbers) : 'Not Available'; ?></td>
                    <td><strong>Email Id:</strong> <?php echo !empty($emailIds) ? implode(', ', $emailIds) : 'Not Available'; ?></td>
                </tr>
                <tr>
                    <td colspan="4"><strong>Address:</strong> <?php echo !empty($addresses) ? implode('; ', $addresses) : 'Address Not Available'; ?></td>
                </tr>

                <br>
                <tr>
                    <th class="dpnd_dtls" colspan="4">Dependent Details:</th>
                </tr>
                <?php
                // Initialize empty arrays to store multiple values
                $dependents = [];
                $names = [];
                $phones = [];
                $emails = [];
                $addresses = [];

                // Fetch all dependent details and group them
                mysqli_data_seek($result, 0);
                while ($fetch = mysqli_fetch_assoc($result)) {
                    $dependents[] = $fetch['dependent'];
                    $names[] = $fetch['depdant_name'];
                    $phones[] = $fetch['phone_no'];
                    $emails[] = $fetch['crt_email_id'];
                    $addresses[] = $fetch['crt_addrss'];
                }
                // Check if there are dependents
                if (!empty($dependents)) {
                ?>
                    <tr>
                        <td><strong>Dependent:<strong> <?php echo htmlspecialchars(implode(', ', array_unique($dependents))); ?></td>
                        <td><strong>Name:<strong> <?php echo htmlspecialchars(implode(', ', array_unique($names))); ?></td>
                        <td><strong>Phone no.:<strong> <?php echo htmlspecialchars(implode(', ', array_unique($phones))); ?></td>
                        <td><strong>Email Id:<strong> <?php echo htmlspecialchars(implode(', ', array_unique($emails))); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Address:<strong> <?php echo htmlspecialchars(implode(', ', array_unique($addresses))); ?></td>
                    </tr>
                <?php
                } else {
                    echo "<div class='col-lg-12'><p>No dependents found.</p></div>";
                }
                ?>
                <tr>
                    <th class="other_dtls" colspan="4">Other Details:</th>
                </tr>
                <tr>
                    <td>
                        <strong>Details Name:</strong><?php echo (!empty($main_fetch->dtls_name)) ? htmlspecialchars($main_fetch->dtls_name) : 'Not Available'; ?>
                    </td>
                    <td>
                        <strong>Descriptions:</strong><?php echo (!empty($main_fetch->descript)) ? htmlspecialchars($main_fetch->descript) : 'Not Available'; ?>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>
<?php

$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$stylesheet = '<style>
    body {
        font-size: 25px;
    }
    table {
        border-collapse: collapse;
        width: 100%;
        font-size: 12px;
    }
    th, td {
        border: 1px solid black;
        padding: 4px;
    }
    th {
        background-color: #f9f9f9;
        font-size: 13px;
    }
    .section-title {
        background-color: #f5f5f5;
        padding: 8px 10px;
        font-weight: bold;
        border: 1px solid #ddd;
        margin-top: 10px;
        font-size: 20px;
        text-align: center;
    }
</style>';


$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('view_follow-up_dtls.pdf', 'D');
exit;

?>