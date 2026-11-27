<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');  // Workflow Notification 
include_once('../../../approvalmatrixfunction.php'); /// dynamic approve_status
require_once('../../../new_header.php'); //-  for header
?>
<title>Create Case View : Suryam Group</title>
<?php
$id = $_GET['id'];
// echo $id;exit();

$url = 'master/legal/create_case/create_case_ForApproval.php';
$menulink_url = trim($url);
$menuid = getMenuById($con, $menulink_url); // provide menu id*/
//  echo $menuid;exit();
$sessionid = $_SESSION['ERP_SESS_ID'];

$query = mysqli_query($con, "SELECT x.*, t.case_type, s.court_name, l.lawyer_name, p.sname,m.fullname FROM `leg_create_case_dtl` x LEFT JOIN `leg_case_type` t ON x.`case_typ_id` = t.`id` LEFT JOIN `leg_create_court` s ON x.`court_id` = s.`id`LEFT JOIN `leg_create_lawyer` l ON x.`assign_lawyer_id` = l.`id` LEFT JOIN `mstr_emp` m ON x.`created_by` =  m.`id` LEFT JOIN `prj_state` p ON x.`state_id` = p.`id` WHERE x.id ='$id'");

//   echo $query;exit();

$fetchp = $query->fetch_object();

$main_id = $fetchp->id;
$case_no = $fetchp->case_no;
$case_id = $fetchp->case_id;
$regd_date = $fetchp->regd_date;
$case_type = $fetchp->case_type;
$case_year = $fetchp->case_year;
$section_name = $fetchp->section_name;
$sname = $fetchp->sname;
$court_type = $fetchp->court_name;
$petner_id = $fetchp->petner_id;
$atch_file = $fetchp->atch_file;
$petner_name = $fetchp->petner_name;
$lawyer_type = $fetchp->lawyer_name;
$hearing_date = $fetchp->hearing_date;
$case_desc = $fetchp->case_desc;
$created_by_name = $fetchp->fullname;
$created_by = $fetchp->created_by;
$created_on = date('d-m-Y H:i:s A', strtotime($fetchp->created_on));
$approve_status = $fetchp->approve_status;
$stage_no = $fetchp->apprv_stage;
$approved_by = $fetchp->approved_by;
$status = $fetchp->status;
$ip_address = $fetchp->ip_address;
$remark = $fetchp->remark;
$deptid = getdeptid($con, $created_by); //- dipartment id

?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="panel tabbed-panel panel-success">
            <div class="clearfix panel-heading px-2">
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"></div>
                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                    <h4 class="fw-bolder m-0 pt-1 text-center">View Create Case Details</h4>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="float:right;">
                    <div class="list_icon text-right">
                        <a onclick="downloadexcel(<?php echo $id; ?>)" class="btn btn-social-icon" data-toggle="tooltip" title="Download Excel">
                            <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/basic/master/legal/create_case/view_crt_case_pdf.php?id=<?php echo $id ?>" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF">
                            <i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i>
                        </a>
                        <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-12">
                        <legend>
                            <h5><b style="color: #5bc0de; ">Case Details:</b></h5>
                        </legend>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="serial"><strong>Case No :</strong></label>
                                    <?php echo $case_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="serial"><strong>Case Id :</strong></label>
                                    <?php echo $case_id; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="serial"><strong>Registration Date :</strong> </label>
                                    <?php echo date('d-m-Y', strtotime($regd_date)); ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="serial"><strong>Case Type :</strong></label>
                                    <?php echo $case_type; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="serial"><strong>Case Year :</strong></label>
                                    <?php echo $case_year; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="serial"><strong>Section Name :</strong></label>
                                    <?php echo $section_name; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="serial"><strong>State Name :</strong></label>
                                    <?php echo $sname; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="serial"><strong>Court :</strong></label>
                                    <?php echo $court_type; ?>

                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="serial"><strong>Pationer Id :</strong></label>
                                    <?php echo $petner_id; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="serial"><strong>Pationer Name :</strong></label>
                                    <?php echo $petner_name; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="serial"><strong>Assign Lawyer :</strong></label>
                                    <?php echo $lawyer_type; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="serial"><strong>Attachments :</strong></label>
                                    <a href="fin_attach/<?php echo $atch_file; ?>" download><?php echo $atch_file; ?></a>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="serial"><strong>1st Hearing Date :</strong></label>
                                    <?php echo date('d-m-Y', strtotime($hearing_date)); ?>

                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="serial"><strong>Created By :</strong></label>
                                    <?php echo getAllemployeedetails($con, $fetchp->created_by, true); ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="serial"><strong>Created On :</strong></label>
                                    <?php echo $created_on; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="case_desc"><strong>Case Description :</strong></label>
                                    <div style="word-wrap: break-word;">
                                        <?php echo $case_desc; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="case_desc"><strong>Remark :</strong></label>
                                    <?php echo $remark; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!---Party Type start---->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-12">
                        <legend>
                            <h5><b style="color: #5bc0de;">Party Details:</b></h5>
                        </legend>
                        <div class="col-lg-12">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr class="bg-dark">
                                        <th>Sl. No</th>
                                        <th>Party Name</th>
                                        <th>Party Type</th>
                                        <th>Responsible Person</th>
                                        <th>Phone No</th>
                                        <th>Email Id</th>
                                        <th>Address</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    //- new query
                                    $sql_fetchs = mysqli_query($con, "SELECT * FROM `leg_create_case_party`  WHERE create_ref_id='$id'");
                                    $i = 1;
                                    if ($sql_fetchs->num_rows > 0) {
                                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
                                    ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php if (isset($fetchs->party_name)) {
                                                        echo $fetchs->party_name;
                                                    } ?></td>
                                                <td><?php if (isset($fetchs->party_type)) {
                                                        echo $fetchs->party_type;
                                                    } ?></td>
                                                <td><?php if (isset($fetchs->respn_prsn)) {
                                                        echo $fetchs->respn_prsn;
                                                    } ?></td>
                                                <td><?php if (isset($fetchs->crt_phone_no)) {
                                                        echo $fetchs->crt_phone_no;
                                                    } ?></td>
                                                <td><?php if (isset($fetchs->crt_email_id)) {
                                                        echo $fetchs->crt_email_id;
                                                    } ?></td>
                                                <td><?php if (isset($fetchs->crt_addrss)) {
                                                        echo $fetchs->crt_addrss;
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
                    </div>
                </div>
            </div>
            <!---Party Type end---->
            <!-- Dependent Start   -->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-12">
                        <legend>
                            <h5><b style="color: #5bc0de;">Dependent Details:</b></h5>
                        </legend>
                        <div class="col-lg-12">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr class="bg-dark">
                                        <th>Sl. No</th>
                                        <th>Dependent</th>
                                        <th>Dependent Name</th>
                                        <th>Phone No</th>
                                        <th>Email Id</th>
                                        <th>Address</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    //- new query
                                    $sql_fetchs = mysqli_query($con, "SELECT * FROM `leg_depend_dtl` WHERE create_ref_id='$id'");

                                    $i = 1;
                                    if ($sql_fetchs->num_rows > 0) {
                                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
                                    ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php if (isset($fetchs->dependent)) {
                                                        echo $fetchs->dependent;
                                                    } ?></td>
                                                <td><?php if (isset($fetchs->depdant_name)) {
                                                        echo $fetchs->depdant_name;
                                                    } ?></td>
                                                <td><?php if (isset($fetchs->phone_no)) {
                                                        echo $fetchs->phone_no;
                                                    } ?></td>
                                                <td><?php if (isset($fetchs->crt_email_id)) {
                                                        echo $fetchs->crt_email_id;
                                                    } ?></td>
                                                <td><?php if (isset($fetchs->crt_addrss)) {
                                                        echo $fetchs->crt_addrss;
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
                    </div>
                </div>
            </div>
            <!-- Dependent end  -->
            <!-- Details Start   -->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-12">
                        <legend>
                            <h5><b style="color: #5bc0de;">Other Details:</b></h5>
                        </legend>
                        <div class="col-lg-12">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr class="bg-dark">
                                        <th>Sl. No</th>
                                        <th>Other Details</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    //- new query
                                    $sql_fetchs = mysqli_query($con, "SELECT * FROM `leg_dtls_desc` WHERE create_ref_id='$id'");

                                    $i = 1;
                                    if ($sql_fetchs->num_rows > 0) {
                                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
                                    ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php if (isset($fetchs->dtls_name)) {
                                                        echo $fetchs->dtls_name;
                                                    } ?></td>
                                                <td><?php if (isset($fetchs->descript)) {
                                                        echo $fetchs->descript;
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
                    </div>
                </div>
            </div>
            <!-- Approval Section start  -->
            <?php
            //- status with
            $histrytable = "leg_create_history_dtl"; //- history table 
            $history_fornid = "create_ref_id";
            $maintbl_id = $_GET['id']; // - main table id
            $histry_apvlid = "approve_by"; //= history table approve_status by id
            $histry_act_status = 'status'; //= history table where approve_status status store
            $histry_remrk = "remark"; //history table 
            $stagenocol = "apvl_stage"; //- history table stage no
            $gid = '';

            // $approver_dtls  = checkbutton($con, $menuid, $stage_no, $approve_status, $gid, $gid, $deptid, $gid, $histrytable = '', $history_fornid = '', $maintbl_id, $histry_apvlid = '', $histry_act_status = '', $created_by);
            $approver_dtls  = checkbutton($con, $menuid, $stage_no, $approve_status, $gid, $gid, $deptid, $gid, $histrytable = '', $history_fornid = '', $maintbl_id, $histry_apvlid = '', $histry_act_status = '', $created_by);

            $approver = explode(',', $approver_dtls);

            // print_r($approver);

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
                                                <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button" data-toggle="tab" aria-expanded="false" style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                            <?php } else if ($fetch['name'] == "Release" && $approve_status == 4) { ?>
                                                <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button" data-toggle="tab" aria-expanded="false" style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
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
                                                                    } ?>" id="tab_<?php echo $fetch1['name']; ?>">
                                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="submit<?php echo $fetch1['name']; ?>Form">
                                                <div class="row">
                                                    <?php if ($fetch1['name'] == "Hold") { ?>
                                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                            <div class="form-group">
                                                                <label>Hold Days</label>
                                                                <input type="number" class="form-control" name="hold_days" id="hold_days">
                                                                <div class="error-message" id="hold_days_error" style="color: red; display: none;">Please enter a valid number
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

                                                                <textarea class="form-control" name="<?php echo $fetch1['name']; ?>" id="<?php echo $fetch1['name']; ?>" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>
                                                                <div class="error-message" id="<?php echo $fetch1['name']; ?>_error" style="color: red; display: none;">Please enter a message.
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                        <input type="hidden" value="<?php echo $_GET['id']; ?>" name="main_id" id="main_id">
                                                        <input type="hidden" name="menuid" value="<?= $menuid; ?>" id="menuid">
                                                        <input type="hidden" name="apval_status" value="<?= $approve_status; ?>" id="apval_status">
                                                        <input type="hidden" name="creator" value="<?= $created_by; ?>" id="creator">
                                                        <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">

                                                        <input type="hidden" name="case_no" value="<?= $case_no; ?>" id="case_no">


                                                        <?php while ($fetch_button = mysqli_fetch_array($tab_query)) {
                                                            $button_active = $fetch_button['name'];
                                                        } ?>
                                                        <input type="hidden" name="dynamic_button" value="<?= $button_active; ?>" id="dynamic_button">
                                                        <button type="button" name="<?php echo $fetch1['name']; ?>_Submit" id="<?php echo $fetch1['name']; ?>_Submit" value="Submit" class="btn btn-success mr-2 mt-4" onclick="tab_submit('<?php echo $fetch1['name']; ?>')">Submit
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
            $resultapp = mysqli_query($con, "SELECT x.*,m.`fullname` FROM `leg_create_history_dtl` x LEFT JOIN `mstr_emp` m ON x.`approve_by`= m.`id` WHERE x.`create_ref_id` ='$id' ORDER BY `id` DESC");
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
                                                $emp_name =  getAllemployeedetails($con, $ftchappv->approve_by, true);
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
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<script>
    function tab_submit(tab_name) {
        var msg = $('#' + tab_name).val();
        var errorDiv = $('#' + tab_name + '_error');
        var rejform = $('#submit' + tab_name + 'Form');
        var caseId = "<?php echo $case_id; ?>"; // Get case ID from PHP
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
            url: "create_case_Aproval_ajax.php",
            data: rejform.serialize() +
                "&action=" + tab_name + "&case_id=" + caseId,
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
                        title: 'Create Case ' + tab_name,
                        text: 'Successfully ' + tab_name + '!',
                        type: 'success',
                        confirmButtonColor: '#5bc0de'
                    }, function() {
                        //window.history.back();
                        <?php
                        if (isset($_GET['types']) && $_GET['types'] == 'pending') {
                            echo 'window.location.href="../../../approvals/pendingapprovals.php";';
                        } else {
                            echo 'window.location.href="create_case_ForApproval.php";';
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
<script>
    function downloadexcel(id) {
        $.ajax({
            url: "view_crt_case_excel.php",
            method: "POST",
            data: {
                id: id
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'view_create_case_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }
</script>
