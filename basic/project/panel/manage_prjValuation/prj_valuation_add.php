<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');  // Workflow Notification 
    include_once('../../../approvalmatrixfunction.php'); /// dynamic approval
    require_once('../../../new_header.php'); //-  for header
    date_default_timezone_set("Asia/Calcutta"); //- for time zone
?>
    <title><?php if(isset($_GET['id'])) { echo "Update Project Valuation "; } else { echo "Add Project Valuation " ;} ?>: Suryam Group</title>
<?php
    error_reporting(0);
    $menulink_url = 'project/panel/manage_prjValuation/prj_valuation_apvrList.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    //$sessionid = $_SESSION['ERP_SESS_ID']; //- session id 
    $prsnid = $_SESSION['ERP_SESS_ID']; //- session id 
    $deptid = getdeptid($con,$prsnid); //- department id
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    
    $history="-1";
    

    if(isset($_POST['valuation'])){      // Add query
        //print_r($_POST); exit();
        $random = date('Ymdhis');
        $project_id = $_GET['prj_id'];
        $subprj_id = $_GET['sub_id'];
        $project_value = $_POST['project_value'];
        $unit_cost = $_POST['unit_cost'];
        $maintenance = isset($_POST['maintenance'])?$_POST['maintenance']:'No';
        $prcnt = $_POST['prcnt'];
        $main_vlu = $_POST['main_vlu'];
        $main_value = $_POST['main_value'];
        $main_gst = $_POST['main_gst'];
        $main_basic = $_POST['main_basic'];
        $main_gst_val = $_POST['main_gst_val'];
        $main_time = $_POST['main_time'];
        $select_main = $_POST['select_main'];
        $select_main_mode = $_POST['select_main_mode'];
        $main_bill_name = $_POST['main_bill_name'];
        $db_prcnt = $_POST['db_prcnt'];
        $db_vlu = $_POST['db_vlu'];
        $db_bill_name = $_POST['db_billname'];
        $supply = isset($_POST['supply'])?$_POST['supply']:'No';
        $supply_prcnt = $_POST['supply_cost_prcnt'];
        $supply_vlu = $_POST['supply_cost_vlu'];
        $supl_bill_name = $_POST['supl_bill_name'];
        $trial_cost = isset($_POST['trial_cost'])?$_POST['trial_cost']:'No';
        $trial_prcnt = $_POST['trial_prcnt'];
        $trial_vlu = $_POST['trial_vlu'];
        $trial_gst = $_POST['trial_gst'];
        $trial_basic = $_POST['trial_basic'];
        $trial_gst_val = $_POST['trial_gst_val'];
        $trial_run_value = $_POST['trial_run_value'];
        $trial_bill_name = $_POST['trial_bill_name'];
        $comm_cost = isset($_POST['comm_cost'])?$_POST['comm_cost']:'No';
        $comission_prcnt = $_POST['comission_prcnt'];
        $comission_vlu = $_POST['comission_vlu'];
        $cmsn_bill_name = $_POST['cmsn_bill_name'];
        $created_on = date('Y-m-d H:i:s');
        $created_by = $_SESSION['ERP_SESS_ID'];
        $comment=$_POST['comments'];
        $status=1;
        $approve_status = 0;
        $approved_by = 0;
        $apprv_stage = 0;
        $message_his = "Project Valuation Added Successfully"; 
        $remark = 'Request Raised';

        //$check=mysqli_query($con,"SELECT * from prj_valuation where project_id='$project_id' and subprj_id='$subprj_id' AND first_stage_aprrove!='3' AND second_stage_aprrove!='3'  ");
        $check=mysqli_query($con,"SELECT * from prj_valuation where project_id='$project_id' and subprj_id='$subprj_id' AND approve_status!='6' ");

        $checkrows=mysqli_num_rows($check);
        if($checkrows>0) {

            $msg="project valuation is already exist!..";

            $history="-2";

        } else { 
            $sql = mysqli_query($con , "INSERT INTO `prj_valuation`(`unique_id`, `project_id`, `subprj_id`, `project_value`, `unit_cost`, `maintenance`, `prcnt`, `main_vlu`, `main_gst`, `main_basic`, `main_gst_val`, `main_time`, `select_main`, `select_main_mode`, `main_value`,`main_bill_name`, `db_prcnt`,`db_bill_name`, `db_vlu`, `supply`, `supply_prcnt`, `supply_vlu`, `supl_bill_name`, `trial_cost`, `trial_prcnt`, `trial_vlu`, `trial_gst`, `trial_basic`, `trial_gst_val`,`trial_run_value`, `trial_bill_name`,`comm_cost`, `comission_prcnt`, `comission_vlu`, `cmsn_bill_name`, `created_on`,`created_by`, `status`,`comments`,`approve_status`,`apprv_stage`,`approved_by`) VALUES ('$random','$project_id','$subprj_id','$project_value','$unit_cost','$maintenance','$prcnt','$main_vlu','$main_gst','$main_basic','$main_gst_val','$main_time','$select_main','$select_main_mode','$main_value','$main_bill_name','$db_prcnt','$db_bill_name','$db_vlu','$supply','$supply_prcnt','$supply_vlu','$supl_bill_name','$trial_cost','$trial_prcnt','$trial_vlu','$trial_gst','$trial_basic','$trial_gst_val','$trial_run_value','$trial_bill_name','$comm_cost','$comission_prcnt','$comission_vlu','$cmsn_bill_name','$created_on','$created_by','$status','$comment','$approve_status','$apprv_stage','$created_by')");
            if($sql) { 
                $lstid = mysqli_insert_id($con);
                // $squeryl = mysqli_query($con,"INSERT INTO `prj_valuation_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$lstid','$comment','$prsnid','$created_on','0')");
                
                $squeryl = mysqli_query($con,"INSERT INTO `prj_valuation_aprrove`(`prjm_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`) VALUES ('$lstid','$message_his','$prsnid','$created_on','$approve_status','$remark','$apprv_stage','$ip_address')");
            

                //----WF Notification added------
                $prj_name=$_POST['prj_name'];
                $sp_name=$_POST['sp_name'];

                $notificationmsg = "Project Valuation for  Project: ". $prj_name. " and Sub project: ".$sp_name." of Rs.". $project_value ." is Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " And Pending for Approval from your Side";
                $employeeid = getapprover($con, $menuid, $apprv_stage, $approve_status, $project_id, $subprj_id, $deptid, '',$prsnid);
                $approver_ids = explode(',', $employeeid);
                foreach ($approver_ids as $approver_id) {
                    saveNotice($con, $lstid, "Project Valuation", "", $menulink_url, "", $notificationmsg, $approver_id, $prsnid, $created_on);
                }
                /*$notmsg = "Project Valuation for  Project: ". $prj_name. " and Sub project: ".$sp_name." of Rs.". $project_value ." is pending for first stage approval";

                sendWfnotification($con,$notmsg,$lstid,"Project Valuation",'',$project_value,"16,283","project/panel/view_valuation.php",$prsnid);*/
                $msg="Project Valuation Added Successfully."; 
                $_SESSION['msg'] = $msg;
                $history="-2";
            }else{
                $existmsg="Project Valuation Not Added."; 
                $_SESSION['existmsg'] = $existmsg;
            }
            echo"<script>";
            echo"document.location='prj_valuation_usrList.php'";
            echo"</script>";
        }

    }
    if(isset($_POST['valuation'])){         // Add query
        //$random = date('Ymdhis');
        $project_id = $_GET['prj_id'];
        $subprj_id = $_GET['sub_id'];
        $created_on = date('Y-m-d H:i:s');
        
        $sql = mysqli_query($con , "INSERT INTO `prj_bms_valuation`(`unique_id`, `project_id`, `subprj_id`, `created_on`, `status`) VALUES ('$random','$project_id','$subprj_id','$created_on','1')");
        if($sql){

            $spcst = $_POST['supply_cost_vlu'];

            $bms_supplyc = count($_POST['bms_supply']);

            if($spcst != 0) {

                for($i=0; $i <$bms_supplyc ; $i++){
                    $bms_supply = $_POST['bms_supply'][$i];

                    $supply_prcnt = $_POST['supply_prcnt'][$i];

                    $supply_vlu = $_POST['supply_vlu'][$i];

                    $supply_gst = $_POST['supply_gst'][$i];

                    $supply_basic = $_POST['supply_basic'][$i];

                    $supply_gst_val = $_POST['supply_gst_val'][$i];
                    
                    $sql1 = mysqli_query($con,"INSERT INTO `prj_bms_supply_valuation`(`unique_id`, `bms_supply_id`, `supply_prcnt`, `supply_vlu`,`supply_gst`,`supply_basic`,`supply_gst_val`) VALUES ('$random','$bms_supply','$supply_prcnt','$supply_vlu','$supply_gst','$supply_basic','$supply_gst_val')");

                }

            }
            $bms_workc = count($_POST['bms_work']);
            
            for($j=0; $j <$bms_workc ; $j++){
                $bms_work = $_POST['bms_work'][$j];

                $work_prcnt = $_POST['work_prcnt'][$j];

                $work_vlu = $_POST['work_vlu'][$j];

                $trial_vlu = $_POST['trial_vlu'][$j];

                $comission_gst = $_POST['comission_gst'][$j];

                $comission_basic = $_POST['comission_basic'][$j];

                $comission_gst_val = $_POST['comission_gst_val'][$j];
                
                $sql2 = mysqli_query($con,"INSERT INTO `prj_bms_work_valuation`(`unique_id`, `bms_work_id`, `work_prcnt`, `work_vlu`,`trial_vlu`,`comission_gst`,`comission_basic`,`comission_gst_val`) VALUES ('$random','$bms_work','$work_prcnt','$work_vlu','$trial_vlu','$comission_gst','$comission_basic','$comission_gst_val')");

            }

        }
        if($sql) {
            //Billing name rate update in table

            if(isset($_POST['rate'])){
                $bill_mill_Sid = 'bill_mill_Sid';

                $ratesup = 'rate';

                $count_supp = count($_POST[$bill_mill_Sid]); 

                for ($k=0; $k<$count_supp; $k++) {
                    
                    $prj_billmill_id = mysqli_real_escape_string($con, $_POST[$bill_mill_Sid][$k]);

                    $rate_sup = mysqli_real_escape_string($con, $_POST[$ratesup][$k]);
                    mysqli_query($con , "UPDATE `prj_bms_billing` SET `rate`='$rate_sup' WHERE `id`='$prj_billmill_id'");
                }  

            }
            //End billing value update
            //$msg="Billing Milestone Valuation Added Successfully.";
            $msg="Project Valuation Added Successfully."; 
            $_SESSION['msg'] = $msg; 
            $history="-2";

        }else{
            //$existmsg="Billing Milestone Valuation Not Added.";
            $msg="Project Valuation Not Added."; 
            $_SESSION['existmsg'] = $existmsg;
        }
        echo"<script>";
        echo"document.location='prj_valuation_usrList.php'";
        echo"</script>";
    }
?>

<?php 

    if(isset($_POST['upvaluation'])) {    // Update query
        //print_r($_POST); exit();

        $id = $_GET['id'];
        $random = $_POST['unique'];

        $project_id = $_POST['prj_id'];

        $subprj_id = $_POST['sub_id'];

        $project_value = $_POST['project_value'];

        $unit_cost = $_POST['unit_cost'];

        $maintenance = isset($_POST['maintenance'])?$_POST['maintenance']:'No';

        $prcnt = $_POST['prcnt'];

        $main_vlu = $_POST['main_vlu'];

        $main_value = $_POST['main_value'];

        $main_gst = $_POST['main_gst'];

        $main_basic = $_POST['main_basic'];

        $main_gst_val = $_POST['main_gst_val'];

        $main_time = $_POST['main_time'];

        $select_main = $_POST['select_main'];

        $select_main_mode = $_POST['select_main_mode'];

        $main_bill_name = $_POST['main_bill_name'];

        $db_prcnt = $_POST['db_prcnt'];

        $db_vlu = $_POST['db_vlu'];

        $db_bill_name = $_POST['db_billname'];

        $supply = isset($_POST['supply'])?$_POST['supply']:'No';

        $supply_prcnt = $_POST['supply_cost_prcnt'];

        $supply_vlu = $_POST['supply_cost_vlu'];

        $supl_bill_name = $_POST['supl_bill_name'];

        $trial_cost = isset($_POST['trial_cost'])?$_POST['trial_cost']:'No';

        $trial_prcnt = $_POST['trial_prcnt'];

        $trial_vlu = $_POST['trial_vlu'];

        $trial_gst = $_POST['trial_gst'];

        $trial_basic = $_POST['trial_basic'];

        $trial_gst_val = $_POST['trial_gst_val'];

        $trial_run_value = $_POST['trial_run_value'];

        $trial_bill_name = $_POST['trial_bill_name'];

        $comm_cost = isset($_POST['comm_cost'])?$_POST['comm_cost']:'No';

        $comission_prcnt = $_POST['comission_prcnt'];

        $comission_vlu = $_POST['comission_vlu'];

        $cmsn_bill_name = $_POST['cmsn_bill_name'];
        $created_on = date('Y-m-d H:i:s');
        $created_by = $_SESSION['ERP_SESS_ID'];
        $comment=$_POST['comments'];
        $status=1;
        $approve_status = 0;
        $approved_by = 0;
        $apprv_stage = 0;
        $remark = 'Updated and Request Raised';
        $message_his = "Project Valuation Update Successfully"; 
        //$up="UPDATE `prj_valuation` SET `unique_id`='$random',`project_id`='$project_id',`subprj_id`='$subprj_id',`project_value`='$project_value', `unit_cost` = '$unit_cost', `maintenance`='$maintenance',`prcnt`='$prcnt',`main_vlu`='$main_vlu',`main_gst`='$main_gst',`main_basic`='$main_basic',`main_gst_val`='$main_gst_val',`main_time`='$main_time',`select_main`='$select_main',`select_main_mode`='$select_main_mode',`main_value`='$main_value',`main_bill_name`='$main_bill_name',`db_prcnt`='$db_prcnt',`db_vlu`='$db_vlu',`db_bill_name`='$db_bill_name',`supply`='$supply',`supply_prcnt`='$supply_prcnt',`supply_vlu`='$supply_vlu',`supl_bill_name`='$supl_bill_name',`trial_cost`='$trial_cost',`trial_prcnt`='$trial_prcnt',`trial_vlu`='$trial_vlu',`trial_gst`='$trial_gst',`trial_basic`='$trial_basic',`trial_gst_val`='$trial_gst_val',`trial_run_value`='$trial_run_value',`trial_bill_name`='$trial_bill_name',`comission_prcnt`='$comission_prcnt',`comission_vlu`='$comission_vlu',`cmsn_bill_name`='$cmsn_bill_name',`created_on`='$created_on',`status`='1',first_stage_aprrove='0',second_stage_aprrove='0' WHERE id = $id ";

        $up="UPDATE `prj_valuation` SET `unique_id`='$random',`project_id`='$project_id',`subprj_id`='$subprj_id',`project_value`='$project_value', `unit_cost` = '$unit_cost', `maintenance`='$maintenance',`prcnt`='$prcnt',`main_vlu`='$main_vlu',`main_gst`='$main_gst',`main_basic`='$main_basic',`main_gst_val`='$main_gst_val',`main_time`='$main_time',`select_main`='$select_main',`select_main_mode`='$select_main_mode',`main_value`='$main_value',`main_bill_name`='$main_bill_name',`db_prcnt`='$db_prcnt',`db_vlu`='$db_vlu',`db_bill_name`='$db_bill_name',`supply`='$supply',`supply_prcnt`='$supply_prcnt',`supply_vlu`='$supply_vlu',`supl_bill_name`='$supl_bill_name',`trial_cost`='$trial_cost',`trial_prcnt`='$trial_prcnt',`trial_vlu`='$trial_vlu',`trial_gst`='$trial_gst',`trial_basic`='$trial_basic',`trial_gst_val`='$trial_gst_val',`trial_run_value`='$trial_run_value',`trial_bill_name`='$trial_bill_name',`comission_prcnt`='$comission_prcnt',`comission_vlu`='$comission_vlu',`cmsn_bill_name`='$cmsn_bill_name',`created_on`='$created_on',`created_by`='$created_by',`status`='$status',`comments`='$comment',`approve_status`='$approve_status',`apprv_stage`='$apprv_stage',`approved_by`='$approved_by' WHERE id ='$id' ";


        $upsql = mysqli_query($con , $up);

        if($upsql) { 
            //- for approval statust change---
            $ordmsg_sql=  "UPDATE `prj_valuation_aprrove` SET status='98'  WHERE prjm_id = '".$id."' AND (status = 2 || status = 99)";
            $sqlmsg = mysqli_query($con, $ordmsg_sql);

            //mysqli_query($con,"UPDATE prj_valuation SET first_stage_aprrove='0',second_stage_aprrove='0' WHERE id='$id'");
            $squeryl = mysqli_query($con,"INSERT INTO `prj_valuation_aprrove`(`prjm_id`, `dtlmsg`, `approve_by`, `approve_date`, `status`, `remark`, `apvl_stage`, `ip_address`) VALUES ('$id','$message_his','$prsnid','$created_on','$approve_status','$remark','$apprv_stage','$ip_address')");

            //----WF Notification added------
            $get_prj=mysqli_query($con,"SELECT pname FROM `prj_project` WHERE `id`='$project_id'");
            $ftch_prj=mysqli_fetch_object($get_prj);
            $prj_name=$ftch_prj->pname;

            //- sub project name
            $get_subprj=mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE `id`='$subprj_id' ");
            $ftch_subprj=mysqli_fetch_object($get_subprj);
            $sp_name=$ftch_subprj->spname;

            $notificationmsg = "Project Valuation for  Project: ". $prj_name. " and Sub project: ".$sp_name." of Rs.". $project_value ." is Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " And Pending for Approval from your Side";
            $employeeid = getapprover($con, $menuid, $apprv_stage, $approve_status, $project_id, $subprj_id, $deptid, '',$prsnid);
            $approver_ids = explode(',', $employeeid);
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $id, "Project Valuation", "", $menulink_url, "", $notificationmsg, $approver_id, $prsnid, $created_on);
            }

            $msg="Project Valuation Updated Successfully."; 
            $_SESSION['msg'] = $msg;
            $history="-2";

        }else{
            $existmsg="Project Valuation Not Updated."; 
            $_SESSION['existmsg'] = $existmsg;
        }
        echo"<script>";
        echo"document.location='prj_valuation_usrList.php'";
        echo"</script>";
    }



    if(isset($_POST['upvaluation'])){ // Update query
        
        $unq = $_POST['unq'];
        $prj_id = $_POST['prj_id'];
        $sub_id = $_POST['sub_id'];
        $created_on = date('Y-m-d H:i:s');
        $check_bms=mysqli_query($con,"SELECT * from prj_bms_valuation where project_id='$prj_id' and subprj_id='$sub_id' AND `status`='1'  ");
        $checkrowsbms=mysqli_num_rows($check_bms);

        if($checkrowsbms>0) {

            $updqry = mysqli_query($con,"UPDATE `prj_bms_valuation` SET `unique_id`='$unq',`project_id`='$prj_id',`subprj_id`='$sub_id',`created_on`='$created_on',`status`='1' WHERE `unique_id` = $unq ");
        }else{
            $updqry = mysqli_query($con , "INSERT INTO `prj_bms_valuation`(`unique_id`, `project_id`, `subprj_id`, `created_on`, `status`) VALUES ('$random','$prj_id','$sub_id','$created_on','1')");
            $unq = $random;
        }
        //$updqry = mysqli_query($con,"UPDATE `prj_bms_valuation` SET `unique_id`='$unq',`project_id`='$prj_id',`subprj_id`='$sub_id',`created_on`='$created_on',`status`='1' WHERE `unique_id` = $unq ");

        if($updqry){
            $delete1 = mysqli_query($con, "DELETE FROM `prj_bms_supply_valuation` WHERE `unique_id` = $unq");
            $delete2 = mysqli_query($con, "DELETE FROM `prj_bms_work_valuation` WHERE `unique_id` = $unq");
            $bms_supplyc = count($_POST['bms_supply']);
            for($i=0; $i <$bms_supplyc ; $i++){
                
                $bms_supply = $_POST['bms_supply'][$i];
                $supply_prcnt = $_POST['supply_prcnt'][$i];
                $supply_vlu = $_POST['supply_vlu'][$i];
                $supply_gst = $_POST['supply_gst'][$i];
                $supply_basic = $_POST['supply_basic'][$i];
                $supply_gst_val = $_POST['supply_gst_val'][$i];
                $sql1 = mysqli_query($con,"INSERT INTO `prj_bms_supply_valuation`(`unique_id`, `bms_supply_id`, `supply_prcnt`, `supply_vlu`,`supply_gst`,`supply_basic`,`supply_gst_val`) VALUES ('$unq','$bms_supply','$supply_prcnt','$supply_vlu','$supply_gst','$supply_basic','$supply_gst_val')");

            }
            $bms_workc = count($_POST['bms_work']);
            for($j=0; $j <$bms_workc ; $j++){
                
                $bms_work = $_POST['bms_work'][$j];
                $work_prcnt = $_POST['work_prcnt'][$j];
                $work_vlu = $_POST['work_vlu'][$j];
                $trial_vlu = $_POST['trial_vlu'][$j];
                $comission_gst = $_POST['comission_gst'][$j];
                $comission_basic = $_POST['comission_basic'][$j];
                $comission_gst_val = $_POST['comission_gst_val'][$j];
                
                $sql2 = mysqli_query($con,"INSERT INTO `prj_bms_work_valuation`(`unique_id`, `bms_work_id`, `work_prcnt`, `work_vlu`,`trial_vlu`,`comission_gst`,`comission_basic`,`comission_gst_val`) VALUES ('$unq','$bms_work','$work_prcnt','$work_vlu','$trial_vlu','$comission_gst','$comission_basic','$comission_gst_val')");

            }

        }
        if($updqry) { 

            //Billing name rate update in table
            if(isset($_POST['rate'])){

                $bill_mill_Sid = 'bill_mill_Sid';
                $ratesup = 'rate';
                $count_supp = count($_POST[$bill_mill_Sid]); 
                for ($k=0; $k<$count_supp; $k++) { 

                    $prj_billmill_id = mysqli_real_escape_string($con, $_POST[$bill_mill_Sid][$k]);

                    $rate_sup = mysqli_real_escape_string($con, $_POST[$ratesup][$k]);
                    
                    mysqli_query($con , "UPDATE `prj_bms_billing` SET `rate`='$rate_sup' WHERE `id`='$prj_billmill_id'");

                }  

            }
            //End billing value update
            //$msg="Billing Milestone Valuation Updated Successfully."; 
            $msg="Project Valuation Updated Successfully."; 
            $_SESSION['msg'] = $msg;
            $history="-2";

        }else{
            //$existmsg="Billing Milestone Valuation Not Updated."; 
            $existmsg="Project Valuation Not Updated."; 
            $_SESSION['existmsg'] = $existmsg;
        }
        
        echo"<script>";
        echo"document.location='prj_valuation_usrList.php'";
        echo"</script>";
    }

?>





<?php

    if(isset($_GET['id'])){ // Fetch query w.r.t `id` 

        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT * FROM `prj_valuation` where `id`=".$id);
        $row = mysqli_fetch_object($fetch);

    }

?>






 <script>

    // Form Validation

    $(document).ready(function(){

        $("#valuation").click(function(){

           

            var mnt = $('input[name="maintenance"]:checked').val();

            //var prcnt = $("#prcnt").val();

            var main_gst = $("#main_gst").val();

            var main_time = $("#main_time").val();

            var select_main = $("#select_main").val();

            var select_main_mode = $("#select_main_mode").val();



            var supply_prcnt = $("#supply_prcnt").val();



            var project_value = parseFloat($("#project_value").val());

            var db_vlu = parseFloat($("#db_vlu").val());

            var main_value = ($("#main_value").val()=='') ? 0 : parseFloat($("#main_value").val());

            var trial_vlu = ($("#trial_run_value").val()=='') ? 0 : parseFloat($("#trial_run_value").val());

            var supply_cost_vlu = ($("#supply_cost_vlu").val()=='') ? 0 : parseFloat($("#supply_cost_vlu").val());

            var comission_vlu = ($("#comission_vlu").val()=='') ? 0 : parseFloat($("#comission_vlu").val());

            var totalpr_val=parseFloat(main_value)+parseFloat(trial_vlu)+parseFloat(supply_cost_vlu)+parseFloat(comission_vlu);

            var totaldb_val=parseFloat(trial_vlu)+parseFloat(supply_cost_vlu)+parseFloat(comission_vlu);

            var totalpr_val=parseFloat(totalpr_val).toFixed(2);

            var totaldb_val=parseFloat(totaldb_val).toFixed(2);

            /*alert(trial_vlu);

             alert(project_value);

             alert(totalpr_val);*/

             if(project_value!=totalpr_val)

             {

                $('#project_value').css("border","2px solid #ec1313");

                alert("Project Value mismatch found!");

                $("#project_value").focus();

                return false;

             }

             else{

                $('#project_value').css("border","1px solid #D3D3D3");

             }

             if(db_vlu!=totaldb_val)

             {

                $('#db_vlu').css("border","2px solid #ec1313");

                alert("DB cost mismatch found!");

                $("#db_vlu").focus();

                return false;

             }

             else{

                $('#db_vlu').css("border","1px solid #D3D3D3");

             }



            if(mnt=="Yes"){

                if( main_gst ==''){

                    $('#main_gst').css("border","1px solid #D3D3D3");

                    $("#main_gst").css("border","2px solid #ec1313");

                    alert("Enter GST %");

                    $("#main_gst").focus();

                    return false;

                }



                if( main_time ==''){

                    $('#main_gst').css("border","1px solid #D3D3D3");

                    $("#main_time").css("border","2px solid #ec1313");

                    alert("Enter Time Period");

                    $("#main_time").focus();

                    return false;

                }



                if( select_main ==''){

                    $('#main_gst,#main_time').css("border","1px solid #D3D3D3");

                    $("#select_main").css("border","2px solid #ec1313");

                    alert("Enter Maintenance starting from");

                    $("#select_main").focus();

                    return false;

                }



                if( select_main_mode ==''){

                    $('#main_gst,#main_time,#select_main').css("border","1px solid #D3D3D3");

                    $("#select_main_mode").css("border","2px solid #ec1313");

                    alert("Select Mode");

                    $("#select_main_mode").focus();

                    return false;

                }

            }



            // if($('.splchs:checked').val()=="Yes"){



            //     if( supply_prcnt ==''){

            //         $('#supply_prcnt').css("border","1px solid #D3D3D3");

            //         $("#supply_prcnt").css("border","2px solid #ec1313");

            //         alert("Enter Supply Percent");

            //         $("#supply_prcnt").focus();

            //         return false;

            //     }

            // }

            

        });

    });



</script>

    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success p-3 text-center"><?php if(isset($_GET['id'])) { echo "Update Project Valuation "; } else { echo "Add Project Valuation " ;} ?>
                        <span class="pull-right list_icon">
                            <a href="#" onclick="javascript:location.href =document.referrer; return false;"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                        </span>
                    </h4>
                </div>     
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-body p-1">
                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" onsubmit="return valid();">
                                <fieldset>
                                    <legend><h5><b>&nbsp;</b></h5></legend> 
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <?php
                                        if(!isset($_GET['id'])){
                                            $pid = $_GET['prj_id'];
                                            $sbid = $_GET['sub_id'];
                                            $vw = mysqli_query($con,"SELECT x.`pname`, y.`spname` FROM `prj_project` x, `prj_subproject` y WHERE x.`id` = $pid AND y.`id` = $sbid ");
                                            $ftch = mysqli_fetch_object($vw);
                                            $vw1 = mysqli_query($con,"SELECT x.`award_value`,x.`unique_id` FROM `prj_order` x, `prj_order_details` y WHERE x.`project_name` = $pid AND x.`unique_id` = y.`unique_id` AND y.`sp_name` = $sbid ");

                                            $ftch1 = mysqli_fetch_object($vw1);

                                            //Fetch supply cost from BMS planning

                                            $suply_cost='';
                                            $sql_fet = mysqli_query($con,"SELECT x.* FROM `prj_manpower_tow` x WHERE x.`project_id` = '$pid' AND sproject_id='$sbid'  AND x.`status`='1' AND x.`first_stage_aprrove`='1' AND x.`sec_stage_approve`='1'");

                                            if(mysqli_num_rows($sql_fet)>0){
                                                $fetch_sup = mysqli_fetch_object($sql_fet);
                                                $suply_cost=$fetch_sup->suply_cost;

                                            }
                                        }
                                        //-- when get id then
                                        if(isset($_GET['id'])){
                                            $newid = $_GET['id'];
                                            $vw1 = mysqli_query($con,"SELECT x.`pname`, y.`spname`, z.* FROM `prj_project` x, `prj_subproject` y, `prj_valuation` z WHERE z.`id` = $newid AND z.`project_id` = x.`id` AND z.`subprj_id` = y.`id` ");
                                            $ftchnew = mysqli_fetch_object($vw1);
                                            $vwawrd = mysqli_query($con,"SELECT z.`project_value` FROM `prj_valuation` z WHERE z.`id` = $newid AND z.`status` = '1' ");
                                            $ftchvlu = mysqli_fetch_object($vwawrd);
                                            $bmsqry = mysqli_query($con,"SELECT * FROM `prj_bms_valuation` WHERE project_id = $ftchnew->project_id AND subprj_id = $ftchnew->subprj_id AND  unique_id='$ftchnew->unique_id' ");
                                            $ftchbms = mysqli_fetch_object($bmsqry);
                                            $pid = $ftchnew->project_id;
                                            $sbid = $ftchnew->subprj_id;

                                            ?>
                                            <input type="hidden" name="prj_id" id="prj_id" value="<?php echo $ftchnew->project_id; ?>">
                                            <input type="hidden" name="sub_id" id="sub_id" value="<?php echo $ftchnew->subprj_id; ?>">
                                            <input type="hidden" name="unique" id="unique" value="<?php echo $ftchnew->unique_id; ?>">
                                            <input type="hidden" name="unq" id="unq" value="<?php echo $ftchbms->unique_id;  ?>">
                                            <?php    
                                        }
                                        ?>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="project_name">Project Name</label>
                                                <input type="text" class="form-control" name="prj_name" id="prj_name" value="<?php if(isset($_GET['id'])) { echo $ftchnew->pname; }else{ echo $ftch->pname; } ?>" placeholder="Project Name" autocomplete='off' readonly>
                                            </div>
                                        </div>

                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="sp_name">Sub Project Name</label>
                                                <input type="text" class="form-control" name="sp_name" id="sp_name" value="<?php if(isset($_GET['id'])) { echo $ftchnew->spname; }else{ echo $ftch->spname; } ?>" placeholder="Sub Project Name" autocomplete='off' readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="prjct_vlu">Project Value</label>
                                                <input type="text" class="form-control" name="project_value" id="project_value" value="<?php if(isset($_GET['id'])) { echo $ftchvlu->project_value; }else{ echo $ftch1->award_value; } ?>" placeholder="Project Value" autocomplete='off'   onKeyPress="return isNumberKey(event)">
                                            </div>
                                        </div>

                                        <?php 
                                        $check=mysqli_query($con,"SELECT * from prj_village_qty where project_id='$pid' and subprj_id='$sbid' AND first_stage_aprrove='1' AND second_stage_aprrove='1'  ");

                                        $countn = mysqli_num_rows($check);
                                        if($countn > 0){
                                            $selfetch = mysqli_fetch_object($check);
                                            if(($selfetch->bmqty_allvill =='Yes' && $selfetch->allbill_smqty =='Yes') or ($selfetch->bmqty_allvill =='No' && $selfetch->allbill_smqty =='Yes')) {
                                                ?>
                                                <div class="col-lg-3"> 
                                                    <div class="form-group">
                                                        <label for="unit_cost">Unit Cost</label>
                                                        <input type="text" class="form-control" name="unit_cost" id="unit_cost" placeholder="Unit Cost" autocomplete='off' value="<?php if(isset($_GET['id'])) { echo $ftchnew->unit_cost; } ?>" required onKeyPress="return isNumberKey(event)">
                                                    </div>
                                                </div>
                                                <?php 
                                            } 
                                        } 
                                        ?>
                                    </div>
                                    <script>
                                        $(document).ready(function(){
                                            $("[id='maintenance']").click(function(){
                                                if($(this).is(':checked')){

                                                    $("[id='displayform']").show();

                                                    $("[id='main_value']").attr('readonly',false);

                                                    $("[id='main_bill_name']").attr('readonly',false).attr('required',true);
                                                }else {
                                                    $("[id='displayform']").hide();

                                                    $("[id='main_value']").attr('readonly',true).val('');

                                                    $("[id='main_bill_name']").attr('readonly',true).attr('required',false).val('');

                                                    $("#prcnt,#main_vlu,#main_gst,#main_basic,#main_gst_val,#main_time,#select_main,#select_main_mode").val("0");
                                                }

                                            });
                                            $("[id='supply']").click(function(){
                                                if($(this).is(':checked')){
                                                    $("[id='displayform1']").show();
                                                    $("[id='supply_cost_vlu']").attr('readonly',false);
                                                    $("[id='supl_bill_name']").attr('readonly',false).attr('required',true);
                                                }else {
                                                    $("[id='displayform1']").hide();
                                                    $("[id='supply_cost_vlu']").attr('readonly',true).val('');
                                                    $("[id='supl_bill_name']").attr('readonly',true).attr('required',false).val('');
                                                    $("#supply_prcnt,#supply_vlu,#supply_gst,#supply_basic,#supply_gst_val").val("0");
                                                }
                                            });
                                            $("[id='trial_cost']").click(function(){
                                                if($(this).is(':checked')){
                                                    $("[id='displayform2']").show();
                                                    $("[id='trial_run_value']").attr('readonly',false);
                                                    $("[id='trial_bill_name']").attr('readonly',false).attr('required',true);

                                                }else {

                                                    $("[id='displayform2']").hide();

                                                    $("[id='trial_run_value']").attr('readonly',true).val('');

                                                    $("[id='trial_bill_name']").attr('readonly',true).attr('required',false).val('');

                                                    $("#trial_prcnt,#trial_vlu,#trial_gst,#trial_basic,#trial_gst_val").val("0");

                                                }

                                            });

                                            $("[id='comm_cost']").click(function(){

                                                if($(this).is(':checked')){

                                                    $("[id='displayform3']").show();

                                                    $("[id='comission_vlu']").attr('readonly',false);

                                                    $("[id='cmsn_bill_name']").attr('readonly',false).attr('required',true);

                                                }else {

                                                    $("[id='displayform3']").hide();

                                                    $("[id='comission_vlu']").attr('readonly',true).val('');

                                                    $("[id='cmsn_bill_name']").attr('readonly',true).attr('required',false).val('');

                                                    $("#work_vlu,#comission_gst,#comission_basic,#comission_gst_val").val("0");

                                                }

                                            });

                                        });

                                    </script>
                                    <?php 
                                    if(isset($_GET['id'])){ 
                                        ?>
                                        <script>
                                            $(document).ready(function(){
                                                //$("[id='maintenance']").click(function(){
                                                    var mnt = $('input[name="maintenance"]:checked').val();
                                                    var spl = $('input[name="supply"]:checked').val();
                                                    var trl = $('input[name="trial_cost"]:checked').val();
                                                    var comsn = $('input[name="comm_cost"]:checked').val();
                                                    if(mnt=="Yes"){
                                                        $("[id='displayform']").show();
                                                    }else {
                                                        $("[id='displayform']").hide();
                                                    }
                                                //});
                                                //$("[id='supply']").click(function(){
                                                    if(spl=="Yes"){
                                                        $("[id='displayform1']").show();
                                                    }else {
                                                        $("[id='displayform1']").hide();
                                                    }

                                                //});
                                                //$("[id='trial_cost']").click(function(){
                                                    if(trl=="Yes"){
                                                        $("[id='displayform2']").show();

                                                    }else {
                                                        $("[id='displayform2']").hide();
                                                    }
                                                    if(comsn=="Yes"){
                                                        $("[id='displayform3']").show();
                                                    }else {
                                                        $("[id='displayform3']").hide();
                                                    }

                                                //});
                                            });
                                        </script>
                                        <?php 
                                    } 
                                    ?>
                                    <?php
                                    //--if get id in hear then data
                                    if(!isset($_GET['id'])){ 
                                        ?>
                                        <script>
                                            $(document).ready(function(){
                                                $("#unit_cost").keyup(function(){
                                                    var untcst = $("#unit_cost").val();
                                                    $('#db_prcnt').val(100);
                                                    var ttl = $('#unit_cost').val();
                                                    var vlu = ((100*ttl)/100).toFixed(2);
                                                    $('#db_vlu').val(vlu);
                                                    $('#comission_prcnt').val(100);
                                                    var cmsnvlu = ((100*vlu)/100).toFixed(2);
                                                    $('#comission_vlu').val(cmsnvlu);

                                                });
                                                $("[id='maintenance']").click(function(){
                                                    var mnts = $(this).val();
                                                    if(mnts == 'Yes'){

                                                        $('#prcnt').keyup(function(){
                                                            var main_prcnt = $(this).val();
                                                            var ttl = $('#unit_cost').val();
                                                            var vlu = ((main_prcnt*ttl)/100).toFixed(2);
                                                            $('#main_vlu').val(vlu);
                                                            var dbp = 100-main_prcnt;
                                                            $('#db_prcnt').val(dbp);
                                                            var dbvlu = ((dbp*ttl)/100).toFixed(2);
                                                            $('#db_vlu').val(dbvlu);
                                                            var trlcst = $('.trial_cost:checked').val();
                                                            var splcst = $('.splchs:checked').val();
                                                            if(trlcst == 'No' && splcst == 'No' ){
                                                                $('#comission_vlu').val(dbvlu);
                                                            }
                                                        });
                                                    }else{
                                                        var untcst = $("#unit_cost").val();
                                                        $('#db_prcnt').val(100);
                                                        var ttl = $('#unit_cost').val();
                                                        var vlu = ((100*ttl)/100).toFixed(2);
                                                        $('#db_vlu').val(vlu);
                                                        $('#comission_prcnt').val(100);
                                                        var cmsnvlu = ((100*vlu)/100).toFixed(2);
                                                        $('#comission_vlu').val(cmsnvlu);
                                                    }
                                                });

                                                $('#main_gst').change(function(){
                                                    var gst = $(this).val();
                                                    var mnvlu = $('#main_vlu').val();
                                                    var dvd = +100+ +gst;
                                                    var gstvlu = ((gst*mnvlu)/dvd).toFixed(2);
                                                    $('#main_gst_val').val(gstvlu);
                                                    var bsc = (mnvlu-gstvlu).toFixed(2);
                                                    $('#main_basic').val(bsc);

                                                });

                                                $("[id='supply']").click(function(){

                                                    var spls = $(this).val();
                                                    var trial_prcnt = $('.trial_cost:checked').val();
                                                    if(spls == 'Yes' && trial_prcnt == 'No'){

                                                        $('#supply_cost_prcnt').keyup(function(){

                                                            var main_prcnt = $(this).val();
                                                            var ttl = $('#db_vlu').val();
                                                            var vlu = ((main_prcnt*ttl)/100).toFixed(2);
                                                            $('#supply_cost_vlu').val(vlu);
                                                            var trlcst = $('.trial_cost:checked').val();
                                                            //alert(trlcst);
                                                            if(trlcst == 'No'){
                                                                //alert('HELLO');
                                                                var cmsnp = 100-main_prcnt;
                                                                $('#comission_prcnt').val(cmsnp);
                                                                var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);
                                                                $('#comission_vlu').val(cmsnvlu);
                                                            }else{
                                                                $('#comission_prcnt').val('0');
                                                            }

                                                        });

                                                    }else if(spls == 'No' && trial_prcnt == 'Yes'){
                                                        var main_prcnt = parseInt($('#trial_prcnt').val());
                                                        var ttl = $('#db_vlu').val();
                                                        var cmsnp = 100-main_prcnt;
                                                        $('#comission_prcnt').val(cmsnp);
                                                        var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);
                                                        $('#comission_vlu').val(cmsnvlu);
                                                    
                                                    }else if(spls == 'No' && trial_prcnt == 'No'){
                                                        var ttl = $('#db_vlu').val();
                                                        var vlu = ((100*ttl)/100).toFixed(2);
                                                        // $('#db_vlu').val(vlu);
                                                        $('#comission_prcnt').val(100);
                                                        //var cmsnvlu = ((100*vlu)/100).toFixed(2);
                                                        $('#comission_vlu').val(vlu);
                                                    }

                                                });

                                                $("[id='trial_cost']").click(function(){

                                                    var main_prcnt = parseInt($('#supply_prcnt').val());
                                                    var ttl = $('#db_vlu').val();

                                                    if($(this).val()=="Yes"){

                                                        $('#trial_prcnt').keyup(function(){

                                                            var trlp = parseFloat($("#trial_prcnt").val());
                                                            var mxt = main_prcnt+trlp;
                                                            var cmsnp = 100-mxt;
                                                            $('#comission_prcnt').val(cmsnp);
                                                            var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);
                                                            $('#comission_vlu').val(cmsnvlu);

                                                        });
                                                    }else{
                                                        var cmsnp = 100-main_prcnt;

                                                        $('#comission_prcnt').val(cmsnp);

                                                        var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);

                                                        $('#comission_vlu').val(cmsnvlu);
                                                    }

                                                });

                                                $('#trial_prcnt').keyup(function(){

                                                    var main_prcnt = $(this).val();

                                                    var ttl = $('#db_vlu').val();

                                                    var vlu = ((main_prcnt*ttl)/100).toFixed(2);

                                                    $('#trial_vlu').val(vlu);

                                                });

                                                $('#trial_gst').change(function(){
                                                    var gst = $(this).val();
                                                    var mnvlu = $('#trial_vlu').val();
                                                    var dvd1 = +100+ +gst;
                                                    var gstvlu = ((gst*mnvlu)/dvd1).toFixed(2);
                                                    $('#trial_gst_val').val(gstvlu);
                                                    var bsc = (mnvlu-gstvlu).toFixed(2);
                                                    $('#trial_basic').val(bsc);

                                                });
                                                //Added by krushna
                                                $('#trial_vlu').keyup(function(){
                                                    var gst = $('#trial_gst').val();
                                                    var mnvlu = $('#trial_vlu').val();
                                                    var dvd1 = +100+ +gst;
                                                    var gstvlu = ((gst*mnvlu)/dvd1).toFixed(2);
                                                    $('#trial_gst_val').val(gstvlu);
                                                    var bsc = (mnvlu-gstvlu).toFixed(2);
                                                    $('#trial_basic').val(bsc);

                                                });

                                                $('#main_vlu').keyup(function(){

                                                    var gst = $('#main_gst').val();

                                                    var mnvlu = $('#main_vlu').val();
                                                    var dvd = +100+ +gst;
                                                    var gstvlu = ((gst*mnvlu)/dvd).toFixed(2);
                                                    $('#main_gst_val').val(gstvlu);
                                                    var bsc = (mnvlu-gstvlu).toFixed(2);
                                                    $('#main_basic').val(bsc);

                                                });

                                            });
                                            </script>
                                        <?php 
                                    } 
                                    ?>
                                    <?php if(isset($_GET['id'])){ ?>
                                        <script>
                                            $(document).ready(function(){

                                                $("#unit_cost").keyup(function(){

                                                    var untcst = $("#unit_cost").val();

                                                    $('#db_prcnt').val(100);

                                                    var ttl = $('#unit_cost').val();

                                                    var vlu = ((100*ttl)/100).toFixed(2);

                                                    $('#db_vlu').val(vlu);

                                                



                                                    $('#comission_prcnt').val(100);

                                                    var cmsnvlu = ((100*ttl)/100).toFixed(2);

                                                    $('#comission_vlu').val(cmsnvlu);

                                                });

                                                $('#prcnt,#unit_cost').keyup(function(){

                                                    var main_prcnt = $("#prcnt").val();

                                                    var ttl = $('#unit_cost').val();

                                                    var vlu = ((main_prcnt*ttl)/100).toFixed(2);

                                                    $('#main_vlu').val(vlu);

                                                    var dbp = 100-main_prcnt;

                                                    $('#db_prcnt').val(dbp)

                                                    var dbvlu = ((dbp*ttl)/100).toFixed(2);

                                                    $('#db_vlu').val(dbvlu);





                                                    var trlcst = $('.trial_cost:checked').val();

                                                    var splcst = $('.splchs:checked').val();



                                                    if(trlcst == 'No' && splcst == 'No'){

                                                        $('#comission_prcnt').val(100);

                                                        //var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);

                                                        $('#comission_vlu').val(dbvlu);

                                                    }



                                                    var main_prcnt1 = $("#supply_prcnt").val();

                                                    var trls_prcnt1 = $("#trial_prcnt").val();

                                                    var comission_prcnt1 = $("#comission_prcnt").val();

                                                    var ttl1 = $('#db_vlu').val();

                                                    var vlu1 = ((main_prcnt1*ttl1)/100).toFixed(2);

                                                    var vlu2 = ((trls_prcnt1*ttl1)/100).toFixed(2);

                                                    var vlu3 = ((comission_prcnt1*ttl1)/100).toFixed(2);

                                                    $('#supply_vlu').val(vlu1);

                                                    $('#trial_vlu').val(vlu1);

                                                    $("#comission_vlu").val(vlu3);



                                                    var gst = $("#main_gst").val();

                                                    var mnvlu = $('#main_vlu').val();

                                                    var dvd = +100+ +gst;

                                                    var gstvlu = ((gst*mnvlu)/dvd).toFixed(2);

                                                    $('#main_gst_val').val(gstvlu);



                                                    var bsc = (mnvlu-gstvlu).toFixed(2);

                                                    $('#main_basic').val(bsc);





                                                    var gst1 = $("#trial_gst").val();

                                                    var mnvlu1 = $('#trial_vlu').val();

                                                    var dvd1 = +100+ +gst;

                                                    var gstvlu1 = ((gst1*mnvlu1)/dvd1).toFixed(2);

                                                    $('#trial_gst_val').val(gstvlu1);



                                                    var bsc1 = (mnvlu1-gstvlu1).toFixed(2);

                                                    $('#trial_basic').val(bsc1);

                                                });

                                                $('#main_gst').change(function(){

                                                    var gst = $(this).val();

                                                    var mnvlu = $('#main_vlu').val();

                                                    var dvd = +100+ +gst;

                                                    var gstvlu = ((gst*mnvlu)/dvd).toFixed(2);

                                                    $('#main_gst_val').val(gstvlu);



                                                    var bsc = (mnvlu-gstvlu).toFixed(2);

                                                    $('#main_basic').val(bsc);

                                                });

                                                $('#unit_cost').keyup(function(){

                                                    var gst = $("#main_gst").val();

                                                    var mnvlu = $('#main_vlu').val();

                                                    var dvd = +100+ +gst;

                                                    var gstvlu = ((gst*mnvlu)/dvd).toFixed(2);

                                                    $('#main_gst_val').val(gstvlu);



                                                    var bsc = (mnvlu-gstvlu).toFixed(2);

                                                    $('#main_basic').val(bsc);

                                                });

                                                $('#supply_prcnt,#unit_cost').keyup(function(){

                                                    var main_prcnt = $("#supply_prcnt").val();

                                                    var trls_prcnt = $("#trial_prcnt").val();

                                                    var ttl = $('#db_vlu').val();

                                                    var vlu = ((main_prcnt*ttl)/100).toFixed(2);

                                                    $('#supply_vlu').val(vlu);



                                                    var trlcst = $('.trial_cost:checked').val();

                                                    var splcst = $('.splchs:checked').val();

                                                    //alert(splcst);

                                                    if(trlcst == 'No'){

                                                        //alert('HELLO');

                                                        var cmsnp = 100-main_prcnt;

                                                        $('#comission_prcnt').val(cmsnp);

                                                        var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);

                                                        $('#comission_vlu').val(cmsnvlu);

                                                    }else{

                                                        var smal = +main_prcnt+ +trls_prcnt;

                                                        var cmsnp = 100-smal;

                                                        $('#comission_prcnt').val(cmsnp);

                                                        var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);

                                                        $('#comission_vlu').val(cmsnvlu);

                                                    }

                                                });

                                                $("[id='trial_cost']").click(function(){

                                                    var main_prcnt = parseInt($('#supply_prcnt').val());

                                                    var ttl = $('#db_vlu').val();

                                                    if($(this).val()=="Yes"){

                                                        $('#trial_prcnt').keyup(function(){

                                                            var trlp = parseFloat($("#trial_prcnt").val());

                                                            var mxt = main_prcnt+trlp;

                                                            var cmsnp = 100-mxt;

                                                            $('#comission_prcnt').val(cmsnp);

                                                            var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);

                                                            $('#comission_vlu').val(cmsnvlu);

                                                        });



                                                    }else{



                                                        var cmsnp = 100-main_prcnt;

                                                        $('#comission_prcnt').val(cmsnp);

                                                        var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);

                                                        $('#comission_vlu').val(cmsnvlu);

                                                        

                                                    }

                                                });

                                                $("[id='supply']").click(function(){

                                                    var main_prcnt = parseInt($('#trial_prcnt').val());

                                                    var ttl = $('#db_vlu').val();

                                                    if($(this).val()=="Yes"){

                                                        $('#supply_prcnt').keyup(function(){

                                                            var trlp = parseFloat($("#supply_prcnt").val());

                                                            var mxt = main_prcnt+trlp;

                                                            var cmsnp = 100-mxt;

                                                            $('#comission_prcnt').val(cmsnp);

                                                            var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);

                                                            $('#comission_vlu').val(cmsnvlu);

                                                        });



                                                    }else{



                                                        var cmsnp = 100-main_prcnt;

                                                        $('#comission_prcnt').val(cmsnp);

                                                        var cmsnvlu = ((cmsnp*ttl)/100).toFixed(2);

                                                        $('#comission_vlu').val(cmsnvlu);

                                                        

                                                    }

                                                });

                                                $('#trial_prcnt,#unit_cost').keyup(function(){

                                                    var main_prcnt = $("#trial_prcnt").val();

                                                    var sp_prcnt = $("#supply_prcnt").val();

                                                    var mxall = +main_prcnt+ +sp_prcnt;

                                                    var rst = 100-mxall;

                                                    var ttl = $('#db_vlu').val();

                                                    var vlu = ((main_prcnt*ttl)/100).toFixed(2);

                                                    $('#trial_vlu').val(vlu);

                                                    $('#comission_prcnt').val(rst);

                                                    var cmsnvlu = ((rst*ttl)/100).toFixed(2);

                                                    $('#comission_vlu').val(cmsnvlu);
                                                    var gst = $("#trial_gst").val();

                                                    var mnvlu = $('#trial_vlu').val();

                                                    var dvd1 = +100+ +gst;

                                                    var gstvlu = ((gst*mnvlu)/dvd1).toFixed(2);

                                                    $('#trial_gst_val').val(gstvlu);
                                                    var bsc = (mnvlu-gstvlu).toFixed(2);
                                                    $('#trial_basic').val(bsc);
                                                });

                                                $('#trial_gst').change(function(){

                                                    var gst = $(this).val();

                                                    var mnvlu = $('#trial_vlu').val();

                                                    var dvd1 = +100+ +gst;

                                                    var gstvlu = ((gst*mnvlu)/dvd1).toFixed(2);

                                                    $('#trial_gst_val').val(gstvlu);



                                                    var bsc = (mnvlu-gstvlu).toFixed(2);

                                                    $('#trial_basic').val(bsc);

                                                });

                                                $('#unit_cost').keyup(function(){

                                                    var gst = $("#trial_gst").val();

                                                    //alert(gst);

                                                    var mnvlu = $('#trial_vlu').val();

                                                    var dvd1 = +100+ +gst;

                                                    var gstvlu = ((gst*mnvlu)/dvd1).toFixed(2);

                                                    $('#trial_gst_val').val(gstvlu);



                                                    var bsc = (mnvlu-gstvlu).toFixed(2);

                                                    $('#trial_basic').val(bsc);

                                                });

                                                //Added by krushna

                                                $('#trial_vlu').keyup(function(){

                                                    var gst = $('#trial_gst').val();

                                                    var mnvlu = $('#trial_vlu').val();

                                                    var dvd1 = +100+ +gst;

                                                    var gstvlu = ((gst*mnvlu)/dvd1).toFixed(2);

                                                    $('#trial_gst_val').val(gstvlu);



                                                    var bsc = (mnvlu-gstvlu).toFixed(2);

                                                    $('#trial_basic').val(bsc);

                                                });

                                                $('#main_vlu').keyup(function(){

                                                    var gst = $('#main_gst').val();

                                                    var mnvlu = $('#main_vlu').val();

                                                    var dvd = +100+ +gst;

                                                    var gstvlu = ((gst*mnvlu)/dvd).toFixed(2);

                                                    $('#main_gst_val').val(gstvlu);



                                                    var bsc = (mnvlu-gstvlu).toFixed(2);

                                                    $('#main_basic').val(bsc);

                                                });

                                            });
                                        </script>

                                    <?php } ?>
                                    <div class="col-lg-12" style="margin-top: 20px;">

                                        <div class="col-lg-2">

                                            <div class="form-group">

                                                <label for="lpp" style="font-size: 13px;color: coral;">DB Cost</label>

                                            </div>

                                        </div>

                                        <div class="col-lg-2">

                                            <div class="form-group">

                                                <label>Value</label>

                                                <input type="text" class="form-control" name="db_vlu" id="db_vlu" value="<?php if(isset($_GET['id'])) { echo $row->db_vlu; } ?>" placeholder="Value" autocomplete='off' onKeyPress="return isNumberKey(event)" >

                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-lg-12" style="margin-top: 20px;">
                                        <div class="col-lg-2">

                                            <div class="form-group">

                                                <input type="checkbox" name="maintenance" id="maintenance" value="Yes" class="maint" <?php if($row->maintenance=="Yes") {echo "checked";} else{ echo '';}?>>

                                                <label for="lpp" style="font-size: 13px;color: coral;">Maintenance Cost</label>

                                            </div>

                                        </div>

                                        <div class="col-lg-2">

                                            <div class="form-group">

                                                <label>Value</label>

                                                <input type="text" class="form-control" name="main_value" id="main_value" value="<?php if(isset($_GET['id'])) { echo $row->main_value; } ?>" placeholder="Value" autocomplete='off' <?php if(!isset($_GET['id'])) { echo 'readonly';} ?>  onKeyPress="return isNumberKey(event)">

                                            </div>

                                        </div>

                                        <div class="col-lg-3">

                                            <div class="form-group">

                                                <label>Bill Name</label>

                                                <input type="text" class="form-control" name="main_bill_name" id="main_bill_name" value="<?php if(isset($_GET['id'])) { echo $row->main_bill_name; } ?>" placeholder="Bill Name" autocomplete='off' <?php if(!isset($_GET['id'])) { echo 'readonly';} ?>>

                                            </div>

                                        </div>

                                        

                                    </div>

                                    <div class="col-lg-12" style="margin-top: 20px;">

                                        <div class="col-lg-2">

                                            <div class="form-group">

                                                 <input type="checkbox" name="trial_cost" id="trial_cost" value="Yes" class="maint"  <?php if($row->trial_cost=="Yes") {echo "checked";} else{ echo '';}?>>



                                                <label for="lpp" style="font-size: 13px;color: coral;">Trial Run Cost</label>

                                            </div>

                                        </div>

                                       <div class="col-lg-2">

                                            <div class="form-group">

                                                <label>Value</label>

                                                <input type="text" name="trial_run_value" id="trial_run_value" placeholder="Enter Value" value="<?php if(isset($_GET['id'])) { echo $row->trial_run_value; } ?>" class="form-control" <?php if(!isset($_GET['id'])) { echo 'readonly';} ?>  onKeyPress="return isNumberKey(event)">

                                            </div>

                                        </div>

                                        <div class="col-lg-3">

                                            <div class="form-group">

                                                <label>Bill Name</label>

                                                <input type="text" class="form-control" name="trial_bill_name" id="trial_bill_name" value="<?php if(isset($_GET['id'])) { echo $row->trial_bill_name; } ?>" placeholder="Bill Name" autocomplete='off' <?php if(!isset($_GET['id'])) { echo 'readonly';} ?>>

                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-lg-12" style="margin-top: 20px;">

                                        <div class="col-lg-2">

                                            <div class="form-group">

                                                 <input type="checkbox" name="supply" id="supply" value="Yes" class="maint" <?php if($row->supply=="Yes") {echo "checked";} else{ echo '';}?>  <?php if($suply_cost=='No'){ echo 'disabled';} ?>>

                                                <label for="lpp" style="font-size: 13px;color: coral;">Supply Cost</label>

                                            </div>

                                        </div>

                                        <div class="col-lg-2">

                                            <div class="form-group">

                                                <label>Value</label>

                                                <input type="text" class="form-control" name="supply_cost_vlu" id="supply_cost_vlu" value="<?php if(isset($_GET['id'])) { echo $row->supply_vlu; } ?>" placeholder="Value" autocomplete='off' <?php if(!isset($_GET['id'])) { echo 'readonly';} ?> onKeyPress="return isNumberKey(event)">

                                            </div>

                                        </div>

                                        <div class="col-lg-3">

                                            <div class="form-group">

                                                <label>Bill Name</label>

                                                <input type="text" class="form-control" name="supl_bill_name" id="supl_bill_name" value="<?php if(isset($_GET['id'])) { echo $row->supl_bill_name; } ?>" placeholder="Bill Name" autocomplete='off' <?php if(!isset($_GET['id'])) { echo 'readonly';} ?>>

                                            </div>

                                        </div>

                                        

                                    </div>

                                    <div class="col-lg-12" style="margin-top: 20px;">

                                        <div class="col-lg-2">

                                            <div class="form-group">

                                                 <input type="checkbox" name="comm_cost" id="comm_cost" value="Yes" class="maint" <?php if($row->comm_cost=="Yes") {echo "checked";} else{ echo '';}?>>

                                                <label for="lpp" style="font-size: 13px;color: coral;">Commission Cost</label>

                                            </div>

                                        </div>

                                        <div class="col-lg-2">

                                            <div class="form-group">

                                                <label>Value</label>

                                                <input type="text" class="form-control" name="comission_vlu" id="comission_vlu" value="<?php if(isset($_GET['id'])) { echo $row->comission_vlu; } ?>" placeholder="Value" autocomplete='off' <?php if(!isset($_GET['id'])) { echo 'readonly';} ?> onKeyPress="return isNumberKey(event)" >

                                            </div>

                                        </div>

                                        <div class="col-lg-3">

                                            <div class="form-group">

                                                <label>Bill Name</label>

                                                <input type="text" class="form-control" name="cmsn_bill_name" id="cmsn_bill_name" value="<?php if(isset($_GET['id'])) { echo $row->cmsn_bill_name; } ?>" placeholder="Bill Name" autocomplete='off' <?php if(!isset($_GET['id'])) { echo 'readonly';} ?>>

                                            </div>

                                        </div>
                                    </div>
                                    <div id="displayform"  class="col-lg-12" style="display: none;margin-top: 30px;border: 3px double coral;border-radius: 15px 40px;">

                                        <div class="col-lg-6" style="margin-top: 20px;">

                                            <div class="form-group">

                                                <label for="lpp" style="font-size: 13px;color: coral;">Maintenance</label>

                                            </div>

                                        </div>
                                        <div style="margin-top: 70px;">
                                            <div class="col-lg-2">
                                                <div class="form-group">

                                                    <label>Value</label>

                                                    <input type="text" class="form-control" name="main_vlu" id="main_vlu" value="<?php if(isset($_GET['id'])) { echo $row->main_vlu; } ?>" placeholder="Value" autocomplete='off' onKeyPress="return isNumberKey(event)">

                                                </div>
                                            </div>

                                            <div class="col-lg-2">

                                                <div class="form-group">

                                                    <label>GST %</label>

                                                    <select class="form-control" name="main_gst" id="main_gst">

                                                        <?php if(isset($_GET['id'])){ echo "<option value='" . $row->main_gst ."'>" . $row->main_gst."</option>";}?>

                                                        <option value="">Select GST %</option>

                                                        <option value="5">5%</option>

                                                        <option value="12">12%</option>

                                                        <option value="18">18%</option>

                                                        <option value="28">28%</option>

                                                    </select>

                                                </div>

                                            </div>

                                            <div class="col-lg-2">

                                                <div class="form-group">

                                                    <label>Basic Value</label>

                                                    <input type="text" class="form-control" name="main_basic" id="main_basic" value="<?php if(isset($_GET['id'])) { echo $row->main_basic; } ?>" placeholder="Basic Value" autocomplete='off' onKeyPress="return isNumberKey(event)" >

                                                </div>

                                            </div>

                                            <div class="col-lg-2">

                                                <div class="form-group">

                                                    <label>GST Value</label>

                                                    <input type="text" class="form-control" name="main_gst_val" id="main_gst_val" value="<?php if(isset($_GET['id'])) { echo $row->main_gst_val; } ?>" placeholder="GST Value" autocomplete='off'  onKeyPress="return isNumberKey(event)">

                                                </div>

                                            </div>
                                            <div class="col-lg-2">

                                                <div class="form-group">

                                                    <label>Maintenance Period (in Yrs)</label>

                                                    <input type="text" class="form-control" name="main_time" id="main_time" value="<?php if(isset($_GET['id'])) { echo $row->main_time; } ?>" placeholder="Maintenance Period" autocomplete='off'  onKeyPress=" ValidateNumberOnly();">

                                                </div>

                                            </div>
                                            <div class="col-lg-2">

                                                <div class="form-group">

                                                    <label>Maintenance Period</label>

                                                    <select class="form-control" name="select_main" id="select_main">

                                                        <?php if(isset($_GET['id'])){ echo "<option value='" . $row->select_main ."'>" . $row->select_main."</option>";}?>

                                                        <option value="">Select</option>

                                                        <option value="From Comission">From Comission</option>

                                                        <option value="From Trial Run">From Trial Run</option>

                                                    </select>

                                                </div>

                                            </div>
                                            <div class="col-lg-2">

                                                <div class="form-group">

                                                    <label>Mode</label>

                                                    <select class="form-control" name="select_main_mode" id="select_main_mode">

                                                        <?php if(isset($_GET['id'])){ echo "<option value='" . $row->select_main_mode ."'>" . $row->select_main_mode."</option>";}?>

                                                        <option value="">Select</option>

                                                        <option value="Monthly">Monthly</option>

                                                        <option value="Quarterly">Quarterly</option>

                                                        <option value="Half Yearly">Half Yearly</option>

                                                        <option value="Yearly">Yearly</option>

                                                    </select>

                                                </div>

                                            </div>
                                        </div>

                                    </div>

                                    <div id="displayform2" class="col-lg-12" style="display: none;margin-top: 20px;border: 3px double coral;border-radius: 15px 40px;">

                                        <div class="col-lg-6" style="margin-top: 20px;">
                                            <div class="form-group">
                                                <label for="lpp" style="font-size: 13px;color: coral;">Trial Run Cost</label>

                                            </div>
                                        </div>
                                        <div  style="margin-top: 70px;">
                                            <div class="col-lg-2">

                                                <div class="form-group">

                                                    <label>Value</label>

                                                    <input type="text" class="form-control" name="trial_vlu" id="trial_vlu" value="<?php if(isset($_GET['id'])) { echo $row->trial_vlu; } ?>" placeholder="Value" autocomplete='off'  onKeyPress="return isNumberKey(event)">

                                                </div>

                                            </div>

                                            <div class="col-lg-2">

                                                <div class="form-group">

                                                    <label>GST %</label>

                                                    <select class="form-control" name="trial_gst" id="trial_gst">

                                                        

                                                        <?php if(isset($_GET['id'])){ echo "<option value='" . $row->trial_gst ."'>" . $row->trial_gst."</option>";}?>

                                                        <option value="">Select GST %</option>

                                                        <option value="5">5%</option>

                                                        <option value="12">12%</option>

                                                        <option value="18">18%</option>

                                                        <option value="28">28%</option>

                                                    </select>

                                                </div>

                                            </div>

                                            <div class="col-lg-2">

                                                <div class="form-group">

                                                    <label>Basic Value</label>

                                                    <input type="text" class="form-control" name="trial_basic" id="trial_basic" value="<?php if(isset($_GET['id'])) { echo $row->trial_basic; } ?>" placeholder="Basic Value" autocomplete='off'  onKeyPress="return isNumberKey(event)">

                                                </div>

                                            </div>

                                            <div class="col-lg-2">

                                                <div class="form-group">

                                                    <label>GST Value</label>

                                                    <input type="text" class="form-control" name="trial_gst_val" id="trial_gst_val" value="<?php if(isset($_GET['id'])) { echo $row->trial_gst_val; } ?>" placeholder="GST Value" autocomplete='off' onKeyPress="return isNumberKey(event)" >

                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                    <div id="displayform1" class="col-lg-12" style="display: none;margin-top: 20px;border: 3px double coral;border-radius: 15px 40px;">
                                        <div class="col-lg-6" style="margin-top: 20px;">
                                            <div class="form-group">
                                                <label for="lpp" style="font-size: 13px;color: coral;">Supply Cost</label>
                                            </div>
                                        </div>
                                        <div  style="margin-top: 70px;">
                                            <?php

                                            if(!isset($_GET['id'])){
                                                ?>

                                                <input type="hidden" name="main_supply_cost" id="main_supply_cost" value="<?php if(isset($rowfetch->supply_vlu)){ echo $rowfetch->supply_vlu;}else{echo "0";} ?>">

                                                <?php 
                                            } ?>
                                            <?php
                                            if(isset($_GET['id'])){ 
                                                ?>

                                                <input type="hidden" name="main_supply_cost" id="main_supply_cost" value="<?php if(isset($ftchall->supply_vlu)){ echo $ftchall->supply_vlu;}else{echo "0";} ?>">
                                            <?php } ?>
                                            <div class="fieldapp">

                                                <?php if(!isset($_GET['id'])){ ?>

                                                    <div class="col-lg-12">

                                                        <div class="col-lg-2">

                                                            <div class="form-group">

                                                                <label for="lpp">BMS</label>

                                                                <select class="form-control bmsmat" name="bms_supply[]" id="bms_supply" data-id="1" >

                                                                    <option value="">Select BMS</option>

                                                                    <?php 

                                                                        $pide = $_GET['prj_id'];

                                                                        $spid = $_GET['sub_id'];

                                                                        $que = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`project_id` = $pide AND x.`unique_id` = y.`unique_id` AND FIND_IN_SET('$spid',x.`sproject_id`) ");

                                                                        $supp_num=mysqli_num_rows($que);

                                                                        while($row = mysqli_fetch_object($que)){

                                                                            echo "<option value='" . $row->id ."'>" . $row->bms_supply."</option>";

                                                                        }

                                                                    ?>

                                                                </select>

                                                            </div>

                                                        </div>

                                                        

                                                        <div class="col-lg-2">

                                                            <div class="form-group">

                                                                <label>Supply Value</label>

                                                                <input type="text" name="supply_vlu[]" id="supply_vlu"  placeholder="Enter Value" class="form-control "  onKeyPress="return isNumberKey(event)">

                                                            </div>

                                                        </div>

                                                        <div class="col-lg-2">

                                                            <div class="form-group">

                                                                <label>GST %</label>

                                                                <!-- <select class="form-control " name="supply_gst[]" id="supply_gst"  onchange= "getas()" >

                                                                    <?php //if(isset($_GET['id'])){ echo "<option value='" . $row->supply_gst ."'>" . $row->supply_gst."</option>";}?>

                                                                    <option value="">Select GST %</option>

                                                                    <option value="5">5%</option>

                                                                    <option value="12">12%</option>

                                                                    <option value="18">18%</option>

                                                                    <option value="28">28%</option>

                                                                </select> -->

                                                                <input type="text" name="supply_gst[]" id="supply_gst" onkeyup="getas()" placeholder="Enter Value" class="form-control " >

                                                            </div>

                                                        </div>

                                                        <div class="col-lg-2">

                                                            <div class="form-group">

                                                                <label>Basic Value</label>

                                                                <input type="text" class="form-control " name="supply_basic[]" id="supply_basic"  value="<?php if(isset($_GET['id'])) { echo $row->supply_basic; } ?>" placeholder="Basic Value" autocomplete='off'  onKeyPress="return isNumberKey(event)">

                                                            </div>

                                                        </div>

                                                        <div class="col-lg-2">

                                                            <div class="form-group">

                                                                <label>GST Value</label>

                                                                <input type="text" class="form-control " name="supply_gst_val[]" id="supply_gst_val"  value="<?php if(isset($_GET['id'])) { echo $row->supply_gst_val; } ?>" placeholder="GST Value" autocomplete='off'  onKeyPress="return isNumberKey(event)">

                                                            </div>

                                                        </div>

                                                        <button id="addrem" class="btn btn-xs btn-primary adds" style="margin-top: 25px;">+</button>

                                                    </div>

                                                    <div id="supp_billname1">

                                                    </div>

                                                <?php } ?>

                                                <?php if(isset($_GET['id'])){ ?>

                                                    <button id="addrem" class="btn btn-xs btn-primary adds" style="margin-top: 25px;">+</button>
                                                    <?php

                                                    $uni_id = $_GET['id'];

                                                    $plan_add = mysqli_query($con, "SELECT z.`supply_prcnt`, z.`supply_vlu`, z.`supply_gst`,z.`supply_basic`,z.`supply_gst_val`, z.`unique_id`, a.`bms_supply`,a.`id` FROM `prj_valuation` x, `prj_bms_valuation` y, `prj_bms_supply_valuation` z, `prj_bms_supply_mstr` a WHERE x.`id` = $uni_id AND x.`project_id` = y.`project_id` AND x.`subprj_id` = y.`subprj_id` AND y.`unique_id` = z.`unique_id` AND z.`bms_supply_id` = a.`id` AND y.`status` = '1' AND  y.`unique_id`='$ftchnew->unique_id' ");

                                                    $m = 1;

                                                    $cntplan = mysqli_num_rows($plan_add);
                                                }
                                                if (isset($_GET['id'])){
                                                    for ($i=0; $i<$cntplan; $i++) {

                                                        $fetchplan = mysqli_fetch_object($plan_add); 

                                                        ?>
                                                        <script>
                                                            $(document).ready(function(){
                                                                $('#supply_prcnt<?php echo $i; ?>').keyup(function(){

                                                                    var prcnt = $(this).val();

                                                                    var main_supply_cost = $("#supply_vlu").val();



                                                                    var suply_cst = ((prcnt*main_supply_cost)/100).toFixed(2);

                                                                    $("#supply_vlu<?php echo $i; ?>").val(suply_cst);

                                                                });



                                                                $('#supply_gst<?php echo $i; ?>').change(function(){

                                                                    var dataId=$(this).attr('data-id');

                                                                    var gst = parseFloat($(this).val());

                                                                    var mnvlu = parseFloat($('#supply_vlu'+dataId).val());

                                                                    //var dvde = +100 + +gst;

                                                                    //var gstvlu = ((gst*mnvlu)/dvde).toFixed(2);

                                                                    var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);



                                                                    var bsc = (mnvlu-gstvlu).toFixed(2);

                                                                    $('#supply_gst_val'+dataId).val(bsc);

                                                                    $('#supply_basic'+dataId).val(gstvlu);

                                                                });

                                                                 $('#supply_vlu<?php echo $i; ?>').keyup(function(){

                                                                    var dataId=$(this).attr('data-id');

                                                                    var gst = parseFloat($('#supply_gst'+dataId).val());

                                                                    var mnvlu = parseFloat($(this).val());

                                                                    //var dvde = +100 + +gst;

                                                                    //var gstvlu = ((gst*mnvlu)/dvde).toFixed(2);

                                                                    var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);



                                                                    var bsc = (mnvlu-gstvlu).toFixed(2);

                                                                    $('#supply_basic'+dataId).val(gstvlu);

                                                                    $('#supply_gst_val'+dataId).val(bsc);

                                                                });

                                                            });
                                                        </script>
                                                        <div class="col-lg-12 append">

                                                            <div class="col-lg-2">

                                                                <div class="form-group">

                                                                    <label for="bms_supply">BMS</label>



                                                                    <select name="bms_supply[]" id="bms_supply<?php echo $i; ?>" data-id="<?php echo $i; ?>" class="form-control" required>

                                                                        <?php

                                                                        if(isset($_GET['id'])) { // Only for Update Purpose



                                                                        echo '<option value="'. $fetchplan->id . '">' . $fetchplan->bms_supply .'</option>';

                                                                        }

                                                                        ?>

                                                                        <option value="">--------</option>

                                                                        <?php 

                                                                        $ide = $_GET['id'];

                                                                        $que = mysqli_query($con,"SELECT z.* FROM `prj_manpower_tow` x, `prj_valuation` y, `prj_bms_supply_mstr` z WHERE y.`id` = $ide AND x.`project_id` = y.`project_id` AND x.`unique_id` = z.`unique_id` AND FIND_IN_SET(y.`subprj_id`,x.`sproject_id`) ");

                                                                        $supp_num=mysqli_num_rows($que);

                                                                        while ($row = mysqli_fetch_object($que)) { ?>

                                                                            <?php echo "<option value='" . $row->id ."'>" . $row->bms_supply."</option>";

                                                                        } ?>

                                                                    </select>

                                                                </div>

                                                            </div>



                                                            

                                                            <div class="col-lg-2">

                                                                <div class="form-group">

                                                                    <label for="supply_vlu">Supply value</label>

                                                                    <input type="text" name="supply_vlu[]" id="supply_vlu<?php echo $i; ?>" class="form-control" placeholder="in days" value="<?php echo $fetchplan->supply_vlu; ?>" data-id="<?php echo $i; ?>"  onKeyPress="return isNumberKey(event)" >

                                                                </div>

                                                            </div>

                                                            <div class="col-lg-2">

                                                                <div class="form-group">

                                                                    <label>GST %</label>

                                                                    <!-- <select class="form-control " name="supply_gst[]" id="supply_gst<?php echo $i; ?>"  onchange= "getas()" data-id="<?php echo $i; ?>" required>

                                                                        <?php //if(isset($_GET['id'])){ echo "<option value='" . $fetchplan->supply_gst ."'>" . $fetchplan->supply_gst."</option>";}?>

                                                                        <option value="">Select GST %</option>

                                                                        <option value="5">5%</option>

                                                                        <option value="12">12%</option>

                                                                        <option value="18">18%</option>

                                                                        <option value="28">28%</option>

                                                                    </select> -->

                                                                    <input type="text" name="supply_gst[]" id="supply_gst<?php echo $i; ?>" onkeyup= "getas()"  placeholder="Enter Value" class="form-control "  value="<?php echo $fetchplan->supply_gst; ?>" data-id="<?php echo $i; ?>" required> 

                                                                </div>

                                                            </div>

                                                            <div class="col-lg-2">

                                                                <div class="form-group">

                                                                    <label>Basic Value</label>

                                                                    <input type="text" class="form-control " name="supply_basic[]" id="supply_basic<?php echo $i; ?>"  value="<?php if(isset($_GET['id'])) { echo $fetchplan->supply_basic; } ?>" placeholder="Basic Value" autocomplete='off'  onKeyPress="return isNumberKey(event)" >

                                                                </div>

                                                            </div>

                                                            <div class="col-lg-2">

                                                                <div class="form-group">

                                                                    <label>GST Value</label>

                                                                    <input type="text" class="form-control " name="supply_gst_val[]" id="supply_gst_val<?php echo $i; ?>"  value="<?php if(isset($_GET['id'])) { echo $fetchplan->supply_gst_val; } ?>" placeholder="GST Value" autocomplete='off'  onKeyPress="return isNumberKey(event)">

                                                                </div>

                                                            </div>

                                                            <button type="button" id="billing" class="btn btn-xs btn-info" style="margin-top: 25px;" onclick="return getsupp_billname(<?php echo $fetchplan->id;?>,<?php echo $i; ?>)">View Billing</button>



                                                            <?php if($m>1) { ?>

                                                                <!-- <button id="remove_field" class="btn btn-xs btn-danger remove_field" style="margin-top: 25px;">X</button> -->

                                                            <?php } ?>

                                                        </div>

                                                        <div id="supp_billname<?php echo $i; ?>">
                                                            
                                                        </div>
                                                        <script type="text/javascript">

                                                            $("#bms_supply<?php echo $i; ?>").change(function() { 

                                                                var wrk_id = $(this).val();

                                                                var str=$(this).data('id');

                                                                if(wrk_id != "") {

                                                                  $.ajax({

                                                                    url:"get_billing_name_dtls.php",

                                                                    data:{wrk_id:wrk_id,type:2},

                                                                    type:'POST',

                                                                    success:function(response) {

                                                                      var resp = $.trim(response);

                                                                      $("#supp_billname"+str).html(resp);

                                                                    }

                                                                  });

                                                                } else {

                                                                  $("#supp_billname"+str).html("");

                                                                }

                                                              });

                                                        </script>
                                                        <?php 
                                                        $m++; 
                                                    } 
                                                } 
                                                ?>
                                            </div>

                                        </div>
                                    </div>

                                    <div  id="displayform3" class="col-lg-12" style="display: none;margin-top: 20px;border: 3px double coral;border-radius: 15px 40px;">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="lpp" style="font-size: 13px;color: coral;">Commissioning Cost</label>
                                            </div>
                                        </div>
                                        <?php

                                        if(!isset($_GET['id'])){

                                            $prid = $_GET['prj_id'];

                                            $sbid = $_GET['sub_id'];

                                            $nwqry = mysqli_query($con,"SELECT * FROM prj_valuation WHERE project_id = $prid AND subprj_id = $sbid AND status = '1' ");

                                            $ftchnew = mysqli_fetch_object($nwqry); 

                                        }else{
                                            $idnew = $_GET['id'];

                                            $nwqry = mysqli_query($con,"SELECT * FROM prj_valuation WHERE id = $idnew AND status = '1' ");

                                            $ftchnew = mysqli_fetch_object($nwqry);
                                        }

                                        ?>

                                        <input type="hidden" name="main_cmsn_cost" id="main_cmsn_cost" value="<?php if(isset($ftchnew->comission_vlu)){ echo $ftchnew->comission_vlu;}else{echo "0";} ?>">

                                        <input type="hidden" name="main_trial_cost" id="main_trial_cost" value="<?php if(isset($ftchnew->trial_basic)){ echo $ftchnew->trial_basic;}else{echo "0";} ?>">

                                        <div style="margin-top: 70px;">

                                            <div class="fieldnew">

                                                <?php if(!isset($_GET['id'])){ ?>

                                                <div class="col-lg-12">

                                                    <div class="col-lg-2">

                                                        <div class="form-group">

                                                            <label for="lpp">BMS</label>

                                                            <select class="form-control bmwmat" name="bms_work[]" id="bms_work" data-id="1"  required>

                                                                <option value="">Select BMS</option>

                                                                <?php 

                                                                    $pide = $_GET['prj_id'];

                                                                    $spid = $_GET['sub_id'];

                                                                    $que = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_work_mstr` y WHERE x.`project_id` = $pide AND x.`unique_id` = y.`unique_id` AND FIND_IN_SET('$spid',x.`sproject_id`) ");

                                                                    $work_num=mysqli_num_rows($que);

                                                                    while($row = mysqli_fetch_object($que)){

                                                                        echo "<option value='" . $row->id ."'>" . $row->bms_work."</option>";

                                                                    }

                                                                ?>

                                                            </select>

                                                        </div>

                                                    </div>

                                                    

                                                    <div class="col-lg-2">

                                                        <div class="form-group">

                                                            <label>Comissioning Value</label>

                                                            <input type="text" name="work_vlu[]" id="work_vlu" placeholder="Enter Value" class="form-control"   onKeyPress="return isNumberKey(event)">

                                                        </div>

                                                    </div>

                                                    

                                                    <div class="col-lg-2">

                                                        <div class="form-group">

                                                            <label>GST %</label>

                                                            <!-- <select class="form-control" name="comission_gst[]" id="comission_gst" required>

                                                                <?php if(isset($_GET['id'])){ echo "<option value='" . $row->comission_gst ."'>" . $row->comission_gst."</option>";}?>

                                                                <option value="">Select GST %</option>

                                                                <option value="5">5%</option>

                                                                <option value="12">12%</option>

                                                                <option value="18">18%</option>

                                                                <option value="28">28%</option>

                                                            </select> -->
                                                              <input type="text" name="comission_gst[]" id="comission_gst"   placeholder="Enter Value" class="form-control "   required> 

                                                        </div>

                                                    </div>

                                                    <div class="col-lg-2">

                                                        <div class="form-group">

                                                            <label>Basic Value</label>

                                                            <input type="text" class="form-control" name="comission_basic[]" id="comission_basic" value="<?php if(isset($_GET['id'])) { echo $row->comission_basic; } ?>" placeholder="Basic Value" autocomplete='off'  onKeyPress="return isNumberKey(event)" >

                                                        </div>

                                                    </div>

                                                    <div class="col-lg-2">

                                                        <div class="form-group">

                                                            <label>GST Value</label>

                                                            <input type="text" class="form-control" name="comission_gst_val[]" id="comission_gst_val" value="<?php if(isset($_GET['id'])) { echo $row->comission_gst_val; } ?>" placeholder="GST Value" autocomplete='off'  onKeyPress="return isNumberKey(event)" >

                                                        </div>

                                                    </div>

                                                    <button id="addrem1" class="btn btn-xs btn-primary adds1" style="margin-top: 25px;">+</button>

                                                </div>

                                                 <div id="wrk_billname1">

                                                    </div>



                                            <?php } ?>



                                            <?php if(isset($_GET['id'])){ ?>

                                                    <button id="addrem" class="btn btn-xs btn-primary adds1" style="margin-top: 25px;">+</button>



                                                    <?php

                                                        $uni_id = $_GET['id'];

                                                        $plan_add1 = mysqli_query($con, "SELECT z.`work_prcnt`, z.`work_vlu`, z.`trial_vlu`, z.`comission_gst`, z.`comission_basic`, z.`comission_gst_val`, a.`bms_work`,a.`id` FROM `prj_valuation` x, `prj_bms_valuation` y, `prj_bms_work_valuation` z, `prj_bms_work_mstr` a WHERE x.`id` = $uni_id AND x.`project_id` = y.`project_id` AND x.`subprj_id` = y.`subprj_id` AND y.`unique_id` = z.`unique_id` AND z.`bms_work_id` = a.`id` AND y.`status` = '1' AND  y.`unique_id`='$ftchnew->unique_id' ");

                                                        $dl = 1;

                                                        $cntplan1 = mysqli_num_rows($plan_add1);

                                                        }



                                                        if (isset($_GET['id'])){for ($i=0; $i<$cntplan1; $i++) {

                                                            $fetchplan1 = mysqli_fetch_object($plan_add1); 

                                                    ?>



                                                    <script>

                                                        $(document).ready(function(){



                                                            $('#work_prcnt<?php echo $i; ?>').keyup(function(){

                                                                var prcnt = $(this).val();

                                                                var main_cmsn_cost = $("#main_cmsn_cost").val();

                                                                var main_trial_cost = $("#main_trial_cost").val();



                                                                var cmsn_cst = ((prcnt*main_cmsn_cost)/100).toFixed(2);

                                                                var trl_cst = ((prcnt*main_trial_cost)/100).toFixed(2);



                                                                $("#work_vlu<?php echo $i; ?>").val(cmsn_cst);

                                                                $("#trial_vlu<?php echo $i; ?>").val(trl_cst);

                                                            });



                                                            $('#comission_gst<?php echo $i; ?>').change(function(){

                                                                var dataId=$(this).attr('data-id');

                                                                var gst = parseFloat($(this).val());

                                                                var mnvlu = parseFloat($('#work_vlu'+dataId).val());

                                                                //var dve = +100 + +gst;

                                                                //var gstvlu = ((gst*mnvlu)/dve).toFixed(2);

                                                                var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);

                                                                



                                                                var bsc = (mnvlu-gstvlu).toFixed(2);

                                                                $('#comission_basic'+dataId).val(gstvlu);

                                                                $('#comission_gst_val'+dataId).val(bsc);

                                                            });

                                                            $('#work_vlu<?php echo $i; ?>').keyup(function(){

                                                                var dataId=$(this).attr('data-id');

                                                                var gst = parseFloat($('#comission_gst'+dataId).val());

                                                                var mnvlu = parseFloat($(this).val());

                                                                //var dve = +100 + +gst;

                                                                //var gstvlu = ((gst*mnvlu)/dve).toFixed(2);

                                                                var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);

                                                                //alert(gstvlu);

                                                                



                                                                var bsc = (mnvlu-gstvlu).toFixed(2);

                                                                $('#comission_basic'+dataId).val(gstvlu);

                                                                $('#comission_gst_val'+dataId).val(bsc);

                                                            });

                                                        });

                                                    </script>



                                                    <div class="col-lg-12 append1">

                                                        <div class="col-lg-2">

                                                            <div class="form-group">

                                                                <label for="bms_work">BMS</label>

                                                                <select name="bms_work[]" id="bms_work<?php echo $i; ?>" class="form-control" data-id="<?php echo $i; ?>" required>

                                                                    <?php

                                                                    if(isset($_GET['id'])) { // Only for Update Purpose



                                                                    echo '<option value="'. $fetchplan1->id . '">' . $fetchplan1->bms_work .'</option>';

                                                                    }

                                                                    ?>

                                                                    <option value="">--------</option>

                                                                    <?php 

                                                                    $ide = $_GET['id'];

                                                                    $que = mysqli_query($con,"SELECT z.* FROM `prj_manpower_tow` x, `prj_valuation` y, `prj_bms_work_mstr` z WHERE y.`id` = $ide AND x.`project_id` = y.`project_id` AND x.`unique_id` = z.`unique_id` AND FIND_IN_SET(y.`subprj_id`,x.`sproject_id`) ");

                                                                    $work_num=mysqli_num_rows($que);

                                                                    while ($row = mysqli_fetch_object($que)) { ?>

                                                                        <?php echo "<option value='" . $row->id ."'>" . $row->bms_work."</option>";

                                                                    } ?>

                                                                </select>

                                                            </div>

                                                        </div>



                                                       

                                                        <div class="col-lg-2">

                                                            <div class="form-group">

                                                                <label for="work_vlu">Comissioning Value</label>

                                                                <input type="text" name="work_vlu[]" id="work_vlu<?php echo $i; ?>" class="form-control" placeholder="in days" value="<?php echo $fetchplan1->work_vlu; ?>" data-id="<?php echo $i; ?>"  onKeyPress="return isNumberKey(event)">

                                                            </div>

                                                        </div>

                                                        

                                                        <div class="col-lg-2">

                                                            <div class="form-group">

                                                                <label>GST %</label>

                                                                <!-- <select class="form-control" name="comission_gst[]" id="comission_gst<?php echo $i; ?>" data-id="<?php echo $i; ?>" required>

                                                                    <?php //if(isset($_GET['id'])){ echo "<option value='" . $fetchplan1->comission_gst ."'>" . $fetchplan1->comission_gst."</option>";}?>

                                                                    <option value="">Select GST %</option>

                                                                    <option value="5">5%</option>

                                                                    <option value="12">12%</option>

                                                                    <option value="18">18%</option>

                                                                    <option value="28">28%</option>

                                                                </select> -->
                                                                <input type="text" name="comission_gst[]" id="comission_gst<?php echo $i; ?>"   placeholder="Enter Value" class="form-control " value="<?php echo $fetchplan1->comission_gst;?>"  data-id="<?php echo $i; ?>"  required> 

                                                            </div>

                                                        </div>

                                                        <div class="col-lg-2">

                                                            <div class="form-group">

                                                                <label>Basic Value</label>

                                                                <input type="text" class="form-control" name="comission_basic[]" id="comission_basic<?php echo $i; ?>" value="<?php if(isset($_GET['id'])) { echo $fetchplan1->comission_basic; } ?>" placeholder="Basic Value" autocomplete='off'  onKeyPress="return isNumberKey(event)" >

                                                            </div>

                                                        </div>

                                                        <div class="col-lg-2">

                                                            <div class="form-group">

                                                                <label>GST Value</label>

                                                                <input type="text" class="form-control" name="comission_gst_val[]" id="comission_gst_val<?php echo $i; ?>" value="<?php if(isset($_GET['id'])) { echo $fetchplan1->comission_gst_val; } ?>" placeholder="GST Value" autocomplete='off'  onKeyPress="return isNumberKey(event)" >

                                                            </div>

                                                        </div>

                                                         <button type="button" id="billing" class="btn btn-xs btn-info" style="margin-top: 25px;" onclick="return getwrk_billname(<?php echo $fetchplan1->id;?>,<?php echo $i; ?>)">View Billing</button>



                                                        <?php if($dl>1) { ?>

                                                            <!-- <button id="remove_field1" class="btn btn-xs btn-danger remove_field1" style="margin-top: 25px;">X</button> -->

                                                        <?php } ?>

                                                    </div>

                                                    <div id="wrk_billname<?php echo $i; ?>">

                                                    </div>



                                                    <script type="text/javascript">

                                                         $("#bms_work<?php echo $i; ?>").change(function() { 

                                                            var wrk_id = $(this).val();

                                                            var str=$(this).data('id');

                                                            if(wrk_id != "") {

                                                              $.ajax({

                                                                url:"get_billing_name_dtls.php",

                                                                data:{wrk_id:wrk_id,type:1},

                                                                type:'POST',

                                                                success:function(response) {

                                                                  var resp = $.trim(response);

                                                                  $("#wrk_billname"+str).html(resp);

                                                                }

                                                              });

                                                            } else {

                                                              $("#wrk_billname"+str).html("");

                                                            }

                                                          });

                                                    </script>

                                                <?php $dl++; } } ?>

                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-lg-12" style="margin-top: 20px;">
                                        <div class="form-group">
                                            <textarea name="comments" id="comments" placeholder="Comments" style="text-align:center;" class="form-control"><?php if(isset($_GET['id'])){ 
                                                $get_cmt = mysqli_query($con,"SELECT comments FROM `prj_valuation` WHERE `id`='$id' ");
                                                $row = mysqli_fetch_object($get_cmt); 
                                                echo $row->comments; }else{ echo ''; } ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12" style="margin-top: 20px;">
                                        <div class="form-group">
                                            <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upvaluation"; } else { echo "valuation" ;} ?>" id="valuation" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float: right;">
                                        </div>
                                    </div>
                                </fieldset>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.row -->
        </section>
    </div>
    <!-- /#page-wrapper -->

<?php require_once('../../../new_footer.php'); ?>

        



<?php

    if(isset($_GET['prj_id'])){

        $pide = $_GET['prj_id'];

        $spjd = $_GET['sub_id'];

        $que = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`project_id` = $pide AND x.`unique_id` = y.`unique_id` AND FIND_IN_SET('$spjd',x.`sproject_id`) ");

    }else{

        $ide = $_GET['id'];

        $que = mysqli_query($con,"SELECT z.* FROM `prj_manpower_tow` x, `prj_valuation` y, `prj_bms_supply_mstr` z WHERE y.`id` = $ide AND x.`project_id` = y.`project_id` AND x.`unique_id` = z.`unique_id` AND FIND_IN_SET(y.`subprj_id`,x.`sproject_id`) ");  

    } 

?>

<script>

    $(document).ready(function() {

    var max_fields      = <?php echo isset($supp_num)?$supp_num:50; ?>; //Maximum input boxes allowed

    var wrapper         = $(".fieldapp"); //Fields wrapper

    var add_button      = $(".adds"); //Add button ID

   

    var x = 1; //initlal text box count

    var y = 1000;

    

    $(add_button).click(function(e){ //on add input button click

        e.preventDefault();

        if(x < max_fields){ //max input box allowed

            x++; //text box increment

            

           $(wrapper).append('<div class="col-lg-12 append"><div class="col-lg-2"><div class="form-group"><select class="form-control bmsmat" name="bms_supply[]" id="bms_supply'+y+'" data-id="'+y+'" required><option value="">Select BMS</option><?php while($row = mysqli_fetch_object($que)){ echo '<option value="' . $row->id .'">' . $row->bms_supply.'</option>'; }?></select></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="supply_vlu[]" id="supply_vlu'+y+'" placeholder="Enter Value" class="form-control" data-id="'+y+'" onKeyPress="return isNumberKey(event)" ></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="supply_gst[]" id="supply_gst'+y+'" data-id="'+y+'" onkeyup="getas()"  placeholder="Enter GST%" class="form-control "   required></div></div><div class="col-lg-2"><div class="form-group"><input type="text" class="form-control " name="supply_basic[]" id="supply_basic'+y+'" placeholder="Basic Value" autocomplete="off" onKeyPress="return isNumberKey(event)" ></div></div><div class="col-lg-2" ><div class="form-group"><input type="text" class="form-control " name="supply_gst_val[]" id="supply_gst_val'+y+'" placeholder="GST Value" autocomplete="off" onKeyPress="return isNumberKey(event)"></div></div><button id="remove_field" class="btn btn-danger btn-xs remove_field" style="margin-top:5px;">X</button></div><div id="supp_billname'+y+'"></div>'); //add input box

          

        }else{

            alert('Maximum '+max_fields+' groups are allowed.');

        }

//setBMSvalue();

        

    $('#supply_prcnt'+y).keyup(function(){

        var dataId = $(this).attr("data-id");

            //alert(dataId);

            var prcnt = $(this).val();

            if(prcnt != 0){

                var main_supply_cost = $("#supply_cost_vlu").val();

                //var gt = y-2;

                //alert(y);

                //alert(gt);

                var suply_cst = ((prcnt*main_supply_cost)/100).toFixed(2);

                $("#supply_vlu"+dataId).val(suply_cst);



                var z = y-1;

                //var dataId = $('#supply_gst'+y).attr("data-id");

                var gst = parseFloat($('#supply_gst'+z).val());

                //var g = y-1;

                var mnvlu = parseFloat($('#supply_vlu'+z).val());

                //var gstvlu = ((gst*mnvlu)/100).toFixed(2);

                var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);

                

                var bsc = (mnvlu-gstvlu).toFixed(2);

                $('#supply_basic'+z).val(gstvlu);

                $('#supply_gst_val'+z).val(bsc);

            }else{

                //var gt = y-2;

                $("#supply_vlu"+dataId).val(0);

                $("#supply_basic"+dataId).val(0);

                $("#supply_gst_val"+dataId).val(0);

                $("#supply_gst"+dataId).val('');   

            }



            var spr = $("#supply_gst"+z).val();

            if(spr == ''){

                $('#supply_basic'+z).val(0);

                $('#supply_gst_val'+z).val(0);

            }

            

        });

         

        $('#supply_gst'+y).change(function(){

            var dataId = $(this).attr("data-id");

            var gst = parseFloat($(this).val());

            //var g = y-1;

            var mnvlu = parseFloat($('#supply_vlu'+dataId).val());

            //var gstvlu = ((gst*mnvlu)/100).toFixed(2);

            var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);

            

            var bsc = (mnvlu-gstvlu).toFixed(2);

            $('#supply_basic'+dataId).val(gstvlu);

            $('#supply_gst_val'+dataId).val(bsc);

        });

        $('#supply_vlu'+y).keyup(function(){

            var dataId = $(this).attr("data-id");

            var gst = parseFloat($('#supply_gst'+dataId).val());

            //var g = y-1;

            var mnvlu = parseFloat($('#supply_vlu'+dataId).val());

            //var gstvlu = ((gst*mnvlu)/100).toFixed(2);

            var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);

            

            var bsc = (mnvlu-gstvlu).toFixed(2);

            $('#supply_basic'+dataId).val(gstvlu);

            $('#supply_gst_val'+dataId).val(bsc);

        });



        $("#bms_supply"+y).change(function() { 
            var wrk_id = $(this).val();
            var str=$(this).data('id');
            if(wrk_id != "") {
              $.ajax({
                url:"get_billing_name_dtls.php",
                data:{wrk_id:wrk_id,type:2},
                type:'POST',
                success:function(response) {
                  var resp = $.trim(response);
                  $("#supp_billname"+str).html(resp);
                }
              });
            } else {
              $("#supp_billname"+str).html("");
            }
          });




        y++;

    });



    

   

    $(wrapper).on("click","#remove_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('.append').remove(); x--;

    });

});

    

</script>

<?php

    if(isset($_GET['prj_id'])){

        $pide = $_GET['prj_id'];

        $spjd = $_GET['sub_id'];

        $que = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_work_mstr` y WHERE x.`project_id` = $pide AND x.`unique_id` = y.`unique_id` AND FIND_IN_SET('$spjd',x.`sproject_id`) ");

    }else{

        $ide = $_GET['id'];

        $que = mysqli_query($con,"SELECT z.* FROM `prj_manpower_tow` x, `prj_valuation` y, `prj_bms_work_mstr` z WHERE y.`id` = $ide AND x.`project_id` = y.`project_id` AND x.`unique_id` = z.`unique_id` AND FIND_IN_SET(y.`subprj_id`,x.`sproject_id`) ");  

    } 

?>

<script>

    $(document).ready(function() {

    var max_fields      = <?php echo isset($work_num)?$work_num:50; ?>; //Maximum input boxes allowed

    var wrapper         = $(".fieldnew"); //Fields wrapper

    var add_button      = $(".adds1"); //Add button ID

   

    var x = 1; //initlal text box count

    var y = 6500;

    

    $(add_button).click(function(e){ //on add input button click

        e.preventDefault();

        if(x < max_fields){ //max input box allowed

            x++; //text box increment

            

           $(wrapper).append('<div class="col-lg-12 append1"><div class="col-lg-2"><div class="form-group"><select class="form-control bmwmat" name="bms_work[]" id="bms_work'+y+'" data-id="'+y+'" required><option value="">Select BMS</option><?php while($row = mysqli_fetch_object($que)){ echo '<option value="' . $row->id .'">' . $row->bms_work.'</option>'; }?> </select></div></div><div class="col-lg-2"><div class="form-group"> <input type="text" name="work_vlu[]" id="work_vlu'+y+'" placeholder="Enter Value" class="form-control" data-id="'+y+'" onKeyPress="return isNumberKey(event)"></div></div><div class="col-lg-2"><div class="form-group"><input type="text" name="comission_gst[]" id="comission_gst'+y+'" data-id="'+y+'"   placeholder="Enter GST%" class="form-control "   required></div></div><div class="col-lg-2"><div class="form-group"><input type="text" class="form-control" name="comission_basic[]" id="comission_basic'+y+'"  placeholder="Basic Value" autocomplete="off" onKeyPress="return isNumberKey(event)"></div></div><div class="col-lg-2"><div class="form-group"><input type="text"class="form-control" name="comission_gst_val[]" id="comission_gst_val'+y+'" placeholder="GST Value" autocomplete="off" onKeyPress="return isNumberKey(event)"></div></div><button id="remove_field1" class="btn btn-danger btn-xs remove_field1" style="margin-top:5px;">X</button><div id="wrk_billname'+y+'"></div>'); //add input box

          

        }else{

            alert('Maximum '+max_fields+' groups are allowed.');

        }

        //setBMWvalue();

        $('#work_prcnt'+y).keyup(function(){

            var dataId = $(this).attr("data-id");

            var prcnt = $(this).val();

            if(prcnt != 0){

                var main_cmsn_cost = $("#comission_vlu").val();

                var main_trial_cost = $("#main_trial_cost").val();

                //var ts = y-1;

                var cmsn_cst = ((prcnt*main_cmsn_cost)/100).toFixed(2);

                var trl_cst = ((prcnt*main_trial_cost)/100).toFixed(2);



                $("#work_vlu"+dataId).val(cmsn_cst);

                $("#trial_vlu"+dataId).val(trl_cst);

                var no = y-1;

                var gst = parseFloat($('#comission_gst'+no).val());

                var mnvlu = parseFloat($('#work_vlu'+no).val());

                //var gstvlu = ((gst*mnvlu)/100).toFixed(2);

                var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);

        

                var bsc = (mnvlu-gstvlu).toFixed(2);

                $('#comission_basic'+no).val(gstvlu);

                $('#comission_gst_val'+no).val(bsc);

            }else{

                $("#work_vlu"+dataId).val(0);

                $("#trial_vlu"+dataId).val(0);

                $("#comission_basic"+dataId).val(0);

                $("#comission_gst_val"+dataId).val(0);

                $("#comission_gst"+dataId).val('');

            }



            var cpr = $("#comission_gst"+no).val();

            //alert(cpr);

            if(cpr == ''){

                //var no = y-1;

                $('#comission_basic'+no).val(0);

                $('#comission_gst_val'+no).val(0);

            }

        });



        $('#comission_gst'+y).change(function(){

            var dataId = $(this).attr("data-id");

            var gst = parseFloat($(this).val());

            //var no = y-1;

            var mnvlu = parseFloat($('#work_vlu'+dataId).val());

            //var gstvlu = ((gst*mnvlu)/100).toFixed(2);

            var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);

        

            var bsc = (mnvlu-gstvlu).toFixed(2);

            $('#comission_basic'+dataId).val(gstvlu);

            $('#comission_gst_val'+dataId).val(bsc);

        });

        $('#work_vlu'+y).keyup(function(){

            var dataId = $(this).attr("data-id");

            var gst = parseFloat($('#comission_gst'+dataId).val());

            //var no = y-1;

            var mnvlu = parseFloat($(this).val());

            //var gstvlu = ((gst*mnvlu)/100).toFixed(2);

            var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);

        

            var bsc = (mnvlu-gstvlu).toFixed(2);

            $('#comission_basic'+dataId).val(gstvlu);

            $('#comission_gst_val'+dataId).val(bsc);

        });



  $("#bms_work"+y).change(function() { 

        var wrk_id = $(this).val();

         var str=$(this).data('id');
         
        if(wrk_id != "") {
          $.ajax({
            url:"get_billing_name_dtls.php",
            data:{wrk_id:wrk_id,type:1},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#wrk_billname"+str).html(resp);
            }
          });
        } else {
          $("#wrk_billname"+str).html("");
        }
      });



        y++;

    });

   

    $(wrapper).on("click","#remove_field1", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('.append1').remove(); x--;

    });



    $("#bms_work").change(function() { 

        var wrk_id = $(this).val();

        var str=$(this).data('id');

        if(wrk_id != "") {

          $.ajax({

            url:"get_billing_name_dtls.php",

            data:{wrk_id:wrk_id,type:1},

            type:'POST',

            success:function(response) {

              var resp = $.trim(response);

              $("#wrk_billname"+str).html(resp);

            }

          });

        } else {

          $("#wrk_billname"+str).html("");

        }

      });

     $("#bms_supply").change(function() { 

        var wrk_id = $(this).val();

        var str=$(this).data('id');

        if(wrk_id != "") {

          $.ajax({

            url:"get_billing_name_dtls.php",

            data:{wrk_id:wrk_id,type:2},

            type:'POST',

            success:function(response) {

              var resp = $.trim(response);

              $("#supp_billname"+str).html(resp);

            }

          });

        } else {

          $("#supp_billname"+str).html("");

        }

      });

});

    



function getwrk_billname(wrk_id,str)

{

        if(wrk_id != "") {

          $.ajax({

            url:"get_billing_name_dtls.php",

            data:{wrk_id:wrk_id,type:1},

            type:'POST',

            success:function(response) {

              var resp = $.trim(response);

              $("#wrk_billname"+str).html(resp);

            }

          });

        } else {

          $("#wrk_billname"+str).html("");

        }

}

function getsupp_billname(wrk_id,str)

{

        if(wrk_id != "") {

          $.ajax({

            url:"get_billing_name_dtls.php",

            data:{wrk_id:wrk_id,type:2},

            type:'POST',

            success:function(response) {

              var resp = $.trim(response);

              $("#supp_billname"+str).html(resp);

            }

          });

        } else {

          $("#supp_billname"+str).html("");

        }

}

</script>

<script>

    function setBMSvalue()

 {

  





    $('select[name="bms_supply[]"]').change(function() {

      //alert('hi');

      var used = new Set;

      $('.bmsmat').each(function () {

        var reset = false;

        $('option', this).each(function () {

          var hide = used.has($(this).text());

          if (hide && $(this).is(':selected')) reset = true;

          $(this).prop('hidden', hide);

        });

        if (reset) $('option:not([hidden]):first', this).prop('selected', true);  

        if($('option:selected', this).text()!='Select BMS'){

        used.add($('option:selected', this).text());

          }

      });

    }).trigger('change'); // run at load

  }

     function setBMWvalue()

 {

  





    $('select[name="bms_work[]"]').change(function() {

      //alert('hi');

      var used = new Set;

      $('.bmwmat').each(function () {

        var reset = false;

        $('option', this).each(function () {

          var hide = used.has($(this).text());

          if (hide && $(this).is(':selected')) reset = true;

          $(this).prop('hidden', hide);

        });

        if (reset) $('option:not([hidden]):first', this).prop('selected', true);  

        if($('option:selected', this).text()!='Select BMS'){

        used.add($('option:selected', this).text());

          }

      });

    }).trigger('change'); // run at load

  }

            $(document).ready(function(){

                $('#supply_prcnt').keyup(function(){

                    var prcnt = $(this).val();

                    if(prcnt != 0){

                        var main_supply_cost = $("#supply_cost_vlu").val();

                        var suply_cst = ((prcnt*main_supply_cost)/100);

                        $("#supply_vlu").val(suply_cst);

                        var gst = parseFloat($("#supply_gst").val());

                        var mnvlu = parseFloat($('#supply_vlu').val());

                        //alert(mnvlu);

                        //alert(100+gst);

                        var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);

                       

                        var bsc = (mnvlu-gstvlu).toFixed(2);

                        $('#supply_basic').val(gstvlu);

                        $('#supply_gst_val').val(bsc);

                    }else{

                        $("#supply_vlu").val(0);

                        $("#supply_basic").val(0);

                        $("#supply_gst_val").val(0);

                        $("#supply_gst").val('');   

                    }

                });



                $('#supply_gst').change(function(){

                    var gst = parseFloat($(this).val());

                    var mnvlu = parseFloat($('#supply_vlu').val());

                    //alert(mnvlu);

                    var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);

                    

                    var bsc = (mnvlu-gstvlu).toFixed(2);

                    $('#supply_basic').val(gstvlu);

                    $('#supply_gst_val').val(bsc);

                });

                 $('#supply_vlu').keyup(function(){

                    var gst = parseFloat($('#supply_gst').val());

                    var mnvlu = parseFloat($('#supply_vlu').val());

                    //alert(mnvlu);

                    var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);

                    

                    var bsc = (mnvlu-gstvlu).toFixed(2);

                    $('#supply_basic').val(gstvlu);

                    $('#supply_gst_val').val(bsc);

                });



                $('#work_prcnt').keyup(function(){

                    var prcnt = $(this).val();

                    if(prcnt != 0){

                        var main_cmsn_cost = $("#comission_vlu").val();

                        var main_trial_cost = $("#trial_vlu").val();

                        var cmsn_cst = ((prcnt*main_cmsn_cost)/100).toFixed(2);

                        var trl_cst = ((prcnt*main_trial_cost)/100).toFixed(2);



                        $("#work_vlu").val(cmsn_cst);

                        $("#trial_vlu").val(trl_cst);



                        var gst = parseFloat($("#comission_gst").val());

                        var mnvlu = parseFloat($('#work_vlu').val());

                        //var gstvlu = ((gst*mnvlu)/100).toFixed(2);

                        var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);

                        

                        var bsc = (mnvlu-gstvlu).toFixed(2);

                        $('#comission_basic').val(gstvlu);

                        $('#comission_gst_val').val(bsc);

                    }else{

                        $("#work_vlu").val(0);

                        $("#trial_vlu").val(0);

                        $('#comission_gst_val').val(0);

                        $('#comission_basic').val(0);

                        $('#comission_gst').val('');

                    }

                });



                $('#comission_gst').change(function(){

                    var gst = parseFloat($(this).val());

                    var mnvlu = parseFloat($('#work_vlu').val());

                    //var gstvlu = ((gst*mnvlu)/100).toFixed(2);

                    var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);

                    

                    var bsc = (mnvlu-gstvlu).toFixed(2);

                    $('#comission_basic').val(gstvlu);

                    $('#comission_gst_val').val(bsc);

                });

                $('#work_vlu').keyup(function(){

                    var gst = parseFloat($('#comission_gst').val());

                    var mnvlu = parseFloat($('#work_vlu').val());

                    //var gstvlu = ((gst*mnvlu)/100).toFixed(2);

                    var gstvlu = ((mnvlu*100)/(100+gst)).toFixed(2);

                    

                    var bsc = (mnvlu-gstvlu).toFixed(2);

                    $('#comission_basic').val(gstvlu);

                    $('#comission_gst_val').val(bsc);

                });

            });



             function ValidateNumberOnly()

            {

            if ((event.keyCode < 48 || event.keyCode > 57)) 

            {

               event.returnValue = false;

            }

            }

            

            function isNumberKey(evt)

               {

                  var charCode = (evt.which) ? evt.which : evt.keyCode;

                  if (charCode != 46 && charCode > 31 

                    && (charCode < 48 || charCode > 57))

                     return false;



                  return true;

               }

        </script>

   