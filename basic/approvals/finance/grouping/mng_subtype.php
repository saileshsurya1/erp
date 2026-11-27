<?php
    require_once('../../../auth.php');
    require_once('../../../config.php'); 
    include('../../../functions.php');
    include_once('../../../approvalmatrixfunction.php');
?>
<?php
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $status = $_GET['status'];
        $pen="UPDATE ` fin_grouping_subtype` SET `status`='$status' WHERE `id`=".$id;
        $pensql = mysqli_query($con , $pen);
    }
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = " fin_grouping_subtype";
    $histrytable = "fin_grouping_subtype_hstry_dtls";
    $status = "status";
    $stage = "stage_no";
    $created_by = "created_by";
    $url = "finance/grouping/mngsubtype.php";
    $menuid = getMenuById($con, $url);   
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        $(document).ready(function() {
            $('#dataTbl').DataTable({
                "pagingType": "simple_numbers"
            });
        });
    </script>
    <title>Manage Sub Type:Pending Approval</title>       
</head>
<body>
    <div class ="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="panel tabbed-panel panel-primary">
                        <div class="panel-heading clearfix">
                            <div style="margin-left:20px;">
                                <ul class="nav nav-tabs" style="font-weight: bold">
                                    <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">My Pending(<?php echo $pcount; ?>)</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="panel-body">
                            <div class="tab-content">
                                <div class="tab-pane fade active in" id="tab-primary-2">
                                    <div class="table-responsive">
                                        <table id="dataTbl" class="table table-striped table-hover table-bordered" width="100%">
                                            <thead>
                                                <tr style="background-color:#ADD8E6;">
                                                    <th class="text-center">Sl No.</th>
                                                    <th class="text-center">Sub Type</th>
                                                    <th class="text-center">Groupping Name</th>
                                                    <th class="text-center">Individual/Link With Master Table</th>
                                                    <th class="text-center">Created By</th>   
                                                    <th class="text-center"> Created On</th>
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center"> Approval Status Details</th>
                                                    <th class="text-center"> Operations </th>                                           
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                    $result = mysqli_query($con, "SELECT x.id, x.subtypenm, x.undergrp, x.grptypnm, x.mstr_tbl_id, x.lnkwith, x.col_nm, x.created_by, x.created_on, x.status, x.stage_no, m.fullname FROM `fin_grouping_subtype` x LEFT JOIN  `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.status = '2' OR x.status = '0' AND x.`stage_no` = '" . $pending_count[1] . "' ORDER BY x.`id` DESC");
                                                
                                                    
                                                    $i=1;                                                   
                                                    while ($fetch = mysqli_fetch_object($result)){
                                                    $stat = $fetch->status;
                                                    $stage_no = $fetch->stage_no;
                                                    $dt = $fetch->created_on;
                                                    $datefomat = getdateformat($con); //D-M-Y
                                                    $dts = date($datefomat, strtotime($dt));
                                                    $empid = $fetch->created_by;
                                                    $deptid = getdeptid($con, $empid);
                                                    $employeeid = getapprover($con, $menuid, $stage_no, $stat, 'null', 'null', $deptid, 'null', $empid);
                                                    $approver_values = explode(',', $employeeid);
                                                    if (in_array($sessionid, $approver_values)){
                                                ?>
                                                <tr>
                                                    <td class="text-center"><?php echo $i; ?></td>
                                                    <td class="text-center"><?php echo $fetch->subtypenm; ?></td>
                                                    <td class="text-center">
                                                        <?php
                                                            $undgr = $fetch->undergrp;
                                                            $typnmid = $fetch->grptypnm;
                                                            if ($undgr == "Head") {
                                                                $hdqr = mysqli_query($con, "SELECT `id`, `headnm` FROM `fin_grouping_head` WHERE `id`='$typnmid'");
                                                                if ($hdqr && mysqli_num_rows($hdqr) > 0) {
                                                                    $fchhd = mysqli_fetch_object($hdqr);
                                                                    echo $fchhd->headnm . " ($undgr)";
                                                                }
                                                            } elseif ($undgr == "Group") {
                                                                $grpqr = mysqli_query($con, "SELECT x.id, x.groupnm, y.headnm FROM `fin_grouping_group` x INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` WHERE x.`id`='$typnmid'");
                                                                if ($grpqr && mysqli_num_rows($grpqr) > 0) {
                                                                    $fchgrp = mysqli_fetch_object($grpqr);
                                                                    echo $fchgrp->groupnm . " ($undgr)<br/>&#10149; " . $fchgrp->headnm . " (Head)";
                                                                }
                                                            } elseif ($undgr == "Sub Group") {
                                                                $sbgrqr = mysqli_query($con, "SELECT x.id, x.subgrpnm, g.groupnm, y.headnm FROM `fin_grouping_subgroup` x INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` WHERE x.`id`='$typnmid'");
                                                                if ($sbgrqr && mysqli_num_rows($sbgrqr) > 0) {
                                                                    $fchsbgrp = mysqli_fetch_object($sbgrqr);
                                                                    echo $fchsbgrp->subgrpnm . " ($undgr)<br/>&#10149; " . $fchsbgrp->groupnm . " (Group)<br/>&nbsp; &#10149; " . $fchsbgrp->headnm . " (Head)";
                                                                }
                                                            } elseif ($undgr == "Type") {
                                                                $typqr = mysqli_query($con, "SELECT x.id, x.typenm, y.headnm, g.groupnm, s.subgrpnm FROM `fin_grouping_type` x INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id` WHERE x.`id`='$typnmid'");
                                                                if ($typqr && mysqli_num_rows($typqr) > 0) {
                                                                    $fchtyp = mysqli_fetch_object($typqr);
                                                                    echo $fchtyp->typenm . " ($undgr)\n➥ " . $fchtyp->subgrpnm . " (Sub Group)<br/>&nbsp; &#10149; " . $fchtyp->groupnm . " (Group)<br/>&nbsp;&nbsp;&nbsp; &#10149; " . $fchtyp->headnm . " (Head)";
                                                                }
                                                            }
                                                        ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <?php 
                                                            $tblnm = $fetch->lnkwith;
                                                            $mstr_tbl_id = $fetch->mstr_tbl_id;
                                                            if ($tblnm != '') {
                                                                if ($tblnm != 'Indivisual') {
                                                                    $prpsqr = mysqli_query($con, "SELECT `purpose_for` FROM `all_master_tables` WHERE `id`='$mstr_tbl_id'");
                                                                    $fthprps = mysqli_fetch_object($prpsqr);
                                                                    echo $fthprps->purpose_for;
                                                                }
                                                                else {
                                                                    echo $tblnm;
                                                                }
                                                            }
                                                        ?>
                                                    </td>
                                                    <td class="text-center"><?php echo $fetch->fullname; ?></td>
                                                    <td class="text-center"><?php echo $dts; ?></td>
                                                    <td class="text-center">
                                                        <?php
                                                            $table = "fin_grouping_subtype_hstry_dtls"; 
                                                            $fieldname = "parent_id"; 
                                                            $refid = $fetch->id; 
                                                            $refcolmn = "approve_status";
                                                            if ($stat == 0) {
                                                                $status = 'Request Raised';
                                                                $color = 'color:orange';
                                                            } else {
                                                                $getfield = "remark"; 
                                                                $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                                $color = 'color:green';
                                                            }
                                                        ?>
                                                        <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                                    </td> 
                                                    <td class="text-center">
                                                        <?php
                                                            $empid = $fetch->created_by;
                                                            $url = "finance/grouping/mngsubtype.php";
                                                            $menuid = getMenuById($con, $url);
                                                            $deptid = getdeptid($con, $empid);
                                                            $stage_no = $fetch->stage_no;
                                                            if ($stat == 0 || $stat == 2) {
                                                                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                                $color = 'color:Red';
                                                            } else {
                                                                $data = statuswithother($con, 'fin_grouping_subtype_hstry_dtls', 'parent_id', $fetch->id, $stat, 'created_by');
                                                                $color = 'color:Green';
                                                            }
                                                        ?>
                                                        <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                    </td>
                                                    <th class="text-center">
                                                        <a href="<?php echo SITE_URL; ?>/basic/finance/grouping/vw_subtype.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success mb-1 mr-1"><i class="fa fa-eye"></i><b>View</b></a>
                                                    </th>
                                                </tr>
                                                <?php
                                                    $i++;
                                                    }}
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>;
        </div>
    </div>
</body>
</html>
