<?php 
    require_once('../../auth.php'); 
    require_once('../../authadmin.php');
    require_once('../../config.php'); 
    require_once('../../new_header.php'); 
    include_once('../../workflownotif.php');
    include_once('../../approvalmatrixfunction.php');
    include('mng_loc_count_fuction.php'); 
?>>

<?php
    if(isset($_GET['id'])) 
    {
        $id = $_GET['id'];
        $status = $_GET['status'];
        $del="UPDATE `prj_state` SET `status`='".$status."' WHERE `id`=".$id;
        $delsql = mysqli_query($con , $del);
    }

    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "prj_state";
    $histrytable = "prj_state_history_details";
    $status = "status";
    $stage = "stage_no";
    $created_by = "created_by";
    $url = "master/manage_location/mngstate.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
?>
<title>Manage State : Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <li class="active"><a href="#tab-info-4" data-toggle="tab" aria-expanded="true" onclick="tabfunction('10')">All <span class="badge" ><?php echo $count = allstatecount($con); ?></span> </a> </li>
                                <li class=""><a href="#tab-info-1" data-toggle="tab" aria-expanded="false" onclick="tabfunction('1')">Approved <span class="badge"><?php echo $count =  checkstatecount($con, $sessionid, '1'); ?></span></a></li>
                                <li class=""><a href="#tab-info-2" data-toggle="tab" aria-expanded="false" onclick="tabfunction('0')">Pending <span class="badge"><?php echo $pcount; ?></span></a></li>
                                <li class=""><a href="#tab-info-3" data-toggle="tab" aria-expanded="false" onclick="tabfunction('6')">Reject <span class="badge"><?php echo $count =  checkstatecount($con, $sessionid, '6'); ?></span></a></li>
                                <li class=""><a href="#tab-info-5" data-toggle="tab" aria-expanded="false" onclick="tabfunction('4')">Hold <span class="badge"><?php echo $count = checkstateholdcount($con, $sessionid, '4'); ?></span></a></li>
                                <li class=""><a href="#tab-info-6" data-toggle="tab" aria-expanded="false" onclick="tabfunction('3')">Recheck <span class="badge"><?php echo $count =  checkstatecount($con, $sessionid, '3'); ?></span></a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center">Manage State</h4>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="addstate.php" class="btn btn-primary btn-xs fw-bolder">Add State</a>
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="form-row">
                                        <input type="hidden" id="currentstatus" value="">
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="pname">Created From:</label>
                                                <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" />
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="pname">Created To:</label>
                                                <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" />
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="state_name">State Name:</label>
                                                <select name="sname" id="sname" class="form-control select2">
                                                    <option class="w3-opacity" value=""> ---Select State Name--- </option>
                                                    <?php
                                                    // $suplrnm = mysqli_real_escape_string($con,$_GET['lname']);
                                                    $result = mysqli_query($con, "SELECT `sname` FROM `prj_state` ORDER BY sname ASC");

                                                    while ($fetch = mysqli_fetch_object($result)) {
                                                        echo '<option value="' . $fetch->sname . '">' . $fetch->sname . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="fullname">Created By:</label>
                                                <select class="form-control select2" name="fullname" id="fullname">
                                                    <option class="w3-opacity" value=""> ---Select Created By---  </option>
                                                    <?php
                                                        $result = mysqli_query($con, "SELECT z.`fullname`,z.`id` FROM `prj_state` x,`mstr_emp` z WHERE x.`created_by`=z.`id` AND x.`status`='1' Group BY z.`fullname`");
                                                        while ($fetch = mysqli_fetch_object($result)) 
                                                        {
                                                            echo '<option value="' . $fetch->fullname. '">' . $fetch->fullname . '</option>';
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                            <div class="text-center">
                                                <input type="submit" name="filter" id="filter" value="Search" class="btn btn-success form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                            <div class="text-center">
                                                <a class="btn btn-bitbucket" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- All Tab -->
                            <div class="tab-pane fade active in" id="tab-info-4">
                                <div class="tab-content" id="filterdata4">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="data_Tbl4">
                                            <thead>
                                                <tr style="background-color:#ADD8E6;">
                                                    <th class="text-center">Sl No.</th>
                                                    <th class="text-center">State Name</th>
                                                    <th class="text-center">State ID</th>
                                                    <th class="text-center">Created On</th>   
                                                    <th class="text-center"> Created By </th>
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center"> Approval Status Details</th>
                                                    <th class="text-center"> Operations </th>         
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $result = mysqli_query($con, "SELECT x.*, m.fullname FROM `prj_state` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` ORDER BY x.`id` DESC");
                                                    $i = 1;                                                   
                                                    while ($fetch = mysqli_fetch_object($result)){
                                                    $stat = $fetch->status;
                                                    $stage_no = $fetch->stage_no;
                                                    $dt = $fetch->created_on;
                                                    $datefomat = getdateformat($con); //D-M-Y
                                                    $dts = date($datefomat, strtotime($dt));
                                                ?>
                                                <tr>
                                                    <td class="text-center"><?php echo $i; ?></td>
                                                    <td class="text-center"><?php echo $fetch->sname; ?></td>
                                                    <td class="text-center"><?php echo $fetch->id; ?></td>
                                                    <td class="text-center"><?php echo $dts; ?></td>
                                                    <td class="text-center"><?php echo $fetch->fullname; ?></td>
                                                    <td class="text-center">
                                                        <?php
                                                        $table = "prj_state_history_details"; 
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
                                                        $url = "master/manage_location/mngstate.php";
                                                        $menuid = getMenuById($con, $url);
                                                        $deptid = getdeptid($con, $empid);
                                                        $stage_no = $fetch->stage_no;
                                                        if ($stat == 0 || $stat == 2) {
                                                            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                            $color = 'color:Red';
                                                        } else {
                                                            $data = statuswithother($con, 'prj_state_history_details', 'parent_id', $fetch->id, $stat, 'created_by');
                                                            $color = 'color:Green';
                                                        }
                                                        ?>
                                                        <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                    </td>
                                                    <th class="text-center">
                                                        <?php if (($fetch->status == '0' || $fetch->status == '3')  && $fetch->created_by == $sessionid) { ?>
                                                        <a href="addstate.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary mb-1 mr-1"><i class="fa fa-pencil"></i> <b>Edit</b></a>
                                                        <?php } ?>
                                                        <a href="view_state.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success mb-1 mr-1"><i class="fa fa-eye"></i> <b>View</b></a>
                                                    </th>
                                                </tr>
                                                <?php 
                                                    $i++;
                                                    } 
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- All Tab End -->
                            <!-- Approve Tab -->
                            <div class="tab-pane fade " id="tab-info-1">
                                <div class="tab-content" id="filterdata1">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="data_Tbl1">
                                            <thead>
                                                <tr style="background-color:#ADD8E6;">
                                                    <th class="text-center">Sl No.</th>
                                                    <th class="text-center">State Name</th>
                                                    <th class="text-center">State ID</th>
                                                    <th class="text-center">Created On</th>   
                                                    <th class="text-center"> Created By </th>
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center"> Approval Status Details</th>
                                                    <th class="text-center"> Operations </th>         
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $result = mysqli_query($con, "SELECT x.*, m.fullname FROM `prj_state` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status` = '1' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`id` DESC");
                                                    $i = 1;                                                   
                                                    while ($fetch = mysqli_fetch_object($result)){
                                                    $stat = $fetch->status;
                                                    $stage_no = $fetch->stage_no;
                                                    $dt = $fetch->created_on;
                                                    $datefomat = getdateformat($con); //D-M-Y
                                                    $dts = date($datefomat, strtotime($dt));
                                                ?>
                                                <tr>
                                                    <td class="text-center"><?php echo $i; ?></td>
                                                    <td class="text-center"><?php echo $fetch->sname; ?></td>
                                                    <td class="text-center"><?php echo $fetch->id; ?></td>
                                                    <td class="text-center"><?php echo $dts; ?></td>
                                                    <td class="text-center"><?php echo $fetch->fullname; ?></td> 
                                                    <td class="text-center">
                                                        <?php
                                                        $table = "prj_state_history_details"; 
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
                                                        $url = "master/manage_location/mngstate.php";
                                                        $menuid = getMenuById($con, $url);
                                                        $deptid = getdeptid($con, $empid);
                                                        $stage_no = $fetch->stage_no;
                                                        if ($stat == 0 || $stat == 2) {
                                                            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                            $color = 'color:Red';
                                                        } else {
                                                            $data = statuswithother($con, 'prj_state_history_details', 'parent_id', $fetch->id, $stat, 'created_by');
                                                            $color = 'color:Green';
                                                        }
                                                        ?>
                                                        <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                    </td>
                                                    <th class="text-center">
                                                        <a href="view_state.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success mb-1 mr-1"><i class="fa fa-eye"></i><b>View</b></a>
                                                    </th>     
                                                </tr>
                                                <?php 
                                                    $i++;
                                                    }   
                                                ?> 
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- Approve Tab End -->
                            <!-- Pending Tab -->
                            <div class="tab-pane fade" id="tab-info-2">
                                <div class="tab-content" id="filterdata2">
                                    <div class="table-responsive" >
                                        <table class="table table-striped table-bordered table-hover" id="data_Tbl2">
                                            <thead>
                                                <tr style="background-color:#ADD8E6;">
                                                    <th class="text-center">Sl No.</th>
                                                    <th class="text-center">State Name</th>
                                                    <th class="text-center">State ID</th>
                                                    <th class="text-center">Created On</th>   
                                                    <th class="text-center"> Created By </th>
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center"> Approval Status Details</th>
                                                    <th class="text-center"> Operations </th>         
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $emp_id = $_SESSION['ERP_SESS_ID'];
                                                $url = "master/manage_location/mngstate.php";
                                                $prj_id = '';
                                                $subprj_id ='';
                                                $requestamt ='';
                                                $menuid = getMenuById($con, $url);
                                                $approval_sqrydtls = mysqli_query($con,"SELECT * FROM prj_state WHERE ( status = '2' OR status = '0')");
                                                $numchk=mysqli_num_rows($approval_sqrydtls);
                                                if($numchk>0){
                                                    $i=1;
                                                    while($fetch = mysqli_fetch_object($approval_sqrydtls)){
                                                        $stage_no=$fetch->stage_no;
                                                        $stat = $fetch->status;
                                                        $createddate = $fetch->created_on;
                                                        $datefomat = getdateformat($con); //D-M-Y
                                                        $dts = date($datefomat, strtotime($createddate));
                                                        $created_by=$fetch->created_by;
                                                        $appr_arr = pendingcount($con,$stage_no,$stat,$createddate,$menuid,$created_by);
                                                        $splyqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='".$created_by."'");
                                                        $fthst = mysqli_fetch_object($splyqr);
                                                        if(in_array($emp_id,$appr_arr)){
                                                ?>
                                                 <tr>
                                                    <td class="text-center"><?php echo $i; ?></td>
                                                    <td class="text-center"><?php echo $fetch->sname; ?></td>
                                                    <td class="text-center"><?php echo $fetch->id; ?></td>
                                                    <td class="text-center"><?php echo $dts; ?></td>
                                                    <td class="text-center"><?php echo $fthst->fullname; ?></td> 
                                                    <td class="text-center">
                                                        <?php
                                                        $table = "prj_state_history_details"; 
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
                                                        $url = "master/manage_location/mngstate.php";
                                                        $menuid = getMenuById($con, $url);
                                                        $deptid = getdeptid($con, $empid);
                                                        $stage_no = $fetch->stage_no;
                                                        if ($stat == 0 || $stat == 2) {
                                                            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                            $color = 'color:Red';
                                                        } else {
                                                            $data = statuswithother($con, 'prj_state_history_details', 'parent_id', $fetch->id, $stat, 'created_by');
                                                            $color = 'color:Green';
                                                        }
                                                        ?>
                                                        <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                    </td>
                                                    <th class="text-center">
                                                        <a href="view_state.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success mb-1 mr-1"><i class="fa fa-eye"></i><b>View</b></a>
                                                    </th>    
                                                 </tr>
                                                <?php 
                                                    $i++;
                                                    }}}   
                                                ?> 
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- Pending Tab End -->
                            <!-- Reject Tab -->
                            <div class="tab-pane fade" id="tab-info-3">
                                <div class="tab-content" id="filterdata3">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="data_Tbl3">
                                            <thead>
                                                <tr style="background-color:#ADD8E6;">
                                                    <th class="text-center">Sl No.</th>
                                                    <th class="text-center">State Name</th>
                                                    <th class="text-center">State ID</th>
                                                    <th class="text-center">Created On</th>   
                                                    <th class="text-center"> Created By </th>
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center"> Approval Status Details</th>
                                                    <th class="text-center"> Operations </th>         
                                                </tr>
                                            </thead>  
                                            <tbody>
                                                <?php
                                                    $result = mysqli_query($con, "SELECT x.*, m.fullname FROM `prj_state` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status` = '6' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`id` DESC");
                                                    $i = 1;                                                   
                                                    while ($fetch = mysqli_fetch_object($result)){
                                                    $stat = $fetch->status;
                                                    $stage_no = $fetch->stage_no;
                                                    $dt = $fetch->created_on;
                                                    $datefomat = getdateformat($con); //D-M-Y
                                                    $dts = date($datefomat, strtotime($dt));
                                                ?>
                                                <tr>
                                                    <td class="text-center"><?php echo $i; ?></td>
                                                    <td class="text-center"><?php echo $fetch->sname; ?></td>
                                                    <td class="text-center"><?php echo $fetch->id; ?></td>
                                                    <td class="text-center"><?php echo $dts; ?></td>
                                                    <td class="text-center"><?php echo $fetch->fullname; ?></td>  
                                                    <td class="text-center">
                                                        <?php
                                                        $table = "prj_state_history_details"; 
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
                                                        $url = "master/manage_location/mngstate.php";
                                                        $menuid = getMenuById($con, $url);
                                                        $deptid = getdeptid($con, $empid);
                                                        $stage_no = $fetch->stage_no;
                                                        if ($stat == 0 || $stat == 2) {
                                                            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                            $color = 'color:Red';
                                                        } else {
                                                            $data = statuswithother($con, 'prj_state_history_details', 'parent_id', $fetch->id, $stat, 'created_by');
                                                            $color = 'color:Green';
                                                        }
                                                        ?>
                                                        <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                    </td>
                                                    <th class="text-center">
                                                        <a href="view_state.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success mb-1 mr-1"><i class="fa fa-eye"></i><b>View</b></a>
                                                    </th>    
                                                </tr>
                                                <?php 
                                                    $i++;
                                                    }   
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- Reject Tab End -->
                            <!-- Hold Tab -->
                            <div class="tab-pane fade" id="tab-info-5">
                                <div class="tab-content" id="filterdata5">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="data_Tbl5">
                                            <thead>
                                                <tr style="background-color:#ADD8E6;">
                                                    <th class="text-center">Sl No.</th>
                                                    <th class="text-center">State Name</th>
                                                    <th class="text-center">State ID</th>
                                                    <th class="text-center">Created On</th>   
                                                    <th class="text-center"> Created By </th>
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center"> Approval Status Details</th>
                                                    <th class="text-center"> Operations </th>         
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $result = mysqli_query($con, "SELECT a.*,d.id as detailsid,e.fullname as raiser,emp.fullname as approver FROM prj_state as a LEFT JOIN prj_state_history_details as d on a.id = d.parent_id LEFT JOIN mstr_emp as e on e.id = a.created_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE a.status = '4' AND d.created_by ='" . $sessionid . "' ORDER BY a.id DESC");
                                                    $i = 1;                                                   
                                                    while ($fetch = mysqli_fetch_object($result)){
                                                    $stat = $fetch->status;
                                                    $stage_no = $fetch->stage_no;
                                                    $dt = $fetch->created_on;
                                                    $datefomat = getdateformat($con); //D-M-Y
                                                    $dts = date($datefomat, strtotime($dt));
                                                ?>
                                                <tr>
                                                    <td class="text-center"><?php echo $i; ?></td>
                                                    <td class="text-center"><?php echo $fetch->sname; ?></td>
                                                    <td class="text-center"><?php echo $fetch->id; ?></td>
                                                    <td class="text-center"><?php echo $dts; ?></td>
                                                    <td class="text-center"><?php echo $fetch->raiser; ?></td>  
                                                    <td class="text-center">
                                                        <?php
                                                        $table = "prj_state_history_details"; 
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
                                                        $url = "master/manage_location/mngstate.php";
                                                        $menuid = getMenuById($con, $url);
                                                        $deptid = getdeptid($con, $empid);
                                                        $stage_no = $fetch->stage_no;
                                                        if ($stat == 0 || $stat == 2) {
                                                            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                            $color = 'color:Red';
                                                        } else {
                                                            $data = statuswithother($con, 'prj_state_history_details', 'parent_id', $fetch->id, $stat, 'created_by');
                                                            $color = 'color:Green';
                                                        }
                                                        ?>
                                                        <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                    </td>
                                                    <th class="text-center">
                                                        <a href="view_state.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success mb-1 mr-1"><i class="fa fa-eye"></i><b>View</b></a>
                                                    </th>
                                                </tr>
                                                <?php 
                                                    $i++;
                                                    }   
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- Recheck Tab End -->
                            <div class="tab-pane fade" id="tab-info-6">
                                <div class="tab-content" id="filterdata6">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="data_Tbl6">
                                            <thead>
                                                <tr style="background-color:#ADD8E6;">
                                                    <th class="text-center">Sl No.</th>
                                                    <th class="text-center">State Name</th>
                                                    <th class="text-center">State ID</th>
                                                    <th class="text-center">Created On</th>   
                                                    <th class="text-center"> Created By </th>
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center"> Approval Status Details</th>
                                                    <th class="text-center"> Operations </th>         
                                                </tr>
                                            </thead>   
                                            <tbody>
                                                <?php
                                                    $result = mysqli_query($con, "SELECT x.*, m.fullname FROM `prj_state` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`status` = '3' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`id` DESC");
                                                    $i = 1;                                                   
                                                    while ($fetch = mysqli_fetch_object($result)){
                                                    $stat = $fetch->status;
                                                    $stage_no = $fetch->stage_no;
                                                    $dt = $fetch->created_on;
                                                    $datefomat = getdateformat($con); //D-M-Y
                                                    $dts = date($datefomat, strtotime($dt));
                                                ?>
                                                <tr>
                                                    <td class="text-center"><?php echo $i; ?></td>
                                                    <td class="text-center"><?php echo $fetch->sname; ?></td>
                                                    <td class="text-center"><?php echo $fetch->id; ?></td>
                                                    <td class="text-center"><?php echo $dts; ?></td>
                                                    <td class="text-center"><?php echo $fetch->fullname; ?></td> 
                                                    <td class="text-center">
                                                        <?php
                                                        $table = "prj_state_history_details"; 
                                                        $fieldname = "parent_id"; 
                                                        $refid = $fetch->id; 
                                                        $refcolmn = "approve_status	";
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
                                                        $url = "master/manage_location/mngstate.php";
                                                        $menuid = getMenuById($con, $url);
                                                        $deptid = getdeptid($con, $empid);
                                                        $stage_no = $fetch->stage_no;
                                                        if ($stat == 0 || $stat == 2) {
                                                            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                            $color = 'color:Red';
                                                        } else {
                                                            $data = statuswithother($con, 'prj_state_history_details', 'parent_id', $fetch->id, $stat, 'created_by');
                                                            $color = 'color:Green';
                                                        }
                                                        ?>
                                                        <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                    </td>
                                                    <th>
                                                        <?php if ($fetch->status == '3' && $fetch->created_by == $sessionid) { ?>
                                                            <a href="addstate.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;"class="btn btn-primary mb-1 mr-1"><i class="fa fa-pencil"></i> <b>Edit</b></a>
                                                        <?php } ?>
                                                        <a href="view_state.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success mb-1 mr-1"><i class="fa fa-eye"></i> <b>View</b></a>
                                                    </th>  
                                                </tr>
                                                <?php 
                                                    $i++;
                                                    }   
                                                ?>
                                            </tbody>        
                                        </table>              
                                    </div>
                                </div>
                            </div>                       
                            <!-- Recheck Tab End  -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    function tabfunction(val) {
        document.getElementById('currentstatus').value = val;
    }
   $('#filter').click(function() { 
        if ($('#currentstatus').val() == '') {
            var currentstatus = 10;
        } else {
            var currentstatus = $('#currentstatus').val();
        }
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var sname = $('#sname').val();
        var fullname = $('#fullname').val();
        $.ajax({
            url: "mng_state_filter.php",
            method: "POST",
            data: {
                from_date: from_date,
                to_date: to_date,
                sname: sname,
                fullname: fullname,
                currentstatus: currentstatus

            },
            success: function(response) {
                if (response == 5) {
                    alert('Please Select At least One option');
                } else {
                    if (currentstatus == 1) {
                        $("#tab-info-1 #filterdata1").html(response);
                        $('#data_Tbl1').DataTable({
                            "pagingType": "full_numbers",
                            "searching": false
                        });
                    } else if (currentstatus == 0 || currentstatus == 2) {
                        $("#tab-info-2 #filterdata2").html(response);
                        $('#data_Tbl2').DataTable({
                            "pagingType": "full_numbers",
                            "searching": false
                        });
                    } else if (currentstatus == 6) {
                        $("#tab-info-3 #filterdata3").html(response);
                        $('#data_Tbl3').DataTable({
                            "pagingType": "full_numbers",
                            "searching": false
                        });
                    } else if (currentstatus == 10) {
                        $("#tab-info-4 #filterdata4").html(response);
                        $('#data_Tbl4').DataTable({
                            "pagingType": "full_numbers",
                            "searching": false
                        });
                    } else if (currentstatus == 4) {
                        $("#tab-info-5 #filterdata5").html(response);
                        $('#data_Tbl5').DataTable({
                            "pagingType": "full_numbers",
                            "searching": false
                        });
                    }else if (currentstatus == 3) {
                        $("#tab-info-6 #filterdata6").html(response);
                        $('#data_Tbl6').DataTable({
                            "pagingType": "full_numbers",
                            "searching": false
                        });
                    }
                }
            }
        });
    });
    $(document).ready(function() {
        $('#data_Tbl1,#data_Tbl2,#data_Tbl3,#data_Tbl4,#data_Tbl5,#data_Tbl6').DataTable({
            "aaSorting": []
        });
    });
</script>

<script>
     function tabfunction(val) 
    {
        document.getElementById('currentstatus').value = val;
    }
    function downloadexcel() {
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var tabvalue = $('#currentstatus').val();
        var sname = $('#sname').val();
        var fullname = $('#fullname').val();
        if (tabvalue == '') {
            var tabid = '10';
        } else {
            var tabid = tabvalue;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/master/manage_location/mngstate_downlaod_excel.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&sname=" + sname + "&fullname=" + fullname);
    }

    function downloadexcel_all() {
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var tabvalue = $('#currentstatus').val();
        var sname = $('#sname').val();
        var fullname = $('#fullname').val();
        if (tabvalue == '') {
            var tabid = '10';
        } else {
            var tabid = tabvalue;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/master/manage_location/mngstate_downlaod_excel.php?id=" + tabid+ "&from_date=" + from_date + "&to_date=" + to_date + "&sname=" + sname + "&fullname=" + fullname);
    }
</script>