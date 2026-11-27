<?php
session_start();
require_once('../config.php');
include_once('../mpdf/mpdf/mpdf.php');
include_once('../approvalmatrixfunction.php');

$mpdf = new mPDF(
    'c',    // mode - default ''
    'A4-L',    // format - A4, for example, default ''
    11,     // font size - default 0
    'Calibri',    // default font family
    10,    // margin_left
    10,    // margin right
    10,    // margin top
    10,    // margin bottom
    5,     // margin header
    5,     // margin footer
    'L'
);  // L - landscape, P - portrait

// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');
ob_start();
?>

<div id="page_print">
    <div id="print_header"></div>
    <div id="print_body">
        <div class="full_page">
            <h2 align="center">Manpower Recruitment Details Lists</h2>
            <hr>
            <table border="1" style="border-collapse: collapse;font-family: Arial;">
                <thead>
                    <tr bgcolor="#bce8f1;">
                        <th>Sl No</th>
                        <th>JR No</th>
                        <th>Requirement Justification</th>
                        <th>Reporting Person</th>
                        <th>Job Title</th>
                        <th>Department</th>
                        <th>Organization</th>
                        <th>Category</th>
                        <th>Qualification</th>
                        <th>Expected CTC</th>
                        <th>Experience</th>
                        <th>No. of Position</th>
                        <th>Location</th>
                        <th>Expertise</th>
                        <th>Hierarchy Level</th>
                        <th>Request By</th>
                        <th>Status</th>
                        <th>Stage</th>
                        <th>Raise Date & Time</th>
                        <th>Approval Date & Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (isset($_GET['query'])) {
                        $query = $_GET['query'];
                    }
                    if (isset($_GET['tab'])) {
                        $tab = $_GET['tab'];
                    }

                    if ($query && isset($_GET['action'])) {
                        $newfrmDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : '';
                        $newtoDate = isset($_GET['toDate']) ? $_GET['toDate'] : '';
                        $searchjob = isset($_GET['searchjob']) ? $_GET['searchjob'] : '';
                        $searchdept = isset($_GET['searchdept']) ? $_GET['searchdept'] : '';
                        $searchexpctc = isset($_GET['searchexpctc']) ? $_GET['searchexpctc'] : '';
                        $searchexperience = isset($_GET['searchexperience']) ? $_GET['searchexperience'] : '';
                        $search_input_all = isset($_GET['search_input_all']) ? $_GET['search_input_all'] : '';
                        if ($newfrmDate !== 'null' && $newtoDate !== 'null') {
                            $query .= " AND x.`created_on` BETWEEN '$newfrmDate' AND '$newtoDate'";
                        } elseif ($newfrmDate !== 'null') {
                            $query .= " AND x.`created_on` LIKE '%$newfrmDate%'";
                        } elseif ($newtoDate !== 'null') {
                            $query .= " AND x.`created_on` LIKE '%$newtoDate%'";
                        }
                        if ($searchjob !== '') {
                            $query .= " AND x.`job_title` LIKE '%$searchjob%'";
                        }

                        if ($searchdept !== '') {
                            $query .= " AND x.`dept_id` = '$searchdept'";
                        }

                        if ($searchexpctc !== '') {
                            $query .= " AND x.`expected_ctc` LIKE '%$searchexpctc%'";
                        }

                        if ($searchexperience !== '') {
                            $query .= " AND x.`experience` LIKE '%$searchexperience%'";
                        }
                        if ($search_input_all !== '') {
                            $query .= " AND (x.`job_title` LIKE '%$search_input_all%' OR y.dept_name LIKE '%$search_input_all%' OR DATE_FORMAT(x.`created_on`, '%d-%m-%Y') LIKE '%$search_input_all%' OR x.`expected_ctc` LIKE '%$search_input_all%' OR x.`experience` LIKE '%$search_input_all%')";
                        }
                        $sortby = " ORDER BY x.`id` DESC";
                        $query .= $sortby;
                        $result = mysqli_query($con, $query);

                    }
                    $i = 1;
                    while ($fetch = mysqli_fetch_object($result)) {
                        $jrno = $fetch->jrno;
                        $justi_req = $fetch->justi_req;

                        $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetch->req_meb_id'");
                        $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);

                        if ($ftchnmres1->ref_id != 0) {
                            $empname = $ftchnmres1->emp_name;
                        } else {
                            $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->req_meb_id'");
                            $ftchnmres = mysqli_fetch_object($ftchnmqry);
                            $empname = $ftchnmres->fullname;
                        }
                        $query1l = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1'  AND id=" . $fetch->repo_person_id);
                        $resul1l = mysqli_fetch_object($query1l);
                        $repo_person = $resul1l->fullname;

                        $job_title = $fetch->job_title;

                        $dept_qry = mysqli_query($con, "SELECT * FROM hr_department WHERE status='1'  AND id=" . $fetch->dept_id);
                        $dept_ftch = mysqli_fetch_object($dept_qry);
                        $dept_name = $dept_ftch->dept_name;
                        $organisation = $fetch->organisation;
                        $high_qual = $fetch->high_qual;
                        $no_of_pos = $fetch->no_of_pos;
                        $category = $fetch->indept_prom;
                        $expected_ctc = $fetch->expected_ctc;
                        $experience = $fetch->experience;
                        $expertise = $fetch->expertise;
                        $hier_level = $fetch->hier_level;
                        $lctn_qry = mysqli_query($con, "SELECT id,lname FROM hr_location WHERE status='1' AND lname='$fetch->location'");
                        $lctn_ftch = mysqli_num_rows($lctn_qry);
                        if ($lctn_ftch > 0) {
                            $location = $fetch->location;
                        } else {
                            $lctn_qry = mysqli_query($con, "SELECT id,lname FROM hr_location WHERE status='1' AND id='$fetch->location'");
                            $lctn_ftch_a = mysqli_fetch_object($lctn_qry);
                            $location = $lctn_ftch_a->lname;
                        }

                        $stage_no = $fetch->aprove_stage;
                        $stat = $fetch->apprv_status;
                        $created_by = $fetch->req_meb_id;
                        $url = 'hr/managemanpower_approvallist_new.php';
                        $menuid = getMenuById($con, $url);
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        $dept_id = getdeptid($con, $created_by);
                        $table = "hr_manpowerreq_message";
                        $fieldname = "manpwr_id";
                        $refid = $fetch->mid;
                        $refcolmn = "approval_status";
                        $getfield = "stage_remark";
                        $project_id = $subproj_id = $request_amount = '';
                        if ($stat == '0') {
                            $status = 'Raised';
                        } else {
                            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                        }
                        if (($stat == '0') || ($stat == '2')) {
                            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $dept_id, $request_amount, $created_by);
                        } else {
                            $data = statuswithother($con, 'hr_manpowerreq_message', 'manpwr_id', $fetch->id, $stat, 'message_by');
                        }
                        $manp_date = date('d-m-Y g:i A', strtotime($fetch->created_on));
                        $aprv_qry = mysqli_query($con, "SELECT created_on AS aprv_on FROM hr_manpowerreq_message WHERE approval_status='1' AND manpwr_id=" . $fetch->id);
                        $aprv_date_ftch = mysqli_fetch_object($aprv_qry);
                        $aprv_date = !empty($aprv_date_ftch->aprv_on) ? date('d-m-Y g:i A', strtotime($aprv_date_ftch->aprv_on)) : '';

                        $createddate = $fetch->created_on;
                        $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '" . $menuid . "'");
                        $getapproval = mysqli_fetch_object($approval_sqry);
                        $parent_id = $getapproval->id;
                        $approval_sqrydtls1 = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                        $stage_number = mysqli_num_rows($approval_sqrydtls1);

                        if ($stage_number == 0) {
                            $approval_sqrydtls_final = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                            $getapproval_final = mysqli_fetch_object($approval_sqrydtls_final);
                            $dtls_emp_type = $getapproval_final->emp_type;
                        } else {
                            $approval_emp = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                            $getapproval_emp = mysqli_fetch_object($approval_emp);
                            $dtls_emp_type = $getapproval_emp->emp_type;
                        }
                        $approver_array = array();
                        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $dept_id, $request_amount, $created_by);
                        $approver_array[] = $employeeid;

                        if ($tab == 'pending_tab') {
                            $approver_values = explode(',', $approver_array[0]);
                            if (in_array($sessionid, $approver_values)) {

                    ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo $jrno; ?></td>
                                    <td><?php echo $justi_req; ?></td>
                                    <td><?php echo $repo_person; ?></td>
                                    <td><?php echo $job_title; ?></td>
                                    <td><?php echo $dept_name; ?></td>
                                    <td><?php echo $organisation; ?></td>
                                    <td><?php echo $category; ?></td>
                                    <td><?php echo $high_qual; ?></td>
                                    <td><?php echo $expected_ctc; ?></td>
                                    <td><?php echo $experience; ?></td>
                                    <td><?php echo $no_of_pos; ?></td>
                                    <td><?php echo $location; ?></td>
                                    <td><?php echo $expertise; ?></td>
                                    <td><?php echo $hier_level; ?></td>
                                    <td><?php echo $empname; ?></td>
                                    <td><b><?php echo $status; ?></b></td>
                                    <td><b><?php echo $data; ?></b></td>
                                    <td><?php echo $manp_date; ?></td>
                                    <td><?php echo $aprv_date; ?></td>
                                </tr>
                            <?php
                            }
                        } else { ?>
                            <tr>
                                <td><?php echo $i++; ?></td>
                                <td><?php echo $jrno; ?></td>
                                <td><?php echo $justi_req; ?></td>
                                <td><?php echo $repo_person; ?></td>
                                <td><?php echo $job_title; ?></td>
                                <td><?php echo $dept_name; ?></td>
                                <td><?php echo $organisation; ?></td>
                                <td><?php echo $category; ?></td>
                                <td><?php echo $high_qual; ?></td>
                                <td><?php echo $expected_ctc; ?></td>
                                <td><?php echo $experience; ?></td>
                                <td><?php echo $no_of_pos; ?></td>
                                <td><?php echo $location; ?></td>
                                <td><?php echo $expertise; ?></td>
                                <td><?php echo $hier_level; ?></td>
                                <td><?php echo $empname; ?></td>
                                <td><b><?php echo $status; ?></b></td>
                                <td><b><?php echo $data; ?></b></td>
                                <td><?php echo $manp_date; ?></td>
                                <td><?php echo $aprv_date; ?></td>
                            </tr>
                    <?php }
                        $j++;
                    } ?>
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
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        border: 1px solid black;

        text-align: left;
    }
    th {
        background-color: #bce8f1;
    }

</style>';

$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('manpower_recruitment_report.pdf', 'D');
exit;
?>