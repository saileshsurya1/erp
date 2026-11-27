<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');  // Workflow Notification 
include_once('../../approvalmatrixfunction.php'); /// dynamic approve_status
require_once('../../new_header.php'); //-  for header
?>
<title>Manpower Assign View : Suryam Group</title>
<?php
 $menulink_url = 'project/manpower/assign_manpower_approval.php';
$menuid = getMenuById($con, $menulink_url); // provide menu id
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
$id = $_GET['id'];
// echo $id;exit;
?>

<!-- To Fix table header -->
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 text-center">Order Details
                    <span class="pull-right">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1,<?= $id ?>);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2,<?= $id ?>)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">

                <h5><b>Assigned Manpower Details :-</b></h5>
                <?php
                 $mnpwr = mysqli_query($con, "SELECT x.*,z.sp_name,t.project_name FROM `prj_manpower_temp` x 
                LEFT JOIN `prj_order` t ON x.`prj_id` = t.`id`
                LEFT JOIN prj_project y ON y.id = t.project_name
                LEFT JOIN prj_order_details z ON t.unique_id = z.unique_id
                LEFT JOIN prj_subproject a ON z.sp_name = a.id
                WHERE x.`id` = $id ");

                $ftchmnpwr = mysqli_fetch_object($mnpwr);
                $created_by = $ftchmnpwr->created_by;
                $project_name = $ftchmnpwr->project_name;
                $subproject_name = $ftchmnpwr->sp_name;
                $approve_status = $ftchmnpwr->approved_status;
                $stage_no = $ftchmnpwr->apprv_stage;
                $deptid = getdeptid($con, $created_by); 

                $qr = mysqli_query($con, "SELECT * FROM prj_manpower_temp WHERE prj_id = $id ");
                $cntr = mysqli_num_rows($qr);
                ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="bg-dark">
                            <tr>
                                <th>Sl. No</th>
                                <th>District</th>
                                <th>Block</th>
                                <th>Gramapanchayat</th>
                                <th>Village</th>
                                <th>Habitat</th>
                                <th>Supervisor Assign</th>
                            </tr>
                        </thead>

                        <?php
                        $sql_fetchm = mysqli_query($con, "SELECT 
                                                        x.habitat, 
                                                        x.sprv_assign, 
                                                        y.distname, 
                                                        z.blockname, 
                                                        a.gpname, 
                                                        b.villagename
                                                    FROM 
                                                        prj_manpower_person_assign_temp x
                                                    LEFT JOIN prj_district y ON x.did = y.id
                                                    LEFT JOIN prj_block z ON x.bid = z.id
                                                    LEFT JOIN prj_gpanchayat a ON x.gid = a.id
                                                    LEFT JOIN prj_village b ON x.vid = b.id
                                                    LEFT JOIN prj_manpower_temp d ON d.unique_id = x.unique_id
                                                    WHERE 
                                                        x.status='1'
                                                    ORDER BY 
                                                        x.id DESC LIMIT 1");
                                    
                        $i = 1;
                        while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                            <tbody>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td>
                                        <?php
                                        if (isset($fetchm->distname)) {
                                            echo $fetchm->distname;
                                        } ?>
                                    </td>
                                    <td>
                                        <?php if (isset($fetchm->blockname)) {
                                            echo $fetchm->blockname;
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php if (isset($fetchm->gpname)) {
                                            echo $fetchm->gpname;
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php if (isset($fetchm->villagename)) {
                                            echo $fetchm->villagename;
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php if (isset($fetchm->habitat)) {
                                            echo $fetchm->habitat;
                                        }
                                        ?>
                                    </td>

                                    <td>
                                        <?php
                                        $spr  = $fetchm->sprv_assign;
                                        $exp = explode(",", $spr);
                                        $cn  = count($exp);

                                        for ($ic = 0; $ic < $cn; $ic++) {
                                            $ft = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$exp[$ic]' ");
                                            $nf = mysqli_fetch_object($ft);
                                            if (isset($nf)) {
                                                $ss = $nf->fullname;
                                                if (isset($ss)) {
                                                    echo $ss . ", ";
                                                }
                                            }
                                        }
                                        ?>
                                    </td>
                                </tr>
                            </tbody>
                        <?php
                            $i++;
                        } ?>
                    </table>
                </div>
                <div class="col-lg-12" style="border: 2px solid darkgrey;">
                    <div class="col-lg-4">
                        <h5><b>Project Manager :</b></h5>
                        <?php
                        // echo "SELECT DISTINCT y.fullname FROM `prj_manpower_temp` x, `mstr_emp` y WHERE x.`id`= $id AND x.project_manager = y.id";exit;
                        $sql_fetchm = mysqli_query($con, "SELECT DISTINCT y.fullname FROM `prj_manpower_temp` x, `mstr_emp` y WHERE x.`id`= $id AND x.project_manager = y.id");

                        while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                            <h5> <?php if (isset($fetchm->fullname)) {
                                        echo $fetchm->fullname;
                                    } ?></h5>
                        <?php } ?>
                    </div>

                    <div class="col-lg-4">
                        <h5><b>Project Co-ordinator :</b></h5>
                        <?php
                        $sql_fetchname = mysqli_query($con, "SELECT DISTINCT y.fullname FROM `prj_manpower_temp` x, `mstr_emp` y WHERE x.`id`= $id AND x.project_crdntr = y.id");
                        while ($vname = mysqli_fetch_object($sql_fetchname)) {
                        ?>
                            <h5><?php if (isset($vname->fullname)) {
                                    echo $vname->fullname;
                                } ?></h5>
                        <?php } ?>
                    </div>

                    <div class="col-lg-4">
                        <h5><b>Site Employee :</b></h5>
                        <?php
                        $sql_fetchname = mysqli_query($con, "SELECT DISTINCT y.fullname FROM `prj_manpower_temp` x, `mstr_emp` y WHERE x.`id`= $id AND x.site_empl = y.id");
                        while ($vname = mysqli_fetch_object($sql_fetchname)) {
                        ?>
                            <h5><?php if (isset($vname->fullname)) {
                                    echo $vname->fullname;
                                } ?></h5>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <!--action history start--->
        <!-- Approval Section start  -->
        <?php
        //- status with
        $histrytable = "prj_manpower_history"; //- history table 
        $history_fornid = "prjm_id";
        $maintbl_id = $_GET['id']; // - main table id
        $histry_apvlid = "approve_by"; //= history table approve_status by id
        $histry_act_status = 'status'; //= history table where approve_status status store
        $histry_remrk = "remark"; //history table 
        $stagenocol = "apvl_stage"; //- history table stage no
        $gid = '';

        // $approver_dtls  = checkbutton($con, $menuid, $stage_no, $approve_status, $gid, $gid, $deptid, $gid, $histrytable = '', $history_fornid = '', $maintbl_id, $histry_apvlid = '', $histry_act_status = '', $created_by);
        if ($approve_status == 4) {
            $query = "SELECT approve_by FROM prj_manpower_history WHERE prjm_id='$id' ORDER BY id DESC LIMIT 1";
            $asql = mysqli_query($con, $query);
            $fetchs = mysqli_fetch_object($asql);
            $approver = array($fetchs->approve_by);
        } else {
            $approver_dtls  = checkbutton($con, $menuid, $stage_no, $approve_status, $project_name, $subproject_name, $deptid, $gid, $histrytable, $history_fornid, $maintbl_id, $histry_apvlid, $histry_act_status, $created_by, $stagenocol);
            //  echo $menuid.'--'.$stage_no.'--'.$approve_status.'--'.$project_name.'--'.$subproject_name.'--'.$deptid.'--'.$gid.'--'.$histrytable.'--'.$history_fornid.'--'.$maintbl_id.'--'.$histry_apvlid.'--'.$histry_act_status.'--'.$created_by.'--'.$stagenocol;exit;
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
                                                    <input type="hidden" value="<?php echo $_GET['id']; ?>" name="main_id"
                                                        id="main_id">
                                                    <input type="hidden" name="menuid" value="<?= $menuid; ?>"
                                                        id="menuid">
                                                    <input type="hidden" name="apval_status" value="<?= $approve_status; ?>"
                                                        id="apval_status">
                                                    <input type="hidden" name="creator" value="<?= $created_by; ?>"
                                                        id="creator">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">

                                                    <input type="hidden" name="prj_name" value="<?= $prj_nm; ?>" id="prj_name">

                                                    <input type="hidden" name="subprj_name" value="<?= $subprj_nm; ?>" id="subprj_name">
                                                    <input type="hidden" name="org" value="<?= $org_name; ?>" id="org">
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
        $resultapp = mysqli_query($con, "SELECT DISTINCT 
            a.*,
            m.fullname AS empflnm
        FROM 
            `prj_manpower_history` a 
        LEFT JOIN 
            `mstr_emp` m ON a.`approve_by` = m.`id`

        WHERE  a.prjm_id = $id  ORDER BY a.id DESC");
        if ($resultapp) {
        ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:-</h5>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                            <table class="table table-striped table-bordered">
                                <thead class="bg-success">
                                    <tr id="disp1">
                                        <th style="width: 73px;">Sl.NO</th>
                                        <th>Status</th>
                                        <th>Approved By</th>
                                        <th>IP Address</th>
                                        <th>Approved Date</th>
                                        <th>Message</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $a = 0;
                                    while ($ftchappv = $resultapp->fetch_object()) {
                                        $a++;
                                        $remark = $ftchappv->remark;
                                        $emp_name =  $ftchappv->empflnm;
                                        $stats = $ftchappv->status;
                                        $ip_address = $ftchappv->ip_address;
                                        $message_all = $ftchappv->dtlmsg;
                                    ?>
                                        <tr>
                                            <td><?php echo $a; ?></td>
                                            <td><b><i><?php echo $remark; ?></i></b></td>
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

                        </div> <!-- <-- Close here -->
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
    </section>
</div>

<?php require_once('../../new_footer.php'); ?>

<script>
    $(document).ready(function() {
        $("#site_named").change(function() {
            var site_idm = $(this).val();
            var prj_id = '<?php echo $_GET['id'] ?>';
            if (site_idm != "") {
                $.ajax({
                    url: "view_manpower.php",
                    data: {
                        s_id: site_idm,
                        pid: prj_id
                    },
                    type: 'POST',
                    success: function(response) {
                        var resp = $.trim(response);
                        $("#vwman").html(resp);
                    }
                });
            } else {
                $("#vwman").html("<option value=''>------- Select --------</option>");
            }
        });
    });
</script>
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
            url: "view_assign_approval_ajax.php",
            data: rejform.serialize() +
                "&action=" + tab_name,
            type: 'POST',
            // beforeSend: function() {
            //     $('#loading').html(
            //         '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px" xlink:href="<?php //echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
            //     );
            // },
            success: function(data) {
                //  return false;
                if (data == 1) {
                    swal({
                        title: 'Manpower assign' + tab_name,
                        text: 'Successfully ' + tab_name + '!',
                        type: 'success',
                        confirmButtonColor: '#5bc0de'
                    }, function() {
                        //window.history.back();
                        <?php
                        if (isset($_GET['types']) && $_GET['types'] == 'pending') {
                            echo 'window.location.href="../../../approvals/pendingapprovals.php"';
                        } else {
                            echo 'window.location.href="assign_manpower_approval.php"';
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