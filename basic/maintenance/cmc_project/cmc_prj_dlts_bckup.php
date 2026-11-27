<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php'); //-  for header 
    include_once('../../workflownotif.php');  // Workflow Notification 
    include_once('../../approvalmatrixfunction.php');
    // include_once "../../erp_reports/all_activity/function.php";

    // $menulink_url = 'project/panel/job_order_details/jo_acceptance/jo_acceptance_aprvl_list.php';
    // $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $deptid = getdeptid($con, $sessionid); //- department id
    $created_on = date('Y-m-d H:i:s'); // dynamic approval

    $prj_id = $_GET['pid'];
    $subprj_id = $_GET['sub_id'];
   
    

    $test = "
            SELECT 
                a.orgn_name        AS organisation_id,
                a.project_name     AS project_id,
                c.sp_name          AS subprj_id,
                po.organisation    AS organisation,
                pr.pname           AS pname,
                ps.spname          AS spname
            FROM prj_order a
            LEFT JOIN prj_order_add b 
                ON b.unique_id = a.unique_id
            LEFT JOIN prj_order_details c 
                ON c.unique_id = a.unique_id
            LEFT JOIN prj_project pr 
                ON pr.id = a.project_name
            LEFT JOIN prj_subproject ps 
                ON ps.id = c.sp_name
            LEFT JOIN prj_organisation po
                ON po.id = a.orgn_name
            WHERE pr.ptype = 'EPC'
            AND pr.status = '1'
            AND ps.status = '1'
            AND a.project_name = '$prj_id'
            AND c.sp_name = '$subprj_id'

            UNION ALL

            SELECT 
                x.organisation     AS organisation_id,
                x.project_id       AS project_id,
                x.subprj_id        AS subprj_id,
                o.organisation     AS organisation,
                p.pname            AS pname,
                sp.spname          AS spname
            FROM main_prj_add x
            LEFT JOIN prj_project p 
                ON p.id = x.project_id
            LEFT JOIN prj_subproject sp 
                ON sp.id = x.subprj_id
            LEFT JOIN prj_organisation o 
                ON o.id = x.organisation
            WHERE p.ptype = 'EPC'
            AND p.status = '1'
            AND sp.status = '1'
            AND x.project_id = '$prj_id'
            AND x.subprj_id = '$subprj_id'
            ";


    $result = mysqli_query($con,$test);
    $fetch = mysqli_fetch_object($result);
    $main_id = $fetch->id;
    $org_id = $fetch->organisation_id;
    $prjct_id = $fetch->project_id;
    $subprjct_id = $fetch->subprj_id;
    $org_nm = $fetch->organisation;
    $prj_nm = $fetch->pname;
    $sprj_nm = $fetch->spname;

?>
<title>CMC Maintenance Details </title>
<?php
    // Handle Accept Items Submission
    if(isset($_POST['itemsbmt'])) {
        $flagg = 'RemarkData_'.$_POST['flag_id'];
        $total = count($_POST['acpt']);
        $update_datess = $_POST[$flagg];
        
        for($x = 0; $x < $total; $x++) {
            $habitat = $_POST['habitat'][$x];
            $date = $_POST['udate'][$x];
            $raise = $_POST['uraise'][$x];
            $unique = $_POST['unique'][$x];
            $accept = $_POST['acpt'][$x];
            $review = $_POST['review'][$x];
            $update_date = date('Y-m-d');
            $comment = mysqli_real_escape_string($con,$_POST['comment'][$x]);
            
            $approve = mysqli_query($con,"INSERT INTO `main_accept` (`p_id`,`s_id`,`habitat`, `raise_date`, `raised`,`unique_id`,`accept`,`review`,`comment`,`update_date`,`omdate`,`status`) VALUES ('$prj_id', '$subprj_id','$habitat','$date','$raise','$unique','$accept','$review','$comment','$update_date','$update_datess','1')");
            
            // $module = "Maintenance";
            // $sub_module = "CMC Project Accepted"; 
            // $sts_dtls = "Raised";
            // $module_dtls = "maintenance/cmc_panel/main_cmc_details.php?p_id=" . $prj_id . "&sub_id=" . $subprj_id;
            
            // storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);
            
            if($approve) {
                $message = "CMC accepted";
                ?>
                <script type="text/javascript">
                    setTimeout(function(){location.href="cmc_prj_dlts.php?message=<?php echo $message; ?>&pid=<?php echo $prj_id; ?>&sub_id=<?php echo $subprj_id; ?>"}, 100);
                </script>
                <?php
            }
        }
    }


    // Handle Testing Assignment
    if(isset($_POST['testsbmt'])) {
        $habitat = $_POST['h1'];
        $empid = $_SESSION['ERP_SESS_ID'];
        $project_type = $_POST['type_project'];
        $periodic_test = $_POST['periodically_test'];
        $assign_to = $_POST['person_assigned'];
        $mode = $_POST['mode'];
        $initial_month = $_POST['1st_month'];
        $update_date = date('Y-m-d');
        $unique_id = date('Ymdhis');
        
        $test = mysqli_query($con,"INSERT INTO `main_test` (`project_id`,`subp_id`,`habitat`, `project_type`, `req_testing`,`assign_person`,`mode`,`initial_month`,`status`,`today_date`,`unique_id`,`created_by`) VALUES ('$prj_id', '$subprj_id','$habitat','$project_type','$periodic_test','$assign_to','$mode','$initial_month','1','$update_date','$unique_id','$empid')");
        
        $test_archive = mysqli_query($con,"INSERT INTO `main_test_archive` (`project_id`,`subp_id`,`habitat`, `project_type`, `req_testing`,`assign_person`,`mode`,`initial_month`,`status`,`today_date`) VALUES ('$prj_id', '$subprj_id','$habitat','$project_type','$periodic_test','$assign_to','$mode','$initial_month','1','$update_date')");
        
        $last_id = mysqli_insert_id($con);
        
        // $module = "Maintenance";
        // $sub_module = "CMC Project Testing Assignment"; 
        // $sts_dtls = "Raised";
        // $module_dtls = "maintenance/cmc_panel/main_cmc_details.php?p_id=" . $p_id . "&sub_id=" . $s_id;
        
        // storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);
        
        if($test && $test_archive) {
            $message = "Testing Assignment succeed";
            ?>
            <script type="text/javascript">
                setTimeout(function(){location.href="cmc_prj_dlts.php?message=<?php echo $message; ?>&pid=<?php echo $prj_id; ?>&sub_id=<?php echo $subprj_id; ?>"}, 100);
            </script>
            <?php
        } else {
            $msgel = "Testing Assignment failed...retry again";
        }
        
        // Send notification
        $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id = '$assign_to' AND y.status='1' UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$assign_to'AND y.mstr_ref_id = x.ref_id AND y.status='1')");
        $fetchsql = mysqli_fetch_object($ftchmstrdata);
        $nam = $fetchsql->dept_head;
        
        $eq = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$prj_id);
        $efq = mysqli_fetch_object($eq);
        $prj_name = $efq->pname;
        $amount = "";
        $apprv_id = "$assign_to,$nam";
        $created_id = $_SESSION['ERP_SESS_ID'];
        $msg = "New Testing Assignment of " . $habitat . " Habitat is Added by ".$_SESSION['ERP_SESS_FULLNAME']." for ". $prj_name;
        $page_url = "maintenance/cmc_project/cmc_prj.php";
        sendWfnotification($con,$msg,$last_id,"Testing Assignment Message","",$amount,$apprv_id,$page_url,$created_id);
    }

    // Handle Backwash Assignment (similar structure)
    if(isset($_POST['washsbmt'])) {
        $empid = $_SESSION['ERP_SESS_ID'];
        $habitat = $_POST['h1'];
        $periodic_test = $_POST['main_periodic'];
        $assign_to = $_POST['person_operating'];
        $mode = $_POST['mode_back_wash'];
        $initial_month = $_POST['weekday'];
        $update_date = date('Y-m-d');
        $unique_id = date('Ymdhis');
        
        $backwash = mysqli_query($con,"INSERT INTO `main_backwash` (`project_id`,`subp_id`,`habitat`,`req_testing`,`assign_person`,`mode`,`weekday`,`unique_id`,`status`,`today_date`,`created_by`) VALUES ('$prj_id', '$subprj_id','$habitat','$periodic_test','$assign_to','$mode','$initial_month','$unique_id','1','$update_date','$empid')");
        
        $backwash_archive = mysqli_query($con,"INSERT INTO `main_backwash_archive` (`project_id`,`subp_id`,`habitat`,`req_testing`,`assign_person`,`mode`,`weekday`,`status`,`today_date`) VALUES ('$prj_id', '$subprj_id','$habitat','$periodic_test','$assign_to','$mode','$initial_month','1','$update_date')");
        
        $last_id = mysqli_insert_id($con);
        
        // $module = "Maintenance";
        // $sub_module = "CMC Project Backwash Testing"; 
        // $sts_dtls = "Raised";
        // $module_dtls = "maintenance/cmc_panel/main_cmc_details.php?p_id=" . $p_id . "&sub_id=" . $s_id;
        
        // storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);
        
        if($backwash && $backwash_archive) {
            $message = "Backwash Testing succeed";
            ?>
            <script type="text/javascript">
                setTimeout(function(){location.href="main_cmc_details.php?message=<?php echo $message; ?>&pid=<?php echo $prj_id; ?>&sub_id=<?php echo $subprj_id; ?>"}, 100);
            </script>
            <?php
        } else {
            $msgel = "Backwash Testing failed...retry again";
        }
       
        // Send notification
        $ftchmstr = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$assign_to' AND y.status='1'  UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$assign_to'AND y.mstr_ref_id = x.ref_id AND y.status='1')");
        $fetchs=mysqli_fetch_object($ftchmstr);
        $nams=$fetchs->dept_head;
        $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$prj_id);
        $efq=mysqli_fetch_object($eq);
        $prj_name=$efq->pname;
        $amount = "";
        $apprv_id = "$assign_to,$nams";
        $created_id= $_SESSION['ERP_SESS_ID'];
        $msg = "New Backwash Assignment of  ".   $habitat . " Habitat is Added by  ".$_SESSION['ERP_SESS_FULLNAME']  ." for ". $prj_name ;
        $page_url = "maintenance/cmc_project/cmc_prj.php";
        sendWfnotification($con,$msg,$last_id,"Backwash Assignment Message","",$amount,$apprv_id,$page_url,$created_id);
    }
    
    // Handle Testing Update
    if(isset($_POST['testupdate'])) {
        $habitat = $_POST['h1'];
        $project_type = $_POST['type_project'];
        $periodic_test = $_POST['periodically_test'];
        $assign_to = $_POST['person_assigned'];
        $mode = $_POST['mode'];
        $initial_month = $_POST['1st_month'];
        $update_date = date('Y-m-d');
        
        $update = mysqli_query($con,"UPDATE main_test SET`assign_person` = '$assign_to' WHERE `project_id`= '$prj_id' AND `subp_id` = '$subprj_id' AND `habitat` = '$habitat'");
        
        $test_archive = mysqli_query($con,"INSERT INTO `main_test_archive` (`project_id`,`subp_id`,`habitat`, `project_type`, `req_testing`,`assign_person`,`mode`,`initial_month`,`status`,`today_date`) VALUES ('$prj_id', '$subprj_id','$habitat','$project_type','$periodic_test','$assign_to','$mode','$initial_month','1','$update_date')");
        
        $last_id = mysqli_insert_id($con);
        
        // $module = "Maintenance";
        // $sub_module = "CMC Project Testing Assignment"; 
        // $sts_dtls = "Updated";
        // $module_dtls = "maintenance/cmc_panel/main_cmc_details.php?p_id=" . $p_id . "&sub_id=" . $s_id;
        
        // storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);
        
        if($update && $test_archive) {
            $message = "Testing Assignment updated";
            ?>
            <script type="text/javascript">
                setTimeout(function(){location.href="main_cmc_details.php?message=<?php echo $message; ?>&pid=<?php echo $prj_id; ?>&sub_id=<?php echo $subprj_id; ?>"}, 100);
            </script>
            <?php
        } else {
            $msgel = "Testing Assignment update failed...retry again";
        }

        // Send notification
        $xyz = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$assign_to' AND y.status='1'  UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$assign_to'AND y.mstr_ref_id = x.ref_id AND y.status='1')");
        $abc=mysqli_fetch_object($xyz);
        $def=$abc->dept_head;
        $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$prj_id);
        $efq=mysqli_fetch_object($eq);
        $prj_name=$efq->pname;
        $amount = "";
        $apprv_id = "$assign_to,$def";
        $created_id= $_SESSION['ERP_SESS_ID'];
        $msg = "New Testing Assignment of  ".  $habitat . " Habitat is Updated by  ".$_SESSION['ERP_SESS_FULLNAME']  ." for ". $prj_name ;
        $page_url = "maintenance/cmc_project/cmc_prj.php";
        sendWfnotification($con,$msg,$last_id,"Testing Assignment Message","",$amount,$apprv_id,$page_url,$created_id);
    }
    
    // Handle Backwash Update
    if(isset($_POST['washupdate'])) {
        $habitat = $_POST['h1'];
        $periodic_test = $_POST['main_periodic'];
        $assign_to = $_POST['person_operating'];
        $mode = $_POST['mode_back_wash'];
        $initial_month = $_POST['weekday'];
        $update_date = date('Y-m-d');
        
        $update_wash = mysqli_query($con,"UPDATE main_backwash SET`assign_person` = '$assign_to' WHERE `project_id`= '$prj_id' AND `subp_id` = '$subprj_id' AND `habitat` = '$habitat'");
        
        $backwash_archive = mysqli_query($con,"INSERT INTO `main_backwash_archive` (`project_id`,`subp_id`,`habitat`,`req_testing`,`assign_person`,`mode`,`weekday`,`status`,`today_date`) VALUES ('$prj_id', '$subprj_id','$habitat','$periodic_test','$assign_to','$mode','$initial_month','1','$update_date')");
        
        $last_id = mysqli_insert_id($con);
        
        // $module = "Maintenance";
        // $sub_module = "CMC Project Backwash Assignment"; 
        // $sts_dtls = "Updated";
        // $module_dtls = "maintenance/cmc_panel/main_cmc_details.php?p_id=" . $p_id . "&sub_id=" . $s_id;
        
        // storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);
        
        if($update_wash && $backwash_archive) {
            $message = "Backwash updated";
            ?>
            <script type="text/javascript">
                setTimeout(function(){location.href="main_cmc_details.php?message=<?php echo $message; ?>&pid=<?php echo $prj_id; ?>&sub_id=<?php echo $subprj_id; ?>"}, 100);
            </script>
            <?php
        } else {
            $msgel = "Back wash update failed...retry again";
        }

        // Send notification
        $fgh = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$assign_to' AND y.status='1'  UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$assign_to'AND y.mstr_ref_id = x.ref_id AND y.status='1')");
        $klm=mysqli_fetch_object($fgh);
        $ghi=$klm->dept_head;
        $eq =mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$prj_id);
        $efq=mysqli_fetch_object($eq);
        $prj_name=$efq->pname;
        $amount = "";
        $apprv_id =" $assign_to,$ghi";
        $created_id= $_SESSION['ERP_SESS_ID'];
        $msg = "New Backwash Assignment of  ".  $habitat . " Habitat is Updated by  ".$_SESSION['ERP_SESS_FULLNAME']  ." for ". $prj_name ;
        // $last_id = mysqli_insert_id($con);
        // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
        $page_url = "maintenance/cmc_project/cmc_prj.php";
        sendWfnotification($con,$msg,$last_id,"Backwash Assignment Message","",$amount,$apprv_id,$page_url,$created_id); 
    }
?>
<?php
    $cmc = mysqli_query($con,"SELECT * FROM `prj_valuation` WHERE `project_id` = '$prj_id' AND `subprj_id` = '$subprj_id' AND status='1' AND approve_status ='1'");
    $fetch_cmc = mysqli_fetch_object($cmc);

    $alter = mysqli_query($con,"SELECT *,id as zid FROM `main_prj_add` WHERE `project_id` = '$prj_id' AND `subprj_id` = '$subprj_id'  ORDER BY`id`");
    $fetch_alter = mysqli_fetch_object($alter);
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-2 text-center">CMC Maintenance Details
                    <span class="pull-right">
                        <a href="cmc_addunit.php?pid=<?php echo $prj_id;?>&sub_id=<?php echo $subprj_id;?>" class="btn btn-success btn-xs fw-bolder mb-1">Add Unit</a>
                        <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-lg"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <legend >
                    <h5><b>Basic:</b></h5>
                </legend>
                <div class="col-lg-3">
                    <div class="form-group">
                        <label><strong>Organisation :</strong></label>
                        <?php echo $org_nm; ?>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="form-group">
                        <label><strong>Project :</strong></label>
                        <?php echo $prj_nm; ?>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="form-group">
                        <label><strong>Sub-project :</strong></label>
                       <?php echo $sprj_nm; ?>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="form-group">
                        <label><strong>CMC per :</strong></label>
                        <?php
                            if(mysqli_num_rows($cmc) > 0){
                                echo $cmc_val = $fetch_cmc->main_time;
                            }else{
                                $cmcper = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$prj_id' AND `subprj_id` = '$subprj_id' AND status='1'");
                                if(mysqli_num_rows($cmcper)>0){
                                    $fetch_per = mysqli_fetch_object($cmcper);
                                    echo $cmc_val = $fetch_per->main_time;
                                }else{
                                    $fetch = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$prj_id' AND `subproject_id` = '$subprj_id'AND status='1'");
                                    if(mysqli_num_rows($fetch)>0){
                                        $fetch_per = mysqli_fetch_object($fetch);
                                        echo $cmc_val = $fetch_per->cmc_per;
                                    }else{
                                       echo $cmc_val = '';
                                    }
                                }
                            }
                        ?>
                        <input type="hidden" name="cmc_per" id="cmc_per" value="<?php if($cmc_val != ''){echo $cmc_val;} ?>">
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="col-lg-3">
                    <div class="form-group">
                        <label><strong>Mode :</strong></label>
                        <?php 
                            if(mysqli_num_rows($cmc) > 0) {
                                echo $mode = $fetch_cmc->select_main_mode;
                            }else{
                                $cmcmode = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$prj_id' AND `subprj_id` = '$subprj_id'");
                                if(mysqli_num_rows($cmcper)>0){
                                    echo $mode = $fetch_per->select_main_mode;
                                }else{
                                    $fetch = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$prj_id' AND `subproject_id` = '$subprj_id'");
                                    if(mysqli_num_rows($fetch)>0){
                                        $fetch_per = mysqli_fetch_object($fetch);
                                        echo $mode = $fetch_per->mode;
                                    }else{
                                       echo $mode = '';
                                    }
                                }
                            } 
                        ?>
                        <input type="hidden" name="mode" id="mode" value="<?php if($mode != ''){echo $mode;} ?>">
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="table-responsive">
                    <table class="table table-bordered text-center ">
                        <thead class="table-light">
                            <tr>
                                <th colspan="16" class="p-2">
                                    <div class="d-flex justify-content-end align-items-center gap-2">
                                        <input type="text" id="tableSearch"class="form-control form-control-sm"style="width:220px"placeholder="Search...">
                                        <button type="button" class="btn btn-sm btn-outline-secondary"title="Refresh" onClick='javascript:location.href="cmc_prj_dlts.php? pid=<?php echo $prj_id; ?>&sub_id=<?php echo $subprj_id;?>"'>
                                        <i class="fa fa-refresh"></i>
                                        </button>

                                    </div>
                                </th>
                            </tr>
                            <tr>
                                <th class="text-center">Sl.no</th>
                                <th class="text-center">Dist</th>
                                <th class="text-center">Block</th>
                                <th id="gp" data-toggle="tooltip" title="Gram Panchayat" class="text-center">GP</th>
                                <th class="text-center">Village</th>
                                <th class="text-center">Habitat</th>
                                <th id="unit" data-toggle="tooltip" title="Total Unit" class="text-center">Unit</th>
                                <th id="comp_dt" data-toggle="tooltip" title="Last date of handover"class="text-center">Complete Date</th>
                                <th id="raised" data-toggle="tooltip" title="Total no.of handover raised including reviews"class="text-center">Raised</th>
                                <th id="acpt" data-toggle="tooltip" title="Total no.of handover accepted"class="text-center">Accept</th>
                                <th id="pend" data-toggle="tooltip" title="Total no.of handover pending"class="text-center">Pending</th>
                                <th class="text-center">Status</th>
                                <th id="om" data-toggle="tooltip" title="Operation & Maintenance Start Date"class="text-center">O&M Start Date</th>
                                <th class="text-center">Acpt</th>
                                <th class="text-center">Testing</th>
                                <th class="text-center">Operations</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $sql = "SELECT 
                                    b.id  AS order_id,
                                    NULL AS  main_id,
                                    a.project_name   AS project_id,
                                    c.sp_name        AS subprj_id,
                                    b.did     AS district_id,
                                    b.bid     AS block_id,
                                    b.gid     AS gp_id,
                                    b.vid     AS village_id,
                                    b.habitatname AS habitat_name,
                                    b.qty AS unit,
                                    pd.distname AS dist_name,
                                    pb.blockname AS blk_name,
                                    pg.gpname AS gp_name,
                                    pv.villagename AS vlg_name
                                    
                                FROM prj_order a
                                LEFT JOIN prj_order_add b 
                                    ON b.unique_id = a.unique_id
                                LEFT JOIN prj_order_details c 
                                    ON c.unique_id = a.unique_id
                                LEFT JOIN prj_project pr 
                                    ON pr.id = a.project_name
                                LEFT JOIN prj_subproject ps 
                                    ON ps.id = c.sp_name
                                LEFT JOIN prj_district pd
                                    ON pd.id = b.did
                                LEFT JOIN prj_block pb 
                                    ON pb.id = b.bid
                                LEFT JOIN prj_gpanchayat pg
                                    ON pg.id = b.gid
                                LEFT JOIN prj_village pv
                                    ON pv.id = b.vid
                                WHERE pr.ptype = 'EPC'
                                AND pr.status = '1'
                                AND ps.status = '1'
                                AND a.project_name = '$prj_id'
                                AND c.sp_name = '$subprj_id'

                                UNION ALL

                                SELECT 
                                    NULL AS  order_id,
                                    x.id  AS main_id,
                                    x.project_id       AS project_id,
                                    x.subprj_id        AS subprj_id,
                                    x.did     AS district_id,
                                    x.bid     AS block_id,
                                    x.gid     AS gp_id,
                                    x.vid     AS village_id,
                                    x.habitatname AS habitat_name,
                                    x.qty AS unit,
                                    d.distname AS dist_name,
                                    bk.blockname AS blk_name,
                                    g.gpname AS gp_name,
                                    v.villagename AS vlg_name
                                    
                                FROM main_prj_add x
                                LEFT JOIN prj_project p 
                                    ON p.id = x.project_id
                                LEFT JOIN prj_subproject sp 
                                    ON sp.id = x.subprj_id
                                LEFT JOIN prj_district d
                                    ON d.id = x.did
                                LEFT JOIN prj_block bk 
                                    ON bk.id = x.bid
                                LEFT JOIN prj_gpanchayat g
                                    ON g.id = x.gid
                                LEFT JOIN prj_village v
                                    ON v.id = x.vid
                                WHERE p.ptype = 'EPC'
                                AND p.status = '1'
                                AND sp.status = '1'
                                AND x.project_id = '$prj_id'
                                AND x.subprj_id = '$subprj_id' ";

                                $sql_rlt = mysqli_query($con,$sql);
                                if ($sql_rlt->num_rows > 0) {
                                    $i = 1; 
                                    while ($rownm = mysqli_fetch_object($sql_rlt)) {
                                        $row_id = $rownm->order_id ? $rownm->order_id : $rownm->main_id;
                                        $dist_id = $rownm->district_id;
                                        $blk_id = $rownm->block_id;
                                        $gp_id = $rownm->gp_id;
                                        $vlg_id = $rownm->village_id;
                                        $dist_nm = $rownm->dist_name;
                                        $block_nm = $rownm->blk_name;
                                        $gp_nm = $rownm->gp_name;
                                        $vlg_nm = $rownm->vlg_name;
                                        $habitat_nm = $rownm->habitat_name;
                                        $qty = $rownm->unit;
                                        ?>
                                            <tr>
                                                <td><?php echo $i++;?></td>
                                                <td><?php echo $dist_nm;?></td>
                                                <td><?php echo $block_nm;?></td>
                                                <td><?php echo $gp_nm;?></td>
                                                <td><?php echo $vlg_nm;?></td>
                                                <td><?php echo $habitat_nm;?></td>
                                                <td><?php echo $qty;?></td>
                                                <td>
                                                    <?php
                                                        $comp_date = mysqli_query($con,"SELECT raise_date FROM `main_accept` WHERE  `p_id` = '$prj_id' AND`s_id` = '$subprj_id' AND `habitat` = '$habitat_nm' ORDER BY `id` DESC LIMIT 1");
                                                        if(mysqli_num_rows($comp_date) > 0){
                                                            $fetch_date = mysqli_fetch_object($comp_date);
                                                            echo $fetch_date->raise_date;
                                                        }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                       $raise = mysqli_query($con,"SELECT x.*,x.id as xid,sum(raise_unit) as sum_raise_unit,y.* FROM `main_prj_details` x, `main_prj` y WHERE x.p_id = y.id AND y.project = '$prj_id' AND y.sub_project = '$subprj_id' AND x.block='$blk_id' AND x.dist='$dist_id' AND x.gp='$gp_id' AND x.vill='$vlg_id' AND x.habitat = '$habitat_nm' GROUP BY x.habitat");
                                                        if (mysqli_num_rows($raise)>0) {
                                                            $fetch_raise = mysqli_fetch_object($raise);
                                                            echo $fetch_raise->sum_raise_unit;
                                                            $raise_unit = $fetch_raise->sum_raise_unit;
                                                        }
                                                        else{
                                                            $raise_unit = 0;
                                                            echo "No Raised Units";
                                                        }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                        $accept = mysqli_query($con," SELECT 
                                                            SUM(x.accept) AS sum_accept,
                                                            SUM(x.review) AS sum_review
                                                            FROM 
                                                                main_accept x
                                                            JOIN 
                                                                main_prj_details z ON x.habitat = z.habitat AND x.unique_id = z.unique_id
                                                            WHERE 
                                                            x.p_id = '$prj_id' 
                                                            AND x.s_id = '$subprj_id' 
                                                            AND z.block = '$blk_id' 
                                                            AND z.dist = '$dist_id' 
                                                            AND z.gp = '$gp_id' 
                                                            AND z.vill = '$vlg_id' 
                                                            AND x.habitat = '$habitat_nm' 
                                                            GROUP BY x.habitat");
                                                            if(mysqli_num_rows($accept) > 0){
                                                                $fetch_accept = mysqli_fetch_object($accept);
                                                                echo $fetch_accept->sum_accept;
                                                                $sum_accept = $fetch_accept->sum_accept;
                                                                $sum_review = $fetch_accept->sum_review;
                                                            }
                                                            else{
                                                                echo "0";
                                                                $sum_accept = 0;
                                                                $sum_review = 0;
                                                            }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                        $pend = $raise_unit - $sum_accept ;
                                                        if($pend != '') {
                                                           echo $pend;
                                                        } else{
                                                           echo "0";
                                                        }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php if(isset($rownm->first_stage_approve)){
                                                        if($rownm->first_stage_approve == '1'){
                                                            echo "<b style='color:green;'>Approved</b>";
                                                            }
                                                            if($rownm->first_stage_approve == '2'){
                                                            echo "<b style='color:orange;'>Recheck</b>";
                                                            }
                                                            if($rownm->first_stage_approve == '0'){
                                                            echo "<b style='color:red;'>Pending</b>";
                                                            }
                                                            if($rownm->first_stage_approve == '3'){
                                                            echo "<b style='color:#4112b3;'>Rejected </b>";
                                                            }
                                                        }else{
                                                            echo"<b style='color:green;'>Approved</b>";
                                                        }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                        $comp_date = mysqli_query($con,"SELECT * FROM `main_accept` WHERE  `p_id` = '$prj_id' AND`s_id` = '$subprj_id' AND `habitat` = '$habitat_nm' ORDER BY `id` DESC LIMIT 1");
                                                        if(mysqli_num_rows($comp_date) > 0)
                                                        {
                                                            $fetch_date = mysqli_fetch_object($comp_date);
                                                            if($fetch_date->omdate!='0000-00-00'){
                                                                echo $fetch_date->omdate;
                                                                $updt_dt=$fetch_date->omdate;
                                                            }elseif($fetch_date->omdate=='0000-00-00'){
                                                            echo"<b>O&M Not Start Yet</b>";
                                                            }
                                                        }
                                                    ?>
                                                </td>
                                                <!-- <td>
                                                    <?php if(mysqli_num_rows($sql_rlt) > 0){ ?>
                                                        <button type="button" id="acpt<?php echo $row_id; ?>" class="btn btn-warning btn-xs" onkeypress="return validateNumber(event);" >Accept</button>
                                                    <?php } elseif ($rownm->first_stage_approve == '1') { ?>
                                                        <button type="button" id="acpt<?php echo $row_id; ?>" class="btn btn-warning btn-xs" onkeypress="return validateNumber(event);" >Accept</button>
                                                    <?php }?>
                                                </td> -->
                                                <td>
                                                    <button type="button" id="acpt<?php echo $row_id; ?>" class="btn btn-warning btn-xs">Accept</button>
                                                </td>
                                                <td>
                                                    <?php
                                                        $test_query = mysqli_query($con,"SELECT * FROM `main_test` WHERE `project_id` = '$prj_id' AND `subp_id` = '$subprj_id' AND `habitat` = '$habitat_nm'AND status='1'");
                                                        
                                                        $backwash_query = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `project_id` = '$prj_id' AND `subp_id` = '$subprj_id' AND `habitat` = '$habitat_nm'AND status='1'");
                                                        if(mysqli_num_rows($comp_date) > 0){
                                                            ?>
                                                               <button type="button" id="assign<?php echo $row_id; ?>" class="btn btn-primary btn-xs"><?php if(mysqli_num_rows($test_query)>0 || mysqli_num_rows($backwash_query) >0) {echo "Re-assign";} else{ echo "Assign";}?></button>
                                                            <?php
                                                        }
                                                            
                                                    ?>
                                                </td>
                                                <!-- <td>
                                                    <?php
                                                        if (mysqli_num_rows($sql_rlt) > 0) {
                                                            $url = "#?p_id={$prj_id}&sub_id={$subprj_id}&habitat={$habitat_nm}";
                                                        } else {
                                                            $url = "#?id={$row_id}&p_id={$prj_id}&sub_id={$subprj_id}&habitat={$habitat_nm}";
                                                        }
                                                    ?>
                                                    <a href="<?php echo $url; ?>"style="text-decoration:none;"class="btn btn-success btn-xs">
                                                        <b>VIEW</b>
                                                    </a>
                                                </td> -->
                                                <td>
                                                    <a href="view_cmc_dlts.php?pid=<?php echo $prj_id; ?>&sub_id=<?php echo $subprj_id; ?>&habitat=<?php echo $habitat_nm; ?>" class="btn btn-success btn-xs"><b>VIEW</b></a>
                                                </td>
                                            </tr>
                                            <script>
                                                $(document).ready(function(){

                                                    $("#itemsbmt<?php echo $row_id; ?>").hide();
                                                    $("#showdetail<?php echo $row_id; ?>").hide();
                                                    $("#assigndetails<?php echo $row_id; ?>").hide();

                                                    $("#acpt<?php echo $row_id; ?>").on("click", function () {
                                                        $("#showdetail<?php echo $row_id; ?>").toggle();
                                                        $("#itemsbmt<?php echo $row_id; ?>").toggle();
                                                    });

                                                    $("#assign<?php echo $row_id; ?>").on("click", function () {
                                                        var cmc_value = $("#cmc_per").val();
                                                        var mode_val  = $("#mode").val();

                                                        if (cmc_value !== '' && mode_val !== '') {
                                                            $("#assigndetails<?php echo $row_id; ?>").toggle();
                                                        } else {
                                                            alert("First Give Valuation Of Respective Project");
                                                        }
                                                    });

                                                });
                                            </script>
                                            <tr>
                                                <td colspan='14'>
                                                    
                                                    <form name="accept" method="post">
                                                    <table class="table table-striped" id="showdetail<?php echo $row_id; ?>" border='5' bordercolor="darkred">
                                                        
                                                        <thead>
                                                        <tr>
                                                            <th>SlNo</th>
                                                            <th>Date</th>
                                                            <th>Raised</th>
                                                            <th>Accepted</th>
                                                            <th>Reviewed</th>
                                                            <th>Accept</th>
                                                            <th>Review</th>
                                                            <th>Pending</th>
                                                            <th>Attachment</th>
                                                            <th>Comments</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                                $check = mysqli_query($con,"SELECT x.*,x.id as xid,x.unique_id as xunique,x.raise_unit,y.* FROM main_prj_details x, main_prj y WHERE x.p_id = y.id AND y.project = '$prj_id' AND y.sub_project = '$subprj_id' AND x.block='$blk_id' AND x.dist='.$dist_id.' AND x.gp='$gp_id' AND x.vill='$vlg_id' AND x.habitat = '$habitat_nm' AND x.status = '1'");
                                                                if(mysqli_num_rows($check) > 0){
                                                                    $table = mysqli_query($con,"SELECT x.*,x.unique_id as xunique,x.id as xid,x.raise_unit,y.* FROM main_prj_details x, main_prj y WHERE x.p_id = y.id AND y.project = '$prj_id' AND y.sub_project = '$subprj_id' AND x.block='$blk_id' AND x.dist='$dist_id' AND x.gp='$gp_id' AND x.vill='$vlg_id' AND x.habitat = '$habitat_nm' AND x.status = '1'");
                                                                }else{
                                                                    $table = mysqli_query($con,"SELECT *,id as zid FROM main_prj_add WHERE project_id = '$prj_id' AND subprj_id = '$subprj_id' AND did='$dist_id' AND bid='$blk_id' AND gid='$gp_id' AND vid='$vlg_id' AND habitatname='$habitat_nm' AND status = '1'");
                                                                }

                                                                $get_prj=mysqli_query($con,"SELECT pname FROM prj_project WHERE id=$prj_id");
                                                                $get_prj_dtls=mysqli_fetch_object($get_prj);
                                                                $get_prj_dtls->pname;
                                                                $get_subprj=mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id=$subprj_id");
                                                                $get_subprj_dtls=mysqli_fetch_object($get_subprj);
                                                                $get_subprj_dtls->spname;
                                                            ?>
                                                
                                                            <?php
                                                                if(mysqli_num_rows($table) > 0){
                                                                    $a=1;
                                                                    while($ftch_data = mysqli_fetch_object($table)){
                                                                        ?>
                                                                            <tr>
                                                                                <td><?php echo $a;?>
                                                                                    <input type="hidden" name="habitat[]" id="habitat<?php echo $row_id; echo$a; ?>" value="<?php if(mysqli_num_rows($check) > 0){ 
                                                                                        echo $ftch_data->habitat; } else{ echo $ftch_data->habitatname ;} ?>">
                                                                                </td>
                                                                                <td>
                                                                                    <?php
                                                                                        if(mysqli_num_rows($check) > 0){
                                                                                            echo $ftch_data->date; 
                                                                                        }else{
                                                                                            echo $ftch_data->present_date;
                                                                                        }
                                                                                    ?>
                                                                                    <input type="hidden" name="udate[]" id="udate<?php echo $row_id; echo$a; ?>" value="<?php if(mysqli_num_rows($check) > 0) {echo $ftch_data->date;}else{ echo $ftch_data->present_date; } ?>">
                                                                                </td>
                                                                                <td>
                                                                                    <?php 
                                                                                        if(mysqli_num_rows($check) > 0){

                                                                                            echo $ftch_data->raise_unit;

                                                                                            $reise = $ftch_data->raise_unit;
                                                                                        }
                                                                                        else{
                                                                                            echo $ftch_data->raise_unit;

                                                                                            $reise = $ftch_data->raise_unit;
                                                                                        
                                                                                        }
                                                                                    ?>
                                                                                    <input type="hidden" name="rsunt" id="rsunt<?php echo $i; ?>" value="<?=$raise_unit?>"> 

                                                                                    <input type="hidden" name="uraise[]" id="uraise<?php echo $row_id; echo$a; ?>" value="<?php echo $ftch_data->raise_unit; ?>">
                                                                                </td>
                                                                                <td>
                                                                                    <?php
                                                                                        if(mysqli_num_rows($check) > 0){
                                                                                            ?>
                                                                                        
                                                                                            <?php
                                                                                            // if(mysqli_num_rows($check) > 0)
                                                                                            // {
                                                                                            $accept_query = mysqli_query($con,"SELECT sum(accept) as sum_accept,sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$prj_id' AND`s_id` = '$subprj_id' AND `habitat` = '$ftch_data->habitat' AND `raise_date` = '$ftch_data->date' AND `unique_id` = '$ftch_data->unique_id'" );
                                                                                            if(mysqli_num_rows($accept_query) > 0){
                                                                                                $fetch_accept_query = mysqli_fetch_object($accept_query);
                                                                                                echo $fetch_accept_query->sum_accept;
                                                                                                $accept = $fetch_accept_query->sum_accept;
                                                                                                $review = $fetch_accept_query->sum_review;
                                                                                            
                                                                                            }
                                                                                            else{
                                                                                                
                                                                                                $accept = '0';
                                                                                                $review = '0';
                                                                                            }
                                                                                        
                                                                                        }else{
                                                                                        ?>
                                                                                            <input type="hidden" name="unique[]" id="unique<?php echo $row_id; echo$a; ?>" >
                                                                                        <?php
                                                                                        // if(mysqli_num_rows($check) > 0)
                                                                                        // {
                                                                                        $accept_query = mysqli_query($con,"SELECT sum(accept) as sum_accept,sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$prj_id' AND`s_id` = '$subprj_id' AND `habitat` = '$ftch_data->habitatname' AND `raise_date` = '$ftch_data->present_date'AND status='1'" );
                                                                                        if(mysqli_num_rows($accept_query) > 0){
                                                                                            $fetch_accept_query = mysqli_fetch_object($accept_query);
                                                                                            echo $fetch_accept_query->sum_accept;
                                                                                        $accept = $fetch_accept_query->sum_accept;
                                                                                        $review = $fetch_accept_query->sum_review;
                                                                                            //echo $fetch_accept_query->review;
                                                                                            //echo "HELLO";
                                                                                        
                                                                                        }
                                                                                        else{
                                                                                            
                                                                                            $accept = '0';
                                                                                            $review = '0';
                                                                                        }
                                                                                            
                                                                                        }
                                                                                
                                                                                    ?>
                                                                                    <input type="hidden" name="acceptttl" id="acceptttl<?php echo $i; ?>" value="<?=$sum_accept?>">
                                                                                </td>
                                                                                <td><?php echo $review;?></td>
                                                                                <?php
                                                                                    if($reise == ($accept + $review)){
                                                                                        ?>
                                                                                            <td>
                                                                                                <input type="hidden" name="unique[]" id="unique<?php echo $row_id; echo$a; ?>" value="<?php echo $ftch_data->xunique; ?>">
                                                                                                <input type="text" name="acpt[]" value="" class="accepti<?php echo$i;?>" id="acpt<?php echo $row_id; echo $a; ?>" readonly autocomplete ="off" onkeypress="return validateNumber(event);">
                                                                                            </td>
                                                                                            <td><input type="text" name="review[]" value="" id="review<?php echo $row_id; echo$a; ?>" readonly autocomplete ="off" onkeypress="return validateNumber(event);">
                                                                                            </td>
                                                                                            <td>
                                                                                        <?php
                                                                                    }else{
                                                                                        ?>
                                                                                            <td>
                                                                                                <input type="hidden" name="unique[]" id="unique<?php echo $row_id; echo$a; ?>"   value="<?php echo $ftch_data->xunique; ?>">
                                                                                                <input type="text" name="acpt[]" id="acpt<?php echo $row_id; echo$a; ?>" class="accepti<?php echo$i;?>" autocomplete ="off" onkeypress="return validateNumber(event);">
                                                                                            </td>
                                                                                                <?php
                                                                                                    if(mysqli_num_rows($ab) >0){
                                                                                                        ?>  
                                                                                                            <td><input type="text" name="review[]" id="review<?php echo $row_id; echo$a; ?>" autocomplete ="off" onkeypress="return validateNumber(event);"></td>
                                                                                                        <?php
                                                                                                    }else{
                                                                                                        ?>
                                                                                                        <td><input type="text" name="review[]" id="review<?php echo $row_id; echo$a; ?>" disabled autocomplete ="off" onkeypress="return validateNumber(event);"></td>
                                                                                                        <?php
                                                                                                    }
                                                                                                ?>
                                                                                                <td>
                                                                                        <?php
                                                                                    }
                                                                                    $pending = $reise-($accept+$review);
                                                                                    echo $pending;

                                                                                        ?> 
                                                                                        <input type="hidden" name="rvw" id="rvw<?php echo $row_id; echo$a; ?>" value="<?php echo $pending; ?>">
                                                                                        <!-- <input type="hidden" name="rvws" id="rvw<?php echo $i; ?>" value="<?php echo $pending; ?>"> -->

                                                                                    </td>
                                                                                    <td>
                                                                                        <?php
                                                                                            if(mysqli_num_rows($check) > 0){

                                                                                                $file_array = $ftch_data->comp_cert;
                                                                                                $array = explode(",",$file_array);

                                                                                                ?>
                                                                                                <ul> 
                                                                                                    <?php
                                                                                                        foreach ($array as &$value){
                                                                                                        ?>
                                                                                                        <li><a href="att_doc/<?php echo $value; ?>" target="_blank"><?php echo $value; ?></a></li> 
                                                                                                            <?php
                                                                                                        }
                                                                                            }
                                                                                                    ?>
                                                                                                </ul> 
                                                                                    </td>
                                                                                    <?php
                                                                                        if($reise == ($accept + $review)){
                                                                                            ?>
                                                                                                <td><textarea name="comment[]" id="commment<?php echo $row_id; echo$a; ?>" disabled autocomplete ="off"></textarea></td> 
                                                                                            <?php
                                                                                        }else{
                                                                                            ?>
                                                                                              <td><textarea name="comment[]" id="commment<?php echo $row_id; echo$a; ?>" autocomplete ="off"></textarea></td> 
                                                                                            <?php
                                                                                        }  
                                                                                ?>
                                                                            </tr>
                                                                            <script>
                                                                                $(document).ready(function(){
                                                                                    $("#acpt<?php echo $row_id; echo $a; ?>").keyup(function(){
                                                                                        var raise = parseInt($('#rvw<?php echo $row_id; echo $a; ?>').val());
                                                                                        var accept = parseInt($('#acpt<?php echo $row_id; echo $a; ?>').val());
                                                                                        var review = parseInt($('#review<?php echo $row_id; echo $a; ?>').val());
                                                                                        var sum = parseInt(review) + parseInt(accept); 
                                                                                        var rsunt = parseInt($('#rsunt<?php echo $i; ?>').val());                                 
                                                                                        var acceptttl = parseInt($('#acceptttl<?php echo $i; ?>').val());
                                                                                            var userInput = 0;
                                                                                            var j = 1;
                                                                                            document.querySelectorAll('.accepti<?php echo $i;?>').forEach(input => {

                                                                                                var accept = parseInt($('#acpt<?php echo $row_id; ?>'+j).val());



                                                                                                const difference = rsunt - acceptttl;
                                                                                                // Check if the user input matches the difference
                                                                                            userInput = userInput + +accept;
                                                                                                //alert(userInput);
                                                                                                if (userInput == difference) {
                                                                                                    // Open the modal
                                                                                                $('#myModal_<?php echo $i; ?>').modal('show');

                                                                                                    // document.getElementById('myModal_<?php echo $i; ?>').style.display = 'block';
                                                                                                }
                                                                                                j = j + +1;
                                                                                                return userInput;

                                                                                                    //input.addEventListener('keyup', checkAndOpenModal);
                                                                                                });
                                                                                            window.addEventListener('click', function(event) {
                                                                                                // alert(123);
                                                                                                    const modal = document.getElementById('myModal_<?php echo $i; ?>');
                                                                                                    if (event.target == modal) {
                                                                                                        modal.style.display = 'none';
                                                                                                    }
                                                                                                });



                                                                                        // var rsunt = $('#rsunt').val();
                                                                                        // alert(userInput);
                                                                                        if(accept>raise)

                                                                                        {

                                                                                            alert("You can accept maximum of "+raise);
                                                                                            $('#acpt<?php echo $row_id; echo$a; ?>').val('');
                                                                                        }
                                                                                        else if(sum >raise)
                                                                                        {
                                                                                        
                                                                                        alert("Check your inputs");
                                                                                        $('#acpt<?php echo $row_id; echo$a; ?>').val('');
                                                                                        $('#review<?php echo $row_id; echo$a; ?>').val('');
                                                                                        }
                                                                                    // else if (raise === accept) {
                                                                                        // else if (raise === accept) {
                                                                                        //     $('#myModal_<?php echo $i; ?>').modal('show');
                                                                                        //     //$('#itemsbmt<?php echo $row_id; ?>').hide();

                                                                                        // }

                                                                                        // alert(raise);
                                                                                    });
                                                                                    $("#review<?php echo $row_id; echo$a; ?>").keyup(function(){
                                                                                        var raise = parseInt($('#rvw<?php echo $row_id; echo$a; ?>').val());

                                                                                        var review = parseInt($('#review<?php echo $row_id; echo$a; ?>').val());
                                                                                        
                                                                                        var accept = parseInt($('#acpt<?php echo $row_id; echo$a; ?>').val());
                                                                                        
                                                                                        var sum = parseInt(review) + parseInt(accept);
                                                                                        if(review > raise)
                                                                                        {
                                                                                        //alert("hello");
                                                                                            alert("You can review maximum of "+raise);
                                                                                            $('#review<?php echo $row_id; echo$a; ?>').val('');
                                                                                            
                                                                                        }
                                                                                        else if(sum >raise)
                                                                                        {
                                                                                        
                                                                                        alert("Check your inputs");
                                                                                        $('#acpt<?php echo $row_id; echo$a; ?>').val('');
                                                                                        $('#review<?php echo $row_id; echo$a; ?>').val('');
                                                                                        }
                                                                                        // alert(raise);
                                                                                    });
                                                                                });
                                                                            </script>
                                                                        <?php
                                                                    $a++;
                                                                    }
                                                                }else{
                                                                    echo "<tr align='center'><td colspan='15'> No Records </td></tr>";
                                                                }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                    <?php
                                                    if(mysqli_num_rows($table) > 0){
                                                        ?>
                                                        <div id="myModal_<?php echo $i; ?>" class="modal">
                                                            <div class="modal-dialog" style="width: 400px; height: 300px;">
                                                                <div class="modal-content">
                                                                <!-- <span class="close">&times;</span> -->
                                                                    <div class="modal-header">
                                                                    
                                                                    <h4 class="modal-title">Operation & Maintenance date For Project <b><?=$get_prj_dtls->pname?></b>,Subproject <b><?=$get_subprj_dtls->spname?></b> & Habitat <b><?=$habitat_nm?></b></h4>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                    <input type="date" name="RemarkData_<?php echo $i; ?>" class="form-control">
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                    <button type="button" class="btn btn-primary" data-dismiss="modal" name="">ADD</button> 
                                                                    <!-- <button type="button" class="btn btn-danger" class="close-modal-button" data-dismiss="modal">Close</button>  -->
                                                                    </div>                                        
                                                                </div>
                                                            </div>
                                                        </div> 
                                                        <input type="hidden" value="<?php echo $i; ?>" name="flag_id">
                                                        <input type="submit" name="itemsbmt"  id="itemsbmt<?php echo $row_id; ?>" value="SUBMIT"   class="btn btn-success mr-2" style="float: right;" >  
                                                        <?php
                                                    }
                                                ?>
                                                    </form>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="14">
                                                    <div id="assigndetails<?php echo $row_id; ?>" style="display:none; border: 5px solid darkred; padding: 15px;">
                                                        <ul class="nav nav-pills" style="margin-bottom: 15px;">
                                                            <li class="active"><a href="#testing<?php echo $row_id; ?>" data-toggle="tab">Testing Assignment</a></li>
                                                            <li><a href="#backwash<?php echo $row_id; ?>" data-toggle="tab">Backwash Assignment</a></li>
                                                        </ul>
                                                        <div class="tab-content">
                                                            <!-- Testing Assignment Tab -->
                                                            <div class="tab-pane fade in active" id="testing<?php echo $row_id; ?>">
                                                                <form name="testing" method="POST">
                                                                    <h4>Testing Assignment</h4>
                                                                    <?php
                                                                    $test_query_detail = mysqli_query($con,"SELECT * FROM `main_test` WHERE `project_id` = '$prj_id' AND `subp_id` = '$subprj_id' AND `habitat` = '$habitat_nm' AND status='1'");
                                                                    
                                                                    if(mysqli_num_rows($test_query_detail) > 0) {
                                                                        $fetch_test = mysqli_fetch_object($test_query_detail);
                                                                        ?>
                                                                        <!-- Update Testing Form -->
                                                                        <div class="row">
                                                                            <div class="col-lg-4">
                                                                                <div class="form-group">
                                                                                    <label>Type Of Project</label>
                                                                                    <select name="type_project" class="form-control" readonly>
                                                                                        <option value="<?php echo $fetch_test->project_type; ?>"><?php echo $fetch_test->project_type; ?></option>
                                                                                    </select>
                                                                                    <input type="hidden" name="h1" value="<?php echo $habitat_nm; ?>">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-lg-4">
                                                                                <div class="form-group">
                                                                                    <label>Periodically Testing Required</label>
                                                                                    <select name="periodically_test" class="form-control" readonly>
                                                                                        <option value="<?php echo $fetch_test->req_testing; ?>"><?php echo $fetch_test->req_testing; ?></option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-lg-4">
                                                                                <div class="form-group">
                                                                                    <label>Person Assigned</label>
                                                                                    <select name="person_assigned" id="person_assigned<?php echo $row_id; ?>" class="form-control">
                                                                                        <?php
                                                                                        $fullname = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$fetch_test->assign_person'");
                                                                                        $fetch_fullname = mysqli_fetch_object($fullname);
                                                                                        ?>
                                                                                        <option value="<?php echo $fetch_fullname->id; ?>"><?php echo $fetch_fullname->fullname; ?></option>
                                                                                        <?php
                                                                                        $emp_list = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `status`='1'");
                                                                                        while($emp = mysqli_fetch_object($emp_list)) {
                                                                                            echo '<option value="'.$emp->id.'">'.$emp->fullname.'</option>';
                                                                                        }
                                                                                        ?>
                                                                                    </select>
                                                                                    <!-- <script>
                                                                                        $(document).ready(function () {
                                                                                            $('#person_assigned<?php echo $row_id; ?>').selectize({
                                                                                            sortField: 'text'
                                                                                            });
                                                                                        });
                                                                                    </script> -->
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-lg-4">
                                                                                <div class="form-group">
                                                                                    <label>Mode</label>
                                                                                    <select name="mode" class="form-control" readonly>
                                                                                        <option value="<?php echo $fetch_test->mode; ?>"><?php echo $fetch_test->mode; ?></option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-lg-4">
                                                                                <div class="form-group">
                                                                                    <label>Day</label>
                                                                                    <input type="text" name="1st_month" class="form-control" value="<?php echo $fetch_test->initial_month; ?>" readonly>
                                                                                </div>
                                                                                <script>
                                                                                    $(document).ready(function () {
                                                                                        $('#1st_month<?php echo $row_id; ?>').datetimepicker({

                                                                                            format:'YYYY-MM-DD',
                                                                                            
                                                                                            widgetPositioning:{
                                                                                            horizontal: 'auto',
                                                                                            vertical: 'bottom'
                                                                                            
                                                                                        }
                                                                                        });
                                                                                    });
                                                                                </script>
                                                                            </div>
                                                                            <div class="col-lg-4">
                                                                                <input type="submit" name="testupdate" value="UPDATE" class="btn btn-success" style="margin-top: 25px;">
                                                                            </div>
                                                                        </div>
                                                                        <?php
                                                                    } else {
                                                                        ?>
                                                                        <!-- New Testing Form -->
                                                                        <div class="row">
                                                                            <div class="col-lg-4">
                                                                                <div class="form-group">
                                                                                    <label>Type Of Project</label>
                                                                                    <select name="type_project" id="type_project<?php echo $row_id; ?>" class="form-control">
                                                                                        <option value="">--SELECT--</option>
                                                                                        <option value="WTP">WTP</option>
                                                                                        <option value="STP">STP</option>
                                                                                        <option value="Medical">Medical</option>
                                                                                        <option value="Power Plant">Power Plant</option>
                                                                                        <option value="Street Light">Street Light</option>
                                                                                    </select>
                                                                                    <input type="hidden" name="h1" value="<?php echo $habitat_nm; ?>">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-lg-4">
                                                                                <div class="form-group">
                                                                                    <label>Periodically Testing Required</label>
                                                                                    <select name="periodically_test" id="periodically_test<?php echo $row_id; ?>" class="form-control">
                                                                                        <option value="">--SELECT--</option>
                                                                                        <option value="Yes">YES</option>
                                                                                        <option value="No">No</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-lg-4">
                                                                                <div class="form-group">
                                                                                    <label>Person Assigned</label>
                                                                                    <select name="person_assigned" id="person_assigned<?php echo $row_id; ?>" class="form-control">
                                                                                        <option value="">--SELECT--</option>
                                                                                        <?php
                                                                                        $emp_list = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `status`='1'");
                                                                                        while($emp = mysqli_fetch_object($emp_list)) {
                                                                                            echo '<option value="'.$emp->id.'">'.$emp->fullname.'</option>';
                                                                                        }
                                                                                        ?>
                                                                                    </select>
                                                                                    <!-- <script>
                                                                                        $(document).ready(function () {
                                                                                            $('#person_assigned<?php echo $row_id; ?>').selectize({
                                                                                            sortField: 'text'
                                                                                            });
                                                                                        });
                                                                                    </script> -->
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-lg-4">
                                                                                <div class="form-group">
                                                                                    <label>Mode</label>
                                                                                    <select name="mode" id="mode<?php echo $row_id; ?>" class="form-control">
                                                                                        <option value="">--SELECT--</option>
                                                                                        <option value="Weekly">Weekly</option>
                                                                                        <option value="Monthly">Monthly</option>
                                                                                        <option value="Quaterly">Quaterly</option>
                                                                                        <option value="Half Yearly">Half yearly</option>
                                                                                        <option value="Yearly">Yearly</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-lg-4">
                                                                                <div class="form-group">
                                                                                    <label>1st Month</label>
                                                                                    <input type="date" name="1st_month" id="1st_month<?php echo $row_id; ?>" class="form-control">
                                                                                </div>
                                                                                <script>
                                                                                    $(document).ready(function () {
                                                                                    $('#1st_month<?php echo $row_id; ?>').datetimepicker({

                                                                                        format:'YYYY-MM-DD',
                                                                                        
                                                                                        widgetPositioning:{
                                                                                            horizontal: 'auto',
                                                                                            vertical: 'bottom'
                                                                                            
                                                                                        }
                                                                                        });
                                                                                    });
                                                                                </script>
                                                                            </div>
                                                                            <div class="col-lg-4">
                                                                                <input type="submit" name="testsbmt" id="testsbmt<?php echo $row_id; ?>" value="SUBMIT" class="btn btn-success" style="margin-top: 25px;">
                                                                            </div>
                                                                        </div>
                                                                        <?php
                                                                    }
                                                                    ?>
                                                                </form>
                                                            </div>
                                                            <!-- Backwash Assignment Tab -->
                                                            <div class="tab-pane fade" id="backwash<?php echo $row_id; ?>">
                                                                <form name="back_wash" method="POST">
                                                                    <h4>Backwash Assignment</h4>
                                                                    <?php
                                                                    $backwash_query = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `project_id` = '$p_id' AND `subp_id` = '$s_id' AND `habitat` = '$habitat_nm' AND status='1'");
                                                                    
                                                                    if(mysqli_num_rows($backwash_query) > 0) {
                                                                        $fetch_backwash = mysqli_fetch_object($backwash_query);
                                                                        ?>
                                                                        <!-- Update Backwash Form -->
                                                                        <div class="row">
                                                                            <div class="col-lg-4">
                                                                                <div class="form-group">
                                                                                    <label>Periodically Maintenance Required</label>
                                                                                    <select name="main_periodic" class="form-control" readonly>
                                                                                        <option value="<?php echo $fetch_backwash->req_testing; ?>"><?php echo $fetch_backwash->req_testing; ?></option>
                                                                                    </select>
                                                                                    <input type="hidden" name="h1" value="<?php echo $habitat_nm; ?>">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-lg-4">
                                                                                <div class="form-group">
                                                                                    <label>Assigned Operator</label>
                                                                                    <select name="person_operating" id="person_operating<?php echo $row_id; ?>" class="form-control">
                                                                                        <?php
                                                                                        $fullname = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$fetch_backwash->assign_person'");
                                                                                        $fetch_fullname = mysqli_fetch_object($fullname);
                                                                                        ?>
                                                                                        <option value="<?php echo $fetch_fullname->id; ?>"><?php echo $fetch_fullname->fullname; ?></option>
                                                                                        <?php
                                                                                        $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1'";
                                                                                        $efq = mysqli_query($con,$eq);
                                                                                        while($egq = mysqli_fetch_object($efq)) {
                                                                                            echo '<option value="'.$egq->id.'">'.$egq->fullname.'</option>';
                                                                                        }
                                                                                        ?>
                                                                                    </select>
                                                                                    <!-- <script>
                                                                                        $(document).ready(function () {
                                                                                            $('#person_operating<?php echo $row_id; ?>').selectize({
                                                                                            sortField: 'text'
                                                                                            });
                                                                                        });
                                                                                    </script> -->
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-lg-4">
                                                                                <div class="form-group">
                                                                                    <label>Mode</label>
                                                                                    <select name="mode_back_wash" class="form-control" readonly>
                                                                                        <option value="<?php echo $fetch_backwash->mode; ?>"><?php echo $fetch_backwash->mode; ?></option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-lg-4">
                                                                                <div class="form-group">
                                                                                    <label>Day</label>
                                                                                    <input type="text" name="weekday" class="form-control" value="<?php echo $fetch_backwash->weekday; ?>" readonly>
                                                                                </div>
                                                                            </div>
                                                                            <script>
                                                                                $(document).ready(function () {
                                                                                    $('#weekday<?php echo $row_id; ?>').datetimepicker({

                                                                                        format:'YYYY-MM-DD',
                                                                                        
                                                                                        widgetPositioning:{
                                                                                        horizontal: 'auto',
                                                                                        vertical: 'bottom'
                                                                                        
                                                                                    }
                                                                                    });
                                                                                });
                                                                                </script>
                                                                            <div class="col-lg-4">
                                                                                <input type="submit" name="washupdate" value="UPDATE" class="btn btn-success" style="margin-top: 25px;">
                                                                            </div>
                                                                        </div>
                                                                        <?php
                                                                    } else {
                                                                        ?>
                                                                        <!-- New Backwash Form -->
                                                                        <div class="row">
                                                                            <div class="col-lg-4">
                                                                                <div class="form-group">
                                                                                    <label>Periodically Maintenance Required</label>
                                                                                    <select name="main_periodic" id="main_periodic<?php echo $row_id; ?>" class="form-control">
                                                                                        <option value="">--SELECT--</option>
                                                                                        <option value="yes">YES</option>
                                                                                        <option value="no">No</option>
                                                                                    </select>
                                                                                    <input type="hidden" name="h1" value="<?php echo $habitat_nm; ?>">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-lg-4">
                                                                                <div class="form-group">
                                                                                    <label>Assigned Operator</label>
                                                                                    <select name="person_operating" id="person_operating<?php echo $row_id; ?>" class="form-control">
                                                                                        <option value="0">--SELECT--</option>
                                                                                        <?php
                                                                                        $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1'";
                                                                                        $efq = mysqli_query($con,$eq);
                                                                                        while($egq = mysqli_fetch_object($efq)) {
                                                                                            echo '<option value="'.$egq->id.'">'.$egq->fullname.'</option>';
                                                                                        }
                                                                                        ?>
                                                                                    </select>
                                                                                    <!-- <script>
                                                                                        $(document).ready(function () {
                                                                                            $('#person_operating<?php echo $row_id; ?>').selectize({
                                                                                            sortField: 'text'
                                                                                            });
                                                                                        });
                                                                                    </script> -->
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-lg-4">
                                                                                <div class="form-group">
                                                                                    <label>Mode</label>
                                                                                    <select name="mode_back_wash" id="mode_back_wash<?php echo $row_id; ?>" class="form-control">
                                                                                        <option value="">--SELECT--</option>
                                                                                        <option value="Daily">Daily</option>
                                                                                        <option value="Weekly">Weekly</option>
                                                                                        <option value="Monthly">Monthly</option>
                                                                                        <option value="Quaterly">Quaterly</option>
                                                                                        <option value="Half Yearly">Half yearly</option>
                                                                                        <option value="Yearly">yearly</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-lg-4">
                                                                                <div class="form-group">
                                                                                    <label>WeekDay</label>
                                                                                    <input type="date" name="weekday" id="weekday<?php echo $row_id; ?>" class="form-control">
                                                                                </div>
                                                                                <script>
                                                                                    $(document).ready(function () {
                                                                                        $('#weekday<?php echo $row_id; ?>').datetimepicker({

                                                                                            format:'YYYY-MM-DD',
                                                                                            
                                                                                            widgetPositioning:{
                                                                                            horizontal: 'auto',
                                                                                            vertical: 'bottom'
                                                                                            
                                                                                        }
                                                                                        });
                                                                                    });
                                                                                </script>
                                                                            </div>
                                                                            <div class="col-lg-4">
                                                                                <input type="submit" name="washsbmt" id="washsbmt<?php echo $row_id; ?>" value="SUBMIT" class="btn btn-success" style="margin-top: 25px;">
                                                                            </div>
                                                                        </div>
                                                                        <?php
                                                                    }
                                                                    ?>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <script>
                                                    // Form Validation
                                                    $(document).ready(function(){
                                                        
                                                        $("#testsbmt<?php echo $row_id; ?>").click(function(){
                                                        var project_type = $("#type_project<?php echo $row_id; ?>").val(); 
                                                        // alert(project_type)  ; 
                                                        var test_periodically = $("#periodically_test<?php echo $row_id; ?>").val();
                                                        var assigned_person = $("#person_assigned<?php echo $row_id; ?>").val();
                                                        var mode = $("#mode<?php echo $row_id; ?>").val();
                                                        var initial_month= $('#1st_month<?php echo $row_id; ?>').val();
                                                        // var desc = $("#itemdesc").val();
                                                        // var tname = $("#tname").val();

                                                        // Checking for Blank Fields.
                                                        if(project_type == 0)
                                                        {
                                                        
                                                        $('#type_project<?php echo $row_id; ?>').css("border","2px solid #ec1313");
                                                        alert("Please provide project type");
                                                        $('#type_project<?php echo $row_id; ?>').focus();
                                                        return false;
                                                        }
                                                        if( test_periodically == 0){
                                                        $('#type_project<?php echo $row_id; ?>').css("border","1px solid #D3D3D3");
                                                        $('#periodically_test<?php echo $row_id;?>').css("border","2px solid #ec1313");
                                                        alert("Please provide maintenance required");
                                                        $('#periodically_test<?php echo $row_id; ?>').focus();
                                                        return false;
                                                        }
                                                        if( assigned_person == 0){
                                                        $('#periodically_test<?php echo $row_id; ?>,#type_project<?php echo $row_id; ?>').css("border","1px solid #D3D3D3");
                                                        $('.operator').css("border","2px solid #ec1313");
                                                        alert("Provide operator name");
                                                        $('#person_assigned<?php echo $row_id; ?>').focus();
                                                        return false;
                                                        }
                                                        if( mode == 0){
                                                            $('.operator').css("border","1px solid #D3D3D3");

                                                        // $('#consumable').css("border","1px solid #D3D3D3");
                                                        $('#periodically_test<?php echo $row_id; ?>,#type_project<?php echo $row_id; ?>').css("border","1px solid #D3D3D3");
                                                        $('#mode<?php echo $row_id; ?>').css("border","2px solid #ec1313");
                                                        alert("Provide mode");
                                                        $('#mode<?php echo $row_id; ?>').focus();
                                                        return false;
                                                        }
                                                        if( initial_month ==''){
                                                            $('.operator').css("border","1px solid #D3D3D3");

                                                        // $('#consumable').css("border","1px solid #D3D3D3");
                                                        $('#periodically_test<?php echo $row_id; ?>,#type_project<?php echo $row_id; ?>,#mode<?php echo $row_id; ?>').css("border","1px solid #D3D3D3");
                                                        $('#1st_month<?php echo $row_id; ?>').css("border","2px solid #ec1313");
                                                        alert("Select date");
                                                        $('#1st_month<?php echo $row_id; ?>').focus();
                                                        return false;
                                                        }
                                                        // if( desc ==''){
                                                        //   $('#consumable').css("border","1px solid #D3D3D3");
                                                        //      $('#itemname, #itemno, #itemcode, #itemtype').css("border","1px solid #D3D3D3");

                                                        // $('#itemdesc').css("border","2px solid #ec1313");
                                                        // alert("Provide description ");
                                                        // $('#itemdesc').focus();
                                                        // return false;
                                                        // }

                                                        else {
                                                            return true;
                                                        }

                                                        });
                                                        $("#washsbmt<?php echo $row_id; ?>").click(function(){
                                                        // var project_type = $("#type_project<?php echo $row_id; ?>").val(); 
                                                        // alert(project_type)  ; 
                                                        var test_periodically = $("#main_periodic<?php echo $row_id; ?>").val();
                                                        var assigned_person = $("#person_operating<?php echo $row_id; ?>").val();
                                                        var mode = $("#mode_back_wash<?php echo $row_id; ?>").val();
                                                        var initial_month= $('#weekday<?php echo $row_id; ?>').val();
                                                        // var desc = $("#itemdesc").val();
                                                        // var tname = $("#tname").val();

                                                        // Checking for Blank Fields.
                                                        // if(project_type == 0)
                                                        // {
                                                        
                                                        //   $('#type_project<?php echo $row_id; ?>').css("border","2px solid #ec1313");
                                                        // alert("Please provide project type");
                                                        // $('#type_project<?php echo $row_id; ?>').focus();
                                                        // return false;
                                                        // }
                                                        if( test_periodically == 0){
                                                        // $('#periodically_test<?php echo $row_id; ?>').css("border","1px solid #D3D3D3");
                                                        $('#main_periodic<?php echo $row_id; ?>').css("border","2px solid #ec1313");
                                                        alert("Please provide maintenance required");
                                                        $('#main_periodic<?php echo $row_id; ?>').focus();
                                                        return false;
                                                        }
                                                        if( assigned_person == 0){
                                                        $('#main_periodic<?php echo $row_id; ?>').css("border","1px solid #D3D3D3");
                                                        $('.operator').css("border","2px solid #ec1313");
                                                        alert("Provide operator name");
                                                        $('.operator').focus();
                                                        return false;
                                                        }
                                                        if( mode == 0){
                                                            $('.operator').css("border","1px solid #D3D3D3");
                                                        // $('#consumable').css("border","1px solid #D3D3D3");
                                                        $('#main_periodic<?php echo $row_id;?>').css("border","1px solid #D3D3D3");
                                                        $('#mode_back_wash<?php echo $row_id; ?>').css("border","2px solid #ec1313");
                                                        alert("Provide mode");
                                                        $('#mode_back_wash<?php echo $row_id; ?>').focus();
                                                        return false;
                                                        }
                                                        if( initial_month ==''){
                                                            $('.operator').css("border","1px solid #D3D3D3");
                                                        // $('#consumable').css("border","1px solid #D3D3D3");
                                                        $('#main_periodic<?php echo $row_id;?>,#mode_back_wash<?php echo $row_id; ?>').css("border","1px solid #D3D3D3");
                                                        $('#weekday<?php echo $row_id; ?>').css("border","2px solid #ec1313");
                                                        alert("Select week");
                                                        $('#weekday<?php echo $row_id; ?>').focus();
                                                        return false;
                                                        }
                                                        // if( desc ==''){
                                                        //   $('#consumable').css("border","1px solid #D3D3D3");
                                                        //      $('#itemname, #itemno, #itemcode, #itemtype').css("border","1px solid #D3D3D3");

                                                        // $('#itemdesc').css("border","2px solid #ec1313");
                                                        // alert("Provide description ");
                                                        // $('#itemdesc').focus();
                                                        // return false;
                                                        // }

                                                        else {
                                                            return true;
                                                        }

                                                        });
                                                    });

                                                    </script>
                                                </td>
                                            </tr>
                                        <?php
                                        $i++; 
                                    } 
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    $(document).ready(function(){
        $('#gp').tooltip({
            'selector': '',
            'placement': 'top',
            'container':'body'
        });
        $('#unit').tooltip({
            'selector': '',
            'placement': 'top',
            'container':'body'
        });
        $('#comp_dt').tooltip({
            'selector': '',
            'placement': 'top',
            'container':'body'
        });
        $('#raised').tooltip({
            'selector': '',
            'placement': 'top',
            'container':'body'
        });
        $('#acpt').tooltip({
            'selector': '',
            'placement': 'top',
            'container':'body'
        }); 
        $('#pend').tooltip({
            'selector': '',
            'placement': 'top',
            'container':'body'
        });
        $('#om').tooltip({
            'selector': '',
            'placement': 'top',
            'container':'body'
        });
    });
</script>
<script>
    document.getElementById("tableSearch").addEventListener("keyup", function () {
        let value = this.value.toLowerCase().trim();
        let rows = document.querySelectorAll("tbody tr");

        rows.forEach(row => {
            let rowText = row.innerText.toLowerCase();
            row.style.display = rowText.includes(value) ? "" : "none";
        });
    });
</script>
<script>
    function validateNumber(event) {
        var key = window.event ? event.keyCode : event.which;
        if (event.keyCode === 8 || event.keyCode === 46) {
            return true;
        } else if ( key < 48 || key > 57 ) {
            return false;
        } else {
            return true;
        }
    };
</script>



