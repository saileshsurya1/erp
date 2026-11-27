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

$test = "SELECT  
            x.*, x.id as main_id,
            p.`pname`,
            sp.`spname`,
            m.fullname AS empflnm
         FROM 
          `main_valuation_add` x
        LEFT JOIN 
            `prj_project` p ON x.`project_id` = p.`id`
        LEFT JOIN 
            `prj_subproject` sp ON x.`subproject_id` = sp.`id`
        LEFT JOIN 
            `mstr_emp` m ON x.`create_by` = m.`id`
        WHERE  x.`status` = '1' AND x.id = '$id'";

$result = mysqli_query($con, $test);
$fetchp = mysqli_fetch_object($result);
// while () {
$main_id = $fetchp->main_id;
$present_date = date('d-m-Y H:i:s A', strtotime($fetchp->present_date));
$prj_id = $fetchp->project_id;
$subprj_id = $fetchp->subproject_id;
$prj_nm = $fetchp->pname;
$subprj_nm = $fetchp->spname;
$created_by = $fetchp->create_by;
$unit_value = $fetchp->unit_value;
$prjmco = $fetchp->prjmco;
$gst = $fetchp->gst;
$basic_amount = $fetchp->basic_amount;
$gst_amount = $fetchp->gst_amount;
$cmc_per = $fetchp->cmc_per;
$billing_name = $fetchp->billing_name;
$mode = $fetchp->mode;
$created_byName = $fetchp->empflnm;
$approve_status = $fetchp->approved_status;
$stage_no = $fetchp->apprv_stage;
$deptid = getdeptid($con, $created_by); //- dipartment id

// }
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
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label><strong>Created On :</strong></label>
                                    <?php echo $present_date; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label><strong>Project Name :</strong></label>
                                    <?php echo $prj_nm; ?>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label><strong>Sub Project Name :</strong></label>
                                    <?php echo $subprj_nm; ?>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label><strong>Bill Name :</strong> </label>
                                        <?php echo $billing_name; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Project Mainteance Cost: </label>
                                        <?php echo $prjmco; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Unit Cost: </label>
                                        <?php echo $unit_value; ?>

                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Basic Value: </label>
                                        <?php echo $basic_amount; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>GST Value: </label>
                                        <?php echo $gst_amount; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>GST: </label>
                                        <?php echo $gst . " %"; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Period: </label>
                                        <?php echo $cmc_per; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Mode: </label>
                                        <?php echo $mode; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>No Of Periods: </label>
                                        <?php if ($fetchp->mode == 'Monthly') {
                                            $val = ($fetchp->cmc_per * 12) / 1;
                                            echo $val;
                                        }
                                        if ($fetchp->mode == 'Quarterly') {
                                            $val = ($fetchp->cmc_per * 12) / 3;
                                            echo $val;
                                        }
                                        if ($fetchp->mode == 'Half Yearly') {
                                            $val = ($fetchp->cmc_per * 12) / 6;
                                            echo $val;
                                        }
                                        if ($fetchp->mode == 'Yearly') {
                                            $val = ($fetchp->cmc_per * 12) / 12;
                                            echo $val;
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label><strong>Created By :</strong></label>
                                        <?php echo getemployeedetails($con, $created_by); ?>
                                    </div>
                                </div>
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
            m.fullname AS empflnm, m.id AS empid
         FROM 
          `main_valuation_aprrove` a
        LEFT JOIN 
            `main_valuation_add` x ON a.prjm_id = x.id
        LEFT JOIN 
            `prj_project` p ON x.`project_id` = p.`id`
        LEFT JOIN 
            `prj_subproject` sp ON x.`subproject_id` = sp.`id`
        LEFT JOIN 
            `mstr_emp` m ON a.`approve_by` = m.`id`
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
                                                $emp_name =  $ftchappv->empid;
                                                $status     = $ftchappv->status;
                                                $remark     = $ftchappv->remark;
                                                $ip_address = $ftchappv->ip_address;
                                                $message_all = $ftchappv->dtlmsg;

                                                // Determine status display
                                                if (!empty($remark)) {
                                                    $remark_stat = $remark;
                                                } else {
                                                    // 0 - Raised , 1 - Passed , 2 - Approved , 3 - Rejected , 4 - Hold
                                                    switch ($status) {
                                                        case '0':
                                                            $remark_stat = "<b class='orange-text'>Raised</b>";
                                                            break;
                                                        case '3':
                                                            $remark_stat = "<b class='blue-text'>Recheck</b>";
                                                            break;
                                                        case '1':
                                                            $remark_stat = "<b class='green-text'>Approved</b>";
                                                            break;
                                                        case '6':
                                                            $remark_stat = "<b class='red-text'>Rejected</b>";
                                                            break;
                                                        case '4':
                                                            $remark_stat = "<b class='purple-text'>Hold</b>";
                                                            break;
                                                        default:
                                                            $remark_stat = "<b style='color:gray;'>Unknown</b>";
                                                    }
                                                }
                                            ?>
                                                <tr>
                                                    <td><?php echo $a; ?></td>
                                                    <td><b><i><?php echo $remark_stat; ?></i></b></td>
                                                    <td><?php echo getemployeedetails($con, $emp_name); ?></td>
                                                    
                                                    <td><?php echo date('d-m-Y h:i:s A', strtotime($ftchappv->approve_date)); ?></td>
                                                    <td><?php echo $message_all; ?></td>
                                                    <td><?php echo $ip_address; ?></td>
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
            window.location.replace("vw_cmc_valuation_pdf.php?cmcid=" + cmcid);
        }
        if (option == 2) {
            var cmcid = "<?= $id; ?>";
            window.location.replace("vw_cmc_valuation_excel.php?cmcid=" + cmcid);
        }

    }
</script>