<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include_once "../../../erp_reports/all_activity/function.php";

$sessionid = $_SESSION['ERP_SESS_ID'];
$user_ip = $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;

date_default_timezone_set('Asia/Kolkata');

// used for all activity report Santosh
$module = "Finance";
$sub_module = "Credit Limit";
$sub_sub_module = "Project Credit Limit";
$sub_sub_module2 = "Project Credit Limit Details";
// End


$datetime = date('Y-m-d H:i:s');

$maintable = 'project_cr_limit';
$historytable = 'project_cr_limit_history';

function updateStatus($con, $maintable, $ParentId, $status, $stageNo)
{
    $query = "UPDATE $maintable SET status='$status', stageNo='$stageNo' WHERE id='$ParentId'";
    return mysqli_query($con, $query) or die(mysqli_error($con));
}

function insertHistory($con, $historytable, $ParentId, $message, $status, $stageNo, $remarks, $created_by, $datetime, $user_ip)
{

    $query = "INSERT INTO $historytable (ref_id, msg, status, stage, remark, approve_by, approve_date, appv_ip) VALUES ('$ParentId', '$message', $status, $stageNo, '$remarks', '$created_by', '$datetime', '$user_ip')";
    return mysqli_query($con, $query) or die(mysqli_error($con));
}




function handleApproval($con, $maintable, $historytable, $sessionid, $user_ip, $datetime, $curent_apprver_name, $createdBy, $module, $sub_module, $sub_sub_module, $sub_sub_module2)
{
    $ParentId = $_POST['ParentId'];
    $message = $_POST['message'];
    $menuid = $_POST['menuid'];
    $deptid = $_POST['deptid'];
    $stageNo = $_POST['stageNo'];
    $project_name = $_POST['project_name'];

    $parent_id = mysqli_fetch_object(mysqli_query($con, "SELECT id FROM module_approval_matrix WHERE menu_id = '$menuid'"))->id;
    $approval_stage = mysqli_query($con, "SELECT stage_no FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stageNo' ORDER BY stage_no ASC LIMIT 1");

    if (mysqli_num_rows($approval_stage) > 0) {
        $appro_stage_no = mysqli_fetch_object($approval_stage)->stage_no;
    } else {
        $appro_stage_no = 0;
    }

    if ($appro_stage_no == 0) {
        $curent_status = 1;
        $updatestage_no = 11;
    } else {
        $curent_status = 2;
        $updatestage_no = $appro_stage_no;
    }

    $remarks = getdynamicRemarks($con, $parent_id, $appro_stage_no);

    if (
        updateStatus($con, $maintable, $ParentId, $curent_status, $updatestage_no) &&
        insertHistory($con, $historytable, $ParentId, $message, $curent_status, $updatestage_no, $remarks, $sessionid, date('Y-m-d H:i:s'), $user_ip)
    ) {

        if ($curent_status == 1) {

            $notificationmsg = "$project_name Credit Limit " . ucfirst($remarks) . "";

            saveNotice($con, $ParentId, 'Project Credit Limit', '', "finance/CreditLimit/ProjectCrL/ProjectCrLimitView.php?id=$ParentId", '', $notificationmsg, $createdBy,  $sessionid, $datetime);
            // Santosh
            $sts_dtls = "Final Approval"; // put action status details
            $module_dtls = "finance/CreditLimit/ProjectCrL/ProjectCrLimitView.php?id=" . $ParentId;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $user_ip, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End
        } else {
            $next_approver = getapprover($con, $menuid, $updatestage_no, $curent_status, '', '', $deptid, '', $createdBy);

            $notificationmsg = "$project_name Credit Limit " . ucfirst($remarks) . " by: $curent_apprver_name, now pending from your side.";
            saveNotice($con, $ParentId, 'Project Credit Limit', '', "finance/CreditLimit/ProjectCrL/ProjectCrLimitView.php?id=$ParentId", '', $notificationmsg, $next_approver,  $sessionid, $datetime);

            // Santosh
            $sts_dtls = "Approved"; // put action status details
            $module_dtls = "finance/CreditLimit/ProjectCrL/ProjectCrLimitView.php?id=" . $ParentId;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $user_ip, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End
        }
?>
        <script>
            alert('Project Credit limit Status Updated.. !!')
            var previousPageURLs = sessionStorage.getItem('previousPageURLsSpjCrl');
            if (previousPageURLs) {
                window.location.href = previousPageURLs;
            } else {
                window.location.href = "ProjectCrLimitView.php?id=<?php echo $ParentId ?>&prv=lst2";
            }
        </script>
    <?php
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $ParentId = $_POST['ParentId'];
    $message = $_POST['message'];
    $createdBy = $_POST['createdBy'];
    $stageNo = $_POST['stageNo'];
    $remarks = '';
    $curent_status = 0;
    $updatestage_no = 0;

    $dak = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$sessionid' ");
    $row = mysqli_fetch_object($dak);
    $curent_apprver_name = $row->fullname;

    switch (true) {
        case isset($_POST['approve_submit']):
            handleApproval($con, $maintable, $historytable, $sessionid, $user_ip, $datetime, $curent_apprver_name, $createdBy, $module, $sub_module, $sub_sub_module, $sub_sub_module2);
            break;

        case isset($_POST['cancel_submit']):
            $curent_status = 6;
            $updatestage_no = $stageNo;
            $remarks = "Cancelled";

            // Santosh
            $sts_dtls = "Cancelled"; // put action status details
            $module_dtls = "finance/CreditLimit/ProjectCrL/ProjectCrLimitView.php?id=" . $ParentId;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $user_ip, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End
            break;

        case isset($_POST['recheck_submit']):
            $curent_status = 3;
            $updatestage_no = $stageNo;
            $remarks = "Rechecked";
            // Santosh
            $sts_dtls = "Rechecked"; // put action status details
            $module_dtls = "finance/CreditLimit/ProjectCrL/ProjectCrLimitView.php?id=" . $ParentId;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $user_ip, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End
            break;

        case isset($_POST['hold_Submit']):
            $curent_status = 4;
            $updatestage_no = $stageNo;
            $remarks = "Hold";

            // Santosh
            $sts_dtls = "Hold"; // put action status details
            $module_dtls = "finance/CreditLimit/ProjectCrL/ProjectCrLimitView.php?id=" . $ParentId;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $user_ip, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End
            break;

        case isset($_POST['release_Submit']):
            $curent_status = 2;
            $updatestage_no = $stageNo;
            $remarks = "Released";

            // Santosh
            $sts_dtls = "Released"; // put action status details
            $module_dtls = "finance/CreditLimit/ProjectCrL/ProjectCrLimitView.php?id=" . $ParentId;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $user_ip, $sessionid, $sub_sub_module, $sub_sub_module2);
            // End
            break;
    }

    if (
        $curent_status && updateStatus($con, $maintable, $ParentId, $curent_status, $updatestage_no) &&
        insertHistory($con, $historytable, $ParentId, $message, $curent_status, $updatestage_no, $remarks, $sessionid, $datetime, $user_ip)
    ) {

        $notificationmsg = "$project_name Credit Limit " . ucfirst($remarks) . "";
        saveNotice($con, $ParentId, 'Project Credit Limit', '', "finance/CreditLimit/ProjectCrL/ProjectCrLimitView.php?id=$ParentId", '', $notificationmsg, $createdBy,  $sessionid, $datetime); ?>
        <script>
            alert('Project Credit limit Status Updated.. !!')
            var previousPageURLs = sessionStorage.getItem('previousPageURLsSpjCrl');
            if (previousPageURLs) {
                window.location.href = previousPageURLs;
            } else {
                window.location.href = "ProjectCrLimitView.php?id=<?php echo $ParentId ?>&prv=lst2";
            }
        </script>

    <?php
    }
    ?>
    <script>
        var previousPageURLs = sessionStorage.getItem('previousPageURLsSpjCrl');
        if (previousPageURLs) {
            window.location.href = previousPageURLs;
        } else {
            window.location.href = "ProjectCrLimitView.php?id=<?php echo $ParentId ?>&prv=lst2";
        }
    </script>
<?php
}
