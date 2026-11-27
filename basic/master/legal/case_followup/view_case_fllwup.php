<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');

$id = $_GET['id'];

$query = mysqli_query($con, "SELECT x.*, x.`created_by` AS crtby, t.case_type, m.fullname, s.court_type, l.lawyer_name, p.sname, d.court_name, k.`id` AS fllwpid FROM leg_create_case_dtl x LEFT JOIN leg_case_type t ON x.`case_typ_id` = t.`id` LEFT JOIN leg_court_type s ON x.`court_id` = s.`id` LEFT JOIN leg_create_lawyer l ON x.`assign_lawyer_id` = l.`id` LEFT JOIN mstr_emp m ON x.`created_by` = m.`id` LEFT JOIN prj_state p ON x.`state_id` = p.`id` LEFT JOIN leg_create_court d ON x.`court_id` = d.`id` AND d.`status` ='1' LEFT JOIN leg_case_followup_dtls k ON x.`id` = k.`cs_fllwup_no` WHERE x.`id` = '$id'");
$fetchp = mysqli_fetch_object($query);
?>

<title>View Case Follow-up Details: Suryam Group</title>
<style>
    .container .row {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-start;
        max-width: 600px;
    }

    .fllwup-date-btn {
        width: 80px;
        height: 30px;
        font-size: 12px;
        font-weight: bold;
        border-radius: 3px;
        text-align: center;
        margin: 2px;
        padding: 2px;
    }

    .imgDiv {

        flex-wrap: wrap;
        /* Allows wrapping if there are too many images */
        gap: 10px;
        /* Space between images */
        align-items: center;
        /* Aligns images properly */
    }
</style>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="panel tabbed-panel panel-success">
            <div class="clearfix panel-heading px-2">
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12"></div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <h4 class="fw-bolder m-0 pt-1 text-center">View Case Follow-up Details</h4>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="float:right;">
                    <div class="list_icon text-right">
                        <a onclick="downloadexcel(<?php echo $id; ?>)" class="btn btn-social-icon" data-toggle="tooltip" title="Download Excel">
                            <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/basic/master/legal/case_followup/view_case_fllwup_pdf.php?id=<?php echo $id ?>" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF">
                            <i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i>
                        </a>
                        <a href="<?php echo isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '#'; ?>">
                            <i class="fa-solid fa-square-left fa-2xl"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-12">
                        <h5 class="fw-bolder border-bottom">Case Details:</h5>
                        <div class="form-row">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="serial"><strong>Case No :</strong></label>
                                    <?php echo !empty($fetchp->case_no) ? htmlspecialchars($fetchp->case_no) : "Not Available"; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Case Id :</label>
                                    <?php echo !empty($fetchp->case_id) ? htmlspecialchars($fetchp->case_id) : "Not Available"; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Registration Date :</label>
                                    <?php
                                    $rgdt = $fetchp->regd_date;
                                    $dateformat = getdateformat($con);
                                    $rgddt = $rgdt && strtotime($rgdt) ? date($dateformat, strtotime($rgdt)) : "Not Available";
                                    echo $rgddt;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Case Year :</label>
                                    <?php echo !empty($fetchp->case_year) ? htmlspecialchars($fetchp->case_year) : "Not Available"; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Case Type :</label>
                                    <?php echo !empty($fetchp->case_type) ? htmlspecialchars($fetchp->case_type) : "Not Available"; ?>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Section Name :</label>
                                    <?php echo !empty($fetchp->section_name) ? htmlspecialchars($fetchp->section_name) : "Not Available"; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>State Name :</label>
                                    <?php echo !empty($fetchp->sname) ? htmlspecialchars($fetchp->sname) : "Not Available"; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Court:</label>
                                    <?php echo !empty($fetchp->court_name) ? htmlspecialchars($fetchp->court_name) : "Not Available"; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Assign Lawyer:</label>
                                    <?php echo !empty($fetchp->lawyer_name) ? htmlspecialchars($fetchp->lawyer_name) : "Not Available"; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Pationer Id :</label>
                                    <?php echo !empty($fetchp->petner_id) ? htmlspecialchars($fetchp->petner_id) : "Not Available"; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Pationer Name :</label>
                                    <?php echo !empty($fetchp->petner_name) ? htmlspecialchars($fetchp->petner_name) : "Not Available"; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>1st Hearing Date :</label>
                                    <?php
                                    $dth = $fetchp->hearing_date;
                                    $dateformat = getdateformat($con);
                                    $dthrng = $dth && strtotime($dth) ? date($dateformat, strtotime($dth)) : "Not Available";
                                    echo $dthrng;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Created By :</strong></label>
                                    <?php echo !empty(getAllemployeedetails($con, $fetchp->created_by, true)) ? htmlspecialchars(getAllemployeedetails($con, $fetchp->created_by, true)) : "Not Available"; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Created On :</label>
                                    <?php
                                    $dt = $fetchp->created_on;
                                    $datefomat = getdateformat($con); //D-M-Y
                                    $dts = date($datefomat, strtotime($dt));
                                    $dtntm = explode(" ", $dt);
                                    echo $dts . " " . $dtntm[1];
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Attachment:</label>
                                    <div class="form-group mb-0 imgDiv">
                                        <?php
                                        $supported_image = array('gif', 'jpg', 'jpeg', 'png');
                                        $src_file_name = $fetchp->atch_file;
                                        $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                        if (in_array($ext, $supported_image)) {
                                            echo '<div class="form-group mb-0 imgDiv"><img src="../create_case/fin_attach/' . $fetchp->atch_file . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                                        } else {
                                            echo '<a href="../create_case/fin_attach/' . $fetchp->atch_file . '" target="_blank" style="color:blue">' . basename($fetchp->atch_file) . '</a>';
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <h5 class="fw-bolder border-bottom">Responsible Parties:</h5>
                        <div class="form-row">
                            <?php
                            $partyQuery = mysqli_query($con, "SELECT h.party_name, c.party_type AS party_type_name, h.rspnsble_prsn, h.phone_no, h.prty_email_id, h.prty_addrss FROM leg_create_case_party a LEFT JOIN leg_create_party h ON a.party_id = h.id LEFT JOIN leg_party_type c ON h.prty_type = c.id WHERE a.create_ref_id = '$id'");
                        
                            $partyNames = [];
                            $partyTypes = [];
                            $responsiblePersons = [];
                            $phones = [];
                            $emails = [];
                            $addresses = [];

                            while ($party = mysqli_fetch_assoc($partyQuery)) {
                                if (!empty($party['party_name'])) $partyNames[] = $party['party_name'];
                                if (!empty($party['party_type_name'])) $partyTypes[] = $party['party_type_name'];
                                if (!empty($party['rspnsble_prsn'])) $responsiblePersons[] = $party['rspnsble_prsn'];
                                if (!empty($party['phone_no'])) $phones[] = $party['phone_no'];
                                if (!empty($party['prty_email_id'])) $emails[] = $party['prty_email_id'];
                                if (!empty($party['prty_addrss'])) $addresses[] = $party['prty_addrss'];
                            }

                            $partyNameStr = !empty($partyNames) ? implode(', ', $partyNames) : 'Not Available';
                            $partyTypeStr = !empty($partyTypes) ? implode(', ', $partyTypes) : 'Not Available';
                            $responsibleStr = !empty($responsiblePersons) ? implode(', ', $responsiblePersons) : 'Not Available';
                            $phoneStr = !empty($phones) ? implode(', ', $phones) : 'Not Available';
                            $emailStr = !empty($emails) ? implode(', ', $emails) : 'Not Available';
                            $addressStr = !empty($addresses) ? implode(', ', $addresses) : 'Not Available';

                            ?>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Party Name :</label>
                                    <?php echo htmlspecialchars($partyNameStr); ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Party Type :</label>
                                    <?php echo htmlspecialchars($partyTypeStr); ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Responsible Person :</label>
                                    <?php echo htmlspecialchars($responsibleStr); ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Phone No. :</label>
                                    <?php echo htmlspecialchars($phoneStr); ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Email Id :</label>
                                    <?php echo htmlspecialchars($emailStr); ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Address :</label>
                                    <?php echo htmlspecialchars($addressStr); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <h5 class="fw-bolder border-bottom">Witness Details:</h5>
                        <div class="form-row">
                            <?php
                            $witnessQry = mysqli_query($con, "SELECT f.wtnss_name, f.wtnss_ph_no, f.wtnss_email_id, f.wtnss_addrss, f.attachment, m2.witness_type FROM leg_crt_witness g LEFT JOIN leg_crt_witness_dtls f ON f.wtnss_dtls_id = g.id LEFT JOIN leg_witness_type m2 ON f.wtnss_type = m2.id WHERE g.status = '1' AND g.cs_no = '$id' ");

                            $witnessNames = [];
                            $witnessTypes = [];
                            $phoneNumbers = [];
                            $emailIds = [];
                            $addresses = [];
                            $attachments = [];

                            if (mysqli_num_rows($witnessQry) > 0) {
                                while ($wrow = mysqli_fetch_object($witnessQry)) {
                                    if (!empty($wrow->wtnss_name)) $witnessNames[] = $wrow->wtnss_name;
                                    if (!empty($wrow->witness_type)) $witnessTypes[] = $wrow->witness_type;
                                    if (!empty($wrow->wtnss_ph_no)) $phoneNumbers[] = $wrow->wtnss_ph_no;
                                    if (!empty($wrow->wtnss_email_id)) $emailIds[] = $wrow->wtnss_email_id;
                                    if (!empty($wrow->wtnss_addrss)) $addresses[] = $wrow->wtnss_addrss;
                                    if (!empty($wrow->attachment)) $attachments[] = $wrow->attachment;
                                }
                            }

                            $witnessNamesStr = !empty($witnessNames) ? implode(', ', $witnessNames) : 'Not Available';
                            $witnessTypesStr = !empty($witnessTypes) ? implode(', ', $witnessTypes) : 'Not Available';
                            $phoneNumbersStr = !empty($phoneNumbers) ? implode(', ', $phoneNumbers) : 'Not Available';
                            $emailIdsStr = !empty($emailIds) ? implode(', ', $emailIds) : 'Not Available';
                            $addressesStr = !empty($addresses) ? implode(', ', $addresses) : 'Address Not Available';

                            $attachmentDisplays = [];
                            $supported_image = ['gif', 'jpg', 'jpeg', 'png'];

                            foreach ($attachments as $attachment) {
                                $attachment = trim($attachment);
                                $ext = strtolower(pathinfo($attachment, PATHINFO_EXTENSION));

                                if (in_array($ext, $supported_image)) {
                                    $attachmentDisplays[] = '
                                    <img src="../../legal/wtnss_uploads/' . htmlspecialchars($attachment) . '" 
                                        class="thumbnail"
                                        alt="Attachment Image"
                                        width="150" height="100"
                                        style="margin:5px; border:1px solid #ccc; border-radius:5px;">
                                ';
                                } else {
                                    $attachmentDisplays[] = '
                                    <a href="../../legal/wtnss_uploads/' . htmlspecialchars($attachment) . '" 
                                    target="_blank"
                                    style="color:blue; text-decoration:underline;">' . htmlspecialchars(basename($attachment)) . '</a>
                                ';
                                }
                            }

                            $attachmentDisplayStr = !empty($attachmentDisplays)
                                ? implode('<br>', $attachmentDisplays)
                                : 'No Attachments to Show';
                            ?>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Witness Name:</label>
                                    <p><?php echo $witnessNamesStr; ?></p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Witness Type:</label>
                                    <p><?php echo htmlspecialchars($witnessTypesStr); ?></p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Phone Number:</label>
                                    <p><?php echo htmlspecialchars($phoneNumbersStr); ?></p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Email ID:</label>
                                    <p><?php echo htmlspecialchars($emailIdsStr); ?></p>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Address:</label>
                                    <p><?php echo htmlspecialchars($addressesStr); ?></p>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="form-group imgDiv">
                                    <label><strong>Attachment:</strong></label>
                                    <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                                        <?php echo $attachmentDisplayStr; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <h5 class="fw-bolder border-bottom">Dependent Details:</h5>
                        <div class="form-row">
                            <?php
                            $dep_query = mysqli_query($con, " SELECT `dependent`, `depdant_name`, `phone_no`, `crt_email_id`, `crt_addrss` FROM `leg_depend_dtl` WHERE `create_ref_id` = '$id'");

                            $dependents = [];
                            $names = [];
                            $phones = [];
                            $emails = [];
                            $addresses = [];

                            while ($row = mysqli_fetch_assoc($dep_query)) {
                                if (!empty($row['dependent'])) $dependents[] = $row['dependent'];
                                if (!empty($row['depdant_name'])) $names[] = $row['depdant_name'];
                                if (!empty($row['phone_no'])) $phones[] = $row['phone_no'];
                                if (!empty($row['crt_email_id'])) $emails[] = $row['crt_email_id'];
                                if (!empty($row['crt_addrss'])) $addresses[] = $row['crt_addrss'];
                            }

                            if (!empty($dependents) || !empty($names) || !empty($phones) || !empty($emails) || !empty($addresses)) {
                            ?>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Dependent :</label>
                                        <?php echo htmlspecialchars(implode(', ', $dependents)); ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Name:</label>
                                        <?php echo htmlspecialchars(implode(', ', $names)); ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Phone no. :</label>
                                        <?php echo htmlspecialchars(implode(', ', $phones)); ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Email Id :</label>
                                        <?php echo htmlspecialchars(implode(', ', $emails)); ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Address :</label>
                                        <?php echo htmlspecialchars(implode(', ', $addresses)); ?>
                                    </div>
                                </div>
                            <?php
                            } else {
                                echo "<div class='col-lg-12'><p>No dependents found.</p></div>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <h5 class="fw-bolder border-bottom">Other Details:</h5>
                        <div class="form-row">
                            <?php
                            $other_query = mysqli_query($con, " SELECT dtls_name, descript FROM leg_dtls_desc WHERE create_ref_id = '$id' ");

                            $details_names = [];
                            $descriptions = [];

                            while ($row = mysqli_fetch_assoc($other_query)) {
                                if (!empty($row['dtls_name'])) $details_names[] = $row['dtls_name'];
                                if (!empty($row['descript'])) $descriptions[] = $row['descript'];
                            }

                            if (!empty($details_names) || !empty($descriptions)) {
                            ?>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Details Name :</label>
                                        <?php echo htmlspecialchars(implode(', ', $details_names)); ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Descriptions:</label>
                                        <?php echo htmlspecialchars(implode(', ', $descriptions)); ?>
                                    </div>
                                </div>
                            <?php
                            } else {
                                echo "<div class='col-lg-12'><p>No other details found.</p></div>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <h5 class="fw-bolder border-bottom">Follow-up Details:</h5>
                        <div class="form-row d-flex flex-wrap gap-2" id="fllwupDatesContainer">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <label>Follow-Up Dates :</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="card">
                            <div id="followupDetails" class="border bg-light">
                            </div>
                        </div>
                    </div>

                    <!-- approval trail -->
                    <?php
                    $fllwuphistry = mysqli_query($con, "SELECT h.*, e.fullname, f.cs_fllwup_no FROM `leg_cs_fllwup_hstry_dtls` h LEFT JOIN `mstr_emp` e ON h.`created_by` = e.`id` LEFT JOIN `leg_case_followup_dtls` f ON h.`cs_fllwup_id` = f.`id` WHERE f.`cs_fllwup_no` = '$id' ORDER BY h.`id` DESC");

                    if (mysqli_num_rows($fllwuphistry) > 0) {
                    ?>
                        <div class="col-lg-12 mt-1">
                            <div class="panel tabbed-panel panel-success">
                                <div class="panel-heading clearfix p-0">
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <h4 class="fw-bolder text-center">Approval Trail:</h4>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr class="bg-dark">
                                                <th class="text-center">Sl.NO</th>
                                                <th class="text-center">Stage Remark</th>
                                                <th class="text-center">Action By</th>
                                                <th class="text-center">Message</th>
                                                <th class="text-center">Date & Time</th>
                                                <th class="text-center">Ip Address</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $i = 1;
                                            while ($row = mysqli_fetch_object($fllwuphistry)) {
                                                $dt = $row->created_on;
                                                $datefomat = getdateformat($con); //D-M-Y
                                                $dts = date($datefomat, strtotime($dt));
                                                $dtntm = explode(" ", $dt);
                                                if ($row->check_status == '2') {
                                                    $status = 'Pending';
                                                } else if ($row->check_status == '4') {
                                                    $status = 'Hold';
                                                } else if ($row->check_status == '1') {
                                                    $status = 'Approved';
                                                } else if ($row->check_status == '6') {
                                                    $status = 'Reject';
                                                } else if ($row->check_status == '3') {
                                                    $status = 'Recheck';
                                                }
                                            ?>
                                                <tr>
                                                    <td class="text-center"><?php echo $i ?></td>
                                                    <td class="text-center"><?php echo $row->remarks; ?></td>
                                                    <td class="text-center"><?php echo getAllemployeedetails($con, $row->created_by, true); ?></td>
                                                    <td class="text-center"><?php echo $row->message; ?></td>
                                                    <td class="text-center"><?php echo $dts . " " . $dtntm[1]; ?></td>
                                                    <td class="text-center"><?php echo $row->ip_address; ?></td>
                                                </tr>
                                            <?php $i++;
                                            } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
    </section>
</div>
<?php
require_once('../../../new_footer.php');
?>
<!---Image rotate--->
<script type="text/javascript">
    $(document).ready(function() {
        ezoom.onInit($('.imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
        });
    });
</script>

<script>
    $(document).ready(function() {
        var caseId = "<?php echo $id; ?>"; // Add your current case id from PHP
        var activeDate = null; // store currently opened follow-up date

        $.ajax({
            url: "fetch_fllwup_dates.php",
            type: "GET",
            data: {
                case_id: caseId
            }, // Send case id
            success: function(response) {
                $("#fllwupDatesContainer").html(response);
            },
            error: function() {
                $("#fllwupDatesContainer").html("<p class='text-danger'>Error loading Follow-up dates.</p>");
            }
        });

        $(document).on("click", ".created-date-btn", function() {
            var fllwupDate = $(this).data("date");

            // If same button clicked again, toggle off
            if (activeDate === fllwupDate) {
                $("#followupDetails").slideUp(200, function() {
                    $(this).html(""); // clear contents after hiding
                });
                $(".created-date-btn").removeClass("btn-success").addClass("btn-primary");
                activeDate = null; // reset active date
                return; // stop further code
            }

            // Highlight selected button
            $(".created-date-btn").removeClass("btn-success").addClass("btn-primary");
            $(this).removeClass("btn-primary").addClass("btn-success");

            // Store this as the currently active date
            activeDate = fllwupDate;

            $.ajax({
                url: "fetch_case_details.php",
                type: "POST",
                data: {
                    fllwupDate: fllwupDate,
                    case_id: caseId // Pass case id again
                },
                beforeSend: function() {
                    $("#followupDetails").html("<p class='text-info'>Loading case details...</p>").slideDown(200);
                },
                success: function(response) {
                    $("#followupDetails").html('<div class="table-responsive">' + response + '</div>').slideDown(200);
                    // ✅ After content is added to DOM, initialize image zoom
                    initImageRotation();
                },
                error: function() {
                    $("#followupDetails").html("<p class='text-danger'>Error fetching case details.</p>").slideDown(200);
                }
            });
        });
    });
</script>
<script>
    function initImageRotation() {
        ezoom.onInit($('.imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
        });
    }
</script>
<script>
    function downloadexcel(id) {
        $.ajax({
            url: "view_case_fllwup_excel.php",
            method: "POST",
            data: {
                id: id
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'view_case_followup_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }
</script>