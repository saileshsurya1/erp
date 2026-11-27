<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');

if (isset($_POST['usrsbmt'])) // Add query
{
    $party_type = mysqli_real_escape_string($con, $_POST['party_type']); // Prevent SQL-Injection
    $comments = mysqli_real_escape_string($con, $_POST['comments']);
    $stage_no = 0;
    $status = 0;
    $created_on = date('Y-m-d H:i:s');
    $created_by = $_SESSION['ERP_SESS_ID'];

    $query = "INSERT INTO `leg_party_type`(`party_type`, `comments`, `created_by`, `created_on`, `stage_no`, `status`) VALUES ('$party_type', '$comments', '$created_by', '$created_on', '$stage_no', '$status')";
    $sql = mysqli_query($con, $query);
    $partyid = mysqli_insert_id($con);
    if ($sql) {

        $hold_days = '0';
        $created_by = $_SESSION['ERP_SESS_ID'];
        $message = mysqli_real_escape_string($con, $_POST['comments']);
        $remark = "Request Raised";
        $stage_no = '0';
        $hold_end_date = '0000-00-00';
        $act_status = '0';
        $created_at = date("Y-m-d H:i:s");
        $ip_address = $_SERVER['REMOTE_ADDR'];
        //$userAgent = $_SERVER['HTTP_USER_AGENT'];
        //$deviceID = md5($ip_address . $userAgent);

        $history_query = "INSERT INTO `leg_party_type_history_dtls`(`party_id`, `message`, `hold_days`, `hold_end_date`, `remarks`, `created_by`, `created_on`, `check_status`, `stage_no`, `ip_address`) VALUES ('$partyid', '$message', '$hold_days', '$hold_end_date', '$remark', '$created_by', '$created_at', '$act_status', '$stage_no','$ip_address')";
        $history_sql = mysqli_query($con, $history_query);
        $lstinst_id = mysqli_insert_id($con);
        if ($history_sql) {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = "master/legal/party_type/all_party_type.php";
            $menuid = getMenuById($con, $url);
            $stage_no = 0;
            $status = 0;
            $qry = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE `id` = '$sessionid'");
            $fetch = mysqli_fetch_object($qry);
            $created_by = $fetch->fullname;
            $deptid = getdeptid($con, $sessionid);
            $employeeid = $history_sql['created_by'];
            $project_id = '';
            $subproj_id = '';
            $request_amount = '';
            $req_no = '';
            $approval_date = date("Y-m-d H:i:s");
            $reciever = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $sessionid);
            $notificationmsg = "Party type: " . $_POST['party_type'] . " is Created Successfully by :  " . $created_by . ". "; //notification msg
            saveNotice($con, $partyid, "Party Type", $_POST['party_type'], $url, $request_amount, $notificationmsg, $reciever, $sessionid, $approval_date);
            //===========Work Flow Notification============
            echo "<script>alert('Party Type Details Added Successfully.')</script>";
            echo "<script>";
            echo "document.location='all_party_type.php'";
            echo "</script>";
        }
    }
}

?>
<style>
    .required::after {
        content: '*';
        color: red;
    }
</style>

<title>Add Party Type Details : Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                <div class="panel tabbed-panel panel-success">
                    <div class="clearfix panel-heading px-2">
                        <div class="col-lg-11 col-md-11 col-sm-11 col-xs-11">
                            <h4 class="text-center fw-bolder">Add Party</h4>
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 panel-title pull-right mt-1">
                            <div class="list_icon text-right">
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="party_type" class="required">Party Type</label>
                                        <input type="text" class="form-control" name="party_type" id="party_type" value="" placeholder="Enter Party Type" autocomplete="off">
                                        <div class="col-md-12" id="errorparty_Type" style="display:none;" align="center">
                                            <span style="color:red;font-size: 10px;" id="party_typemsg"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="comments" class="required">Comments:</label>
                                        <textarea class="form-control" name="comments" id="comments" placeholder="Enter any comments" autocomplete="off"></textarea>
                                    </div>
                                    <div class="col-md-12" id="errorcomments" style="display:none;" align="center">
                                        <span style="color:red;font-size: 10px;" id="commentsmsg"></span>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12">
                                    <input type="submit" name="usrsbmt" id="usrsbmt" value="Submit" class="btn btn-success mr-2 mt-2 mb-2" style="float:right;">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    // Form Validation
    $(document).ready(function() {
        $("input[type='text']").on("input", function() {
            $(this).css("border-color", "");
        });
        $("input[type='number']").on("input", function() {
            $(this).css("border-color", "");
        });
        $("textarea").on("input", function() {
            $(this).css("border-color", "");
        });

        $("#usrsbmt").click(function() {
            $("input[type='text']").css("border-color", "");
            $("input[type='number']").css("border-color", "");
            var party_type = $("#party_type").val();
            var comments = $("#comments").val();

            // Checking for Blank Fields.
            if (party_type == '') {
                $("#party_typemsg").html("! Select The Party Type");
                $("#errorparty_Type").show().delay(6000).fadeOut();
                $('#party_type').css("border", "1px solid #ec1313");
                $('#party_type').focus();
                return false;
            } else if (comments == '') {
                $("#commentsmsg").html("! Select The Party Type");
                $("#errorcomments").show().delay(6000).fadeOut();
                $('#comments').css("border", "1px solid #ec1313");
                $('#comments').focus();
                return false;
            } else {
                return true;
            }
        });
    });
</script>