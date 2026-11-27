<?php
require_once('../../auth.php');
require_once('../../authadmin.php');
require_once('../../config.php');
require_once '../../new_header.php';
include_once('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
$user_ip = isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;
?>
<title>Dynamic Mapping : Suryam Group</title>

<link rel="stylesheet" href="custome_sty_Srp.css">

<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <?php
                                $tab_type = $_GET['tab_type'] ?? '';

                                if ($tab_type == '') {
                                    $atv = "active";
                                } else {
                                    $atv = "";
                                }
                                $sql = mysqli_query($con, "SELECT COUNT(id) AS total_rows FROM fin_dyanamic_maping");
                                $result = mysqli_fetch_object($sql);
                                $count = $result->total_rows;
                                if ($count == '') { $count = 0; }
                                ?>
                                <li class="<?php echo $atv; ?>"><a href="DynamicMapping.php">All <span class="badge badge-pill badge-primary   "> <?php echo $count; ?></span> </a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Dynamic Mappings List</h5>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right " style="padding: 5px 0 0 0 ;">
                            <div class="list_icon text-right mr-1">
                                <a href="mappingForm.php" class="btn btn-danger btn-xs fw-bolder "><i class="fa-regular fa-square-plus fa-fade fa-xl" style="color: #000000;"></i> New Mapping</a>
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="panel-heading"></div>
                            <div class="table-responsive" style="max-height: 589px; margin-bottom: 6px;">
                                <table class="table table-striped table-bordered table-hover w-100" id="TrnsEntList" style="overflow-x:auto;">
                                    <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                        <tr>
                                            <th class="text-center fw-bold">S/N</th>
                                            <th class="text-center fw-bold">Organization Name</th>
                                            <th class="text-center fw-bold">Account Name</th>
                                            <th class="text-center fw-bold">Account Number</th>
                                            <th class="text-center fw-bold">Bank Name</th>
                                            <th class="text-center fw-bold">Branch Name</th>
                                            <th class="text-center fw-bold">IFSC Code</th>
                                            <th class="text-center fw-bold">Employee Name</th>
                                            <th class="text-center fw-bold">Created By</th>
                                            <th class="text-center fw-bold">Created Date</th>
                                            <th class="text-center" id="status">Status</th>
                                            <th class="text-center" id="status_details">Status Details</th>
                                            <th class="text-center" id="status_details">Stage Remark</th>
                                            <th class="text-center fw-bold" style="width:150px;">Action</th>
                                        </tr>
                                    </thead>

                                    <?php
                                    $result = mysqli_query($con, "SELECT a.*,b.organisation,c.accnm,c.accntnum,fb.bnkname,fb.branch,fb.ifsc,GROUP_CONCAT(DISTINCT d.fullname ORDER BY d.fullname SEPARATOR ', ') AS employee_names,e.fullname AS created_by_name FROM fin_dyanamic_maping a LEFT JOIN prj_organisation b ON a.type_name=b.id LEFT JOIN fin_bankaccount c ON a.typeto_name=c.id LEFT JOIN fin_bank fb ON c.bnkname=fb.id LEFT JOIN fin_bankname fbn ON fb.nickname=fbn.id LEFT JOIN mstr_emp d ON FIND_IN_SET(d.id,a.employee_id) LEFT JOIN mstr_emp e ON a.crateor=e.id GROUP BY a.id ORDER BY a.id DESC");

                                    $sn = 1;

                                    
                                    
                                    ?>
                                    <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                        <tr>
                                            <td class="text-center"><?php echo $sn; ?></td>
                                            <td class="text-center"><?php echo htmlspecialchars($row['organisation']); ?></td>
                                            <td class="text-center"><?php echo htmlspecialchars($row['accnm']); ?></td>
                                            <td class="text-center"><?php echo htmlspecialchars($row['ac_no']); ?></td>
                                            <td class="text-center"><?php echo htmlspecialchars($row['bnkname']); ?></td>
                                            <td class="text-center"><?php echo htmlspecialchars($row['branch']); ?></td>
                                            <td class="text-center"><?php echo htmlspecialchars($row['ifsc']); ?></td>
                                            <td class="text-center"><?php echo htmlspecialchars($row['employee_names']); ?></td>
                                            <td class="text-center"><?php echo htmlspecialchars($row['created_by_name']); ?></td>
                                            <td class="text-center"><?php echo htmlspecialchars($row['date']); ?></td>

                                            <?php
                                            /* function to get status */
                                            $menuurl = "finance/DynamicMapping/DynamicMapping.php";
                                            $menuid  = getMenuById($con, $menuurl);
                                             $empid = $row['crateor'];
                                            $deptid  = getdeptid($con, $empid);
                                            $table = "fin_dyanamic_maping_his";
                                            $fieldname = "parent_id";
                                            $refcolmn = "check_status";
                                            $stage_nm = "stage_no";
                                            $getfield_id = "approved_by";
                                            $group_id_nm = "group_id";
                                            $stagenocol = "stage_no";
                                            $statuscol = "check_status";
                                            $main_table_nm = 'fin_dyanamic_maping';
                                            $main_table_stat_nm = 'status';
                                            $main_table_stg_nm = 'stage_no';
                                            $tblid = 'id';
                                            $getfield = "remark";
                                            $refid = $row['id'];

                                            $stage_no   = $row['stage_no'];
                                            $reqamount  = 0;
                                            $rate       = 0;
                                            $project_id = 0;
                                            $subproj_id = 0;
                                            $orgn_id = $row['type_name'];
                                            $request_amount = $reqamount;

                                           
                                            $status = '';
                                            $data = '';
                                            $parallel_stageremark = '';
                                            $badgeClass = 'badgepending';
                                            $bgColor   = '#fbb10f3d';
                                            $fontColor = '#cf8e09';
                                            $color1    = '#e8a807';

                                            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

                                            $where = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                                            $hist_status = getDbResult($con, $statuscol, $table, $where);
                                            $group_id    = getDbResult($con, $group_id_nm, $table, $where);

                                            $stat = $row['check_status'];

                                             $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id,
                                                $deptid, $request_amount, $empid, $table, $fieldname, $refid,
                                                $refcolmn, $stage_nm, $getfield_id, $orgn_id, $group_id_nm, $group_id);
                                            $approver_array[] = $employeeid;

                                            if ($stat == 0 || $stat == 2) {

                                                $data = payliststatuswith(
                                                    $con, $menuid, $stage_no, $stat, $project_id, $subproj_id,
                                                    $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id,
                                                    $statuscol, $tblid, $refid, $stage_nm, $orgn_id, $group_id_nm,
                                                    $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm
                                                );
                                                $badgeClass = 'badgepending';
                                                $bgColor = '#fbb10f3d';
                                                $fontColor = '#cf8e09';
                                                $color1 = '#e8a807';
                                            } else{
                                                $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
                                                $badgeClass = 'badgecancelled';
                                                $bgColor = '#f5c0cd';
                                                $fontColor = '#ed063ed6';
                                                $color1 = 'red';
                                            }

                                            $parallel_stageremark = getapprovalremark(
                                                $con, $menuid, $table, $refid, $stage_no, $fieldname,
                                                $stagenocol, $statuscol, $request_amount
                                            );
                                            ?>

                                            <td class="text-center">
                                                <span class="<?php echo $badgeClass; ?>"
                                                      style="--bg-clr: <?php echo $bgColor; ?>;
                                                             --font-clr-white-rglr: <?php echo $fontColor; ?>;
                                                             --width100;">
                                                    <?php echo $status; ?>
                                                </span>
                                            </td>

                                            <td class="text-center">
                                                <font color="<?php echo $color1; ?>">
                                                    <?php echo $data; ?>
                                                </font>
                                            </td>

                                            <td class="text-center">
                                                <font color="#fc032d">
                                                    <?php echo $parallel_stageremark; ?>
                                                </font>
                                            </td>

                                            <td class="text-center">
                                                <a href="view_form.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-xs m-0">
                                                    <i class="fa-solid fa-eye"></i> View
                                                </a>
                                                <a href="edit_form.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-xs m-0">
                                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                                </a>
                                            </td>
                                        </tr>
                                    <?php
                                        $sn++;
                                    } ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                                <div id="rows_count" style="margin-top:10px"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

<script>
    $(document).ready(function () {
        $('#TrnsEntList').DataTable({
            "paging": true,
            "lengthMenu": [5, 10, 25, 50],
            "pageLength": 10,
            "ordering": true,
            "searching": true,
            "info": true
        });
    });

</script>