<?php
    require_once('../../../auth.php');
    require_once('../../../config.php'); 
    include('../../../functions.php');
    include_once('../../../approvalmatrixfunction.php');
?>
<?php
    if(isset($_GET['id'])) 
    {
        $id = $_GET['id'];
        $status = $_GET['status'];
        $del="UPDATE `prj_organisation` SET `status`='$status' WHERE `id`=".$id;
        $delsql = mysqli_query($con , $del);
    }

    $sessionid = $_SESSION['ERP_SESS_ID'];
    // echo $sessionid;exit;
    $maintable = "prj_organisation";
    $histrytable = "prj_organization_history_details";
    $status = "status";
    $stage = "stage_no";
    $created_by = "created_by";
    $url = "master_fin/mngorganization/mngorg.php";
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
                                                <th class="text-center" >Sl No.</th>
                                                <th class="text-center" >Organisation Name</th>
                                                <th class="text-center" >CIN No</th>
                                                <th class="text-center" >Description</th>
                                                <th class="text-center" > Letter  Image </th>
                                                <th class="text-center" >Stamp Image</th>
                                                <th class="text-center" >Created On</th>
                                                <th class="text-center" >Created By</th>
                                                <th class="text-center" >Status</th>
                                                <th class="text-center" >Approval Status Details</th>
                                                <th class="text-center" > Operations</th>                                              
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    // $result = mysqli_query($con, "SELECT x.*, m.fullname FROM `prj_organisation` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE (x.`status` = '0' OR x.`status` = '2') AND x.`stage_no` = '" . $pending_count[1] . "' ORDER BY x.`id` DESC");
                                                    $result = mysqli_query($con, "SELECT x.*, m.fullname  FROM `prj_organisation` x LEFT JOIN `mstr_emp` m ON x.created_by = m.id WHERE x.status = '2' OR x.status = '0' AND x.`stage_no` = '" . $pending_count[1] . "' ORDER BY x.`id` DESC");
                                                    $i = 1;                                                   
                                                    while ($fetch = mysqli_fetch_object($result)){
                                                    $stat = $fetch->status;
                                                    $stage_no = $fetch->stage_no;
                                                    $dt = $fetch->created_on;
                                                    $datefomat = getdateformat($con); //D-M-Y
                                                    $dts = date($datefomat, strtotime($dt));
                                                    $empid = $fetch->created_by;
                                                    $deptid = getdeptid($con, $empid);

                                                    $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                    $approver_values = explode(',', $employeeid);
                                                    if (in_array($sessionid, $approver_values)) {?>
                                                <tr>
                                                    <td class="text-center"><?php echo $i; ?></td>
                                                    <td class="text-center"><?php echo $fetch->organisation; ?></td>
                                                    <td class="text-center"><?php echo $fetch->cin_no; ?></td>
                                                    <td class="text-center"><?php echo $fetch->description; ?></td>
                                                    <td class="text-center"><?php echo $fetch->ltrhead_image; ?></td>
                                                    <td class="text-center"><?php echo $fetch->stmp_id_pic; ?></td>
                                                    <td class="text-center"><?php echo $dts; ?></td>
                                                    <td class="text-center"><?php echo $fetch->fullname; ?></td> 
                                                
                                                    <td class="text-center">
                                                        <?php
                                                        $refid = $fetch->id;
                                                          $url = "master_fin/mngorganization/mngorg.php";
                                                          $menuid = getMenuById($con, $url);
                                                          $fetch->organisation;
                                                          $stat = $fetch->status;
                                                          $stage_no = $fetch->stage_no;
                                                          $table = "prj_organization_history_details";
                                                          $fieldname = "parent_id";
                                                          $refcolmn = "approve_status";
                                                          $empid = $fetch->created_by;

                                                          $deptid = getdeptid($con, $empid);
                                                          $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid); 
                                                          if ($stat == 0) {
                                                            $status = 'Request Raised';
                                                            $color = 'color:orange';
                                                          } else {
                                                            $getfield = "remark";
                                                            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                            $color = 'color:green';
                                                          }
                                                          if ($stat == 0 || $stat == 2) {
                                                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                            $color1 = 'color:Red';
                                                          } else {
                                                            $data = statuswithother($con, 'rent_details_approval_history', 'parent_id', $fetch->id, $stat, 'created_by');
                                                            $color1 = 'color:Green';
                                                          }
                                                        ?>
                                                        <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                                    </td> 
                                                    <td class="text-center">
                                                        <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                    </td>
                                                    <th class="text-center">
                                                        <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngorganization/view_organisation.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success mb-1 mr-1"><i class="fa fa-eye"></i><b>View</b></a>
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
            </div>
        </div>
    </div>
</body>
</html>