<?php
include('../../../auth.php');
include('../../../config.php');
include('../../../quality_function.php');
include('../../../approvalmatrixfunction.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "fin_quality_details";
$histrytable = "fin_quality_history_details";
$status = "status";
$stage = "stage_no";
$created_by = "created_by";
$url = "master/master_quality/quality_approval.php?quality_type=pending";
$menuid = getMenuById($con, $url);
$sub_prjvar = '';
$dtlsrefidcol = "quality_id";
$created_by = "created_by";
$dtlsstatuscol = "check_status";
$tblid = 'id';
$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $crt_empid = '', $historytable = '', $typefield = "", $typevalue = "", $histrytable, $dtlsrefidcol, $created_by, $dtlsstatuscol, $tblid);
if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}
?>
<title>Policy Master : Suryam Group</title>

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
                                        <th class="text-center" id="sl_no">Sl No.</th>
                                        <th class="text-center" id="quality">Quality</th>
                                        <th class="text-center" id="mnm_amnt">Minimum Amount</th>
                                        <th class="text-center" id="mxm_amnt">Maximum Amount</th>
                                        <th class="text-center" id="fullnme">Created By</th>
                                        <th class="text-center" id="from_date">Created On</th>
                                        <th class="text-center" id="dscrptn">Description</th>
                                        <th class="text-center" id="stts">Status</th>
                                        <th class="text-center" id="status_details">Status Details</th>
                                        <th class="text-center">Operations</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $result1 = mysqli_query($con, "SELECT x.`id`, x.`quality`, x.`min_amount`, x.`max_amount`, x.`created_by`, x.`created_on`, x.`description`, x.`stage_no`, x.`status`, y.`fullname` as raiser FROM `fin_quality_details` x INNER JOIN `mstr_emp` y ON x.`created_by` = y.id WHERE (x.`status` = '2' OR x.`status` = '0') AND x.`stage_no`= '" . $pending_count[1] . "' ORDER BY x.`id` DESC");
                                    $i = 1;
                                    while ($fetch = mysqli_fetch_object($result1)) {
                                        $stat = $fetch->status;
                                        $stage_no = $fetch->stage_no;
                                        $dt = $fetch->created_on;
                                        $datefomat = getdateformat($con); //D-M-Y
                                        $dts = date($datefomat, strtotime($dt));
                                        $table = "fin_quality_history_details";
                                        $fieldname = "quality_id";
                                        $refid = $fetch->id;
                                        $refcolmn = "check_status";
                                        $empid = $fetch->created_by;
                                        $deptid = getdeptid($con, $empid);
                                        $project_id = '';
                                        $subproj_id = '';
                                        $request_amount = '';
                                        $approver_array = [];
                                        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                                        $approver_array[] = $employeeid;
                                        $approver_values = explode(',', $approver_array[0]);
                                    ?>
                                        <?php if (in_array($sessionid, $approver_values)) { ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $fetch->quality; ?></td>
                                                <td><?php echo $fetch->min_amount; ?></td>
                                                <td><?php echo $fetch->max_amount; ?></td>
                                                <td><?php echo $fetch->raiser; ?></td>
                                                <td><?php echo $fetch->description; ?></td>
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
                                                        $data = statuswithother($con, 'fin_quality_history_details', 'quality_id', $fetch->id, $stat, 'created_by');
                                                        $color1 = 'color:Green';
                                                    }
                                                    ?>
                                                    <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                                </td>
                                                <td>
                                                    <span style="<?php echo $color1; ?>"><b><?php echo $data; ?></b></span>
                                                </td>
                                                <td>
                                                    <a href="<?php echo SITE_URL; ?>/basic/master/master_quality/view_quality_approval.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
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