<?php
ob_start();
header("Content-Type: application/json");

require_once('../../../../auth.php');
require_once('../../../../config.php');
require_once('../payfunction.php');

if (session_id() == "") {
    session_start();
}
    /* error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1); */

    $sessionid = $_SESSION['ERP_SESS_ID'];
    $limit = $_POST['limit'];
    $page = 1;
    if ($_POST['page']) {
        if ($_POST['page'] > 1) {
            $start = (($_POST['page'] - 1) * $limit);
            $page = $_POST['page'];
        } else {
            $start = 0;
        }
    } else if (isset($_SESSION['pgNum'])) {
        if ($_POST['start'] == 0) {
            $start = 0;
        } else {
            $start = (($_SESSION['pgNum'] - 1) * $limit);
            $page = $_SESSION['pgNum'];
        }
    } else {
        $start = 0;
    }
    $response = array();
    $query = $_POST['query'];
    $pageName = $_POST['pageName'];
    if ($pageName == '') {
        $pageName = $_SESSION['pageName'];
    } else {
        $_SESSION['pageName'] = $pageName;
    }


    $_SESSION['maxRow'] = $limit;
    $_SESSION['pgNum'] = $page;
    $filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . ''; 
    
    /* $response = array();
    $query = $_POST['query'];
    $pageName = $_POST['pageName']; */
    $statement = mysqli_query($con, $query);
    $total_data = mysqli_num_rows($statement);
    //echo $total_data;exit;
    $statement = mysqli_query($con, $filter_query);
    $total_filter_data = mysqli_num_rows($statement);
    $output = "";
    $output1 = "";

    function manualAssignmentDone($con, $reqno)
    {
        $check = mysqli_query($con, "SELECT 1 FROM fin_payment_entry fpe INNER JOIN fin_banking_imports fbi ON fpe.bnkimprt_id = fbi.id WHERE fpe.preqnum = '$reqno' AND fpe.pay_approval_stat != '6' LIMIT 1");
        return mysqli_num_rows($check) > 0;
    }

    if ($pageName == "expreq") {
        if ($total_data > 0) {
            $st = $start + 1;
            while ($fetch = mysqli_fetch_object($statement)) {
                $mainid         = $fetch->mainid;
                $orgId          = $fetch->prj_org_id;
                $reqNumber_main = $fetch->req_no;
                // Basic details
                $emp_fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->req_by);
                $orgname      = getDtls($con, 'organisation', 'prj_organisation', 'id', $orgId);
                $dateformat   = getDateFormat($con);
                $dts          = date($dateformat, strtotime($fetch->created_on));
                //Beneficiary details
                // $bene_id = mysqli_real_escape_string($con, $fetch->beneficiary);
                // $benedeatils = getBeneficiaryDetails($con, $bene_id, "mstr_emp");
                // $emp_account_no = $benedeatils->account_no ? $benedeatils->account_no : 'Not Available';
                // $bankname = $benedeatils->banknm ? $benedeatils->banknm : 'Not Available';
                // $ifsccode = $benedeatils->domtic_ifsc ? $benedeatils->domtic_ifsc : 'Not Available';
                // $branchname = $benedeatils->branchnam ? $benedeatils->branchnam : 'Not Available';
                // $subtyname  = $benedeatils ? (getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $benedeatils->subtype) ?: 'Not Available') : 'Not Available';
                // $benecode = $benedeatils->benecode ? $benedeatils->benecode : 'Not Available'; 


                $bene_id = mysqli_real_escape_string($con, $fetch->beneficiary);
                $benedeatils = getBeneficiaryDetails($con, $bene_id, "mstr_emp");
                // echo $benedeatils; 
                if ($benedeatils != null) {

                    $emp_account_no = !empty($benedeatils->account_no) ? $benedeatils->account_no : 'Not Available';
                    $bankname       = !empty($benedeatils->banknm) ? $benedeatils->banknm : 'Not Available';
                    $ifsccode       = !empty($benedeatils->domtic_ifsc) ? $benedeatils->domtic_ifsc : 'Not Available';
                    $branchname     = !empty($benedeatils->branchnam) ? $benedeatils->branchnam : 'Not Available';
                    $benecode       = !empty($benedeatils->benecode) ? $benedeatils->benecode : 'Not Available';

                    $subtyname = !empty($benedeatils->subtype)
                        ? getDtls($con,'subtypenm','fin_grouping_subtype','id',$benedeatils->subtype)
                        : 'Not Available';

                    $benificiary_name = getBeneficiaryName($con,$benedeatils);

                } else {

                    $emp_account_no = "Not Available";
                    $bankname = "Not Available";
                    $ifsccode = "Not Available";
                    $branchname = "Not Available";
                    $subtyname = "Not Available";
                    $benecode = "Not Available";
                    $benificiary_name = "Not Available";
                }



                // Beneficiary Name
                // $benificiary_name = getBeneficiaryName($con, $benedeatils);
                //Check assignment duplicacy (use EXISTS instead of COUNT for efficiency)
                $manualCheck = mysqli_query($con, "SELECT 1 FROM fin_payment_entry fpe INNER JOIN fin_banking_imports fbi ON fpe.bnkimprt_id = fbi.id WHERE fpe.preqnum = '{$reqNumber_main}' AND fpe.pay_approval_stat != '6' LIMIT 1");
                $hasManualAssignment = mysqli_num_rows($manualCheck) > 0;
                //Output HTML 
                if ($fetch->emergency_pay == '1') {
                // if ($result->emergency_pay == '1') {
                    $output .= '<tr class="text-center" style="background-color: #00e5ff !important">';
                } else {
                    $output .= '<tr class="text-center">';
                }
                $output .= '<td>'
                    . '<input type="checkbox" class="expreq-row-chk" data-mainid="' . $mainid . '" data-reqno="' . $reqNumber_main . '" data-orgid="' . $orgId . '" onclick="onExpReqRowCheck(this)"' . ($hasManualAssignment ? ' disabled' : '') . '>'
                    . '</td>'
                    .'<td>' . $st . '</td>'
                    . '<td>' . $orgname . '</td>'
                    . '<td class="highlighted">' . $reqNumber_main . '</td>'
                    . '<td>' . $dts . '</td>'
                    . '<td>' . $emp_fullname . '</td>'
                    . '<td>' . $fetch->fullname . '</td>'
                    . '<td>' . $fetch->purpose . '</td>'
                    . '<td class="highlighted">&#x20B9 ' . $fetch->total_amount . '</td>'
                    . '<td class="highlighted">' . $emp_account_no . '</td>'
                    . '<td class="highlighted">' . $benificiary_name . '</td>'
                    . '<td>' . $bankname . '</td>'
                    . '<td>' . $branchname . '</td>'
                    . '<td>' . $ifsccode . '</td>'
                    . '<td class="highlighted">' . $subtyname . '</td>'
                    . '<td class="highlighted">' . $benecode . '</td>';

                $output .= '</tr>';
                $st++;
            }
        }
    } 

$end = $limit * $page;
$string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

                $total_links = ceil($total_data / $limit);
                $sr_flink = '';
                $sa_llink = '';
                $previous_link = '';
                $next_link = '';
                $page_link = '';
                $range = 2; // Number of pages to show before and after the current page

                if ($total_links > ($range * 2)) {
                    if ($page < $range + 1) {
                        for ($count = 1; $count <= ($range * 2); $count++) {
                            $page_array[] = $count;
                        }
                        $page_array[] = '...';
                        $page_array[] = $total_links;
                    } else {
                        $end_limit = $total_links - $range;
                        if ($page > $end_limit) {
                            $page_array[] = 1;
                            $page_array[] = '...';
                            for ($count = $end_limit - ($range * 2); $count <= $total_links; $count++) {
                                $page_array[] = $count;
                            }
                        } else {
                            $page_array[] = 1;
                            $page_array[] = '...';
                            for ($count = $page - $range; $count <= $page + $range; $count++) {
                                $page_array[] = $count;
                            }
                            $page_array[] = '...';
                            $page_array[] = $total_links;
                        }
                    }
                } else {
                    for ($count = 1; $count <= $total_links; $count++) {
                        $page_array[] = $count;
                    }
                }
                for ($count = 0; $count < count($page_array); $count++) {
                    if ($page == $page_array[$count]) {
                        $wi = 'active';
                        $page_link .= '
                    <li class="page-item active">
                    <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
                    </li>
                    ';

                        $previous_id = $page_array[$count] - 1;
                        if ($previous_id > 0) {
                            $sr_flink = '<li class="page-item "><a class="page-link" href="javascript:void(0)" data-page_number="1" onClick="navPage(1, \'' . $pageName . '\')">First</a></li>';
                            $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ' , \'' . $pageName . '\')">Previous</a></li>';
                        } else {
                            $sr_flink = '<li class="page-item active"> <a class="page-link" href="#">First</a></li>';
                            $previous_link = '<li class="page-item disabled" ><a class="page-link" href="#">Previous</a></li>';
                        }
                        $next_id = $page_array[$count] + 1;

                        if ($next_id >= $total_links) {
                            $next_link = '<li class="page-item disabled"><a class="page-link" href="">Next</a></li>';
                            $sa_llink = '<li class="page-item active"><a class="page-link" href="">Last</a></li>';
                        } else {
                            $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ' , \'' . $pageName . '\')">Last</a></li>';
                            $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ', \'' . $pageName . '\')">Next</a></li>';
                        }
                    } else {
                        if ($page_array[$count] == '...') {
                            $page_link .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
                        } else {
                            $sa_llink = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ', \'' . $pageName . '\')">Last</a></li>';
                            $page_link .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ', \'' . $pageName . '\')">' . $page_array[$count] . '</a></li>';
                        }
                    }
                }
                $output1 .= $sr_flink . $previous_link . $page_link . $next_link . $sa_llink;
                $output1 .= '
            </ul>
        </nav>
    </div>
</div>'; 



$response = array(
    "tbl"      => $output,
    "pgHtml"   => $output1,
    "pagneNum" => $pageName
);

echo json_encode($response);
exit;