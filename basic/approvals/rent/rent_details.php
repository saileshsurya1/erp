<?php
    require_once('../../auth.php');
    require_once('../../config.php'); 
    include('../../functions.php');
    include_once('../../approvalmatrixfunction.php');
?>
<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "rent_entry_details";
    $histrytable = "rent_details_approval_history";
    $status = "ent_status";
    $stage = "stage_no";
    $created_by = "created_by";
    $url = "rent/panel/mng_rent_dtls.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable,'','');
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
                                                <tr class="bg-dark">
                                                  <th class="sn sorting">Sl. No.</th>
                                                  <th class="text-center rentcd sorting">Rent Code</th>
                                                  <th class="text-center rentrate sorting">Rent Rate</th>
                                                  <th class="text-center owner sorting">Owner</th>
                                                  <th class="text-center orgnstn sorting">Organisation</th>
                                                  <th class="text-center project sorting">Project</th>
                                                  <th class="text-center subproject sorting">Sub Project</th>
                                                  <th class="text-center rntstdt sorting">Rent Start Date</th>
                                                  <th class="text-center rntenddt sorting">Rent End Date</th>
                                                  <th class="text-center crtdby sorting">Created By</th>
                                                  <th class="text-center crtdon sorting">Created On</th>
                                                  <th class="text-center ststus sorting">Status</th>
                                                  <th class="text-center ststus sorting">Approval Status Details</th>
                                                  <th>Operation</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                  $result = mysqli_query($con,"SELECT x.*, y.`companynm`, z.`organisation`, a.`pname`, b.`spname`, c.`fullname` FROM `rent_entry_details` x LEFT JOIN `prj_creditor` y ON x.`owner_id` = y.`id` LEFT JOIN `prj_organisation` z ON x.`org_id` = z.`id` LEFT JOIN `prj_project` a ON x.`prj_id` = a.`id` LEFT JOIN `prj_subproject` b ON x.`sp_id` = b.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`is_renew` = '0' AND (x.`ent_status` = '2' OR x.`ent_status` = '0') ORDER BY x.`id` DESC");
                                                    $i = 1;                                                   
                                                    while ($fetch = mysqli_fetch_object($result)){

                                                    $dt = $fetch->created_on;
                                                    $datefomat = getdateformat($con); //D-M-Y
                                                    $dts = date($datefomat, strtotime($dt));

                                                    $rent_start_dt = $fetch->rent_start_dt;
                                                    $rent_start_datefomat = getdateformat($con); //D-M-Y
                                                    $rent_strt_dt = date($rent_start_datefomat, strtotime($rent_start_dt));
                                              
                                                    $rent_end_dt = $fetch->rent_end_dt;
                                                    $rent_end_datefomat = getdateformat($con); //D-M-Y
                                                    $rent_ends_dt = date($rent_end_datefomat, strtotime($rent_end_dt));
                                                    
                                                    $stat = $fetch->ent_status;
                                                    $stage_no = $fetch->stage_no;
                                                    $empid = $fetch->created_by;
                                                    $deptid = getdeptid($con, $empid);
                                                    $prj_id = $fetch->prj_id;
                                                    $sp_id = $fetch->sp_id;
                                                    $rent_rate = $fetch->rent_rate;
                                                    $approver_array = [];
                                                    $url = "rent/panel/mng_rent_dtls.php";
                                                    $menuid = getMenuById($con, $url);
                                                    $employeeid = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $sp_id, $deptid, $rent_rate, $empid);
                                                    $approver_array[] = $employeeid;

                                                    $approver_values = explode(',', $approver_array[0]);
                                                    if (in_array($sessionid, $approver_values)){
                                                ?>
                                                <tr style="background-color:#f5f0f4;">
                                                  <td class="sn"><?php echo $i; ?></td>
                                                  <td class="rentcd"><?php echo $fetch->rent_code; ?></td>
                                                  <td class="rentrate"><?php echo "Rs ".number_format($fetch->rent_rate, 2); ?></td>
                                                  <td class="owner"><?php echo $fetch->companynm; ?></td>
                                                  <td class="orgnstn"><?php echo $fetch->organisation; ?></td>
                                                  <td class="project"><?php echo $fetch->pname; ?></td>
                                                  <td class="subproject"><?php echo $fetch->spname; ?></td>
                                                  <td class="rntstdt"><?php echo $rent_strt_dt; ?></td>
                                                  <td class="rntenddt"><?php echo $rent_ends_dt; ?></td>
                                                  <td class="crtdby"><?php echo $fetch->fullname; ?></td>
                                                  <td class="crtdon"><?php echo $dts; ?></td>
                                                  <?php
                                                    $empid = $fetch->created_by;
                                                    $deptid = getdeptid($con, $empid);
                                                    $url = "rent/panel/mng_rent_dtls.php";
                                                    $stat = $fetch->ent_status;
                                                    $stage_no = $fetch->stage_no;
                                                    $dt = $fetch->created_at;
                                                    $menuid = getmenubyid($con, $url);
                                                    $stageno = $fetch->stage_no;
                                                    $prj_id = $fetch->prj_id;
                                                    $sp_id = $fetch->sp_id;
                                                    $request_amount = $fetch->rent_rate;
                                                    $table = "rent_details_approval_history";
                                                    $fieldname = "parent_id";
                                                    $refid = $fetch->id;
                                                    $refcolmn = "approve_status";
                                                    /* function to get status */
                                                    $getfield = "remark";
                                                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                    $color = 'color:green';
                                                    /* function to get next approver */
                                                    if ($stat == 0 || $stat == 2){
                                                        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $sp_id, $deptid, $request_amount, $empid);
                                                        $badgeClass = 'badgepending';
                                                        $bgColor = '#fbb10f3d';
                                                        $fontColor = '#cf8e09';
                                                        $color1 = '#e8a807';
                                                    }else {
                                                        $data = statuswithother($con, 'rent_details_approval_history', 'parent_id', $fetch->id, $stat, 'created_by');
                                                        $badgeClass = 'badgeapproved';
                                                        $bgColor = '#4ee1043d';
                                                        $fontColor = '#419f0f';
                                                        $color1 = 'primary';
                                                    }
                                                    ?>
                                                    <td class="text-center"><span class="<?php echo "$badgeClass";?>" style="--bg-clr: <?php echo "$bgColor";?>; --font-clr-white-rglr: <?php echo "$fontColor"; ?> ; --width100;"><?php echo "$status";?></span></td>
                                                    <td class="text-center"><font color="<?php echo "$color1"; ?>"><?php echo "$data"; ?></font></td>
                                                  <td nowrap>
                                                    <?php if($fetch->ent_status == '0' && $fetch->created_by == $_SESSION['ERP_SESS_ID']) { ?>
                                                    <a href="<?php echo SITE_URL; ?>/basic/rent/panel/add_rent_dtls.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                    <?php } ?>
                                                    <a href="<?php echo SITE_URL; ?>/basic/rent/panel/vw_rent_dtls.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                    <?php
                                                    if ($fetch->status == 1) { ?>
                                                    <a href="javascript:void(0)" class="btn btn-warning btn-xs text-decoration-none" onclick="updateStatusActive(<?php echo $fetch->id; ?>,<?php echo $fetch->status; ?>)" ><b>Inctive</b></a>
                                                    <?php }else{ ?>
                                                    <a href="javascript:void(0)" class="btn btn-success btn-xs text-decoration-none" onclick="updateStatusActive(<?php echo $fetch->id; ?>,<?php echo $fetch->status; ?>)" ><b>Active</b></a>
                                                    <?php } ?>
                                                  </td>
                                                </tr>
                                                <?php
                                                    $i++;
                                                    } }
                                                ?>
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
    </div>
</body>
<script>
        function updateStatusActive(id, status) {

        var id = id;
        var status = status;

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/rent/panel/changestatusajax.php",
            data: {
                action: "updaterentdtls",
                id: id,
                status: status
            },
            type: 'POST',
            success: function(data) {
                location.reload();
            }
        });
    }
</script>
</html>