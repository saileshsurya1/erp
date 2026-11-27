<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');
require_once('../../dbFun.php');
include('../../../approvalmatrixfunction.php'); ?>

<title>View Project Credit Limit</title>

<?php
$previous = $_GET['prv'];
$sessionid = $_SESSION['ERP_SESS_ID'];
$db = new Dbfun($con);
$cr_limit_id = isset($_GET['id']) ? $_GET['id'] : '';

if (!$cr_limit_id) {
    echo "<script>alert('Invalid Request');</script>";
    echo '<script>history.back()</script>';
    exit;
}

// Fetch project credit limit details
$qry = mysqli_query($con, "SELECT * FROM `project_cr_limit` WHERE `id` = '$cr_limit_id'");
$data = mysqli_fetch_object($qry);
$stageNo = $data->stageNo;
$project_id = $data->project_id;

$statusLi = $data->status;
$created_by23 = $data->created_by;
$credit_amount = $data->credit_amount;


// Fetch project name
$project_name = $db->shownamefromidAlt('pname', 'prj_project', "id=$data->project_id");

// Fetch history
$qry_history = mysqli_query($con, "SELECT * FROM `project_cr_limit_history` WHERE `ref_id` = '$cr_limit_id'");
?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Project Credit Limit Details
                    <span class="float-right list_icon mt-1">
                        <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>

        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-body" style="padding:16px 0px 0px 0px !important">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pb-1">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="project_name">Project Name</label>
                            <input type="text" id="project_name" name="project_name" class="form-control" value="<?php echo $project_name; ?>" readonly>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="prj_val">Project Total Value</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                <input type="text" id="prj_val" name="prj_val" class="form-control" value="<?php echo $data->Orginal_value; ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="credit_prcnt">Credit Percentage</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa-solid fa-percent"></i></span>
                                <input type="text" id="credit_prcnt" name="credit_prcnt" class="form-control" value="<?php echo $data->credit_prcnt; ?>%" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="credit_amount">Credit Amount</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                <input type="text" id="credit_amount" name="credit_amount" class="form-control" value="<?php echo $data->credit_amount; ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="stdate">From Date</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" id="stdate" name="stdate" class="form-control" value="<?php echo date('d-m-Y', strtotime($data->form_date)); ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="endate">To Date (Expiry Date)</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" id="endate" name="endate" class="form-control" value="<?php echo date('d-m-Y', strtotime($data->exp_date)); ?>" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel panel-default" style="margin-bottom: 8px;">
            <div class="panel-head  clearfix  bg-dark">
                <h5 class=" fw-bolder ml-1">Action History</h5>
            </div>
            <div class="panel-body p-2">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive" style="max-height: 187px; overflow-y: auto;">
                    <table id="approvalHistoryTable" class="table table-bordered">
                        <thead style="background-color: gainsboro; position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <th class="text-center">Sl. No</th>
                                <!--<th class="text-center">Status</th>-->
                                <th class="text-center">Remark</th>
                                <th class="text-center">Approved By</th>
                                <th class="text-center">Message</th>
                                <th class="text-center">Approved Date</th>
                                <th class="text-center">IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1;
                            while ($history = mysqli_fetch_object($qry_history)) {

                                $approve_by = $history->approve_by;
                                $fullanme = $db->shownamefromidAlt('fullname', 'mstr_emp', "id=$approve_by");
                                $status = $history->status;
                                if ($status == 1) {
                                    $messg = "Finally Approved";
                                    $color = "Green";
                                } else if ($status == 0) {
                                    $messg =  "Pending";
                                    $color = "#ffb019";
                                } else if ($status == 6) {
                                    $messg = "Rejected";
                                    $color = "darkred";
                                } else if ($status == 4) {
                                    $messg = "Hold";
                                    $color = "#fb506e";
                                } else if ($status == 3) {
                                    $messg = "Rechecked";
                                    $color = "#fb506e";
                                } else {
                                    $messg = "passed";
                                    $color = "darkblue";
                                }
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $i; ?></td>
                                    <!--<td class="text-center" style="color:<?php echo $color; ?>"><b><i><?php echo $messg; ?></i></b></td>-->
                                    <td class="text-center"><?php echo $history->remark; ?></td>
                                    <td class="text-center"><?php echo $fullanme; ?></td>
                                    <td class="text-center"><?php echo $history->msg; ?></td>
                                    <td class="text-center"><?php echo date('d-m-Y H:i:s', strtotime($history->approve_date)); ?></td>
                                    <td class="text-center"><?php echo $history->appv_ip; ?></td>
                                </tr>
                            <?php $i++;
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php
        $deptid = getdeptid($con, $created_by23);
        $url = "finance/CreditLimit/ProjectCrL/projectCrList.php";
        $menuid = getMenuById($con, $url);

        $gettable = 'project_cr_limit_history'; //refference table
        $colfield1 = 'ref_id'; //refference table  ref_id column name
        $colfield2 = 'approve_by'; //reffernece tbale column name
        $colfield3 = 'status'; //reffernce table status column name
        $stagenmHistrytble = 'stage'; // Histrory table stage name


        $approver =  checkbutton($con, $menuid, $stageNo, $statusLi, $project_id, '', $deptid, $credit_amount, $gettable, $colfield1, $cr_limit_id, $colfield2, $colfield3, $created_by23, $stagenmHistrytble, '');


        $approvers_array = explode(",", $approver);
        $cntapprvrs = count($approvers_array);


        ?>
        <form action="utlapprove.php" name="form" method="post" class="forms-sample">
            <input type="hidden" name="ParentId" id="" value="<?php echo $cr_limit_id; ?>">
            <input type="hidden" name="menuid" id="" value="<?php echo $menuid; ?>">
            <input type="hidden" name="deptid" id="" value="<?php echo $deptid; ?>">
            <input type="hidden" name="createdBy" id="" value="<?php echo $created_by23; ?>">
            <input type="hidden" name="status" id="" value="<?php echo $statusLi; ?>">
            <input type="hidden" name="stageNo" id="" value="<?php echo $stageNo; ?>">
            <input type="hidden" name="project_name" id="" value="<?php echo $project_name; ?>">

            <?php if (in_array($sessionid, $approvers_array)) { ?>
                <div class="panel panel-default" style="margin-bottom:8px">
                    <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">
                            <div class="nav nav-pills">
                                <ul class="nav nav-tabs ">
                                    <?php if (in_array($sessionid, $approvers_array) && ($statusLi != 6 && $statusLi != 1 && $statusLi != 4)) { ?>
                                        <li class="btn btn-success mr-1" onclick="callme('approve')">Approve</li>

                                        <li class="btn btn-warning mr-1" onclick="callme('recheck')">Recheck</li>

                                        <li class="btn btn-danger mr-1" onclick="callme('reject')">Reject</li>

                                        <li class="btn btn-info mr-1" onclick="callme('hold')">Hold</li>
                                    <?php } ?>
                                    <?php if (in_array($sessionid, $approvers_array) && ($statusLi == 4)) { ?>

                                        <li class="btn btn-primary mr-1" onclick="callme('release')">Release</li>
                                    <?php } ?>
                                </ul>

                            </div>
                        </div>

                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body p-1">
                        <div class="tab-content p-0" id="tab_cntent">
                            <?php if (in_array($sessionid, $approvers_array) && ($statusLi != 6 && $statusLi != 1 && $statusLi != 4)) { ?>
                                <div class="tab-pane fade active in" id="approvel-pills">
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="approve">
                                                    <h5 class="fw-bolder m-0">Approver Message</h5>
                                                </label>
                                                <textarea class="form-control" name="message" id="appr_msg" rows="3" style="resize: none;" placeholder="Mention Description"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">

                                            <button type="submit" name="approve_submit" id="approve_Submit" onclick="return aprve()" class="btn btn-success mr-2 mt-4">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            <?php } else if (in_array($sessionid, $approvers_array) && ($statusLi == 4)) { ?>
                                <div class="tab-pane fade active in" id="release-pills">
                                    <div class="row">
                                        <!-- <form action="util_approve.php" method="post" enctype="multipart/form-data" id="releaseformdata"> -->
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="cancel_rf">
                                                    <h5 class="fw-bolder m-0">Release Message</h5>
                                                </label>
                                                <textarea class="form-control" name="message" id="release_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                            <button type="submit" name="release_Submit" id="release_Submit" onclick="return rels()" value="SUBMIT" class="btn btn-success mr-2 mt-4">SUBMIT</button>
                                        </div>
                                        <!-- </form> -->
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>

                </div>
            <?php } ?>

        </form>


    </section>
</div>

<script>
    $(document).ready(function() {
        $('#backButton').on('click', navigateBack);

    })

    function navigateBack(event) {
        if (event) event.preventDefault();
        let parentReloaded = false;

        var previousPageURLs = sessionStorage.getItem('previousPageURLsSpjCrl');
        if (previousPageURLs) {
            window.location.href = previousPageURLs;
        } else {
            <?php
            $redirectUrl = '';
            if ($previous == 'lst1') {
                $redirectUrl = 'projectCrList.php';
            } else if ($previous == 'lst2') {
                $redirectUrl = 'projectCrListApv.php';
            } else {
                $redirectUrl = 'MyprojectCrList.php';
            }
            echo "window.location.href = '" . addslashes($redirectUrl) . "';";
            ?>
        }

    }

    function callme(type) {
        $.ajax({
            url: "../modals.php",
            method: "POST",
            data: {
                type: type
            },
            success: function(data) {
                var $tabContent = $('#tab_cntent');
                $tabContent.empty();
                var obj = JSON.parse(data);
                $tabContent.html(obj['pgHtml']);
                console.log(obj['pgHtml']);
            }

        });
    }

    function aprve() {
        var msg = $('#appr_msg').val().trim();
        if (msg === '') {
            alert('Please provide the Message !')
            $("#appr_msg").css("border", 'red');
            $('#appr_msg').css("border", "1px solid red");
            $('#appr_msg').focus();
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Approve ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the default action if user cancels
        } else {
            $("form").submit();
        }
    }

    function reck() {
        var msg = $('#rechk_msg').val().trim();
        if (msg === '') {
            alert('Please provide the Message !')
            $("#rechk_msg").css("border", 'red');
            $('#rechk_msg').css("border", "1px solid red");
            $('#rechk_msg').focus();
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Recheck ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the default action if user cancels
        } else {
            $("form").submit();
        }
    }

    function cencel() {
        var msg = $('#cancel_rf').val().trim();
        if (msg === '') {
            $("#cancel_rf").css("border", 'red');
            $("#cancel_rf").css("border", "1px solid red");
            $('#cancel_rf').focus();
            alert('Please provide a reject reason.');
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Reject ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the form submission if user cancels
        } else {
            $('form').submit(); // Submit the form if user confirms
        }
    }

    function hold() {
        var hold_days = $("#hold_days").val();
        var msg = $('#hold_msg').val().trim();
        if (hold_days == "") {
            $("#hold_days").css('border', '1px solid red');
            $("#hold_days").focus();
            return false;
        }
        if (msg === '') {
            $("#hold_msg").css("border", "1px solid red");
            $('#hold_msg').focus();
            alert('Please provide a Hold reason.');
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Hold ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the form submission if user cancels
        } else {
            $('form').submit(); // Submit the form if user confirms
        }
    }

    function rels() {
        var msg = $('#release_msg').val().trim();
        if (msg === '') {
            $("#hold_msg").css("border", "1px solid red");
            $('#hold_msg').focus();
            alert('Please provide a Release reason.');
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Release ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the form submission if user cancels
        } else {
            $('form').submit(); // Submit the form if user confirms
        }
    }
</script>
<?php require_once('../../../new_footer.php'); ?>