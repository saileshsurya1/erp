<?php
require_once('../../auth.php');
require_once('../../config.php');
include "securityfunctions.php";
$db = new securityfunctions($con);
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
require_once '../../new_header.php' ?>

<?php
$history = "-1";

?>
<title>Rent Approval : Suryam Group</title>
<div id="wrapper">

    <?php
    $id = $_GET['id'];

    $up_ftch = mysqli_query($con, "SELECT x.*,y.`pname`,c.`companynm`,z.`spname`,a.`prj_type` as pt,b.`fullname` FROM `rent_approval` x,`prj_project` y,`prj_subproject` z,`mstr_rate_rqst_type` a,`mstr_emp` b,prj_creditor c WHERE x.`prj_id` = y.`id` AND x.`req_no_rt_by`=b.`id` AND x.`prj_type`=a.`id` AND x.`sub_prj_id`=z.`id` AND x.`id`='$id'");
    $fetch = mysqli_fetch_object($up_ftch);
    $sqlown = mysqli_query($con, "SELECT `companynm` FROM `prj_creditor` where id='$fetch->owner_id'");
    $fetchown = mysqli_fetch_object($sqlown);

    $c_date = $fetch->created_on;
    $rent_datefomat = getdateformat($con); //D-M-Y
    $rent_dt = date($rent_datefomat, strtotime($c_date));

    ?>
    <div id="page-wrapper">

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success fw-bolder p-3 text-center">Rent Approval Details
                    <span class="float-right list_icon mt-1">
                        <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <!-- /.row -->
        <div class="row">
            <!-- Body Starts Here -->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h5 class="fw-bolder border-bottom">Basic:</h5>
                    <form>
                        <div class="form-row">
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Product">Req No: </label>
                                    <?php echo $fetch->req_no_rt; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Price">Rent Date: </label>
                                    <?php
                                    $rent_date = $fetch->created_on;
                                    $rent_datefomat = getdateformat($con); //D-M-Y
                                    $rent_dt = date($rent_datefomat, strtotime($rent_date));
                                    echo $rent_dt; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Price">Req By: </label>
                                    <?php echo $fetch->fullname; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Product">Project Type: </label>
                                    <?php echo $fetch->pt; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Price">Rent Type: </label>
                                    <?php echo $fetch->rent_type; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Product">Purpose: </label>
                                    <?php echo $fetch->purpose; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Product">Project: </label>
                                    <?php echo $fetch->pname; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Product">Sub Project: </label>
                                    <?php echo $fetch->spname; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Product">Organisation: </label>
                                    <?php
                                    $org = $fetch->orgnist;
                                    $org_query = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE id = '$org' ");
                                    $fetchorg = mysqli_fetch_object($org_query);
                                    $org_name = $fetchorg->organisation;
                                    if ($org != '') {
                                        echo "$org_name";
                                    } else {
                                        echo "Organisation Not Available";
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Product">Rate: </label>
                                    <?php echo 'Rs. ' . $fetch->rate; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="flrn">Amount In Words:</label>
                                    <?php
                                    $amount = amountInWordsINR($fetch->rate);
                                    echo $amount . " Only /-"; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Product">Mode: </label>
                                    <?php echo $fetch->mode; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Product">Owner Name: </label>
                                    <?php echo $fetchown->companynm; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Product">Owner Contact No.: </label>
                                    <?php echo $fetch->owner_cntct_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Product">Owner Alternative Contact No.: </label>
                                    <?php echo $fetch->owner_alt_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Product">Owner Email: </label>
                                    <?php echo $fetch->owner_email; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="Product">Owner Address: </label>
                                    <?php echo $fetch->owner_addrs; ?>
                                </div>
                            </div>
                            <?php if ($fetch->rent_type == 'Machine') { ?>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="Product">Machine Type: </label>
                                        <?php echo $fetch->machine_type; ?>
                                    </div>
                                </div>
                            <?php } else { ?>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="Product">House Type: </label>
                                        <?php echo $fetch->house_type; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="Product">House Position: </label>
                                        <?php echo $fetch->house_position; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="Product">Locality: </label>
                                        <?php echo $fetch->locality; ?>
                                    </div>
                                </div>
                            <?php } ?>

                        </div>
                    </form>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <legend>
                            <h5><b>Terms & Conditions:-</b></h5>
                        </legend>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr id="disp">
                                        <th>Sl. No</th>
                                        <th>Terms & Conditions</th>
                                    </tr>
                                </thead>
                                <?php
                                $sql_fetchs = mysqli_query($con, "SELECT * FROM `rent_approval_terms` WHERE `unique_id`=" . $fetch->unique_id);
                                $i = 1;
                                while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                                    <tbody>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $fetchs->terms_condtn; ?></td>
                                        </tr>
                                    </tbody>
                                <?php
                                    $i++;
                                } ?>
                            </table>
                        </div>
                    </div>
                </div>


                <?php
                $sessionid = $_SESSION['ERP_SESS_ID'];
                $menuurl = 'rent/panel/mng_rent_apprvl.php';
                $menuid = getMenuById($con, $menuurl);
                $total_aprv_stage = getTotalapprovalstage($con, $menuid);
                $rentdocs = mysqli_query($con, "SELECT `stage_no`,`check_status`,`req_no_rt_by`,`prj_id`,`sub_prj_id`,`rate`,`orgnist` FROM rent_approval WHERE  id = '$id' ");
                $rentdata = mysqli_fetch_object($rentdocs);
                $stage_no =  $rentdata->stage_no;
                $created_by = $rentdata->req_no_rt_by;
                $apval_status = $rentdata->check_status;
                $gettable = 'rent_apprvl_stgs';
                $colfield1 = 'rent_req_id';
                $colfield2 = 'approved_by';
                $colfield3 = 'check_status';
                $refdata1 = $id;
                $dept_id = getdeptid($con, $created_by);
                $project_id = $rentdata->prj_id;
                $subproj_id = $rentdata->sub_prj_id;
                $orgn_id = $rentdata->orgnist;
                $request_amount = $rentdata->rate;
                $stageColumnHistory = "stage_no";
                $group_id_nm = "group_id";
                $tblid = 'id';
                $where = "$colfield1 = '$refdata1' ORDER BY `$tblid` DESC LIMIT 1";
                $group_id = getDbResult($con, $group_id_nm, $gettable, $where);
                $appfirstid = checkbutton($con, $menuid, $stage_no, $apval_status, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $orgn_id, $group_id_nm, $group_id);
                //print_r($appfirstid);
                $approver = explode(',', $appfirstid);
                $cntapprvrs = count($approver);
                $appr_code = "";
                if ($apval_status == 1) {
                    $appr_code = "post";
                } else {
                    $appr_code = "during";
                }

                $approver_query = mysqli_query($con, "SELECT `approved_by` FROM rent_apprvl_stgs WHERE  rent_req_id = '$id' AND check_status = '4' ORDER BY `created_on` DESC LIMIT 1");
                $rent_approver = mysqli_fetch_object($approver_query);
                $approved_by = $rent_approver->approved_by;

                $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");

                $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
                ?>

                <!-- Approval Section -->
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
                    <div class="panel panel-default">
                        <?php if ((in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4)) || (!in_array($sessionid, $approver) && $apval_status == 4 && $approved_by == $sessionid)) { ?>
                            <div class="panel-heading clearfix p-1 bg-dark">
                                <div class="pull-left">

                                    <div class="nav nav-pills">
                                        <?php while ($fetch = mysqli_fetch_array($qry)) {
                                            if ($apval_status != 4 && $fetch['name'] != "Release") {

                                        ?>

                                                <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                    data-toggle="tab" aria-expanded="false"
                                                    style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                            <?php } else if ($fetch['name'] == "Release" && $apval_status == 4 && $approved_by == $sessionid) { ?>
                                                <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                    data-toggle="tab" aria-expanded="false"
                                                    style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                        <?php
                                            }
                                        } ?>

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
                                                    } ?>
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
                                                        <input type="hidden" value="<?php echo $_GET['id']; ?>" name="parent_id"
                                                            id="parent_id">
                                                        <input type="hidden" name="menu_id" value="<?= $menuid; ?>"
                                                            id="menu_id">
                                                        <input type="hidden" name="rent_amt" value="<?= $request_amount; ?>"
                                                            id="rent_amt">
                                                        <input type="hidden" name="apval_status" value="<?= $apval_status; ?>"
                                                            id="apval_status">
                                                        <input type="hidden" name="created_by" value="<?= $created_by; ?>"
                                                            id="created_by">
                                                        <input type="hidden" name="stage_no" value="<?= $stage_no; ?>"
                                                            id="stage_no">
                                                        <input type="hidden" name="group_id" value="<?= $group_id; ?>"
                                                            id="group_id">

                                                        <?php while ($fetch_button = mysqli_fetch_array($tab_query)) {
                                                            $button_active = $fetch_button['name'];
                                                        } ?>
                                                        <input type="hidden" name="dynamic_button"
                                                            value="<?= $button_active; ?>" id="dynamic_button">
                                                        <button type="button" name="<?php echo $fetch1['name']; ?>_Submit"
                                                            id="<?php echo $fetch1['name']; ?>_Submit" value="Submit"
                                                            class="btn btn-success mr-2 mt-4"
                                                            onclick="tab_submit('<?php echo $fetch1['name']; ?>')">Submit
                                                        </button>

                                                    </div>
                                                </div>
                                            </form>
                                        </div>

                                    <?php }
                                    ?>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <!-- Approval Trail -->
                <?php
                $fdhistry = mysqli_query($con, "SELECT * FROM `rent_apprvl_stgs` WHERE `rent_req_id` = $id ORDER BY  `id`  ASC");
                if (mysqli_num_rows($fdhistry) > 0) {
                ?>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                            <div class="panel-heading bg-dark">
                                <h5 class="fw-bolder m-0">Approval Trail:</h5>
                            </div>
                            <div class="panel-body">
                                <div class="panel-group" id="accordion">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne"
                                                    class="text-decoration-none"> <i
                                                        class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details
                                                    :</a>
                                            </h4>
                                        </div>
                                        <div id="collapseOne" class="panel-collapse collapse in">
                                            <div class="panel-body">
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                    <div class="table-responsive">
                                                        <table class="table table-striped table-bordered table-hover">
                                                            <thead class="bg-success">
                                                                <th style="width: 73px;" class="text-center">Sl.NO</th>
                                                                <th class="text-center">Status</th>
                                                                <th class="text-center">Action By</th>
                                                                <th class="text-center">Message</th>
                                                                <th class="text-center">Trail Date and Time</th>
                                                                <th class="text-center">IP Address</th>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $i = 1;
                                                                while ($row = mysqli_fetch_object($fdhistry)) {
                                                                    $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->approved_by");
                                                                    $employee = mysqli_fetch_object($employeeQuery);
                                                                ?>
                                                                    <tr>
                                                                        <td class="text-center"><?php echo $i; ?></td>
                                                                        <td class="text-center"><?php echo $row->remark ? $row->remark : 'Not Available'; ?>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <?php echo $employee->fullname; ?></td>
                                                                        <td class="text-center"><?php echo $row->message ? $row->message : 'Not Available'; ?>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <?php
                                                                            $created_on = $row->created_on;
                                                                            $con_datefomat = getdateformat($con); //D-M-Y
                                                                            $con_dt = date($con_datefomat, strtotime($created_on));
                                                                            $your_array = explode(" ", $created_on);
                                                                            ?>
                                                                            <?php echo $con_dt . " " . $your_array[1]; ?></td>
                                                                        <td class="text-center">
                                                                            <?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
                                                                    </tr>
                                                                <?php
                                                                    $i++;
                                                                }
                                                                ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>

                <!-- //Body Ends Here -->
            </div>
            <!-- /.row -->
        </div>

    </div>

    <!-- /#page-wrapper -->
    <?php require_once('../../new_footer.php'); ?>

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
                url: "submit_rent_apvl.php",
                data: rejform.serialize() +
                    "&action=" + tab_name,
                type: 'POST',
                beforeSend: function() {
                    $('#loading').html(
                        '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                    );
                },
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: 'Rent ' + tab_name,
                            text: 'Successfully ' + tab_name + '!',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function() {
                            window.history.back();
                        });
                    }
                }
            });


        }
    </script>

    <?php

    function numToWordsRec($number)
    {
        $words = array(
            0 => 'Zero',
            1 => 'One',
            2 => 'Two',
            3 => 'Three',
            4 => 'Four',
            5 => 'Five',
            6 => 'Six',
            7 => 'Seven',
            8 => 'Eight',
            9 => 'Nine',
            10 => 'Ten',
            11 => 'Eleven',
            12 => 'Twelve',
            13 => 'Thirteen',
            14 => 'Fourteen',
            15 => 'Fifteen',
            16 => 'Sixteen',
            17 => 'Seventeen',
            18 => 'Eighteen',
            19 => 'Nineteen',
            20 => 'Twenty',
            30 => 'Thirty',
            40 => 'Forty',
            50 => 'Fifty',
            60 => 'Sixty',
            70 => 'Seventy',
            80 => 'Eighty',
            90 => 'Ninety'
        );

        if ($number < 20) {
            return $words[$number];
        }

        if ($number < 100) {
            return $words[10 * floor($number / 10)] .
                ($number % 10 > 0 ? ' ' . $words[$number % 10] : '');
        }

        if ($number < 1000) {
            return $words[floor($number / 100)] . ' Hundred'
                . ($number % 100 > 0 ? ' ' . numToWordsRec($number % 100) : '');
        }

        if ($number < 100000) { // Less than 1 lakh
            return numToWordsRec(floor($number / 1000)) .
                ' Thousand' . ($number % 1000 > 0 ? ' ' . numToWordsRec($number % 1000) : '');
        }

        if ($number < 10000000) { // Less than 1 crore
            return numToWordsRec(floor($number / 100000)) .
                ' Lakh' . ($number % 100000 > 0 ? ' ' . numToWordsRec($number % 100000) : '');
        }

        return numToWordsRec(floor($number / 10000000)) .
            ' Crore' . ($number % 10000000 > 0 ? ' ' . numToWordsRec($number % 10000000) : '');
    }

    function amountInWordsINR($amount)
    {
        $amount_parts = explode('.', number_format($amount, 2, '.', ''));
        $rupees = (int)$amount_parts[0];
        $paisa = (int)$amount_parts[1];

        $rupees_part = numToWordsRec($rupees) . ' Rupees';
        $paisa_part = '';

        if ($paisa > 0) {
            $paisa_part = ' and ' . numToWordsRec($paisa) . ' Paisa';
        }

        return $rupees_part . $paisa_part;
    }

    ?>