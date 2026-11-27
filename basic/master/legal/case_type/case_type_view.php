<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include_once('../../../approvalmatrixfunction.php');
?>
<title>View Case Type Details: Suryam Group</title>

<?php
$id = $_GET['id'];  // Get the case type ID from URL parameter
$sessionid = $_SESSION['ERP_SESS_ID'];

?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="panel tabbed-panel panel-success">
            <div class="clearfix panel-heading px-2">
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"></div>
                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                    <h4 class="fw-bolder m-0 pt-1 text-center">VIEW CASE TYPE DETAILS</h4>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="float:right;">
                    <div class="list_icon text-right">
                        <a onclick="downloadexcel(<?php echo $id; ?>)" class="btn btn-social-icon" data-toggle="tooltip" title="Download Excel">
                            <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/basic/master/legal/case_type/case_type_view_pdf.php?id=<?php echo $id ?>" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF">
                            <i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i>
                        </a>
                        <a href="javascript:history.back(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                    <?php
                    if (isset($id)) {
                        $qry = "SELECT c.*, e.fullname FROM leg_case_type c INNER JOIN mstr_emp e ON c.created_by = e.id WHERE c.id = '$id'";
                        $res_qry = mysqli_query($con, $qry);
                        $fetch = mysqli_fetch_object($res_qry);
                    }
                    ?>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-6">
                            <div class="form-group">
                                <label for="case_type"><strong>Case Type :</strong></label>
                                <?= $fetch->case_type ?>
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
                                <label for="created_by"><strong>Created By :</strong></label>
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
                    <div class="col-lg-12">
                        <div class="panel tabbed-panel panel-success">
                            <div class="panel-heading clearfix p-0">
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <h4 class="fw-bolder text-center">Approval Trail:</h4>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered mb-0">
                                    <thead>
                                        <tr class="bg-dark">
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
                                        $query_action = mysqli_query($con, "SELECT * FROM leg_case_type_history WHERE case_rel_id = '$id' ORDER BY `id` DESC");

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
                    <!-- end hold or recheck status -->
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once('../../../new_footer.php'); ?>

<script>
    function downloadexcel(id) {
        $.ajax({
            url: "case_type_view_excel.php",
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
                link.download = 'view_case_type_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }
</script>