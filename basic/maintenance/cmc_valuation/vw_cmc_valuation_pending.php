<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');  // Workflow Notification 
include_once('../../approvalmatrixfunction.php'); /// dynamic approve_status
require_once('../../new_header.php'); //-  for header
?>
<title>CMC Value Evaluation View : Suryam Group</title>
<?php
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
$id = $_GET['id'];
// echo $id;exit;

$menulink_url = 'maintenance/cmc_valuation/value_evaluation_approval.php';
$menuid = getMenuById($con, $menulink_url); // provide menu id
$sessionid = $_SESSION['ERP_SESS_ID'];

$test = "SELECT x.*, x.id as main_id, p.pname, sp.spname, m.fullname
    FROM 
        prj_valuation x
    LEFT JOIN 
        prj_project p ON x.project_id = p.id
    LEFT JOIN 
        prj_subproject sp ON x.subprj_id = sp.id
    LEFT JOIN 
        mstr_emp m ON x.created_by = m.id
    WHERE  
        x.maintenance = 'Yes' 
        AND p.ptype = 'EPC' 
        AND p.status = '1' 
        AND sp.status = '1' 
        AND x.approve_status = '1' AND x.id = '$id'";

$result = mysqli_query($con, $test);
$fetchp = mysqli_fetch_object($result);
// while () {
$main_id = $fetchp->main_id;
$created_on = date('d-m-Y H:i:s A', strtotime($fetchp->created_on));
$prj_id = $fetchp->project_id;
$subprj_id = $fetchp->subproject_id;
$prj_nm = $fetchp->pname;
$subprj_nm = $fetchp->spname;
$created_by = $fetchp->created_by;
$main_vlu = $fetchp->main_vlu;
$project_value = $fetchp->project_value;
$unit_cost = $fetchp->unit_cost;
$main_gst = $fetchp->main_gst;
$main_basic = $fetchp->main_basic;
$main_gst_val = $fetchp->main_gst_val;
$main_time = $fetchp->main_time;
$select_main_mode = $fetchp->select_main_mode;
$main_bill_name = $fetchp->main_bill_name;
$created_byName = $fetchp->fullname;
$org_name = $fetchp->organisation;
$approve_status = $fetchp->approve_status;
$stage_no = $fetchp->apprv_stage;
$deptid = getdeptid($con, $created_by); //- dipartment id

// }
?>
<?php
$id = $_GET['id'];
if ($id != '') {
    $sql_fetch = mysqli_query($con, "SELECT x.*,y.`pname`,z.`spname` FROM `main_valuation_add` x, `prj_project` y, `prj_subproject` z WHERE x.`project_id` = y.`id` AND x.`subproject_id` = z.`id` AND x.`id` = $id AND x.`status` = '1' ORDER BY x.`id` DESC");
    $fetch = mysqli_fetch_object($sql_fetch);
} else {
    $sid = $_GET['idp'];

    $sql_fetch1 = mysqli_query($con, "SELECT x.*, z.`pname`,a.`spname` FROM `prj_valuation` x , `prj_project` z, `prj_subproject` a WHERE x.`id` = $sid AND x.`project_id` = z.`id` AND x.`subprj_id` = a.`id` AND x.`status` = '1' ");
    $fetch1 = mysqli_fetch_object($sql_fetch1);
}
?>
<div id="captureArea" style="background: white;">
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success p-3 text-center">CMC Value Evaluation Details
                        <span class="pull-right">
                            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1,<?= $id ?>);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2,<?= $id ?>)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-xl"></i></a>
                        </span>
                    </h4>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <fieldset>
                        <legend style="color: #5bc0de; ">
                            <h5><b>CMC Value Evaluationst Details:</b></h5>
                        </legend>
                        <div class="col-lg-12 ">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial"><strong>Created On :</strong></label>
                                    <?php echo $created_on; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial"><strong>Project Name :</strong></label>
                                    <?php echo $prj_nm; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial"><strong>Sub Project Name :</strong></label>
                                    <?php echo $subprj_nm; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial"><strong>Bill Name :</strong> </label>
                                    <?php echo $main_bill_name; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial"><strong>Project Mainteance Cost:</strong> </label>
                                    <?php echo '<b>Rs. </b>' . $project_value; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial"><strong>Unit Cost :</strong> </label>
                                    <?php echo '<b>Rs. </b>' . $unit_cost; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial"><strong>Basic Value :</strong> </label>
                                    <?php echo '<b>Rs. </b>' . $main_basic; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial"><strong>GST Value :</strong> </label>
                                    <?php echo '<b>Rs. </b>' .  $main_gst_val; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial"><strong>GST :</strong> </label>
                                    <?php echo $main_gst . "%"; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial"><strong>Period :</strong> </label>
                                    <?php echo $main_time; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial"><strong>Mode :</strong> </label>
                                    <?php echo $select_main_mode; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="unit_value">No Of Periods: </label>
                                    <?php
                                    if ($fetchp->select_main_mode == 'Monthly') {
                                        $val = ($fetchp->main_time * 12) / 1;
                                        echo $val;
                                    }
                                    if ($fetchp->select_main_mode == 'Quarterly') {
                                        $val = ($fetchp->main_time * 12) / 3;
                                        echo $val;
                                    }
                                    if ($fetchp->select_main_mode == 'Half Yearly') {
                                        $val = ($fetchp->main_time * 12) / 6;
                                        echo $val;
                                    }
                                    if ($fetchp->select_main_mode == 'Yearly') {
                                        $val = ($fetchp->main_time * 12) / 12;
                                        echo $val;
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial"><strong>Created By :</strong></label>
                                    <?php echo $created_byName; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="serial"><strong>Organisation :</strong></label>
                                    <?php echo $org_name; ?>
                                </div>
                            </div>
                    </fieldset>
                </div>
            </div>
            <!--action history start--->
            <?php
            $resultapp = mysqli_query($con, "SELECT  
            x.*, x.id as main_id,
            a.*,
            p.`pname`,
            sp.`spname`,
            m.fullname AS empflnm,
            o.organisation
         FROM 
          `prj_valuation_aprrove` a
        LEFT JOIN 
            `prj_valuation` x ON a.prjm_id = x.id
        LEFT JOIN 
            `prj_project` p ON x.`project_id` = p.`id`
        LEFT JOIN 
            `prj_subproject` sp ON x.`subprj_id` = sp.`id`
        LEFT JOIN 
            `mstr_emp` m ON a.`approve_by` = m.`id`
        LEFT JOIN `prj_organisation` o ON p.ptype_org = o.id
        WHERE  x.`status` = '1' AND a.prjm_id = '$id' ORDER BY a.id DESC");
            if ($resultapp) {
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
                                                <th>Approved By</th>
                                                <th>Approved Date</th>
                                                <th>Message</th>
                                                <th>IP Address</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $a = 0;
                                            while ($ftchappv = $resultapp->fetch_object()) {
                                                $a++;
                                                $emp_name = $ftchappv->empflnm;
                                                $status = $ftchappv->status;                                            
                                                $remark = $ftchappv->remark;
                                                $ip_address = $ftchappv->ip_address;
                                                $message_all = $ftchappv->dtlmsg;

                                                if ($remark != '') {
                                                    $remark_stat = $remark;
                                                } else {
                                                    // 0 - Raised, 1 - Passed, 2 - Approved, 3 - Recheck, 4 - Rejected
                                                    if ($status == '0') {
                                                        $remark_stat = "<b style='color:orange;'>Raised</b>";
                                                    } elseif ($status == '1') {
                                                        $remark_stat = "<b style='color:blue;'>Passed</b>";
                                                    } elseif ($status == '2') {
                                                        $remark_stat = "<b style='color:green;'>Approved</b>";
                                                    } elseif ($status == '3') {
                                                        $remark_stat = "<b style='color:purple;'>Recheck</b>";
                                                    } elseif ($status == '4') {
                                                        $remark_stat = "<b style='color:red;'>Rejected</b>";
                                                    } else {
                                                        $remark_stat = "<b>Unknown</b>";
                                                    }
                                                }
                                            ?>
                                                <tr>
                                                    <td><?php echo $a; ?></td>
                                                    <td><b><i><?php echo $remark_stat; ?></i></b></td>
                                                    <td><?php echo $emp_name; ?></td>
                                                    
                                                    <td><?php echo date('d-m-Y h:i:s A', strtotime($ftchappv->approve_date)); ?></td>
                                                    <td><?php echo $message_all; ?></td>
                                                    <td><?php echo $ip_address; ?></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                             <!-- // 0 - Raised, 1 - Passed, 2 - Approved, 3 - Recheck, 4 - Rejected
                                                    if ($approve_status == '0') {
                                                        $remark_stat = "<b style='color:orange;'>Raised</b>";
                                                    } elseif ($approve_status == '0' || $approve_status == '2') {
                                                        $remark_stat = "<b style='color:blue;'>Pending</b>";
                                                    } elseif ($approve_status == '1') {
                                                        $remark_stat = "<b style='color:green;'>Approved</b>";
                                                    } elseif ($approve_status == '3') {
                                                        $remark_stat = "<b style='color:purple;'>Recheck</b>";
                                                    } elseif ($approve_status == '6') {
                                                        $remark_stat = "<b style='color:red;'>Rejected</b>";
                                                    } else {
                                                        $remark_stat = "<b>Unknown</b>";
                                                    } -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </section>
    </div>
<?php
            }
?>
<!--action history end --->
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script>
    function download_excelpdf(option) {

        if (option == 1) {
            var cmcid = "<?= $id; ?>";
            window.location.replace("vw_cmc_valuation_pndupdates_pdf.php?cmcid=" + cmcid);
        }
        if (option == 2) {
            var cmcid = "<?= $id; ?>";
            window.location.replace("vw_cmc_valuation_pndupdates_excel.php?cmcid=" + cmcid);
        }

    }
</script>