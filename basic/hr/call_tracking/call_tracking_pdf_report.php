<?php
// require_once('../../auth.php');
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');

// if(isset($_GET['type'])) {
    $mpdf = new mPDF('c',    // mode - default ''
    'A4-L',    // format - A4, for example, default ''
    11,     // font size - default 0
    'Calibri',    // default font family
    10,    // margin_left
    10,    // margin right
    10,    // margin top
    10,    // margin bottom
    5,     // margin header
    5,     // margin footer
    'L');  // L - landscape, P - portrait

    // Set a simple Footer including the page number
    $mpdf->setFooter('{PAGENO}');
    ob_start();
    ?>

    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center">Call Tracking Record Lists</h2>
                <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr bgcolor="#bce8f1;">
                            <th class="sorting">Sl No.</th>
                            <th class="text-center sorting">JD no</th>
                            <th class="text-center sorting">Job Title</th>
                            <th class="text-center sorting">Candidate Name</th>
                            <th class="text-center sorting">Type</th>
                            <th class="text-center sorting">Contact</th>
                            <th class="text-center sorting">Email</th>
                            <th class="text-center sorting">Experience</th>
                            <th class="text-center sorting">Location</th>
                            <th class="text-center sorting">CTC</th>
                            <th class="text-center sorting">Requirement Source</th>
                            <th class="text-center sorting">created Date</th>
                            <th class="text-center sorting">created By</th>
                            <th class="text-center sorting">Followup Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if(isset($_GET['action'])){
                                $action = $_GET['action'];
                            }
                            if(isset($_GET['query'])){
                                $query = $_GET['query'];
                            }
                            $newfrmDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : '';
                            $newtoDate = isset($_GET['toDate']) ? $_GET['toDate'] : '';
                            $srcname = isset($_GET['srcname']) ? $_GET['srcname'] : '';
                            $jobtitle = isset($_GET['jobtitle']) ? $_GET['jobtitle'] : '';
                            $searchexperience = isset($_GET['searchexperience']) ? $_GET['searchexperience'] : '';
                            $srclocation = isset($_GET['srclocation']) ? $_GET['srclocation'] : '';
                            $srcemail = isset($_GET['srcemail']) ? $_GET['srcemail'] : '';
                            $srcjdno = isset($_GET['srcjdno']) ? $_GET['srcjdno'] : '';
                            $search_input_all = isset($_GET['search_input_all']) ? $_GET['search_input_all'] : '';
                            $result = mysqli_query($con,$query);
                            if($action == 'all_track_list'){
                                if ($newfrmDate !== 'null' && $newtoDate !== 'null') {
                                    $query .= " AND x.`created_on` BETWEEN '$newfrmDate' AND '$newtoDate'";
                                } else if ($newfrmDate !== 'null') {
                                    $query .= " AND x.`created_on` LIKE '%$newfrmDate%'";
                                } else if ($newtoDate !== 'null') {
                                    $query .= " AND x.`created_on` LIKE '%$newtoDate%'";
                                }

                                if ($srcname != '') {
                                    $query .= " AND `name` LIKE '%$srcname%'";
                                }
                                if ($jobtitle != '') {
                                    $query .= " AND y.`job_title` LIKE '%$jobtitle%'";
                                }
                                if ($searchexperience != '') {
                                    $query .= " AND x.`experience` LIKE '%$searchexperience%'";
                                }
                                if ($srclocation != '') {
                                    $query .= " AND `location` = '$srclocation'";
                                }
                                if ($srcemail != '') {
                                    $query .= " AND `email` LIKE '%$srcemail%'";
                                }
                                if ($srcjdno != '') {
                                    $query .= " AND `jd_no` LIKE '%$srcjdno%'";
                                }
                                if ($search_input_all != '') {
                                    $query .= " AND (`name` LIKE '%" . $search_input_all . "%' OR y.`job_title` LIKE '%" . $search_input_all . "%' OR x.`experience` LIKE '%" . $search_input_all . "%' OR `email` LIKE '%" . $search_input_all . "%' OR `jd_no` LIKE '%" . $search_input_all . "%' OR x.`contact` LIKE '%" . $search_input_all . "%' OR `location` LIKE '%" . $search_input_all . "%' OR DATE_FORMAT(x.`created_on`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%' OR z.`fullname` LIKE '%" . $search_input_all . "%')";
                                }
                                $sortby = " ORDER BY x.created_on DESC ";
                                $query .= $sortby;
                                $result = mysqli_query($con,$query);
                            }
                            if($action == 'call_track_followup_list'){
                                if ($newfrmDate !== 'null' && $newtoDate !== 'null') {
                                    $query .= " AND z.`created_on` BETWEEN '$newfrmDate' AND '$newtoDate'";
                                } else if ($newfrmDate !== 'null') {
                                    $query .= " AND z.`created_on` LIKE '%$newfrmDate%'";
                                } else if ($newtoDate !== 'null') {
                                    $query .= " AND z.`created_on` LIKE '%$newtoDate%'";
                                }

                                if ($srcname != '') {
                                    $query .= " AND z.`name` LIKE '%$srcname%'";
                                }
                                if ($jobtitle != '') {
                                    $query .= " AND z.`job_title` LIKE '%$jobtitle%'";
                                }
                                if ($searchexperience != '') {
                                    $query .= " AND z.`experience` LIKE '%$searchexperience%'";
                                }
                                if ($srclocation != '') {
                                    $query .= " AND z.`location` = '$srclocation'";
                                }
                                if ($srcemail != '') {
                                    $query .= " AND z.`email` LIKE '%$srcemail%'";
                                }
                                if ($srcjdno != '') {
                                    $query .= " AND z.`jd_no` LIKE '%$srcjdno%'";
                                }
                                if ($search_input_all != '') {
                                    $query .= " AND (`name` LIKE '%" . $search_input_all . "%' OR y.`job_title` LIKE '%" . $search_input_all . "%' OR z.`experience` LIKE '%" . $search_input_all . "%' OR `email` LIKE '%" . $search_input_all . "%' OR `jd_no` LIKE '%" . $search_input_all . "%' OR z.`contact` LIKE '%" . $search_input_all . "%' OR `location` LIKE '%" . $search_input_all . "%' OR DATE_FORMAT(z.`created_on`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%' OR m.`fullname` LIKE '%" . $search_input_all . "%')";
                                }
                                $grp_by = " GROUP BY z.`id`";
                                $query .= $grp_by;
                                $sortby = " ORDER BY z.created_on DESC ";
                                $query .= $sortby;
                                $result = mysqli_query($con,$query);
                            }
                            $i=1;
                            while ($fetch = mysqli_fetch_object($result))
                            {
                                $slno = $i;
                                $jd_no = $fetch->jd_no;
                                $job_title = $fetch->job_title;
                                $name = $fetch->name;
                                $qry = mysqli_query($con, "SELECT email, contact FROM hr_call_tracking WHERE contact = '" . $fetch->contact . "' AND email = '" . $fetch->email . "'");
                                if (mysqli_num_rows($qry) > 1) {
                                    $cand_type = 'Exist';
                                } else {
                                    $cand_type = 'New';
                                }
                                $contact = $fetch->contact;
                                $email = $fetch->email;
                                $experience = $fetch->experience;
                                $ctc = $fetch->ctc;
                                $created_on = date('d-m-Y g:i A', strtotime($fetch->created_on));

                                $lctn_qry = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=".$fetch->location);
                                if(mysqli_num_rows($lctn_qry) > 0){
                                    $lctn_ftch = mysqli_fetch_object($lctn_qry);
                                    $lctn_name = $lctn_ftch->lname;
                                } else {
                                    $lctn_name = $fetch->location;
                                }

                                $mstr_type_data =mysqli_query ($con , "SELECT `mstr_type_value` FROM `master_type_dtls` WHERE `id`='".$fetch->mstr_type_dtl_id."'");
                                $res_mstr_data = mysqli_fetch_object($mstr_type_data);
                                $mstr_data = $res_mstr_data->mstr_type_value;

                                $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$fetch->inserted_by'");
                                $ftchnmres = mysqli_fetch_object($ftchnmqry);
                                $emp_name = $ftchnmres->fullname;
                                $sts_qry = mysqli_query($con, "SELECT `followup_status` FROM `hr_call_tracking_followup` WHERE `follow_up_id` = '$fetch->id' ORDER BY id DESC LIMIT 1");
                                if(mysqli_num_rows($sts_qry) > 0){
                                    $sts_ftch = mysqli_fetch_object($sts_qry);
                                    $followup_status = $sts_ftch->followup_status;
                                } else {
                                    $followup_status = '';
                                }
                        ?>
                            <tr>
                              <td><?php echo $slno; ?></td>
                              <td><?php echo $jd_no; ?></td>
                              <td><?php echo $job_title; ?></td>
                              <td><?php echo $name; ?></td>
                              <td><?php echo $cand_type; ?></td>
                              <td><?php echo $contact; ?></td>
                              <td><?php echo $email; ?></td>
                              <td><?php echo $experience; ?></td>
                              <td><?php echo $lctn_name; ?></td>
                              <td><?php echo $ctc; ?></td>
                              <td><?php echo $mstr_data; ?></td>
                              <td><?php echo $created_on;?></td>
                              <td><?php echo $emp_name; ?></td>
                              <td><?php echo $followup_status; ?></td>
                           </tr>
                        <?php $i++; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php
// }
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
$mpdf->Output('call_tracking_report.pdf', 'D');
exit;
?>
