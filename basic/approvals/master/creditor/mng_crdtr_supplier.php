<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../functions.php');
include_once('../../../approvalmatrixfunction.php');

if (isset($_GET['id'])) // Status query
{
    $id = $_GET['id'];
    $sup_status = $_GET['sup_status'];
    $by_id = $_SESSION['ERP_SESS_ID'];
    $del = "UPDATE `prj_supplier` SET `sup_status`='$sup_status',`sup_status_by`='$by_id' WHERE `id`=" . $id;
    $delsql = mysqli_query($con, $del);
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "prj_supplier";
$histrytable = "prj_creditor_history_details";
$status = "sup_status";
$stage = "stage_no";
$created_by = "created_by";
$url = "master/creditor/mngcreditor.php";
$menuid = getMenuById($con, $url);

//for pending count
$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}
?>

<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
    $(document).ready(function() {
        $('#data_Tbl1').DataTable({
            "aaSorting": []
        });
    });
</script>

<body>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="panel tabbed-panel panel-primary">
                        <div class="panel-heading clearfix">
                            <div style="margin-left:20px;">
                                <ul class="nav nav-tabs" style="font-weight: bold">
                                    <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">My Pendings (<?php echo $pcount; ?>)</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="table-responsive panel-body" style="padding:5px">
                            <table class="table table-striped table-bordered listing_tableID" id="data_Tbl1">
                                <thead class=" bg-dark">
                                    <tr style=" background-color:#ADD8E6">
                                        <th class="text-center">Sl No.</th>
                                        <th class="text-center">Primary Contact</th>
                                        <th class="text-center">Company Name</th>
                                        <th class="text-center">Sub Type</th>
                                        <th class="text-center">Work Phone</th>
                                        <th class="text-center">GST Treatment</th>
                                        <th class="text-center">Created By</th>
                                        <th class="text-center">Created On</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Status Details</th>
                                        <th class="text-center">Operations</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $qry = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_supplier` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND (x.`sup_status`='0' OR x.`sup_status`='2') AND x.`stage_no`= '" . $pending_count[1] . "' ORDER BY x.`id` DESC");
                                    $i = 1;
                                    while ($fetch = mysqli_fetch_array($qry)) {
                                        $stat = $fetch['sup_status'];
                                        $stage_no = $fetch['stage_no'];
                                        $dt = $fetch['created_on'];
                                        $datefomat = getdateformat($con); //D-M-Y
                                        $dts = date($datefomat, strtotime($dt));
                                        $table = "prj_creditor_history_details"; //details table name
                                        $fieldname = "parent_id"; // parent id coulmn name in details table
                                        $refid = $fetch['id']; //parent id of main table
                                        $refcolmn = "act_status";
                                        $getfield = "remarks"; //to fetch approved by id from details table
                                        $empid = $fetch['created_by'];
                                        $deptid = getdeptid($con, $empid);
                                        $approver_array = [];
                                        $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                        $approver_array[] = $employeeid;
                                        $approver_values = explode(',', $approver_array[0]);

                                    ?>
                                        <?php if (in_array($sessionid, $approver_values)) { ?>
                                            <tr style="background-color: #f9f9f9">
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $fetch['contact_person']; ?></td>
                                                <td><?php echo $fetch['supplier_name']; ?></td>
                                                <td><?php echo $fetch['subtypenm']; ?></td>
                                                <td><?php echo $fetch['supplier_contact']; ?></td>
                                                <td><?php echo $fetch['gsttreat']; ?></td>
                                                <td><?php echo $fetch['fullname']; ?></td>
                                                <td><?php echo $dts; ?></td>
                                                <td>
                                                    <?php
                                                    if ($stat == 0) {
                                                        $status = 'Request Raised';
                                                        $color = 'color:orange';
                                                    } else {
                                                        $getfield = "remarks";
                                                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                        $color = 'color:green';
                                                    }
                                                    if ($stat == 0 || $stat == 2) {

                                                        $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                        $color1 = 'color:Red';
                                                    } else {
                                                        $data = statuswithother($con, 'prj_creditor_history_details', 'parent_id', $fetch['id'], $stat, 'created_by');
                                                        $color1 = 'color:Green';
                                                    }
                                                    ?>
                                                    <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                                </td>
                                                <td>
                                                    <span style="<?php echo $color1; ?>"><b><?php echo $data; ?></b></span>
                                                </td>
                                                <td>
                                                    <a href="<?php echo SITE_URL; ?>/basic/master/creditor/vw_crdtr_suplier.php?id=<?php echo $fetch['id']; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                </td>
                                            </tr>
                                    <?php $i++;
                                        }
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>