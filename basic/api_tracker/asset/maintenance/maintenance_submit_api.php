<?php
require_once('index.php');
date_default_timezone_set("Asia/Kolkata");
// Report all PHP errors
//error_reporting(E_ALL);

// Force display of errors to the screen
/*ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
*/
//**********************************

$itemsbmt = $input_files->tsksbmt;
if (isset($itemsbmt)) {
     $asset_no = mysqli_real_escape_string($con, $input_files->aname);
      $qu = "SELECT id FROM aset_req_details ORDER BY id DESC LIMIT 1";
      $qu_con = mysqli_query($con, $qu);
      $fetch_ser = mysqli_fetch_object($qu_con);
      $ser_id = $fetch_ser->id + 1;
      $string = "ASTRM00";
      $auto_ser = $string . $ser_id;
      $req_by = $input_files->emp_id;
      $total_cost = mysqli_real_escape_string($con, $input_files->estimated_cost);
      $created = date('Y-m-d');
      $created_on = date('Y-m-d H:i:s');
      $ip_addrs    = $_SERVER['REMOTE_ADDR'];
      $query_opsp = mysqli_query($con, "SELECT x.ref_id,y.id,x.org_nm,x.prj_id,x.subprj_id FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id WHERE x.ref_id = 0 AND y.id = '$req_by' UNION (SELECT x.ref_id,y.id,x.org_nm,x.prj_id,x.subprj_id FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id WHERE x.ref_id <> 0 AND y.id = '$req_by')");
      //echo "SELECT x.ref_id,y.id,x.org_nm,x.prj_id,x.subprj_id FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id WHERE x.ref_id = 0 AND y.id = '$req_by' UNION (SELECT x.ref_id,y.id,x.org_nm,x.prj_id,x.subprj_id FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id WHERE x.ref_id <> 0 AND y.id = '$req_by'";
      $fetch_query = mysqli_fetch_object($query_opsp);
      $org = $fetch_query->org_nm;
      $prj = $fetch_query->prj_id;
      $sub_prj = $fetch_query->subprj_id;

      mysqli_begin_transaction($con);
      try {
         $sql3 =  "INSERT INTO `aset_req_details`(`asset_id`, `asset_req_no`, `req_by`,`organization`,`project`,`sub_project`, `total_amount`, `date`, `status`, `appr_status`, `maintenance_status`, `stage_no`, `created_on`) VALUES ('$asset_no', '$auto_ser','$req_by', '$org', '$prj', '$sub_prj', '$total_cost', '$created', '1','0','0','0','$created_on')";

         $sql4 = mysqli_query($con, $sql3);
         $req_id = mysqli_insert_id($con);
         if (!$sql4) {
            throw new Exception("Error inserting into aset_req_details: " . mysqli_error($con));
         }

         $msg = mysqli_real_escape_string($con, $input_files->message_level);
         $created_on = date('Y-m-d H:i:s');

         $sql10 = "INSERT INTO `aset_main_acceptance`(`maintenance_req_id`, `attachment`, `total_amount`, `status`, `accept_status`, `status_remark`, `message`, `created_by`, 
         `created_on`,`ip_addrs`) VALUES ('$req_id','','','1','0','Maintenance Request Not Yet Started','$msg','$req_by','$created_on','$ip_addrs')";

         $sql11 = mysqli_query($con, $sql10);
         if (!$sql11) {
            throw new Exception("Error inserting into aset_main_acceptance: " . mysqli_error($con));
         }

         $mess_age =  "INSERT INTO aset_req_msg (`req_id`, `message`, `message_by`, `created_on`, `status`) VALUES ('$req_id','$msg', '$req_by','$created_on', '1')";
         $result2 = mysqli_query($con, $mess_age);
         if (!$result2) {
            throw new Exception("Error inserting into aset_req_msg: " . mysqli_error($con));
         }

         //$req_to = $_POST['forto'];
         $created_on = date('Y-m-d H:i:s');
         //$itemmsg      = $_POST['itemmsg'];
         $sql8 = "INSERT INTO `aset_req_to`(`req_id`, `req_by`, `req_to`, `date`, `status`, `app_status`, `stage_no`, `stage_remark`, `message`, `group_id`, `ip_addrs`) VALUES ('$req_id', '$req_by','0', '$created_on','1','0','0','Raised Data','$msg','1','$ip_addrs')";

         $sql9 = mysqli_query($con, $sql8);
         if (!$sql9) {
            throw new Exception("Error inserting into aset_req_to: " . mysqli_error($con));
         }
   
         for ($i = 0; $i < count($input_files->changes_required); $i++) {
    $change_item = $input_files->changes_required[$i];
    $feild_name = mysqli_real_escape_string($con, $change_item->change);
    $amount = mysqli_real_escape_string($con, $change_item->amount);

    if ($feild_name != "" && $amount != "") {
        $created_on = date('Y-m-d');
        $sql5 = "INSERT INTO aset_feild_entry_maintain (`aset_id`,`feild_name`, `amount`, `date`) 
                 VALUES ('$req_id', '$feild_name','$amount', '$created_on')";
        $sql6 = mysqli_query($con, $sql5);
        if (!$sql6) {
            throw new Exception("Error inserting into aset_feild_entry_maintain: " . mysqli_error($con));
        }
    

               // Commit transaction
               mysqli_commit($con);
               $created_on = date('Y-m-d H:i:s');
               $page_url = "asset/asset_panel/maintenance/maintenance_list.php";
               $menuid = getMenuById($con, $page_url);
               $sessionid      = $input_files->emp_id;
               $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid. "";
               $efqcr = mysqli_query($con, $eqcr);
               $egqcr = mysqli_fetch_object($efqcr);
               $created_by = $egqcr->fullname;

               $stage_no = 0;
               $status = 0;
               $deptid = getdeptid($con, $sessionid);
               $reciever = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '');
               $last_id = mysqli_insert_id($con);

               $notificationmsg = "In Maintenance Request with asset no. " . $asset_no . " is raised by " . $req_by . " with amount " . $total_cost . " waiting for 1st stage approval.";

               // sendWfnotification($con, $notificationmsg, $last_id, "Maintenance Request", '', '',$reciever,"asset/asset_panel/maintenance_appr.php", $sessionid);

               saveNotice($con, $req_id, "Maintenance Request", '', "asset/asset_panel/maintenance_new/maintenance_view.php?id=" . $req_id . "&a_id=" . $asset_no . "", '', $notificationmsg, $reciever, $sessionid, $created_on);

               //=========Activity Log============
               /*$module = "Assets";
               $sub_module = "Maintenance Request New";
               $sts_dtls = "Raised Data"; // put action status details
               $module_dtls = "asset/asset_panel/maintenance_new/maintenance_view.php?id=" . $req_id;
               storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_addrs, $sessionid, '', '');*/

               $result=["status"=>"200","message"=>"Maintenance Requested Submmited Successfully."];
            }
         }
         // }

        /* if (isset($input_files->oil_change)) {
            $oil_change = mysqli_real_escape_string($con, $input_files->oil_change);
            if (isset($oil_change) != '') {
               $reading_km = mysqli_real_escape_string($con, $input_files->present_r_km);
               $amount_km = mysqli_real_escape_string($con, $input_files->amount_oil);
               $reading_dt = mysqli_real_escape_string($con, $input_files->present_r_dt);
               $amount_dt = mysqli_real_escape_string($con, $input_files->amount_oil_dt);
               $created_on = date('Y-m-d');

               $sql =  "INSERT INTO aset_maintainance_req (`asset_id`,`change_type`, `reading_km`,`amount_km`,`reading_dt`,`amount_dt`,`current_date`) VALUES ('$req_id', '$oil_change','$reading_km' , '$amount_km', '$reading_dt', '$amount_dt', '$created_on')";

               $sql2 = mysqli_query($con, $sql);
               if (!$sql2) {
                  throw new Exception("Error inserting into aset_maintainance_req: " . mysqli_error($con));
               }
            }
         }
         if (isset($input_files->tyre_change)) {
            $tyre_change = mysqli_real_escape_string($con, $input_files->tyre_change);
            $reading_km = mysqli_real_escape_string($con, $input_files->present_r_km_tyre);
            $amount_km = mysqli_real_escape_string($con, $input_files->amount_tyre);
            $reading_dt = mysqli_real_escape_string($con, $input_files->present_r_dt_tyre);
            $amount_dt = mysqli_real_escape_string($con, $input_files->amount_tyre_dt);
            $sql1 =  "INSERT INTO aset_maintainance_req (`asset_id`,`change_type`, `reading_km`,`amount_km`,`reading_dt`,`amount_dt`,`current_date`) VALUES ('$req_id', '$tyre_change','$reading_km' , '$amount_km', '$reading_dt', '$amount_dt', '$created_on')";
            $sql3 = mysqli_query($con, $sql1);
            if (!$sql3) {
               throw new Exception("Error inserting into aset_maintainance_req: " . mysqli_error($con));
            }
         }*/
      } catch (Exception $e) {
         // Rollback transaction on error
         mysqli_rollback($con);
         echo "Failed to execute queries: " . $e->getMessage();
         exit;
      }
   $result=["status"=>"200","message"=>"Maintenance Submmited Successfully."];
         echo json_encode($result);
}

?>