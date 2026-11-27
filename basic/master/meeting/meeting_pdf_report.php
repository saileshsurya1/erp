<?php
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');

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
            <?php
                if(isset($_GET['page'])){
                    $page = $_GET['page'];
                }
                if(!$page){
            ?>
                <div class="full_page">
                    <h2 align="center">Meeting Lists</h2>
                    <table border="1"  style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr bgcolor="#bce8f1;">
                                <th>Sl No</th>
                                <th>Meet No</th>
                                <th>Meet Type</th>
                                <th>Participate Members</th>
                                <th>Meet Date</th>
                                <th>Created By</th>
                                <th>Department Name</th>
                                <th>Created Date</th>
                                <th>Status</th>
                                <th>Status Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if(isset($_GET['query'])){
                                    $query = $_GET['query'];
                                }
                                if(isset($_GET['tab'])){
                                    $tab = $_GET['tab'];
                                }

                                if($query && isset($_GET['action'])){
                                        $newfrmDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : '';
                                        $newtoDate = isset($_GET['toDate']) ? $_GET['toDate'] : '';
                                        $newmeetDate = isset($_GET['meetDate']) ? $_GET['meetDate'] : '';
                                        $searchmeet_id = isset($_GET['searchmeet_id']) ? $_GET['searchmeet_id'] : '';
                                        $searchmeettype = isset($_GET['searchmeettype']) ? $_GET['searchmeettype'] : '';
                                        $members = isset($_GET['members']) ? $_GET['members'] : '';
                                        $creator = isset($_GET['creator']) ? $_GET['creator'] : '';
                                        $dept = isset($_GET['dept']) ? $_GET['dept'] : '';
                                        $dd_status = isset($_GET['dd_status']) ? $_GET['dd_status'] : '';
                                        $search_input_all = isset($_GET['search_input_all']) ? $_GET['search_input_all'] : '';

                                        if ($newfrmDate !== 'null' && $newtoDate !== 'null') {
                                            $query .= " AND x.`created_on` BETWEEN '$newfrmDate' AND '$newtoDate'";
                                        } else if ($newfrmDate !== 'null') {
                                            $query .= " AND x.`created_on` LIKE '%$newfrmDate%'";
                                        } else if ($newtoDate !== 'null') {
                                            $query .= " AND x.`created_on` LIKE '%$newtoDate%'";
                                        }

                                        if ($newmeetDate !== 'null') {
                                            $query .= " AND x.`meet_date` LIKE '%$newmeetDate%'";
                                        }

                                        if ($searchmeet_id != '') {
                                            $query .= " AND x.`meet_id` ='$searchmeet_id'";
                                        }

                                        if ($searchmeettype != '') {
                                            $query .= " AND x.`meet_type`='$searchmeettype'";
                                        }

                                        if($dept!=''){
                                            $query .= " AND x.`dept_name`='$dept'";
                                        }

                                        if($creator!=''){
                                            $query .= " AND x.`created_by`='$creator'";
                                        }

                                        if (trim($members) != '') {
                                            $query .= " AND EXISTS ( SELECT 1 FROM master_meeting_member b WHERE b.meeting_main_id = x.meet_id AND FIND_IN_SET(b.members, '".$members."') > 0 )";
                                        }

                                        if ($dd_status) {
                                            switch ($dd_status) {
                                                case 'pending':
                                                    $query .= " AND (x.`approval_status`='0' OR x.`approval_status`='2')";
                                                    break;
                                                case '01':
                                                    $query .= " AND (x.`approval_status`='1')";
                                                    break;
                                                case '03':
                                                    $query .= " AND (x.`approval_status`='3')";
                                                    break;
                                                case '04':
                                                    $query .= " AND (x.`approval_status`='4')";
                                                    break;
                                                case '06':
                                                    $query .= " AND (x.`approval_status`='6')";
                                                    break;
                                            }
                                        }
                                        if ($search_input_all != '') {
                                            $query .= " AND (x.`meet_id` LIKE '%" . $search_input_all . "%' OR y.`meet_type` LIKE '%" . $search_input_all . "%' OR DATE_FORMAT(x.`meet_date`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%' OR DATE_FORMAT(x.`created_on`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%' OR z.`fullname` LIKE '%" . $search_input_all . "%')";
                                        }

                                        $grpby = " GROUP BY x.`meet_id` ";
                                        $query .= $grpby;
                                        $sortby = " ORDER BY x.`created_on` DESC";
                                        $query .= $sortby;
                                        $result = mysqli_query($con,$query);
                                        } else {
                                            $newquery =  $query ." GROUP BY x.`meet_id` ORDER BY x.`created_on` DESC";
                                            $result = mysqli_query($con,$newquery);
                                        }
                                    $i=1;
                                    $j=1;
                                    while ($fetch = mysqli_fetch_object($result)) {

                                            $sessionid = $_SESSION['ERP_SESS_ID'];
                                            $url = "master/meeting/meeting_approval.php";
                                            $menuid = getMenuById($con, $url);
                                            $sessionid = $_SESSION['ERP_SESS_ID'];
                                            $stat = $fetch->approval_status;
                                            $stage_no = $fetch->approval_stage;
                                            $table = "master_meeting_history";
                                            $fieldname = "meet_main_id";
                                            $refid = $fetch->meet_id;
                                            $refcolmn = "approve_status";
                                            $getfield = "stage_remark";
                                            $empid = $fetch->created_by;
                                            $deptid = getdeptid($con, $empid);
                                            $approver_array = array();
                                            $project_id = $subproj_id = $request_amount ='';
                                            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                                            $approver_array[] = $employeeid;

                                            if ($stat == '0') {
                                                $status = 'Raised';
                                            } else {
                                                $status = getstatus($con, $table, $fieldname, '"'.$refid.'"', $getfield, $refcolmn);
                                            }
                                            //for stage...
                                            if ($stat == '0' || $stat == '2') {
                                                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                            } else {
                                                $data = statuswithother($con, 'master_meeting_history', 'meet_main_id', '"'.$refid.'"', $stat, 'action_by');
                                            }

                                            //for status...//for status color...//for stage color...

                                            $st_style = '';
                                            $stg_cl = '';
                                            switch ($stat) {
                                                case '0':
                                                $status = 'Raised';
                                                $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                                                $stg_cl .= 'color:#cf8e09';
                                                    break;
                                                case '6':
                                                $status = 'Reject';
                                                $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                                                $stg_cl .= 'color:#ed063ed6';
                                                    break;
                                                case '3':
                                                $status = 'Recheck';
                                                $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                                                $stg_cl .= 'color:#a74402';
                                                    break;
                                                case '4':
                                                $status = 'Hold';
                                                $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                                                $stg_cl .= 'color:#696cff';
                                                    break;
                                                case '1':
                                                $status = 'Final Stage';
                                                $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                                                $stg_cl .= 'color:#419f0f';
                                                    break;
                                                default:
                                                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                                                $stg_cl .= 'color:#696cff';
                                            }

                                            //for data fetching...
                                                $meet_id = $fetch->meet_id;
                                                $meet_type = $fetch->meet_type;
                                                $no_emp[] = "No Employees Found.";
                                                $emp_names = isset($fetch->member_fullnames) ? explode(',', $fetch->member_fullnames) : $no_emp;
                                                $meet_date = date('d-m-Y', strtotime($fetch->meet_date));
                                                $empname = $fetch->created_by_fullname;
                                                $created_on = date('d-m-Y h:i:s', strtotime($fetch->created_on));
                                                $dept_name = $fetch->dept_name;
                                                $sessionid = $_SESSION['ERP_SESS_ID'];

                                        if ($tab == 'pending_tab'){
                                            $approver_values = explode(',', $approver_array[0]);
                                            if (in_array($sessionid, $approver_values) ) {

                                        ?>
                                            <tr>
                                                <td><?php echo $i++; ?></td>
                                                <td><?php echo $meet_id; ?></td>
                                                <td><?php echo $meet_type; ?></td>
                                                <td>
                                                    <?php
                                                        foreach ($emp_names as $emp_name) {
                                                            echo '<p>'.$emp_name . '</p>';
                                                        }
                                                    ?>
                                                </td>
                                                <td><?php echo $meet_date; ?></td>
                                                <td><?php echo $empname; ?></td>
                                                <td><?php echo $dept_name; ?></td>
                                                <td><?php echo $created_on; ?></td>
                                                <td><b style="<?php echo $color; ?>"><?php echo $status; ?></b></td>
                                                <td><span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></td>
                                            </tr>
                                        <?php
                                            }   }else{?>
                                                <tr>
                                                <td><?php echo $i++; ?></td>
                                                <td><?php echo $meet_id; ?></td>
                                                <td><?php echo $meet_type; ?></td>
                                                <td>
                                                    <?php
                                                        foreach ($emp_names as $emp_name) {
                                                            echo '<p>'.$emp_name . '</p>';
                                                        }
                                                    ?>
                                                </td>
                                                <td><?php echo $meet_date; ?></td>
                                                <td><?php echo $empname; ?></td>
                                                <td><?php echo $dept_name; ?></td>
                                                <td><?php echo $created_on; ?></td>
                                                <td><b style="<?php echo $color; ?>"><?php echo $status; ?></b></td>
                                                <td><span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></td>
                                            </tr>
                            <?php } $j++; } ?>
                        </tbody>
                    </table>
                </div>
            <?php } else { ?>
                <div class="full_page">
                    <h2 align="center">Meeting Serial Details Lists</h2>
                    <table border="1" align="center" style="border-collapse: collapse;font-family: Arial;" cellpadding="5">
                        <thead>
                            <tr bgcolor="#bce8f1;">
                                <th>ID</th>
                                <th>MEET NO</th>
                                <th>SERIAL NO</th>
                                <th>MEETING DATE</th>
                                <th>MEET TYPE</th>
                                <th>CREATED BY</th>
                                <th>APPROVED DATE & TIME</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if(isset($_GET['query'])){
                                    $query = $_GET['query'];
                                }
                                $i = 1;
                                $result = mysqli_query($con,$query); 
                               while ($res_slno = mysqli_fetch_object($result)) {
                            ?>
                            <tr>
                                <td><?= $i ?></td>
                                <td><i><?= $res_slno->meet_id ?></i></td>
                                <td><?= $res_slno->meet_sl_no ?></td>
                                <td><?= date('d-m-Y', strtotime($res_slno->meet_date)) ?></td>
                                <td><?= $res_slno->m_type ?></td>
                                <td><?= $res_slno->creator ?></td>
                                <td><?= date('d-m-Y g:i A', strtotime($res_slno->approved_date)) ?></td>
                             </tr>
                            <?php $i++; } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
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
$mpdf->Output('meeting_report.pdf', 'D');
exit;
?>
