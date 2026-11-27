<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php'); /// dynamic approve_status
require_once('../../../new_header.php'); //-  for header
?>
<title>View Village </title>
<?php
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
$id = $_GET['id'];
$menulink_url = 'master/manage_location/manage_village/village_aprvl_list.php';
$menuid = getMenuById($con, $menulink_url); // provide menu id
$sessionid = $_SESSION['ERP_SESS_ID'];

$test = "SELECT x.*,y.sname,z.distname,b.blockname,g.gpname FROM prj_village x LEFT JOIN prj_gpanchayat g ON g.id = x.gid LEFT JOIN prj_block b ON b.id = x.bid LEFT JOIN prj_state y ON y.id = x.sid LEFT JOIN prj_district z ON z.id = x.did WHERE x.id = '$id'";
$result = mysqli_query($con, $test);
$fetch = mysqli_fetch_object($result);
$main_id = $fetch->id;
$unq_id = $fetch->unique_id;
$org_id = $fetch->org_id;
$prj_id = $fetch->prj_id;
$sprj_id = $fetch->sprj_id;
$st_nm = $fetch->sname;
$dist_nm = $fetch->distname;
$blk_nm = $fetch->blockname;
$gp_nm = $fetch->gpname;
$vlg_nm = $fetch->villagename;
$created_by = $fetch->created_by;
$created_bynm = getAllemployeedetails($con, $created_by);
$created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
$approve_status = $fetch->status;
$stage_no = $fetch->stage_no;
$deptid = getdeptid($con, $created_by);
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-2 text-center">View Village Details
                    <span class="pull-right">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1,<?php echo $id ?>);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2,<?php echo $id ?>)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-lg"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <legend style="color: #5bc0de; ">
                    <h5><b>Village Info :</b></h5>
                </legend>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>State Name:</strong></label>
                        <?php echo $st_nm; ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>District Name :</strong></label>
                        <?php echo $dist_nm; ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>Block Name :</strong></label>
                        <?php echo $blk_nm; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>Gramapanchayat Name :</strong></label>
                        <?php echo $gp_nm; ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>Village Name :</strong></label>
                        <?php echo $vlg_nm; ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>Unique Id :</strong></label>
                        <?php echo $unq_id; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>Created By :</strong></label>
                        <?php echo $created_bynm; ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label><strong>Created On :</strong></label>
                        <?php echo $created_on; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Approval Section Start -->
        <?php
        $histrytable = "prj_village_history_details"; //- history table 
        $history_fornid = "parent_id";
        $histry_apvlid = "created_by"; //= history table approve_status by id
        $histry_act_status = 'approve_status'; //= history table where approve_status status store
        $histry_remrk = "remark"; //history table 
        $stagenocol = "stage_no"; //- history table stage no
        $request_amount = "";
        $group_id_name = "group_id";

        $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_name, $histrytable, $where);

        if ($approve_status == 4) {
            $query = "SELECT created_by FROM prj_village_history_details WHERE parent_id = '$id' ORDER BY id DESC LIMIT 1";
            $asql = mysqli_query($con, $query);
            $fetchs = mysqli_fetch_object($asql);
            $approver = array($fetchs->created_by);
            
        } else {
            $approver_dtls  = checkbutton($con, $menuid, $stage_no, $approve_status, $prj_id, $sprj_id, $deptid, $request_amount, $histrytable, $history_fornid, $id, $histry_apvlid, $histry_act_status, $created_by, $stagenocol, $org_id, $group_id_name, $group_id);

            $approver = explode(',', $approver_dtls);
        }
        $cntapprvrs = count($approver);

        if ($approve_status == 1) {
            $appr_code = "post";
        } else {
            $appr_code = "during";
        }

        $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");

        $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
        ?>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
                <div class="panel panel-default">

                    <?php if (isset($_GET['page_name'])) {
                        if (in_array($sessionid, $approver) && ($approve_status == 0 || $approve_status == 2 || $approve_status == 4)) {
                        ?>
                            <div class="panel-heading clearfix p-1 bg-dark">
                                <div class="pull-left">
                                    <div class="nav nav-pills">
                                        <?php
                                        while ($fetch = mysqli_fetch_array($qry)) {

                                            if ($approve_status != 4 && $fetch['name'] != "Release") {
                                        ?>
                                                <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                    data-toggle="tab" aria-expanded="false"
                                                    style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?>
                                                </a>
                                            <?php
                                            } else if ($fetch['name'] == "Release" && $approve_status == 4) {
                                            ?>
                                                <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                    data-toggle="tab" aria-expanded="false"
                                                    style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?>
                                                </a>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <div class="panel-body p-1">
                                <div class="tab-content p-0">
                                    <?php
                                    $qry2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");
                                    while ($fetch1 = mysqli_fetch_array($qry2)) {
                                    ?>
                                        <div class="tab-pane fade <?php if ($act_rels != '') {
                                                                        echo $act_rels;
                                                                    } else {
                                                                        $act_rels == '';
                                                                    } ?>"
                                            id="tab_<?php echo $fetch1['name']; ?>">
                                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                                id="submit<?php echo $fetch1['name']; ?>Form">
                                                <div class="row">
                                                    <?php if ($fetch1['name'] == "Hold") { ?>
                                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                            <div class="form-group">
                                                                <label>Hold Days</label>
                                                                <input type="number" class="form-control" name="hold_days"
                                                                    id="hold_days">
                                                                <div class="error-message" id="hold_days_error"
                                                                    style="color: red; display: none;">Please enter a valid number
                                                                    of days.</div>
                                                            </div>
                                                        </div>
                                                    <?php }
                                                    if ($fetch['name'] != "Release") {
                                                        $act_rels = "";
                                                    }
                                                    ?>
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <div class="form-group">
                                                                <label for="cancel_rf">
                                                                    <h5 class="fw-bolder m-0"><?php echo $fetch1['name']; ?>
                                                                        Reason</h5>
                                                                </label>

                                                                <textarea class="form-control"
                                                                    name="<?php echo $fetch1['name']; ?>"
                                                                    id="<?php echo $fetch1['name']; ?>" rows="3"
                                                                    style="resize: none;" required=""
                                                                    placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>
                                                                <div class="error-message"
                                                                    id="<?php echo $fetch1['name']; ?>_error"
                                                                    style="color: red; display: none;">Please enter a message.
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                        <input type="hidden" value="<?php echo $id; ?>" name="main_id"
                                                            id="main_id">
                                                        <input type="hidden" name="menuid" value="<?php echo $menuid; ?>"
                                                            id="menuid">
                                                        <input type="hidden" name="apval_status" value="<?php echo $approve_status; ?>"
                                                            id="apval_status">
                                                        <input type="hidden" name="creator" value="<?php echo $created_by; ?>"
                                                            id="creator">
                                                        <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">

                                                        <input type="hidden" name="prj_name" value="<?php echo $prj_id; ?>" id="prj_name">

                                                        <input type="hidden" name="subprj_name" value="<?php echo $sprj_id; ?>" id="subprj_name">
                                                        <input type="hidden" name="orgid" value="<?php echo $org_id; ?>" id="orgid">
                                                        <input type="hidden" name="group_id" value="<?php echo $group_id; ?>">
                                                        <?php while ($fetch_button = mysqli_fetch_array($tab_query)) {
                                                            $button_active = $fetch_button['name'];
                                                        } ?>
                                                        <input type="hidden" name="dynamic_button"
                                                            value="<?php echo $button_active; ?>" id="dynamic_button">
                                                        <button type="button" name="<?php echo $fetch1['name']; ?>_Submit"
                                                            id="<?php echo $fetch1['name']; ?>_Submit" value="Submit"
                                                            class="btn btn-success mr-2 mt-4"
                                                            onclick="tab_submit('<?php echo $fetch1['name']; ?>')">Submit
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
        <!-- Approval Section end  -->

        <?php

        $resultapp = mysqli_query($con, "SELECT * FROM `prj_village_history_details`   WHERE parent_id = '$id' ORDER BY id DESC");
        if ($resultapp->num_rows > 0) {
        ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:-</h5>
                        </div>
                        <div class="panel-body scrollable-msg">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr class="bg-success">
                                            <th style="width: 73px;">Sl.NO</th>
                                            <th>Status</th>
                                            <th>Approved By</th>
                                            <th>IP Address</th>
                                            <th>Action Date</th>
                                            <th>Message</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $a = 0;
                                        while ($ftchappv = $resultapp->fetch_object()) {
                                            $a++;
                                            $remark = $ftchappv->remark;
                                            $emp_name = getAllemployeedetails($con, $ftchappv->created_by);
                                            $ip_address = $ftchappv->ip_address;
                                            $message_all = $ftchappv->message;
                                        ?>
                                            <tr>
                                                <td><?php echo $a; ?></td>
                                                <td><b><i><?php echo $remark; ?></i></b></td>
                                                <td><?php echo $emp_name; ?></td>
                                                <td><?php echo $ip_address; ?></td>
                                                <td><?php echo date('d-m-Y H:i:s ', strtotime($ftchappv->created_at)); ?></td>
                                                <td><?php echo $message_all; ?></td>

                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
    </section>
</div>

<script>
    function tab_submit(tab_name) {
        var msg = $('#' + tab_name).val();
        var errorDiv = $('#' + tab_name + '_error');
        var rejform = $('#submit' + tab_name + 'Form');

        if (tab_name == "Hold") {
            var holdDays = $('#hold_days').val();

            if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <=
                0) {
                $('#hold_days').css("border", "2px solid #ec1313");
                $('#hold_days').focus();
                $('#hold_days_error').text(
                    "Please enter a valid number of days.").show();
                return false;
            }
        }

        if (msg == '') {
            $('#' + tab_name).css("border",
                "2px solid #ec1313");
            $('#' + tab_name).focus();
            errorDiv.text("Please enter a message.").show();
            return false;
        }
        $.ajax({
            url: "view_vlg_ajax.php",
            data: rejform.serialize() +
                "&action=" + tab_name,
            type: 'POST',
            beforeSend: function() {
                $('#loading').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                // return false;
                if (data == 1) {
                    swal({
                        title: 'Village ' + tab_name,
                        text: 'Successfully ' + tab_name + '!',
                        type: 'success',
                        confirmButtonColor: '#5bc0de'
                    }, function() {
                        //window.history.back();
                        <?php
                        if (isset($_GET['types']) && $_GET['types'] == 'pending') {
                            echo 'window.location.href="../../approvals/pendingapprovals.php"';
                        } else {
                            echo 'window.location.href="village_aprvl_list.php"';
                        }
                        ?>
                    });
                } else {
                    setTimeout(function() {
                        swal({
                            icon: "error",
                            title: "Oops...",
                            text: "Something went wrong!",
                        }, function() {
                            location.reload(); // this is your location reload.
                        });
                    }, 1000);

                }
            }
        });


    }
</script>

<?php require_once('../../../new_footer.php'); ?>
<script>
    function download_excelpdf(option) {
        if (option == 1) {
            var vlg = "<?php echo $id; ?>";
            window.location.replace("view_vlg_pdf.php?vlg=" + vlg);
        }
        if (option == 2) {
            var vlg = "<?php echo $id; ?>";
            window.location.replace("view_vlg_excel.php?vlg=" + vlg);
        }
    }
</script>