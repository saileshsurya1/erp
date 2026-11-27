<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php include('../conditionsformatrix.php'); ?>

<?php
include('../functions.php');
include_once('../../approvalmatrixfunction.php');
?>



<!-- Data tables-->

<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">

<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>



<!-- Custom CSS -->

<link href="../css/startmin.css" rel="stylesheet">



<script>
    $(document).ready(function() {

        //Pagination numbers

        $('#mypend').DataTable({

            "pagingType": "simple_numbers"

        });

    });
</script>

<?php if ($_GET['type'] == 'rent_request') {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "rent_approval";
    $histrytable = "rent_apprvl_stgs";
    $status = "check_status";
    $stage = "stage_no";
    $created_by = "req_no_rt_by";
    $url = "rent/panel/mng_rent_apprvl.php";
    $menuid = getMenuById($con, $url);
    $emp_id = $sessionid;
    $subprjid = 'sub_prj_id';
    $dtlstable = "rent_apprvl_stgs";
    $dtlsrefidcol = "rent_req_id";
    $dtlsapprovercol = "approved_by";
    $dtlsstatuscol = "check_status";
    $tblid = 'id';
    $amntfield = 'rate';
    $stageColNmHistory = "stage_no";
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $subprjid, $created_by, $histrytable, '', '', $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
?>

    <div class="row">

        <div class="col-lg-12">

            <div class="panel panel-default">

                <div class="panel-body">

                    <!-- uy -->

                    <div class="panel tabbed-panel panel-primary">

                        <div class="panel-heading clearfix">

                            <div style="margin-left:20px;">

                                <ul class="nav nav-tabs" style="font-weight: bold">

                                    <li class="active"><a href="#tab-primary-2" data-toggle="tab"
                                            aria-expanded="true">Pendings
                                            (<?php echo $pcount; ?>)</a></li>

                                </ul>

                            </div>

                        </div>

                        <div class="panel-body">

                            <div class="tab-content">

                                <div class="tab-pane fade active in" id="tab-primary-2">

                                    <div class="table-responsive">

                                        <table id="mypend" class="table table-striped table-hover table-bordered"
                                            width="100%">

                                            <thead>

                                                <tr style="background-color:#e0dbdb;">

                                                    <th class="text-center" id="sl_no">Sl. No.</th>
                                                    <th class="text-center" id="org">Organisation.</th>
                                                    <th class="text-center" id="req_no">Req No.</th>
                                                    <th class="text-center" id="cdate">Created Dt.</th>
                                                    <th class="text-center" id="req_by">Req By</th>
                                                    <th class="text-center" id="project">Project</th>
                                                    <th class="text-center" id="sub_project">Sub Project</th>
                                                    <th class="text-center" id="type">Type</th>
                                                    <th class="text-center" id="purpose">Purpose</th>
                                                    <th class="text-center" id="owner">Owner</th>
                                                    <th class="text-center" id="rate">Rent Rate</th>
                                                    <th class="text-center" id="mode">Mode</th>
                                                    <th class="text-center" id="status">Status</th>
                                                    <th class="text-center" id="status_details">Status Details</th>
                                                    <th class="text-center" id="status_details">Stage Remark</th>
                                                    <th class="text-center">Operations</th>

                                                </tr>

                                            </thead>


                                            <tbody>
                                                <?php
                                                $stats = "(x.`check_status` = '0' OR x.`check_status` = '2')";
                                                
                                                $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
                                                $res = mysqli_query($con, $sql);
                                                $stage_details = mysqli_fetch_object($res);
                                                $stage_no = $stage_details->stage_no;
                                                $prllel_id = $stage_details->is_parallel;
                                                    $min_amnt = $stage_details->min_amt;
                                                    $max_amnt = $stage_details->max_amt;
                                                $totalapprovalstage =  getTotalapprovalstage($con, $menuid,$min_amnt,$max_amnt);
                                                if ($stage_no == 0) {
                                                
                                                if($prllel_id == '1'){
                                                    $stagevalue = $totalapprovalstage - 1;
                                                    $result1 = "SELECT x.*, y.pname, y.ptype_org, z.spname, a.fullname, o.organisation, c.companynm FROM rent_approval x LEFT JOIN prj_project y ON x.prj_id = y.id LEFT JOIN prj_subproject z ON x.sub_prj_id = z.id LEFT JOIN mstr_emp a ON x.req_no_rt_by = a.id LEFT JOIN prj_organisation o ON y.ptype_org = o.id LEFT JOIN prj_creditor c ON x.owner_id = c.id  WHERE $stats AND  (x.stage_no = '" . $stagevalue . "' OR x.stage_no < '" . $stagevalue . "')";
                                                }else{
                                                    $result1 = "SELECT x.*, y.pname, y.ptype_org, z.spname, a.fullname, o.organisation, c.companynm FROM rent_approval x LEFT JOIN prj_project y ON x.prj_id = y.id LEFT JOIN prj_subproject z ON x.sub_prj_id = z.id LEFT JOIN mstr_emp a ON x.req_no_rt_by = a.id LEFT JOIN prj_organisation o ON y.ptype_org = o.id LEFT JOIN prj_creditor c ON x.owner_id = c.id  WHERE $stats ";
                                                }

                                                
                                                } else {  
                                                    if($prllel_id == '1'){
                                                            $stagevalue = $stage_no - 1;
                                                            $stageval = $totalapprovalstage - 1;
                                                        $result1 = "SELECT x.*, y.pname, y.ptype_org, z.spname, a.fullname, o.organisation, c.companynm FROM rent_approval x LEFT JOIN prj_project y ON x.prj_id = y.id LEFT JOIN prj_subproject z ON x.sub_prj_id = z.id LEFT JOIN mstr_emp a ON x.req_no_rt_by = a.id LEFT JOIN prj_organisation o ON y.ptype_org = o.id LEFT JOIN prj_creditor c ON x.owner_id = c.id  WHERE $stats AND  (x.stage_no = '" . $stagevalue . "' OR x.stage_no = '" . $stageval . "')";
                                                    }else{
                                                        
                                                        $result1 = "SELECT x.*, y.pname, y.ptype_org, z.spname, a.fullname, o.organisation, c.companynm FROM rent_approval x LEFT JOIN prj_project y ON x.prj_id = y.id LEFT JOIN prj_subproject z ON x.sub_prj_id = z.id LEFT JOIN mstr_emp a ON x.req_no_rt_by = a.id LEFT JOIN prj_organisation o ON y.ptype_org = o.id LEFT JOIN prj_creditor c ON x.owner_id = c.id  WHERE $stats";
                                                    }       

                                                }
                                                $result = mysqli_query($con, $result1);
                                                $i = 1;
                                                while ($fetch = mysqli_fetch_object($result)) {
                                                    $stat = $fetch->check_status;
                                                    $stage_no = $fetch->stage_no;
                                                    $dt = $fetch->created_on;
                                                    $datefomat = getdateformat($con); //D-M-Y
                                                    $dts = date($datefomat, strtotime($dt));
                                                    $table = "rent_apprvl_stgs";
                                                    $fieldname = "rent_req_id";
                                                    $refid = $fetch->id;
                                                    $refcolmn = "check_status";
                                                    $stage_nm = "stage_no";
                                                    $getfield_id = "approved_by";
                                                    $empid = $fetch->req_no_rt_by;
                                                    $deptid = getdeptid($con, $empid);
                                                    $approver_array = [];
                                                    $project_id = $fetch->prj_id;
                                                    $subproj_id = $fetch->sub_prj_id;
                                                    $request_amount = $fetch->rate;
                                                    $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id);
                                                    
                                                    $approver_array[] = $employeeid;
                                                    $getfield_id = "approved_by";
                                                    $stagenocol = "stage_no";
                                                    $statuscol = "check_status";
                                                    $tblid = 'id';
                                                    /* function to get status */
                                                    $getfield = "remark";
                                                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                    $color = 'color:green';
                                                    /* function to get next approver */
                                                    if ($stat == 0 || $stat == 2) {
                                                        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid,$stage_nm);

                                                        $badgeClass = 'badgepending';
                                                        $bgColor = '#fbb10f3d';
                                                        $fontColor = '#cf8e09';
                                                        $color1 = '#e8a807';
                                                    } else {
                                                        $data = statuswithother($con, 'rent_apprvl_stgs', 'rent_req_id', $fetch->id, $stat, 'approved_by');
                                                        $badgeClass = 'badgeapproved';
                                                        $bgColor = '#4ee1043d';
                                                        $fontColor = '#419f0f';
                                                        $color1 = 'primary';
                                                    }
                                                    $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stagenocol, $statuscol);
                                                    
                                                    $rent_date = $fetch->created_on;
                                                    $rent_datefomat = getdateformat($con); //D-M-Y
                                                    $rent_dt = date($rent_datefomat, strtotime($rent_date));
                                                    $rents_id =  $fetch->id;
                                                    $rate = number_format($fetch->rate, 2);
                                                    $org = $fetch->orgnist;
                                                    if ($org != '') {
                                                        $organ = $fetch->orgnist;
                                                    } else {
                                                        $organ = "Organisation Not Available";
                                                    }

                                                    $project = $fetch->pname;
                                                    if ($project != '') {
                                                        $project_name = $fetch->pname;
                                                    } else {
                                                        $project_name = "Not Available";
                                                    }
                                                    $subp = $fetch->spname;
                                                    if ($subp != '') {
                                                        $sub_project = $fetch->spname;
                                                    } else {
                                                        $sub_project = "Not Available";
                                                    }
                                                    $owner_nm = $fetch->companynm;
                                                    if ($owner_nm != '') {
                                                        $owner_name = $fetch->companynm;
                                                    } else {
                                                        $owner_name = "Not Available";
                                                    }

                                                    $approver_values = explode(',', $approver_array[0]);
                                                    if (in_array($sessionid, $approver_values)) {
                                                ?>

                                                        <tr>
                                                            <td class="text-center"><?php echo $i; ?></td>
                                                            <td class="text-center"><?php echo $organ; ?></td>
                                                            <td class="text-center"><?php echo $fetch->req_no_rt; ?></td>
                                                            <td class="text-center"><?php echo $rent_dt; ?></td>
                                                            <td class="text-center"><?php echo $fetch->fullname; ?></td>
                                                            <td class="text-center"><?php echo $project_name; ?></td>
                                                            <td class="text-center"><?php echo $sub_project; ?></td>
                                                            <td class="text-center"><?php echo $fetch->rent_type; ?></td>
                                                            <td class="text-center"><?php echo $fetch->purpose; ?></td>
                                                            <td class="text-center"><?php echo $owner_name; ?></td>
                                                            <td class="text-center"><?php echo 'Rs ' . $rate; ?></td>
                                                            <td class="text-center"><?php echo $fetch->mode; ?></td>
                                                            <td class="text-center"><span class="<?php echo "$badgeClass"; ?>" style="--bg-clr: <?php echo "$bgColor"; ?>; --font-clr-white-rglr: <?php echo "$fontColor"; ?> ; --width100;"><?php echo "$status"; ?></span></td>
                                                            <td class="text-center">
                                                                <font color="<?php echo "$color1"; ?>"><?php echo "$data"; ?></font>
                                                            </td>
                                                            <td class="text-center"><font color="<?php echo "$color1"; ?>"><?php echo $parallel_stageremark; ?></font></td>
                                                            <td class="text-center">
                                                                <a href="<?php echo SITE_URL; ?>/basic/rent/panel/vw_rent_aprvl.php?id=<?php echo $fetch->id; ?>"
                                                                    style="text-decoration:none;" class="btn btn-success mb-1 mr-1"><i
                                                                        class="fa fa-eye"></i><b>View</b></a>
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

                    <!-- uy -->

                    <!-- /.table-responsive -->

                </div>

                <!-- panel body ends-->

            </div>

        </div>

    </div>

<?php } ?>



<!-- /row ends here -->