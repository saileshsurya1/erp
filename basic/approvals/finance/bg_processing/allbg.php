<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../mng_bg_count_fuction.php');
include_once('../../../approvalmatrixfunction.php');
?>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "fin_bgdtls";
$histrytable = "fin_bg_enquiry_msgs";
$status = "status";
$stage = "stage_no";
$created_by = "created_by";
$sub_prjvar = '';
$dtlsrefidcol = "fin_bg_id";
$dtlsstatuscol = "bg_status";
$tblid = 'id';
$url = "finance/security/allbg.php";
$menuid = getMenuById($con, $url);
$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $crt_empid='', $historytable='', $typefield = "", $typevalue="", $histrytable, $dtlsrefidcol, $created_by, $dtlsstatuscol, $tblid);
if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}
?>

<head>
    <script>
        $(document).ready(function() {
            $('#dataTbl').DataTable({
                "pagingType": "simple_numbers"
            });
        });
    </script>
</head>

<body>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="panel tabbed-panel panel-primary">
                        <div class="panel-heading clearfix">
                            <div style="margin-left:10px;">
                                <ul class="nav nav-tabs" style="font-weight: bold">
                                    <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">My Pendings (<?php echo $pcount; ?>)</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="table-responsive panel-body" style="padding:5px">
                            <table class="table table-striped table-bordered table-hover" width="100%" id="dataTbl">
                                <thead class="bg-dark">
                                    <tr style=" background-color:#ADD8E6">
                                        <th class="text-center">Sl No.</th>
                                        <th class="text-center">BG Date</th>
                                        <th class="text-center">Document Number</th>
                                        <th class="text-center">BG Amount</th>
                                        <th class="text-center">Bank Name</th>
                                        <th class="text-center">Expiry Date</th>
                                        <th class="text-center">Prepared By</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Status Details</th>
                                        <th class="text-center">Operations</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $result = mysqli_query($con, "SELECT x.`id`, x.`created_by`, x.`orgnstion`, x.`status`, x.`stage_no`, x.`created_on`, x.`bgexpr_dt`, x.`bgdoc_no`, x.`bg_amnt`, x.`bg_bnknm`, m.fullname FROM `fin_bgdtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE (x.`status` = '2' OR x.`status` = '0') AND x.`stage_no` = '" . $pending_count[1] . "' ORDER BY x.`id` DESC");
                                    $i = 1;
                                    while ($fetch = mysqli_fetch_object($result)) {
                                        $stat = $fetch->status;
                                        $stage_no = $fetch->stage_no;
                                        $dt1 = $fetch->created_on;
                                        $datefomat = getdateformat($con); //D-M-Y
                                        $dts = date($datefomat, strtotime($dt1));
                                        $dt2 = $fetch->bgexpr_dt;
                                        $datefomatx = getdateformat($con); //D-M-Y
                                        $dtx = date($datefomatx, strtotime($dt2));
                                        $table = "fin_bg_enquiry_msgs";
                                        $fieldname = "fin_bg_id";
                                        $refid = $fetch->id;
                                        $refcolmn = "bg_status";
                                        $empid = $fetch->created_by;
                                        $deptid = getdeptid($con, $empid);
                                        $project_id = '';
                                        $subproj_id = '';
                                        $request_amount = '';
                                        $approver_array = [];
                                        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                                        $approver_array[] = $employeeid;
                                        $approver_values = explode(',', $approver_array[0]);

                                        if ($stat == 0) {
                                            $status = 'Request Raised';
                                            $color = 'color:orange';
                                        } else {
                                            $getfield = "remarks";
                                            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                            $color = 'color:green';
                                        }
                                        if ($stat == 0 || $stat == 2) {
                                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                                            $color1 = 'color:Red';
                                        } else {
                                            $data = statuswithother($con, 'fin_bg_enquiry_msgs', 'fin_bg_id', $fetch->id, $stat, 'created_by');
                                            $color1 = 'color:Green';
                                        }
                                    ?>
                                        <?php if (in_array($sessionid, $approver_values)) { ?>
                                            <tr>
                                                <td class="text-center"><?php echo $i; ?></td>
                                                <td class="text-center"><?php echo $dts; ?></td>
                                                <td class="text-center"><?php echo $fetch->bgdoc_no; ?></td>
                                                <td class="text-center"><?php echo $fetch->bg_amnt; ?></td>
                                                <td class="text-center"><?php echo $fetch->bg_bnknm; ?></td>
                                                <td class="text-center"><?php echo $dtx; ?></td>
                                                <td class="text-center"><?php echo $fetch->fullname; ?></td>
                                                <td class="text-center">
                                                    <span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100; padding: 3px; display: inline-block; max-width: 100px; overflow: hidden; text-overflow: ellipsis;"><?php echo $status; ?></span>
                                                </td>
                                                <td class="text-center"><span style="<?php echo $color1; ?>"><b><?php echo $data; ?></b></span></td>
                                                <td class="text-center">
                                                    <a href="<?php echo SITE_URL; ?>/basic/finance/security/view_bg.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success mb-1 mr-1"><i class="fa fa-eye"></i><b>View</b></a>
                                                </td>
                                            </tr>
                                    <?php
                                            $i++;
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