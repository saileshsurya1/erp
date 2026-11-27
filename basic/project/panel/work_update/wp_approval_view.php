<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');  // Workflow Notification 
include_once('../../../approvalmatrixfunction.php'); /// dynamic approve_status
require_once('../../../new_header.php'); //-  for header
?>
<title>Work Update View : Suryam Group</title>
<?php
 $id = $_GET['id'];

$menulink_url = 'project/panel/work_update/wp_approver_list.php';
 $menuid = getMenuById($con, $menulink_url); // provide menu id
$sessionid = $_SESSION['ERP_SESS_ID'];
$query = mysqli_query($con, "SELECT 
                                x.*, x.id as main_id,
                                y.pname, s.spname,
                                d.sub_work AS su, 
                                z.distname, 
                                a.blockname, 
                                b.gpname, 
                                c.villagename, 
                                d.habitat, 
                                d.work_remark, 
                                d.*, 
                                e.sub_bms, 
                                f.vendor_name,k.fullname
                            FROM 
                                `prj_dpr_work` x
                            JOIN 
                                `prj_dpr_subwork` d ON x.unique_id = d.unique_id
                            JOIN 
                                `prj_project` y ON d.project_name = y.id
                            JOIN 
                                `prj_subproject` s ON d.sub_prj_id = s.id
                            JOIN 
                                `mstr_emp` k ON x.report_submit_by = k.id
                            JOIN 
                                `prj_district` z ON d.did = z.id
                            JOIN 
                                `prj_block` a ON d.bid = a.id
                            JOIN 
                                `prj_gpanchayat` b ON d.gid = b.id
                            JOIN 
                                `prj_village` c ON d.vid = c.id
                            JOIN 
                                `prj_sub_bms` e ON d.sub_work = e.id
                            JOIN 
                                `prj_vendor` f ON d.vendor_name = f.id
                            WHERE 
                                x.id = $id 
                                AND x.status = '1'
                            ");


$fetchp = $query->fetch_object();
$unique_id = $fetchp->unique_id;
$main_id = $fetchp->main_id;
$pname = $fetchp->pname;
$project_name= $fetchp->project_name;
$subproject_name=$fetchp->sub_prj_id;
$spname = $fetchp->spname;
$distname = $fetchp->distname;
$blockname = $fetchp->blockname;
$gpname = $fetchp->gpname;
$villagename = $fetchp->villagename;
$habitat = $fetchp->habitat;
$sub_bms = $fetchp->sub_bms;
$jo_no = $fetchp->jo_no;
$vendor_name = $fetchp->vendor_name;
$no_of_labour = $fetchp->no_of_labour;
$compl_vendor = $fetchp->compl_vendor;
$wrkng_unit = $fetchp->wrkng_unit;
$work_value = $fetchp->work_value;
$work_percent = $fetchp->work_percent;
$activity = $fetchp->activity;
$work_remark = $fetchp->work_remark;
$created_on = date('d-m-Y H:i:s A', strtotime($fetchp->created_on));
$approve_status = $fetchp->approve;
$stage_no = $fetchp->apprv_stage;
$approved_by = $fetchp->approved_by;
$created_by=$fetchp->report_submit_by;
$status = $fetchp->status;
$ip_address = $fetchp->ip_address;
$fullname = $fetchp->fullname;
 $deptid = getdeptid($con, $created_by); //- dipartment id
?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 text-center">Work Progress Report Details
                    <span class="float-right list_icon mt-1">
                        <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <fieldset>
                    <legend style="color: #5bc0de; ">
                        <h5><b>Location Details:</b></h5>
                    </legend>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>Work Progress ID :</strong></label>
                                <?php echo $main_id; ?>
                            </div>
                        </div>                       
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>Project Name :</strong></label>
                                <?php echo $pname; ?>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>Subproject Name :</strong> </label>
                                <?php echo $spname; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>District Name :</strong></label>
                                <?php echo $distname; ?>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>Block Name :</strong></label>
                                <?php echo $blockname; ?>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>GramPanchayat Name :</strong></label>
                                <?php echo $gpname; ?>

                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>Village Name :</strong></label>
                                <?php echo $villagename; ?>

                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>Habitat Name :</strong></label>
                                <?php echo $habitat; ?>

                            </div>
                        </div>
                         <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>Report Submitted By :</strong></label>
                                <?php echo $fullname; ?>
                            </div>
                        </div>
                    </div>
                </fieldset>
            </div>
        </div>
        <div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <fieldset>
            <legend>
                <h5><b style="color: #5bc0de;">Work Details:</b></h5>
            </legend>
            <div class="col-lg-12">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr class="bg-dark">
                            <th>Sl. No</th>
                            <th>Sub Work Name</th>
                            <th>Job Order Name</th>
                            <th>Vendor Name</th>
                            <th>no_of_labour</th>
                            <th>Site Completed</th>
                            <th>Working Unit</th>
                            <th>Work Value</th>
                            <th>Work Percent</th>
                            <th>Achievement</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Query to fetch sub work names and remarks
                        $sql_fetch_subwork = mysqli_query($con, " 
                            SELECT d.*, d.sub_work AS sub_work_name, d.work_remark AS remarks
                            FROM `prj_dpr_subwork` d
                            JOIN `prj_dpr_work` x ON d.unique_id = x.unique_id
                            WHERE x.id = $id AND x.status = '1'
                        ");

                        if ($sql_fetch_subwork->num_rows > 0) {
                            $i = 1;
                            while ($row = $sql_fetch_subwork->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $i++ . "</td>";
                                echo "<td>" . htmlspecialchars($row['sub_work_name']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['jo_no']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['vendor_name']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['no_of_labour']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['compl_vendor']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['wrkng_unit']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['work_value']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['work_percent']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['activity']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['work_remark']) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3' class='text-center'>No data available</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </fieldset>
    </div>
</div>

        <!---Party Type start---->
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <fieldset>
                    <legend>
                        <h5><b style="color: #5bc0de;">Material Details:</b></h5>
                    </legend>
                    <div class="col-lg-12">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr class="bg-dark">
                                    <th>Sl. No</th>
                                    <th>Material</th>
                                    <th>UOM</th>
                                    <th>Used Qty</th>
                                    <th>Qty Dmg</th>
                                    <th>Theft Qty</th>
                                    <th>Pending Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                               $sql_fetchs = mysqli_query($con,"SELECT z.*, a.* 
                                                                FROM `prj_dpr_work` x, `prj_dpr_material` z, `prj_material` a 
                                                                WHERE x.`id` = $id 
                                                                  AND z.`sub_work` = $fetchp->su 
                                                                  AND x.`unique_id` = z.`unique_id` 
                                                                  AND z.`material_name` = a.`id` 
                                                                  AND x.`status` = '1'
                                                                ");
                                $i = 1;
                                if ($sql_fetchs->num_rows > 0) {
                                    while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
                                ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php if (isset($fetchs->material_name)) {
                                                    echo $fetchs->material_name;
                                                } ?></td>
                                            <td><?php if (isset($fetchs->uom)) {
                                                    echo $fetchs->uom;
                                                } ?></td>
                                            <td><?php if (isset($fetchs->used_quantity)) {
                                                    echo $fetchs->used_quantity." Nos";
                                                } ?></td>
                                            <td><?php if (isset($fetchs->quantity_dmg)) {
                                                    echo $fetchs->quantity_dmg." Nos";
                                                } ?></td>
                                            <td><?php if (isset($fetchs->theft_qty)) {
                                                    echo $fetchs->theft_qty." Nos";
                                                } ?></td>
                                            <td><?php if (isset($fetchs->pndng_qty)) {
                                                    echo $fetchs->pndng_qty." Nos";
                                                } ?></td>

                                        </tr>

                                <?php
                                        $i++;
                                    }
                                } else {
                                    echo '<tr><td colspan="8" style="color:red;"><center>No Record </center></td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </fieldset>
            </div>
        </div>
        <!---Party Type end---->
           <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <fieldset>
                    <legend>
                        <h5><b style="color: #5bc0de;">Labour Details:</b></h5>
                    </legend>
                    <div class="col-lg-12">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr class="bg-dark">
                                     <th>Sl No</th>
                                     <th>Labour Name</th>
                                     <th>Contact Number</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                               $sql_fetchst = mysqli_query($con,"SELECT x.labour_name,x.labour_contact FROM prj_dpr_labour_details x,prj_dpr_work y WHERE y.`id`='$id' AND y.id=x.wrkupdt_id AND x.`unique_id` = y.`unique_id`");
                                $ij = 1;
                                if ($sql_fetchst->num_rows > 0) {
                                    while ($fetchmlbr = mysqli_fetch_object($sql_fetchst)) {
                                ?>
                                        <tr>
                                            <td><?php echo $ij; ?></td>
                                            <td><?php echo $fetchmlbr->labour_name;?></td>
                                            <td><?php echo $fetchmlbr->labour_contact;?></td>

                                        </tr>

                                <?php
                                        $ij++;
                                    }
                                } else {
                                    echo '<tr><td colspan="8" style="color:red;"><center>No Record </center></td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </fieldset>
            </div>
        </div>
        <!--action history start--->
         <!-- Approval Section start  -->
        <?php
        //- status with
        $histrytable = "prj_dpr_aprrove"; //- history table 
        $history_fornid = "dpr_id";
        $maintbl_id = $_GET['id']; // - main table id
        $histry_apvlid = "approve_by"; //= history table approve_status by id
        $histry_act_status = 'status'; //= history table where approve_status status store
        $histry_remrk = "remark"; //history table 
        $stagenocol = "apvl_stage"; //- history table stage no
        //$gid = '';

        // $approver_dtls  = checkbutton($con, $menuid, $stage_no, $approve_status, $gid, $gid, $deptid, $gid, $histrytable = '', $history_fornid = '', $maintbl_id, $histry_apvlid = '', $histry_act_status = '', $created_by);
        $approver_dtls  = checkbutton($con, $menuid, $stage_no, $approve_status, $project_name, $subproject_name, $deptid, $work_value, $histrytable , $history_fornid , $maintbl_id, $histry_apvlid, $histry_act_status, $created_by);

        $approver = explode(',', $approver_dtls);

        //print_r($approver);
        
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
                    <?php if (in_array($sessionid, $approver) && ($approve_status == 0 || $approve_status == 2 || $approve_status == 4)) { ?>
                        <div class="panel-heading clearfix p-1 bg-dark">
                            <div class="pull-left">
                                <div class="nav nav-pills">
                                    <?php
                                    while ($fetch = mysqli_fetch_array($qry)) {
                                        if ($approve_status != 4 && $fetch['name'] != "Release") {

                                    ?>
                                            <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                data-toggle="tab" aria-expanded="false"
                                                style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                        <?php } else if ($fetch['name'] == "Release" && $approve_status == 4) { ?>
                                            <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                data-toggle="tab" aria-expanded="false"
                                                style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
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
                                                    <input type="hidden" value="<?= $unique_id; ?>" name="unique_id"
                                                        id="unique_id">
                                                    <input type="hidden" value="<?php echo $_GET['id']; ?>" name="main_id"
                                                        id="main_id">
                                                    <input type="hidden" name="menuid" value="<?= $menuid; ?>"
                                                        id="menuid">
                                                    <input type="hidden" name="apval_status" value="<?= $approve_status; ?>"
                                                        id="apval_status">
                                                    <input type="hidden" name="creator" value="<?= $created_by; ?>"
                                                        id="creator">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">

                                                    <input type="hidden" name="prj_name" value="<?= $pname; ?>" id="prj_name">
                                                
                                                    <input type="hidden" name="subprj_name" value="<?= $spname; ?>" id="subprj_name">
                                                    <input type="hidden" name="habitat" value="<?= $habitat; ?>" id="habitat">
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

                                <?php
                                }
                                ?>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
        <!-- Approval Section end  -->
        <!--action history start--->
        <?php
        $resultapp = mysqli_query($con, "SELECT x.*,m.`fullname` FROM `prj_dpr_aprrove` x LEFT JOIN prj_dpr_work y ON x.prjm_id=y.unique_id LEFT JOIN `mstr_emp` m ON x.`approve_by`= m.`id` WHERE y.`id` ='$id' ORDER BY `id` DESC");
        if ($resultapp->num_rows > 0) {
        ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:-</h5>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body scrollable-msg">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr class="bg-success" id="disp1">
                                            <th style="width: 73px;">Sl.NO</th>
                                            <th>Status</th>
                                            <th>Action By</th>
                                            <th>IP Address</th>
                                            <th>Date Time</th>
                                            <th>Message</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php

                                        $a = 0;
                                        while ($ftchappv = $resultapp->fetch_object()) {
                                            $a++;
                                            $emp_name =  $ftchappv->fullname;
                                            $stats = $ftchappv->status;
                                            $remark = $ftchappv->remark;
                                            $ip_address = $ftchappv->ip_address;
                                            $message_all = $ftchappv->dtlmsg;
                                            if ($remark != '') {
                                                $remark_stat = $remark;
                                            } else {
                                                //0- Raised , 2- Approved , 3- Recheck, 1 - Passed, 4-Rejected
                                                if ($ftchappv->status == '0') {
                                                    $remark_stat = "<b style='color:orange;'>Raised</b>";
                                                }
                                                if ($ftchappv->status == '2') {
                                                    $remark_stat = "<b style='color:green;'>Approved</b>";
                                                }
                                                if ($ftchappv->status == '3') {
                                                    $remark_stat = "<b style='color:red;'>Rejected</b>";
                                                }
                                                if ($ftchappv->status == '1') {
                                                    $remark_stat = "<b style='color:blue;'>Passed</b>";
                                                }
                                                if ($ftchappv->status == '4') {
                                                    $remark_stat = "<b style='color:red;'>Rejected</b>";
                                                }
                                            }
                                        ?>
                                            <tr>
                                                <td><?php echo $a; ?></td>
                                                <td><b><i><?php echo $remark_stat; ?></i></b></td>
                                                <td><?php echo $emp_name; ?></td>
                                                <td><?php echo $ip_address; ?></td>
                                                <td><?php echo date('d-m-Y h:i:s A', strtotime($ftchappv->approve_date)); ?></td>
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
        <!--action history end --->
        <!-- /#page-wrapper -->
        <script>
            function tab_submit(tab_name) {
                var msg = $('#' + tab_name).val();
                var errorDiv = $('#' + tab_name + '_error');
                var rejform = $('#submit' + tab_name + 'Form');
                var dprId = "<?php echo $id; ?>"; // Get case ID from PHP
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
                    url: "wp_Aproval_ajax.php",
                    data: rejform.serialize() +
                        "&action=" + tab_name + "&dprId=" + dprId,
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
                                title: 'WorkUpdate ' + tab_name,
                                text: 'Successfully ' + tab_name + '!',
                                type: 'success',
                                confirmButtonColor: '#5bc0de'
                            }, function() {
                                //window.history.back();
                                <?php
                                if (isset($_GET['types']) && $_GET['types'] == 'pending') {
                                    echo 'window.location.href="../../../approvals/pendingapprovals.php";';
                                } else {
                                    echo 'window.location.href="wp_approver_list.php";';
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
        <!--action history end --->
        <?php require_once('../../../new_footer.php'); ?>