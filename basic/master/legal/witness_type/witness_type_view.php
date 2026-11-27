<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include_once('../../../approvalmatrixfunction.php');
?>
<title>View Wityness Type Details: Suryam Group</title>

<?php
$id = $_GET['id'];  // Get the case type ID from URL parameter
$sessionid = $_SESSION['ERP_SESS_ID'];

?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 text-center"> WITNESS TYPE DETAILS


                    <span class="float-right list_icon">
                        <a href="#" onClick="javascript:history.go(-1);"><i class="fa-duotone fa-square-left fa-xl float-right"></i></a>
                        <a onclick="downloadexcel(<?php echo $id; ?>)" class="btn btn-social-icon float-right" data-toggle="tooltip" title="Download Excel">
                            <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/basic/master/legal/create_party/view_crt_prty_pdf.php?id=<?php echo $id ?>" class="btn btn-social-icon float-right" data-toggle="tooltip" data-placement="top" title="Download PDF">
                            <i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i>
                        </a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <fieldset>
                    <?php
                    if (isset($id)) {

                        $qry = "SELECT c.*, e.fullname FROM leg_witness_type c INNER JOIN mstr_emp e ON c.created_by = e.id WHERE c.id = '$id'";
                        $res_qry = mysqli_query($con, $qry);
                        $fetch = mysqli_fetch_object($res_qry);
                    }
                    ?>

                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                            <div class="form-group">
                                <label for="witness_type"><strong>Witness Type :</strong></label>
                                <?= $fetch->witness_type ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                            <div class="form-group">
                                <label for="comment"><strong>Comments :</strong></label>
                                <?= $fetch->comment ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                            <div class="form-group">
                                <label for="working_capital"><strong>Created By :</strong></label>
                                <?php echo getAllemployeedetails($con, $fetch->created_by, true); ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                            <div class="form-group">
                                <label for="created_on"><strong>Created On :</strong></label>
                                <?= date('d-m-Y h:i A', strtotime($fetch->created_on)) ?>

                            </div>
                        </div>
                    </div>
                    <!--  -->
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                            <div class="panel-heading bg-dark">
                                <h5 class="fw-bolder m-0">Approver Action Message:</h5>
                            </div>
                            <div class="panel-body">
                                <div class="panel-group" id="accordion">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i>&nbsp;&nbsp;&nbsp; Status Details :</a>
                                            </h4>
                                        </div>
                                        <div id="collapseOne" class="panel-collapse collapse in">
                                            <div class="panel-body p-1">
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-bordered mb-0">
                                                        <thead>
                                                            <tr class="bg-success">
                                                                <th style="width: 73px;">Sl.NO</th>
                                                                <th>Status</th>
                                                                <th>Action By</th>
                                                                <th>Created Date & Time</th>
                                                                <th>Message</th>
                                                                <th>IP Address</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $query_action = mysqli_query($con, "SELECT * FROM leg_witness_type_history WHERE witness_rel_id = '$id' ORDER BY `id` DESC");

                                                            $i = 1;

                                                            while ($fatch = mysqli_fetch_object($query_action)) {
                                                            ?>
                                                                <tr>
                                                                    <td><?php echo $i; ?></td>
                                                                    <td class="text-warning2 fw-bolder">
                                                                        <?php
                                                                        if ($fatch->status == 0) {
                                                                            echo "Request Raised";
                                                                        } else if ($fatch->status == 7) {
                                                                            echo "Request Updated";
                                                                        }
                                                                        ?>
                                                                    </td>
                                                                    <td><?php echo getAllemployeedetails($con, $fatch->created_by, true); ?> </td>
                                                                    <td><?php $new_date_created_on = date('d-m-Y h:i A', strtotime($fatch->approval_date));
                                                                        echo $new_date_created_on ?></td>
                                                                    <td><?php echo $fatch->message; ?></td>
                                                                    <td><?php echo $fatch->ip_address; ?></td>
                                                                </tr>
                                                            <?php $i++;
                                                            } ?>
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
                </fieldset>
            </div>
        </div>
    </section>
</div>

<?php require_once('../../../new_footer.php'); ?>