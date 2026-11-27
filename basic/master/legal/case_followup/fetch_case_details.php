<?php
include("../../../config.php");
include_once('../../../approvalmatrixfunction.php');

if (isset($_POST['fllwupDate'])) {
    $fllwupDate = mysqli_real_escape_string($con, $_POST['fllwupDate']); // Secure input
    // Start output
    echo '<style>
        .table-container {
            max-height: 250px; /* Adjust based on design */
            overflow-y: auto;
            display: block;
            border: 1px solid #ddd;
            padding: 0px;
        }
        thead {
            position: sticky;
            top: 0px;
            background: white;
            z-index: 100;
            display: table-header-group;
            margin: 0;
            padding: 0;
        }        
        table {
            border-collapse: collapse;
            border-spacing: 0;
        }

        thead th {
            padding: 5px;
            margin: 0;
            border-bottom: 2px solid #ddd;
        }
        </style>';
    //$query = mysqli_query($con, "SELECT x.*, c.`case_id`, c.`case_desc`, c.`regd_date`, c.`case_no`, c.`case_year`, c.`petner_id`, c.`case_typ_id`, c.`hearing_date`, c.`petner_name`, c.`section_name`, c.`atch_file`, t.`case_type`, l.`lawyer_name`, p.`sname`, r.`cs_fllwup_depndnt`, GROUP_CONCAT(DISTINCT m.`wtnss_name` SEPARATOR ', ') AS witnesses, GROUP_CONCAT(DISTINCT q.`depdant_name` SEPARATOR ', ') AS dependents FROM `leg_case_followup_dtls` x LEFT JOIN `leg_create_case_dtl` c ON x.`cs_fllwup_no` = c.`id` LEFT JOIN `leg_case_type` t ON c.`case_typ_id` = t.`id` LEFT JOIN `leg_create_lawyer` l ON c.`assign_lawyer_id` = l.`id` LEFT JOIN `prj_state` p ON c.`state_id` = p.`id` LEFT JOIN `leg_case_followup_depndt` r ON x.`id` = r.`cs_fllwup_ref_id` LEFT JOIN `leg_depend_dtl` q ON r.`cs_fllwup_depndnt` = q.`id` LEFT JOIN `leg_case_followup_witness` s ON x.`id` = s.`cs_fllwup_ref_id` LEFT JOIN `leg_crt_witness_dtls` m ON s.`cs_fllwup_wtness` = m.`id` WHERE DATE(x.created_on) = '$fllwupDate' GROUP BY x.`id` ORDER BY x.`id` ");
    $query = mysqli_query($con, "SELECT x.*, x.created_on as fllwpdt, c.`case_id`, c.`case_desc`, c.`regd_date`, c.`case_no`, c.`case_year`, c.`petner_id`, c.`case_typ_id`, c.`hearing_date`, c.`petner_name`, c.`section_name`, c.`atch_file`, t.`case_type`, l.`lawyer_name`, p.`sname`, r.`cs_fllwup_depndnt`, GROUP_CONCAT(DISTINCT m.`wtnss_name` SEPARATOR ', ') AS witnesses, GROUP_CONCAT(DISTINCT q.`depdant_name` SEPARATOR ', ') AS dependents FROM `leg_case_followup_dtls` x LEFT JOIN `leg_create_case_dtl` c ON x.`cs_fllwup_no` = c.`id` LEFT JOIN `leg_case_type` t ON c.`case_typ_id` = t.`id` LEFT JOIN `leg_create_lawyer` l ON c.`assign_lawyer_id` = l.`id` LEFT JOIN `prj_state` p ON c.`state_id` = p.`id` LEFT JOIN `leg_case_followup_depndt` r ON x.`id` = r.`cs_fllwup_ref_id` LEFT JOIN `leg_depend_dtl` q ON q.`create_ref_id` = c.`id` LEFT JOIN `leg_case_followup_witness` s ON x.`id` = s.`cs_fllwup_ref_id` LEFT JOIN leg_crt_witness d ON d.cs_no = c.id LEFT JOIN `leg_crt_witness_dtls` m ON d.id = m.wtnss_dtls_id WHERE DATE(x.created_on) = '$fllwupDate' GROUP BY x.`id` ORDER BY x.`id` DESC");

        if (!$query) {
            die("Query Failed: " . mysqli_error($con));
        }

    if (mysqli_num_rows($query) > 0) {
        echo '
        <h5 class="fw-bolder border-bottom">Case Followup:</h5>
        <div class="table-container table-responsive">
        <table class="table table-bordered">
        <thead class="bg-dark text-white">
            <tr>
                <th>Sl. No</th>
                <th>Case Id</th>
                <th>Case Filing Dt.</th>
                <th>Case Type</th>
                <th>Case Description</th>
                <th>Petitioner ID</th>
                <th>Dependents</th>
                <th>Witnesses</th>
                <th>Lawyer</th>
                <th>1st Hearing Date</th>
                <th>Case No</th>
                <th>Case Year</th>
                <th>Section</th>
                <th>Petitioner Name</th>
                <th>Follow-up Date</th>
                <th>Follow-up By</th>
                <th>Attachments</th>
            </tr>
        </thead>
        <tbody>';

            $i = 1; // Initialize serial number
            while ($row = mysqli_fetch_assoc($query)) {

                // Format dates
                $rgdt = $row['regd_date'];
                $datefomat = getdateformat($con);
                $rgddt = $rgdt && strtotime($rgdt) ? date($datefomat, strtotime($rgdt)) : "Not Available";

                $dth = $row['hearing_date'];
                $datefomat = getdateformat($con);
                $dthrng = $dth && strtotime($dth) ? date($datefomat, strtotime($dth)) : "Not Available";

                // Process attachments (handle multiple)
                $attachments = 'Not Available';
                if (!empty($row['atch_file'])) {
                    $files = explode(',', $row['atch_file']);
                    $attachments = '';
                    foreach ($files as $file) {
                        $file = trim($file);
                        $ext = pathinfo($file, PATHINFO_EXTENSION);
                        $supported_image = ['jpg', 'jpeg', 'png', 'gif'];

                        if (in_array($ext, $supported_image)) {
                            $attachments .= '<img src="../create_case/fin_attach/' . htmlspecialchars($file) . '" class="img-thumbnail" width="100" height="80" style="margin:5px;"> ';
                        } else {
                            $attachments .= '<a href="../create_case/fin_attach/' . htmlspecialchars($file) . '" target="_blank">' . basename($file) . '</a><br>';
                        }
                    }
                }

                // Convert dependents and witnesses into list format
                $dependentsList = !empty($row['dependents']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['dependents']))) . '</li></ul>' : 'Not Available';
                $witnessesList = !empty($row['witnesses']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['witnesses']))) . '</li></ul>' : 'Not Available';
                $formattedDate = !empty($row['fllwpdt']) ? htmlspecialchars(date('d-m-y H:i:s', strtotime($row['fllwpdt']))): 'Not Available';
                $fllwupby = !empty(getAllemployeedetails($con, $row['created_by'], true)) ? getAllemployeedetails($con, $row['created_by'], true) : 'Not Available';
                echo '<tr>
                    <td>' . $i . '</td>
                    <td>' . (!empty($row['case_id']) ? htmlspecialchars($row['case_id']) : 'Not Available') . '</td>
                    <td>' . (!empty($rgddt) ? $rgddt : 'Not Available') . '</td>
                    <td>' . (!empty($row['case_type']) ? htmlspecialchars($row['case_type']) : 'Not Available') . '</td>
                    <td>' . (!empty($row['case_desc']) ? htmlspecialchars($row['case_desc']) : 'Not Available') . '</td>
                    <td>' . (!empty($row['petner_id']) ? htmlspecialchars($row['petner_id']) : 'Not Available') . '</td>
                    <td>' . $dependentsList . '</td>
                    <td>' . $witnessesList . '</td>
                    <td>' . (!empty($row['lawyer_name']) ? htmlspecialchars($row['lawyer_name']) : 'Not Available') . '</td>
                    <td>' . $dthrng . '</td>
                    <td>' . (!empty($row['case_no']) ? htmlspecialchars($row['case_no']) : 'Not Available') . '</td>
                    <td>' . (!empty($row['case_year']) ? htmlspecialchars($row['case_year']) : 'Not Available') . '</td>
                    <td>' . (!empty($row['section_name']) ? htmlspecialchars($row['section_name']) : 'Not Available') . '</td>
                    <td>' . (!empty($row['petner_name']) ? htmlspecialchars($row['petner_name']) : 'Not Available') . '</td>
                    <td>' . $formattedDate . '</td>
                    <td>' . $fllwupby . '</td>
                    <td class="imgDiv">' . $attachments . '</td>
                </tr>';
                $i++; // Increment serial number
            }

        echo '</tbody></table></div>';
    } else {
        echo "<h5 class='fw-bolder border-bottom'>Case Followup:</h5>
        <div class='alert alert-warning'>No Case follow-up details found for this date.</div>";
    }

    $outcmqry = mysqli_query($con, "SELECT x.*, z.* FROM `leg_case_followup_dtls` x LEFT JOIN `leg_case_fllwup_outcome` z ON z.`cs_fllwup_ref_id` = x.`id` WHERE DATE(x.created_on) = '$fllwupDate' GROUP BY x.`id` ORDER BY x.`id` DESC");

    if (!$outcmqry) {
        die("Query Failed: " . mysqli_error($con));
    }

    if (mysqli_num_rows($outcmqry) > 0) {
        echo '<h5 class="fw-bolder border-bottom p-1">Case Outcome:</h5>
        <div class="table-container">
            <table class="table table-bordered">
                <thead class="bg-dark">
                    <tr>
                        <th>Sl. No</th>
                        <th>Date of Hearing</th>
                        <th>Stage of Hearing</th>
                        <th>Order Type</th>
                        <th>Order Status</th>
                        <th>Order Description</th>
                        <th>Adjournment Description</th>
                        <th>Case Mode</th>
                        <th>Case Status</th>
                        <th>Next order dt.</th>
                        <th>Case Forwarded to other court</th>
                        <th>Court Name</th>
                        <th>Follow-up Date</th>
                        <th>Follow-up By</th>
                        <th>Documents Submitted</th>
                    </tr>
                </thead>
            <tbody>';
                    $i = 1;
                    while ($row = mysqli_fetch_assoc($outcmqry)) {
                        // Format dates
                        $hrngdt = $row['date_of_hrng'];
                        $datefomat = getdateformat($con);
                        $hrngdts = $hrngdt && strtotime($hrngdt) ? date($datefomat, strtotime($hrngdt)) : "Not Available";

                        $nxtdt = $row['nxt_ordr_date'];
                        $datefomat = getdateformat($con);
                        $nxtdthrng = $nxtdt && strtotime($nxtdt) ? date($datefomat, strtotime($nxtdt)) : "Not Available";
                        $formattedDate = !empty($row['created_on']) ? htmlspecialchars(date('d-m-y H:i:s', strtotime($row['created_on']))): 'Not Available';
                        $fllwupby = !empty(getAllemployeedetails($con, $row['created_by'], true)) ? getAllemployeedetails($con, $row['created_by'], true) : 'Not Available';
                        echo '<tr>
                                <td>' . $i . '</td>
                                <td>' . $hrngdts . '</td>
                                <td>' . (!empty($row['stage_of_hrng']) ? htmlspecialchars($row['stage_of_hrng']) : 'Not Available') . '</td>
                                <td>' . (!empty($row['order_type']) ? htmlspecialchars($row['order_type']) : 'Not Available') . '</td>
                                <td>' . (!empty($row['order_status']) ? htmlspecialchars($row['order_status']) : 'Not Available') . '</td>
                                <td>' . (!empty($row['order_descrptn']) ? htmlspecialchars($row['order_descrptn']) : 'Not Available') . '</td>
                                <td>' . (!empty($row['adjrnmnt_descrptn']) ? htmlspecialchars($row['adjrnmnt_descrptn']) : 'Not Available') . '</td>
                                <td>' . (!empty($row['case_mode']) ? htmlspecialchars($row['case_mode']) : 'Not Available') . '</td>
                                <td>' . (!empty($row['case_status']) ? htmlspecialchars($row['case_status']) : 'Not Available') . '</td>
                                <td>' . $nxtdthrng . '</td>
                                <td>' . (!empty($row['cs_frwrded_court_nm']) ? htmlspecialchars($row['cs_frwrded_court_nm']) : 'Not Available') . '</td>
                                <td>' . (!empty($row['court_nm']) ? htmlspecialchars($row['court_nm']) : 'Not Available') . '</td>
                                <td>' . $formattedDate . '</td>
                                <td>' . $fllwupby . '</td>
                                <td class="imgDiv">';
                                if (!empty($row['doc_sbmttd'])) {
                                    $attachments = explode(',', $row['doc_sbmttd']); // Split attachments by comma
                                    foreach ($attachments as $file) {
                                        $file = trim($file); // Trim spaces
                                        $ext = pathinfo($file, PATHINFO_EXTENSION);
                                        $supported_image = ['jpg', 'jpeg', 'png', 'gif'];

                                        if (in_array(strtolower($ext), $supported_image)) {
                                            // Display image attachment
                                            echo '<img src="../cs_fllwup_uploads/' . htmlspecialchars($file) . '" class="thumbnail" alt="Attachment" width="100" height="80" style="margin:5px;">';
                                        } else {
                                            // Display file as a downloadable link
                                            echo '<a href="../cs_fllwup_uploads/' . htmlspecialchars($file) . '" target="_blank">' . basename($file) . '</a><br>';
                                        }
                                    }
                                } else {
                                    echo 'No Attachments';
                                }
                        echo '</td></tr>';
                        $i++;
                    }
        echo '</tbody></table></div>';
    } else {
        echo "<h5 class='fw-bolder border-bottom p-1'>Case Outcome:</h5>
        <div class='alert alert-warning'>No case outcome details found for this date.</div>";
    }
    echo '<h5 class="fw-bolder border-bottom">Queries:</h5>';
    $qrydtls = mysqli_query($con, "SELECT x.*,z.* FROM `leg_case_followup_dtls` x LEFT JOIN `leg_cs_fllwup_rqrd_dcmnts` z ON z.`cs_fllwup_ref_id` = x.`id` WHERE DATE(x.created_on) = '$fllwupDate' AND (z.reqrd_dcmnts IS NOT NULL OR z.rspnsble_wth IS NOT NULL) ORDER BY x.`id` DESC");
    if (!$qrydtls) {
        die("Query Failed: " . mysqli_error($con));
    }
    if (mysqli_num_rows($qrydtls) > 0) {
        echo '<h5 class="fw-bolder border-bottom p-1">Documents Required Section:</h5>
            <div class="table-container">
                <table class="table table-bordered">
                    <thead class="bg-dark">
                        <tr>
                            <th>Sl. No</th>
                            <th>Documents required in Next date</th>
                            <th>Responsible with</th>
                            <th>Created On</th>
                        </tr>
                    </thead>
                <tbody>';
        $i = 1;
        while ($row = mysqli_fetch_assoc($qrydtls)) {
            $dcmnts = !empty($row['reqrd_dcmnts']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['reqrd_dcmnts']))) . '</li></ul>' : 'Not Available';
            $rspnsble = !empty($row['rspnsble_wth']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['rspnsble_wth']))) . '</li></ul>' : 'Not Available';
            $formattedDate = !empty($row['created_on']) ? htmlspecialchars(date('d-m-y H:i:s', strtotime($row['created_on']))): 'Not Available';
            echo '<tr>
                            <td>' . $i . '</td>
                            <td>' . $dcmnts . '</td>
                            <td>' . $rspnsble . '</td>
                            <td>' . $formattedDate . '</td>
                        </tr>';
            $i++;
        }
        echo '</tbody></table></div>';
    } else {
        echo '<h6 class="fw-bolder border-bottom p-1">Documents Required Section:</h6>
        <div class="alert alert-warning">No Documents Required under Query details found for this date.</div>';
    }
    $qrydtls = mysqli_query($con, "SELECT x.*,z.* FROM `leg_case_followup_dtls` x LEFT JOIN `leg_cs_fllwup_queries` z ON z.`cs_fllwup_ref_id` = x.`id` WHERE DATE(x.created_on) =  '$fllwupDate' AND ( z.queries IS NOT NULL OR z.qryrspnsble_wth IS NOT NULL) ORDER BY x.id DESC");
    if (!$qrydtls) {
        die("Query Failed: " . mysqli_error($con));
    }
    if (mysqli_num_rows($qrydtls) > 0) {
        echo '<h5 class="fw-bolder border-bottom p-1">Queries:</h5>
            <div class="table-container">
                <table class="table table-bordered">
                    <thead class="bg-dark">
                        <tr>
                            <th>Sl. No</th>
                            <th>Queries</th>
                            <th>Responsible with</th>
                            <th>Created On</th>
                        </tr>
                    </thead>
                <tbody>';
        $i = 1;
        while ($row = mysqli_fetch_assoc($qrydtls)) {
            $qrys = !empty($row['queries']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['queries']))) . '</li></ul>' : 'Not Available';
            $qryrspnsbl = !empty($row['qryrspnsble_wth']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['qryrspnsble_wth']))) . '</li></ul>' : 'Not Available';
            $formattedDate = !empty($row['created_on']) ? htmlspecialchars(date('d-m-y H:i:s', strtotime($row['created_on']))): 'Not Available';
            echo '<tr>
                            <td>' . $i . '</td>
                            <td>' . $qrys . '</td>
                            <td>' . $qryrspnsbl . '</td>
                            <td>' . $formattedDate . '</td>
                        </tr>';
            $i++;
        }
        echo '</tbody></table></div>';
    } else {
        echo '<h6 class="fw-bolder border-bottom p-1">Queries:</h6>
        <div class="alert alert-warning">No Queries details found for this date.</div>';
    }
    echo '<h5 class="fw-bolder border-bottom">Attendiees:</h5>';
    $ptnrqry = mysqli_query($con, "SELECT x.*,z.* FROM `leg_case_followup_dtls` x LEFT JOIN `leg_cs_fllwup_petnr_attndnt` z ON z.`cs_fllwup_ref_id` = x.`id` WHERE DATE(x.`created_on`) = '$fllwupDate' AND (z.petnr_attendnt IS NOT NULL OR z.petnr_nm IS NOT NULL OR z.petnr_reason IS NOT NULL) ORDER BY x.id DESC");

    if (!$ptnrqry) {
        die("Query Failed: " . mysqli_error($con));
    }

    if (mysqli_num_rows($ptnrqry) > 0) {
        echo '
        <h6 class="fw-bolder border-bottom p-1">Petitioner Section:</h6>
        <div class="table-container">
        <table class="table table-bordered">
            <thead class="bg-dark">
                <tr>
                    <th>Sl. No</th>
                    <th>Petitioner Attendant</th>
                    <th>Name of Petitioner</th>
                    <th>Reason</th>
                    <th>Created On</th>
                    
                </tr>
            </thead>
            <tbody>';
        $i = 1;
        while ($row = mysqli_fetch_assoc($ptnrqry)) {
            $petnr_attendnt = !empty($row['petnr_attendnt']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['petnr_attendnt']))) . '</li></ul>' : 'Not Available';
            $petnr_nm = !empty($row['petnr_nm']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['petnr_nm']))) . '</li></ul>' : 'Not Available';
            $petnr_reason = !empty($row['petnr_reason']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['petnr_reason']))) . '</li></ul>' : 'Not Available';
            $formattedDate = !empty($row['created_on']) ? htmlspecialchars(date('d-m-y H:i:s', strtotime($row['created_on']))): 'Not Available';
            echo '<tr>
                    <td>' . $i . '</td>
                    <td>' . $petnr_attendnt . '</td>
                    <td>' . $petnr_nm . '</td>
                    <td>' . $petnr_reason . '</td>
                    <td>' . $formattedDate . '</td>
                </tr>';
            $i++;
        }
        echo ' </tbody></table></div>';
    } else {
        echo '<h5 class="fw-bolder border-bottom p-1">Petitioner Section:</h5>
            <div class="alert alert-warning">No Petitioner Section details found for this date.</div>';
    }
    $lwyrattndnt = mysqli_query($con, "SELECT x.*,z.* FROM `leg_case_followup_dtls` x LEFT JOIN `leg_cs_fllwup_lwyr_attndnt` z ON z.`cs_fllwup_ref_id` = x.`id` WHERE DATE(x.`created_on`) = '$fllwupDate' AND (z.lawyer_attendnt IS NOT NULL OR z.lawyr_nm IS NOT NULL OR z.lwyr_reason IS NOT NULL) ORDER BY x.id DESC");

    if (!$lwyrattndnt) {
        die("Query Failed: " . mysqli_error($con));
    }
    if (mysqli_num_rows($lwyrattndnt) > 0) {
        echo '<h6 class="fw-bolder border-bottom p-1">Lawyer Section:</h6>
        <div class="table-container">
        <table class="table table-bordered">
            <thead class="bg-dark">
                <tr>
                    <th>Sl. No</th>
                    <th>Lawyer</th>
                    <th>Name of Lawyer</th>
                    <th>Reason</th>
                    <th>Created On</th>
                </tr>
            </thead>
            <tbody>';
        $i = 1;
        while ($row = mysqli_fetch_assoc($lwyrattndnt)) {
            $lawyer_attendnt = !empty($row['lawyer_attendnt']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['lawyer_attendnt']))) . '</li></ul>' : 'Not Available';
            $lawyr_nm = !empty($row['lawyr_nm']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['lawyr_nm']))) . '</li></ul>' : 'Not Available';
            $lwyr_reason = !empty($row['lwyr_reason']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['lwyr_reason']))) . '</li></ul>' : 'Not Available';
            $formattedDate = !empty($row['created_on']) ? htmlspecialchars(date('d-m-y H:i:s', strtotime($row['created_on']))): 'Not Available';
            echo '<tr>
                    <td>' . $i . '</td>
                    <td>' . $lawyer_attendnt . '</td>
                    <td>' . $lawyr_nm . '</td>
                    <td>' . $lwyr_reason . '</td>
                    <td>' . $formattedDate . '</td>
                </tr>';
            $i++;
        }
        echo ' </tbody></table></div>';
    } else {
        echo '<h5 class="fw-bolder border-bottom p-1">Lawyer Section:</h5>
        <div class="alert alert-warning">No Lawyer details found for this date.</div>';
    }
    $dpndntlwyr = mysqli_query($con, "SELECT x.*,z.* FROM `leg_case_followup_dtls` x LEFT JOIN `leg_cs_fllwup_dpndnt_lwyr_attndnt` z ON z.`cs_fllwup_ref_id` = x.`id` WHERE DATE(x.`created_on`) = '$fllwupDate' AND (z.dpendnt_lwyr IS NOT NULL OR z.dpdnt_lawyr_nm IS NOT NULL OR z.dpndnt_lwyr_rsn IS NOT NULL) ORDER BY x.id DESC");

    if (!$dpndntlwyr) {
        die("Query Failed: " . mysqli_error($con));
    }
    if (mysqli_num_rows($dpndntlwyr) > 0) {
        echo '<h6 class="fw-bolder border-bottom p-1">Dependent Lawyer Section:</h6>
        <div class="table-container">
        <table class="table table-bordered">
            <thead class="bg-dark">
                <tr>
                    <th>Sl. No</th>
                    <th>Dependent Lawyer</th>
                    <th>Name of Dependent Lawyer</th>
                    <th>Reason</th>
                    <th>Created On</th>
                </tr>
            </thead>
            <tbody>';
        $i = 1;
        while ($row = mysqli_fetch_assoc($dpndntlwyr)) {
            $dpendnt_lwyr = !empty($row['dpendnt_lwyr']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['dpendnt_lwyr']))) . '</li></ul>' : 'Not Available';
            $dpdnt_lawyr_nm = !empty($row['dpdnt_lawyr_nm']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['dpdnt_lawyr_nm']))) . '</li></ul>' : 'Not Available';
            $dpndnt_lwyr_rsn = !empty($row['dpndnt_lwyr_rsn']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['dpndnt_lwyr_rsn']))) . '</li></ul>' : 'Not Available';
            $formattedDate = !empty($row['created_on']) ? htmlspecialchars(date('d-m-y H:i:s', strtotime($row['created_on']))): 'Not Available';
            echo '<tr>
                    <td>' . $i . '</td>
                    <td>' . $dpendnt_lwyr . '</td>
                    <td>' . $dpdnt_lawyr_nm . '</td>
                    <td>' . $dpndnt_lwyr_rsn . '</td>
                    <td>' . $formattedDate . '</td>
                </tr>';
            $i++;
        }
        echo ' </tbody></table></div>';
    } else {
        echo '<h5 class="fw-bolder border-bottom p-1">Dependent Lawyer Section:</h5>
        <div class="alert alert-warning">No Dependent Lawyer details found for this date.</div>';
    }
    $dpndnt = mysqli_query($con, "SELECT x.*,z.* FROM `leg_case_followup_dtls` x LEFT JOIN `leg_cs_fllwup_dpndnt_attndnt` z ON z.`cs_fllwup_ref_id` = x.`id` WHERE DATE(x.`created_on`) = '$fllwupDate' AND (z.depndnt IS NOT NULL OR z.dpndnt_nm IS NOT NULL OR z.dpdndnt_resn IS NOT NULL) ORDER BY x.id DESC");

    if (!$dpndnt) {
        die("Query Failed: " . mysqli_error($con));
    }
    if (mysqli_num_rows($lwyrattndnt) > 0) {
        echo '<h6 class="fw-bolder border-bottom p-1">Dependent Section:</h6>
        <div class="table-container">
        <table class="table table-bordered">
            <thead class="bg-dark">
                <tr>
                    <th>Sl. No</th>
                    <th>Dependent</th>
                    <th>Name of Dependent</th>
                    <th>Reason</th>
                    <th>Created On</th>
                </tr>
            </thead>
            <tbody>';
        $i = 1;
        while ($row = mysqli_fetch_assoc($dpndnt)) {
            $depndnt = !empty($row['depndnt']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['depndnt']))) . '</li></ul>' : 'Not Available';
            $dpndnt_nm = !empty($row['dpndnt_nm']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['dpndnt_nm']))) . '</li></ul>' : 'Not Available';
            $dpdndnt_resn = !empty($row['dpdndnt_resn']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['dpdndnt_resn']))) . '</li></ul>' : 'Not Available';
            $formattedDate = !empty($row['created_on']) ? htmlspecialchars(date('d-m-y H:i:s', strtotime($row['created_on']))): 'Not Available';
            echo '<tr>
                    <td>' . $i . '</td>
                    <td>' . $depndnt . '</td>
                    <td>' . $dpndnt_nm . '</td>
                    <td>' . $dpdndnt_resn . '</td>
                    <td>' . $formattedDate . '</td>
                </tr>';
            $i++;
        }
        echo ' </tbody></table></div>';
    } else {
        echo '<h5 class="fw-bolder border-bottom p-1">Dependent Section:</h5>
        <div class="alert alert-warning">No Dependent details found for this date.</div>';
    }
    $wtnss = mysqli_query($con, "SELECT x.*,z.* FROM `leg_case_followup_dtls` x LEFT JOIN `leg_cs_fllwup_wtnss_attndnt` z ON z.`cs_fllwup_ref_id` = x.`id` WHERE DATE(x.`created_on`) = '$fllwupDate' AND (z.depndnt_wtnss IS NOT NULL OR z.wtnss_nm IS NOT NULL OR z.wtnss_resn IS NOT NULL) ORDER BY x.id DESC");

    if (!$wtnss) {
        die("Query Failed: " . mysqli_error($con));
    }
    if (mysqli_num_rows($wtnss) > 0) {
        echo '<h6 class="fw-bolder border-bottom p-1">Dependent Witness Section:</h6>
        <div class="table-container">
        <table class="table table-bordered">
            <thead class="bg-dark"> 
                <tr>
                    <th>Sl. No</th>
                    <th>Dependent Witness</th>
                    <th>Name of Witness</th>
                    <th>Reason</th>
                    <th>Created On</th>
                </tr>
            </thead>
            <tbody>';
        $i = 1;
        while ($row = mysqli_fetch_assoc($wtnss)) {
            $depndnt_wtnss = !empty($row['depndnt_wtnss']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['depndnt_wtnss']))) . '</li></ul>' : 'Not Available';
            $wtnss_nm = !empty($row['wtnss_nm']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['wtnss_nm']))) . '</li></ul>' : 'Not Available';
            $wtnss_resn = !empty($row['wtnss_resn']) ? '<ul><li>' . implode('</li><li>', explode(',', htmlspecialchars($row['wtnss_resn']))) . '</li></ul>' : 'Not Available';
            $formattedDate = !empty($row['created_on']) ? htmlspecialchars(date('d-m-y H:i:s', strtotime($row['created_on']))): 'Not Available';
            echo '<tr>
                    <td>' . $i . '</td>
                    <td>' . $depndnt_wtnss . '</td>
                    <td>' . $wtnss_nm . '</td>
                    <td>' . $wtnss_resn . '</td>
                    <td>' . $formattedDate . '</td>
                </tr>';
            $i++;
        }
        echo ' </tbody></table></div>';
    } else {
        echo '<h5 class="fw-bolder border-bottom">Dependent Witness:</h5>
        <div class="alert alert-warning">No Dependent Witness details found for this date.</div>';
    }
}
