<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../dbFunctions.php');
include_once('../../new_header.php');
include('../../approvalmatrixfunction.php');

$history = "-1";
$page = "pfrapproval.php";
$prsnid = $_SESSION['ERP_SESS_ID'];
// $user_ip = $_SERVER['REMOTE_ADDR'];
$user_ip = isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR'];

$_SESSION['user_ip'] = $user_ip;

$id = $_GET['id'];
$db = new Dbfunctions($con);
?>
<title>Credit Limit</title>
<?php
$sql_fetch = mysqli_query($con, "SELECT x.*,y.vendor_name,z.fullname FROM prj_credit_lmt_vndr x LEFT JOIN prj_vendor y ON(x.vndr_id = y.id) LEFT JOIN mstr_emp z ON (x.created_by = z.id) WHERE  x.credit_type='Joborder' AND x.id = $id");

$fetch = mysqli_fetch_object($sql_fetch);

$credit_type = $fetch->credit_type;
$id = $fetch->id;
$vendor_name = $fetch->vendor_name;
$jo_no = $fetch->jo_no;
$job_value = $fetch->job_value;
$vendor_credit_prcnt = $fetch->vendor_credit_prcnt;
$gst_amount = $fetch->gst_amount;
$fullname = $fetch->fullname;
$created_on = $fetch->created_on;
$todt_Expdt = $fetch->todt_Expdt;
$fromdt = $fetch->fromdt;
$created_by = $fetch->created_by;
$status = $fetch->status;
?>

<style>
    .table-responsive {
        overflow-y: auto;
        max-height: 400px;
        border: 1px solid #dcd3d3;

    }

    .sticky-thead {
        position: sticky;
        top: -1px;
        z-index: 1;

    }

    /* for firefox and other bowser table border style  */
    table {
        width: 100%;
        /* text-align: center; */
        border-collapse: separate;
        /* Don't collapse */
        border-spacing: 0;
    }

    table th {
        /* Apply both top and bottom borders to the <th> */
        border-top: 2px solid;
        border-bottom: 2px solid;
        border-right: 2px solid;
        text-align: center;
    }

    table td {
        /* For cells, apply the border to one of each side only (right but not left, bottom but not top) */
        border-bottom: 2px solid;
        border-right: 2px solid;
    }

    table th:first-child,
    table td:first-child {
        border-left: 2px solid;
    }

    table thead th {
        position: sticky;
        top: 0;
        background-color: #e0cfb0;
    }

    .table>thead>tr>th,
    .table>tbody>tr>td {
        vertical-align: middle;
    }
    .chat-panel .panel-body {
    max-height: 350px;
    overflow-y: scroll;
}
</style>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-10 col-md-10 col-sm-9 col-xs-9">

                <h4 class="float-left"><b>Vendor <?php if ($credit_type == 'Joborder') {
                                                        echo 'Job Order';
                                                    } else echo "Overall"; ?> Credit Limit</b></h4>

            </div>

            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-3">
                <div class="list_icon text-right mt-1">
                    <a onClick='javascript:history.go(<?php if (isset($msg)) {
                                                            echo '-1';
                                                        } else {
                                                            echo $history;
                                                        } ?>)'><i class="fa-solid fa-square-left fa-2xl"></i></a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom">Credit Request Details:</h5>


                <form name="form" method="post" class="forms-sample">
                    <div class="form-row mt-1">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="cmpny_nme">Vendor Name :</label>
                                <?php echo  $vendor_name; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="po_no">Job Order Number : </label>
                                <?php echo $jo_no;  ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="po_no">Job Order Value </label>
                                &#8377 <?php echo $job_value; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="cmpny_nme">Credit Percentage : </label>
                                <?php echo $vendor_credit_prcnt ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="po_no">Credit Amount : </label>
                                <b style="color:red">&#8377 <?php echo $gst_amount; ?></b>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="empname">Start Date :</label>
                                <?php
                                $dt = new DateTime($fromdt);
                                echo date_format($dt, 'd-M-Y') ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="empname">Expiry Date :</label>
                                <?php
                                $dt = new DateTime($todt_Expdt);
                                echo date_format($dt, 'd-M-Y') ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="empname">Created By :</label>
                                <?php echo $fullname ;?>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <?php

            $url = "finance/CreditLimit/vw_credit_limit_req.php";
            $menuid = getMenuById($con, $url);
            $stage_no = $db->shownamefromidAlt("stage", "prj_credit_lmt_vndr", "id =$id");
            $status = $db->shownamefromidAlt('status', "prj_credit_lmt_vndr", "id =$id");
            $deptid = getdeptid($con, $created_by); // to get dept id
            $total_amnt = $gst_amount;
            $gettable = 'prj_credit_lmt_vndr_approve'; //refference table
            $colfield1 = 'prjm_id'; //refference table  ref_id column name
            $refdata1 = $id; //main table id
            $colfield2 = 'approve_by'; //reffernece tbale column name
            $colfield3 = 'status'; //reffernce table status column name

            $approver =  checkbutton($con, $menuid, $stage_no, $status, '', '', $deptid, $total_amnt, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by);

            $approvers_array = explode(",", $approver);
            $cntapprvrs = count($approvers_array);
            $sessionid = $_SESSION['ERP_SESS_ID'];

            ?>

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <?php if (in_array($sessionid, $approvers_array) && $status != 6 && $status != 1) { ?>

                        <div class="panel-heading clearfix p-1 bg-dark">
                            <div class="pull-left">
                                <div class="nav nav-pills">
                                    <?php
                                    if ($cntapprvrs != 0 && $status != 1 && $status != 6 && $status != 4) {
                                    ?>
                                        <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approval</a>
                                        <!-- <a class="btn btn-primary" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a> -->
                                        <!-- <a class="btn btn-warning" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a> -->
                                    <?php } else if (in_array($sessionid, $approvers_array) && $status == 4 && $status != 6 && $cntapprvrs != 0) { ?>
                                        <a class="btn btn-primary" href="#release-pills" role="button" data-toggle="tab" aria-expanded="false">Release</a>
                                    <?php } ?>
                                    <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                                </div>
                            </div>


                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body p-1">
                            <div class="tab-content p-0">
                                <?php if ($status != 4) { ?>
                                    <div class="tab-pane fade active in" id="approvel-pills">
                                        <div class="row">
                                            <form action="util_approve.php" method="post" enctype="multipart/form-data" id="approveformdata">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="approve">
                                                            <h5 class="fw-bolder m-0">Approver Reason</h5>
                                                        </label>
                                                        <textarea class="form-control" name="appr_msg" id="appr_msg" rows="3" style="resize: none;" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" name="mainT_id" value="<?php echo $refdata1; ?>" id="mainT_id">
                                                    <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                                                    <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                                                    <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
                                                    <button type="submit" name="approve_submit" id="approve_Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="hold-pills">
                                        <div class="row">
                                            <form action="util_approve.php" method="post" enctype="multipart/form-data" id="holdformdata">
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <div class="form-group">
                                                        <label>Hold Days</label>
                                                        <input type="number" class="form-control" name="hold_days" id="hold_days">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <div class="form-group">
                                                        <label for="hold_msg">
                                                            <h5 class="fw-bolder m-0">Hold Message</h5>
                                                        </label>
                                                        <textarea class="form-control" name="hold_msg" id="hold_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <input type="hidden" name="mainT_id" value="<?php echo $refdata1; ?>" id="mainT_id">
                                                    <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                                                    <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">


                                                    <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
                                                    <button type="submit" name="hold_Submit" id="hold_Submit"  class="btn btn-success mr-2 mt-4">SUBMIT</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                <?php } else if ($status == 4) { ?>
                                    <div class="tab-pane fade active in" id="release-pills">
                                        <div class="row">
                                            <form action="util_approve.php" method="post" enctype="multipart/form-data" id="releaseformdata">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="cancel_rf">
                                                            <h5 class="fw-bolder m-0">Release Message</h5>
                                                        </label>
                                                        <textarea class="form-control" name="release_msg" id="release_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" name="mainT_id" value="<?php echo $refdata1; ?>" id="mainT_id">
                                                    <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                                    <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                                                    <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                                                    <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
                                                    <button type="submit" name="release_Submit" id="release_Submit" value="SUBMIT" class="btn btn-success mr-2 mt-4">SUBMIT</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                <?php } ?>
                                <div class="tab-pane fade" id="reject-pills">
                                    <form action="util_approve.php" method="post" enctype="multipart/form-data" id="cancelformdata">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="cancel_rf">
                                                        <h5 class="fw-bolder m-0">Reject Reason</h5>
                                                    </label>
                                                    <textarea class="form-control" name="cancel_rf" id="cancel_rf" rows="3" style="resize: none;" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" name="mainT_id" value="<?php echo $refdata1; ?>" id="mainT_id">
                                                <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                                <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                                                <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                                                <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">


                                                <button type="submit" name="cancel_submit" id="cancel_submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                            </div>
                                    </form>
                                </div>

                            </div>
                        </div>
                </div>
            <?php } ?>
            <!-- /.panel-body -->
            </div>
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" >
            <div class="chat-panel panel panel-default">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved History:</h5>
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body p-1" style="max-height:250px; height: unset">
                    <div class="table-responsive" style="border: none;">
                        <table class="table table-striped table-bordered table-hover p-0">
                            <thead>
                                <tr class="bg-success">
                                    <th class="text-center ">Sl. No</th>
                                    <th class="text-center ">Status</th>
                                    <th class="text-center ">Message</th>
                                    <th class="text-center ">Name</th>
                                    <th class="text-center ">Action Date</th>
                                    <th class="text-center ">IP Address (Action time's)</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $url = "finance/CreditLimit/vw_credit_limit_req_overall.php";
                            $menuid = getMenuById($con, $url);
                            $squery = mysqli_query($con, "SELECT * FROM `prj_credit_lmt_vndr_approve` WHERE prjm_id ='$id' ORDER BY id ASC ");
                            $row = mysqli_num_rows($squery);
                            if ($row > 0) {
                                $i = 0;
                                while ($row = mysqli_fetch_object($squery)) {
                                    $hid = $row->id;
                                    $prjm_id = $row->prjm_id;
                                    $dtlmsg = $row->dtlmsg;
                                    $approve_by = $row->approve_by;
                                    $fulname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$approve_by");
                                    $status = $row->status;
                                    $stageNo = $row->stage;

                                    $approve_date = $row->approve_date;
                                    $appv_ip = $row->appv_ip;
                                    $i++;

                                    $deptid = getdeptid($con, $created_by);
                                    $table = "prj_credit_lmt_vndr_approve";
                                    $fieldname = "prjm_id";
                                    $getfield = "sts_remark";
                                    $refid = $prjm_id;
                                    $refcolmn = "status";

                                    if ($status == 6) {
                                        $invno = $cinvno;
                                        $stname = "Cancelled";
                                        $ststyle = "canstyle";
                                    } else if ($status == 0) {
                                        $stname = "Raised";
                                        $ststyle = "penstyles";
                                    } else if ($status == 2) {
                                    
                                        $stname = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                        if ($stname == 'Not Available') {
                                            $stname = "Passed-1";
                                        }
                                        $ststyle = "initialstyle";
                                    } else if ($status == 1) {
                                        $stname = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                        if ($stname == 'Not Available') {
                                            $stname = "Approved-1";
                                        }
                                        $ststyle = "appstyle";
                                    } else if ($status == 3) {
                                        $stname = "Recheck Request";
                                        $ststyle = "rchkstyles";
                                    }
                            ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i; ?></td>
                                        <td class="text-center"> <span class="<?php echo $ststyle ?>"><b><?php echo $stname; ?></b></span></td>
                                        <td class="text-center"><?php echo $dtlmsg; ?></td>
                                        <td class="text-center"><?php echo $fulname; ?></td>
                                        <td class="text-center"><?php echo $approve_date; ?></td>
                                        <td class="text-center"><?php echo $appv_ip; ?></td>
                                    </tr>
                            <?php  }
                            } else {
                                echo "<tr><td colspan ='6' class='text-center text-danger'>No History Found</td></tr>";
                            } ?>
                        </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-----------------Collapsible Panel: ------------->

</div>
</section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>


<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
</script>

<script>
    $(document).ready(function() {
        $('#approve_Submit').on('click', function(event) {
            var msg = $('#appr_msg').val().trim();
            var mainT_id = $("#mainT_id").val();
            var menu_id = $("#menu_id").val();
            var status = $("#status").val();
            var stage_no = $("#stage_no").val();
            var creator = $("#creator").val();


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
                $("#approveformdata").submit();
            }

        });
        $('#cancel_submit').on('click', function(event) {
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
                $('#cancelformdata').submit(); // Submit the form if user confirms
            }
        });
        $('#hold_Submit').on('click', function(event) {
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
                $('#holdformdata').submit(); // Submit the form if user confirms
            }
        });
        $('#release_Submit').on('click', function(event) {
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
                $('#releaseformdata').submit(); // Submit the form if user confirms
            }
        });

    });
</script>
