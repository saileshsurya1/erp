<?php require_once('../auth.php');
require_once('../config.php');
include_once('../approvalmatrixfunction.php');
include_once('../workflownotif.php');
require_once('../new_header.php');
?>

<?php
if (isset($_GET['id'])) // Fetch query w.r.t `id` 
{
    $id = $_GET['id'];
    $row = mysqli_query($con, "SELECT x.*,y.`sname`,z.`distname`,a.`organisation` FROM `pur_address` x,`prj_state` y,`prj_district` z,`prj_organisation` a where x.`sid`=y.`id` AND x.`org_id`=a.`id` AND x.`did`=z.`id` AND x.`id`=" . $id);
    $fetch = mysqli_fetch_object($row);
}
?>

<title>Manage Address : View Details</title>


<div id="wrapper">
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success fw-bolder p-3 text-center">View Details
                    <span class="pull-right">
                        <a class="alert-success border-0" data-toggle="tooltip"
                            href="download_view_Address.php?id=<?php echo $_GET['id']; ?>" data-placement="top"
                            title="Download PDF"><i class="fa-sharp fa-file-pdf fa-lg" style="color: #c12f2f;"></i></a>

                        <a class="alert-success border-0" data-toggle="tooltip"
                            href="download_view_Address_excel.php?id=<?php echo $_GET['id']; ?>" data-placement="top"
                            title="Download EXCEL"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a onclick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-lg"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">

            <form name="form" method="post" class="forms-sample">
                <div class="form-row">
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Organisation: </label>
                            <?php echo $fetch->organisation; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Price">Address Type: </label>
                            <?php echo $fetch->addrss_type; ?>

                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">State Name: </label>
                            <?php echo $fetch->sname; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Price">District Name: </label>
                            <?php echo $fetch->distname; ?>

                        </div>
                    </div>
                </div>

                <div class="form-row">

                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Price">GST No.: </label>
                            <?php echo strtoupper($fetch->gst_no); ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Addres Line 1: </label>
                            <?php echo $fetch->addrs_1; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Price">Addres Line 2: </label>
                            <?php echo $fetch->addrs_2; ?>

                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Price">Addres Line 3: </label>
                            <?php echo $fetch->addrs_3; ?>
                        </div>
                    </div>

                </div>

                <div class="form-row">
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Price">PIN Code: </label>
                            <?php echo $fetch->pin_code; ?>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="Product">Created On: </label>
                            <?php echo date('d-m-Y h:i A', strtotime($fetch->created_on)); ?>
                        </div>
                    </div>
                </div>

            </form>


            <!-- // approval trail part start -->

            <?php
            $resultapp = mysqli_query($con, "SELECT DISTINCT a.*, m.fullname AS empflnm FROM `pur_address_approval_history` a LEFT JOIN  `mstr_emp` m ON a.`approve_by` = m.`id` WHERE  a.rel_id = $id ORDER BY a.id DESC");
            //  echo "SELECT DISTINCT 
            //      a.*,
            //      m.fullname AS empflnm
            //  FROM 
            //      `block_unblock_po_approval_history` a 
            //  LEFT JOIN 
            //      `mstr_emp` m ON a.`approve_by` = m.`id`
            //  WHERE  a.rel_id = $id ORDER BY a.id DESC";
            //  exit;
            if ($resultapp->num_rows > 0) {
                ?>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                            <div class="panel-heading bg-dark">
                                <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved
                                    Trail:-
                                </h5>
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
                                                <th>Message</th>
                                                <th>IP Address</th>
                                                <th>Action Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $a = 0;
                                            while ($ftchappv = $resultapp->fetch_object()) {
                                                $a++;
                                                $emp_name = $ftchappv->empflnm;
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
                                                    <td><b><?php echo $remark_stat; ?></b></td>
                                                    <td>
                                                        <?php
                                                        if ($emp_name == 'Others') {
                                                            // Show nothing
                                                        } else {
                                                            echo getAllemployeedetails($con, $ftchappv->approve_by, true);
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo $message_all; ?></td>
                                                    <td><?php echo $ip_address; ?></td>
                                                    <td><?php echo date('d-m-Y h:i A', strtotime($ftchappv->approve_dt)); ?>
                                                    </td>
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
        </div>
    </div>


</div>


</div>
</div>

<?php require_once('../new_footer.php'); ?>