<?php 
      require_once('../auth.php');
      require_once('../config.php');
      include_once('../approvalmatrixfunction.php');
      require_once('../new_header.php');
 ?> 
  <?php
    //FOR COUNTING.....
    $lo_type = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'all';
    $sessionid =$_SESSION['ERP_SESS_ID'];

    //FOR ALL menu COUNTING.....
    if(isset($_GET['lo_type']) && ($_GET['lo_type'] === 'all' || $_GET['lo_type'] === 'all_approve' || $_GET['lo_type'] === 'all_pending' || $_GET['lo_type'] === 'all_hold' || $_GET['lo_type'] === 'all_recheck' || $_GET['lo_type'] === 'all_reject')){

       $all= mysqli_query($con, "SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, total.total_count FROM raise_format_control x JOIN (SELECT r1.format_name, CASE WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id ELSE r_latest.id END AS chosen_id FROM (SELECT format_name, MAX(id) AS latest_id FROM raise_format_control GROUP BY format_name) r1 JOIN raise_format_control r_latest ON r1.latest_id = r_latest.id LEFT JOIN (SELECT format_name, MAX(id) AS id FROM raise_format_control WHERE app_status = 1 GROUP BY format_name) r1_alt ON r1_alt.format_name = r1.format_name AND r1_alt.id < r1.latest_id) ids ON x.id = ids.chosen_id LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' GROUP BY x.id ORDER BY x.`id` DESC");
       $all_approve= mysqli_query($con, "SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, total.total_count FROM raise_format_control x JOIN (SELECT r1.format_name, CASE WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id ELSE r_latest.id END AS chosen_id FROM (SELECT format_name, MAX(id) AS latest_id FROM raise_format_control GROUP BY format_name) r1 JOIN raise_format_control r_latest ON r1.latest_id = r_latest.id LEFT JOIN (SELECT format_name, MAX(id) AS id FROM raise_format_control WHERE app_status = 1 GROUP BY format_name) r1_alt ON r1_alt.format_name = r1.format_name AND r1_alt.id < r1.latest_id) ids ON x.id = ids.chosen_id LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' AND x.`app_status`='1' GROUP BY x.id ORDER BY x.`id` DESC");
       $all_pending= mysqli_query($con, "SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, total.total_count FROM raise_format_control x JOIN (SELECT r1.format_name, CASE WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id ELSE r_latest.id END AS chosen_id FROM (SELECT format_name, MAX(id) AS latest_id FROM raise_format_control GROUP BY format_name) r1 JOIN raise_format_control r_latest ON r1.latest_id = r_latest.id LEFT JOIN (SELECT format_name, MAX(id) AS id FROM raise_format_control WHERE app_status = 1 GROUP BY format_name) r1_alt ON r1_alt.format_name = r1.format_name AND r1_alt.id < r1.latest_id) ids ON x.id = ids.chosen_id LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' AND x.`app_status` IN ( '0','2') GROUP BY x.id ORDER BY x.`id` DESC");
       $all_recheck= mysqli_query($con, "SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, total.total_count FROM raise_format_control x JOIN (SELECT r1.format_name, CASE WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id ELSE r_latest.id END AS chosen_id FROM (SELECT format_name, MAX(id) AS latest_id FROM raise_format_control GROUP BY format_name) r1 JOIN raise_format_control r_latest ON r1.latest_id = r_latest.id LEFT JOIN (SELECT format_name, MAX(id) AS id FROM raise_format_control WHERE app_status = 1 GROUP BY format_name) r1_alt ON r1_alt.format_name = r1.format_name AND r1_alt.id < r1.latest_id) ids ON x.id = ids.chosen_id LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' AND x.`app_status`='3' GROUP BY x.id ORDER BY x.`id` DESC");
       $all_hold= mysqli_query($con, "SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, total.total_count FROM raise_format_control x JOIN (SELECT r1.format_name, CASE WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id ELSE r_latest.id END AS chosen_id FROM (SELECT format_name, MAX(id) AS latest_id FROM raise_format_control GROUP BY format_name) r1 JOIN raise_format_control r_latest ON r1.latest_id = r_latest.id LEFT JOIN (SELECT format_name, MAX(id) AS id FROM raise_format_control WHERE app_status = 1 GROUP BY format_name) r1_alt ON r1_alt.format_name = r1.format_name AND r1_alt.id < r1.latest_id) ids ON x.id = ids.chosen_id LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' AND x.`app_status`='4' GROUP BY x.id ORDER BY x.`id` DESC");
       $all_reject= mysqli_query($con, "SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, total.total_count FROM raise_format_control x JOIN (SELECT r1.format_name, CASE WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id ELSE r_latest.id END AS chosen_id FROM (SELECT format_name, MAX(id) AS latest_id FROM raise_format_control GROUP BY format_name) r1 JOIN raise_format_control r_latest ON r1.latest_id = r_latest.id LEFT JOIN (SELECT format_name, MAX(id) AS id FROM raise_format_control WHERE app_status = 1 GROUP BY format_name) r1_alt ON r1_alt.format_name = r1.format_name AND r1_alt.id < r1.latest_id) ids ON x.id = ids.chosen_id LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' AND x.`app_status`='6' GROUP BY x.id ORDER BY x.`id` DESC");

       $all_total = mysqli_num_rows($all);
       $all_approved_total = mysqli_num_rows($all_approve);
       $all_pending_total = mysqli_num_rows($all_pending);
       $all_recheck_total = mysqli_num_rows($all_recheck);
       $all_hold_total = mysqli_num_rows($all_hold);
       $all_reject_total = mysqli_num_rows($all_reject);
    }

    //FOR ADD menu COUNTING.....
    if(isset($_GET['lo_type']) && ($_GET['lo_type'] === 'user_all' || $_GET['lo_type'] === 'user_approve' || $_GET['lo_type'] === 'user_pending' || $_GET['lo_type'] === 'user_hold' || $_GET['lo_type'] === 'user_recheck' || $_GET['lo_type'] === 'user_reject')){

       $user_all= mysqli_query($con, "SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, total.total_count FROM raise_format_control x JOIN (SELECT r1.format_name, CASE WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id ELSE r_latest.id END AS chosen_id FROM (SELECT format_name, MAX(id) AS latest_id FROM raise_format_control GROUP BY format_name) r1 JOIN raise_format_control r_latest ON r1.latest_id = r_latest.id LEFT JOIN (SELECT format_name, MAX(id) AS id FROM raise_format_control WHERE app_status = 1 GROUP BY format_name) r1_alt ON r1_alt.format_name = r1.format_name AND r1_alt.id < r1.latest_id) ids ON x.id = ids.chosen_id LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' AND x.created_by='$sessionid' GROUP BY x.id ORDER BY x.`id` DESC");
       $user_approve= mysqli_query($con, "SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, total.total_count FROM raise_format_control x JOIN (SELECT r1.format_name, CASE WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id ELSE r_latest.id END AS chosen_id FROM (SELECT format_name, MAX(id) AS latest_id FROM raise_format_control GROUP BY format_name) r1 JOIN raise_format_control r_latest ON r1.latest_id = r_latest.id LEFT JOIN (SELECT format_name, MAX(id) AS id FROM raise_format_control WHERE app_status = 1 GROUP BY format_name) r1_alt ON r1_alt.format_name = r1.format_name AND r1_alt.id < r1.latest_id) ids ON x.id = ids.chosen_id LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' AND x.`app_status`='1' AND x.created_by='$sessionid' GROUP BY x.id ORDER BY x.`id` DESC");
       $user_pending= mysqli_query($con, "SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, total.total_count FROM raise_format_control x JOIN (SELECT r1.format_name, CASE WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id ELSE r_latest.id END AS chosen_id FROM (SELECT format_name, MAX(id) AS latest_id FROM raise_format_control GROUP BY format_name) r1 JOIN raise_format_control r_latest ON r1.latest_id = r_latest.id LEFT JOIN (SELECT format_name, MAX(id) AS id FROM raise_format_control WHERE app_status = 1 GROUP BY format_name) r1_alt ON r1_alt.format_name = r1.format_name AND r1_alt.id < r1.latest_id) ids ON x.id = ids.chosen_id LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' AND x.`app_status` IN ( '0','2') AND x.created_by='$sessionid' GROUP BY x.id ORDER BY x.`id` DESC");
       $user_recheck= mysqli_query($con, "SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, total.total_count FROM raise_format_control x JOIN (SELECT r1.format_name, CASE WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id ELSE r_latest.id END AS chosen_id FROM (SELECT format_name, MAX(id) AS latest_id FROM raise_format_control GROUP BY format_name) r1 JOIN raise_format_control r_latest ON r1.latest_id = r_latest.id LEFT JOIN (SELECT format_name, MAX(id) AS id FROM raise_format_control WHERE app_status = 1 GROUP BY format_name) r1_alt ON r1_alt.format_name = r1.format_name AND r1_alt.id < r1.latest_id) ids ON x.id = ids.chosen_id LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' AND x.`app_status`='3' AND x.created_by='$sessionid' GROUP BY x.id ORDER BY x.`id` DESC");
       $user_hold= mysqli_query($con, "SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, total.total_count FROM raise_format_control x JOIN (SELECT r1.format_name, CASE WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id ELSE r_latest.id END AS chosen_id FROM (SELECT format_name, MAX(id) AS latest_id FROM raise_format_control GROUP BY format_name) r1 JOIN raise_format_control r_latest ON r1.latest_id = r_latest.id LEFT JOIN (SELECT format_name, MAX(id) AS id FROM raise_format_control WHERE app_status = 1 GROUP BY format_name) r1_alt ON r1_alt.format_name = r1.format_name AND r1_alt.id < r1.latest_id) ids ON x.id = ids.chosen_id LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' AND x.`app_status`='4' AND x.created_by='$sessionid' GROUP BY x.id ORDER BY x.`id` DESC");
       $user_reject= mysqli_query($con, "SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, total.total_count FROM raise_format_control x JOIN (SELECT r1.format_name, CASE WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id ELSE r_latest.id END AS chosen_id FROM (SELECT format_name, MAX(id) AS latest_id FROM raise_format_control GROUP BY format_name) r1 JOIN raise_format_control r_latest ON r1.latest_id = r_latest.id LEFT JOIN (SELECT format_name, MAX(id) AS id FROM raise_format_control WHERE app_status = 1 GROUP BY format_name) r1_alt ON r1_alt.format_name = r1.format_name AND r1_alt.id < r1.latest_id) ids ON x.id = ids.chosen_id LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' AND x.`app_status`='6' AND x.created_by='$sessionid' GROUP BY x.id ORDER BY x.`id` DESC");

       $my_all = mysqli_num_rows($user_all);
       $my_approved_total = mysqli_num_rows($user_approve);
       $my_pending_total = mysqli_num_rows($user_pending);
       $my_recheck_total = mysqli_num_rows($user_recheck);
       $my_hold_total = mysqli_num_rows($user_hold);
       $my_reject_total = mysqli_num_rows($user_reject);
    } 

    //FOR Approval menu COUNTING.....
    if(isset($_GET['lo_type']) && ($_GET['lo_type'] === 'pending' || $_GET['lo_type'] === 'recheck' || $_GET['lo_type'] === 'hold')){ 

      $app_pending= mysqli_query($con, "SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, total.total_count FROM raise_format_control x JOIN (SELECT r1.format_name, CASE WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id ELSE r_latest.id END AS chosen_id FROM (SELECT format_name, MAX(id) AS latest_id FROM raise_format_control GROUP BY format_name) r1 JOIN raise_format_control r_latest ON r1.latest_id = r_latest.id LEFT JOIN (SELECT format_name, MAX(id) AS id FROM raise_format_control WHERE app_status = 1 GROUP BY format_name) r1_alt ON r1_alt.format_name = r1.format_name AND r1_alt.id < r1.latest_id) ids ON x.id = ids.chosen_id LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' AND x.`app_status` IN ( '0','2') GROUP BY x.id ORDER BY x.`id` DESC");

      $url = "mng_format_control/all_format_control_list.php?lo_type=pending";
      $menuid = getMenuById($con, $url);
      $pcount = 0;
       while ($fetch = mysqli_fetch_object($app_pending)) {
          //for data fetching...
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $stat = $fetch->app_status;
            $stage_no = $fetch->stage;
            $dt = $fetch->dt;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $table = "raise_format_control_history";
            $fieldname = "rfc_id";
            $refid = $fetch->id;
            $refcolmn = "app_status";
            $getfield = "stage_remark";
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $approver_array = array();
            $project_id = $fetch->prj_id;
            $subproj_id = $fetch->sp_id;
            $request_amount ='';
            $hstg_nm = "stage_no";
            $dtlsapprovercol = "approve_by";

            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol);
                         
            $approver_array[] = $employeeid;
            $approver_values = explode(',', $approver_array[0]);
             
              if (in_array($sessionid, $approver_values) ) {
                   $pcount++;
              }
       }
       $recheck= mysqli_query($con, "SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, total.total_count FROM raise_format_control x JOIN (SELECT r1.format_name, CASE WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id ELSE r_latest.id END AS chosen_id FROM (SELECT format_name, MAX(id) AS latest_id FROM raise_format_control GROUP BY format_name) r1 JOIN raise_format_control r_latest ON r1.latest_id = r_latest.id LEFT JOIN (SELECT format_name, MAX(id) AS id FROM raise_format_control WHERE app_status = 1 GROUP BY format_name) r1_alt ON r1_alt.format_name = r1.format_name AND r1_alt.id < r1.latest_id) ids ON x.id = ids.chosen_id LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' AND x.`app_status`='3' AND x.approve_by='$sessionid' GROUP BY x.id ORDER BY x.`id` DESC");
       $hold= mysqli_query($con, "SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, total.total_count FROM raise_format_control x JOIN (SELECT r1.format_name, CASE WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id ELSE r_latest.id END AS chosen_id FROM (SELECT format_name, MAX(id) AS latest_id FROM raise_format_control GROUP BY format_name) r1 JOIN raise_format_control r_latest ON r1.latest_id = r_latest.id LEFT JOIN (SELECT format_name, MAX(id) AS id FROM raise_format_control WHERE app_status = 1 GROUP BY format_name) r1_alt ON r1_alt.format_name = r1.format_name AND r1_alt.id < r1.latest_id) ids ON x.id = ids.chosen_id LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' AND x.`app_status`='4' AND x.approve_by='$sessionid' GROUP BY x.id ORDER BY x.`id` DESC");

       $total_pending = $pcount;
       $total_recheck = mysqli_num_rows($recheck);
       $total_hold = mysqli_num_rows($hold);
    }
    
  ?>
  <?php
    // Define the tabs and their configurations
    $tabs = [
      'all' => [
          'label' => 'ALL',
          'badge_count' => $all_total,
          'header' => 'ALL Format Control Request List',
          'condition' => isset($_GET['lo_type']) && ($_GET['lo_type'] === 'all' || $_GET['lo_type'] === 'all_approve' || $_GET['lo_type'] === 'all_pending' || $_GET['lo_type'] === 'all_hold' || $_GET['lo_type'] === 'all_recheck' || $_GET['lo_type'] === 'all_reject'),
          'view_type' => 'show',
          'query_cond' => " ",
          'query_fetch' => " ",
          'query_append' => " ",
      ],
      'all_approve' => [
          'label' => 'Approved',
          'badge_count' => $all_approved_total,
          'header' => 'ALL Format Control Request List',
          'condition' => isset($_GET['lo_type']) && ($_GET['lo_type'] === 'all' || $_GET['lo_type'] === 'all_approve' || $_GET['lo_type'] === 'all_pending' || $_GET['lo_type'] === 'all_hold' || $_GET['lo_type'] === 'all_recheck' || $_GET['lo_type'] === 'all_reject'),
          'view_type' => 'show',
          'query_cond' => " AND x.app_status = '1' ",
          'query_fetch' => " ",
          'query_append' => " ",
      ],
      'all_pending' => [
          'label' => 'Pending',
          'badge_count' => $all_pending_total,
          'header' => 'ALL Format Control Request List',
          'condition' => isset($_GET['lo_type']) && ($_GET['lo_type'] === 'all' || $_GET['lo_type'] === 'all_approve' || $_GET['lo_type'] === 'all_pending' || $_GET['lo_type'] === 'all_hold' || $_GET['lo_type'] === 'all_recheck' || $_GET['lo_type'] === 'all_reject'),
          'view_type' => 'show',
          'query_cond' => " AND x.app_status IN ( '0','2') ",
          'query_fetch' => " ",
          'query_append' => " ",
      ],
      'all_hold' => [
          'label' => 'Hold',
          'badge_count' => $all_hold_total,
          'header' => 'ALL Format Control Request List',
          'condition' => isset($_GET['lo_type']) && ($_GET['lo_type'] === 'all' || $_GET['lo_type'] === 'all_approve' || $_GET['lo_type'] === 'all_pending' || $_GET['lo_type'] === 'all_hold' || $_GET['lo_type'] === 'all_recheck' || $_GET['lo_type'] === 'all_reject'),
          'view_type' => 'show',
          'query_cond' => " AND x.app_status = '4' ",
          'query_fetch' => " ",
          'query_append' => " ",
      ],
      'all_recheck' => [
          'label' => 'Recheck',
          'badge_count' => $all_recheck_total,
          'header' => 'ALL Format Control Request List',
          'condition' => isset($_GET['lo_type']) && ($_GET['lo_type'] === 'all' || $_GET['lo_type'] === 'all_approve' || $_GET['lo_type'] === 'all_pending' || $_GET['lo_type'] === 'all_hold' || $_GET['lo_type'] === 'all_recheck' || $_GET['lo_type'] === 'all_reject'),
          'view_type' => 'show',
          'query_cond' => " AND x.app_status = '3' ",
          'query_fetch' => " ",
          'query_append' => " ",
      ],
      'all_reject' => [
          'label' => 'Reject',
          'badge_count' => $all_reject_total,
          'header' => 'ALL Format Control Request List',
          'condition' => isset($_GET['lo_type']) && ($_GET['lo_type'] === 'all' || $_GET['lo_type'] === 'all_approve' || $_GET['lo_type'] === 'all_pending' || $_GET['lo_type'] === 'all_hold' || $_GET['lo_type'] === 'all_recheck' || $_GET['lo_type'] === 'all_reject'),
          'view_type' => 'show',
          'query_cond' => " AND x.app_status = '6' ",
          'query_fetch' => " ",
          'query_append' => " ",
      ],

      'user_all' => [
          'label' => 'ALL',
          'badge_count' => $my_all,
          'header' => 'MY Format Control Request List',
          'condition' => isset($_GET['lo_type']) && ($_GET['lo_type'] === 'user_all' || $_GET['lo_type'] === 'user_approve' || $_GET['lo_type'] === 'user_pending' || $_GET['lo_type'] === 'user_hold' || $_GET['lo_type'] === 'user_recheck' || $_GET['lo_type'] === 'user_reject'),
          'view_type' => 'show',
          'query_cond' => " AND x.created_by='$sessionid' ",
          'query_fetch' => " ",
          'query_append' => " ",
      ],
      'user_approve' => [
          'label' => 'Approved',
          'badge_count' => $my_approved_total,
          'header' => 'MY Format Control Request List',
          'condition' => isset($_GET['lo_type']) && ($_GET['lo_type'] === 'user_all' || $_GET['lo_type'] === 'user_approve' || $_GET['lo_type'] === 'user_pending' || $_GET['lo_type'] === 'user_hold' || $_GET['lo_type'] === 'user_recheck' || $_GET['lo_type'] === 'user_reject'),
          'view_type' => 'show',
          'query_cond' => " AND x.app_status = '1' AND x.created_by='$sessionid' ",
          'query_fetch' => " ",
          'query_append' => " ",
      ],
      'user_pending' => [
          'label' => 'Pending',
          'badge_count' => $my_pending_total,
          'header' => 'MY Format Control Request List',
          'condition' => isset($_GET['lo_type']) && ($_GET['lo_type'] === 'user_all' || $_GET['lo_type'] === 'user_approve' || $_GET['lo_type'] === 'user_pending' || $_GET['lo_type'] === 'user_hold' || $_GET['lo_type'] === 'user_recheck' || $_GET['lo_type'] === 'user_reject'),
          'view_type' => 'show',
          'query_cond' => " AND x.app_status IN ( '0','2') AND x.created_by='$sessionid' ",
          'query_fetch' => " ",
          'query_append' => " ",
      ],
      'user_hold' => [
          'label' => 'Hold',
          'badge_count' => $my_hold_total,
          'header' => 'MY Format Control Request List',
          'condition' => isset($_GET['lo_type']) && ($_GET['lo_type'] === 'user_all' || $_GET['lo_type'] === 'user_approve' || $_GET['lo_type'] === 'user_pending' || $_GET['lo_type'] === 'user_hold' || $_GET['lo_type'] === 'user_recheck' || $_GET['lo_type'] === 'user_reject'),
          'view_type' => 'show',
          'query_cond' => " AND x.app_status = '4' AND x.created_by='$sessionid' ",
          'query_fetch' => " ",
          'query_append' => " ",
      ],
      'user_recheck' => [
          'label' => 'Recheck',
          'badge_count' => $my_recheck_total,
          'header' => 'MY Format Control Request List',
          'condition' => isset($_GET['lo_type']) && ($_GET['lo_type'] === 'user_all' || $_GET['lo_type'] === 'user_approve' || $_GET['lo_type'] === 'user_pending' || $_GET['lo_type'] === 'user_hold' || $_GET['lo_type'] === 'user_recheck' || $_GET['lo_type'] === 'user_reject'),
          'view_type' => 'show',
          'query_cond' => " AND x.app_status = '3' AND x.created_by='$sessionid' ",
          'query_fetch' => " ",
          'query_append' => " ",
      ],
      'user_reject' => [
          'label' => 'Reject',
          'badge_count' => $my_reject_total,
          'header' => 'MY Format Control Request List',
          'condition' => isset($_GET['lo_type']) && ($_GET['lo_type'] === 'user_all' || $_GET['lo_type'] === 'user_approve' || $_GET['lo_type'] === 'user_pending' || $_GET['lo_type'] === 'user_hold' || $_GET['lo_type'] === 'user_recheck' || $_GET['lo_type'] === 'user_reject'),
          'view_type' => 'show',
          'query_cond' => " AND x.app_status = '6' AND x.created_by='$sessionid' ",
          'query_fetch' => " ",
          'query_append' => " ",
      ],
      'pending' => [
          'label' => 'Pending',
          'badge_count' => $total_pending,
          'header' => 'Pending Format Control Request List',
          'condition' => isset($_GET['lo_type']) && ($_GET['lo_type'] === 'pending' || $_GET['lo_type'] === 'recheck' || $_GET['lo_type'] === 'hold'),
          'view_type' => 'show',
          'query_cond' => " AND x.app_status IN ( '0','2') ",
          'query_fetch' => " ",
          'query_append' => " ",
      ],
      'recheck' => [
          'label' => 'Recheck',
          'badge_count' => $total_recheck,
          'header' => 'Pending Format Control Request List',
          'condition' => isset($_GET['lo_type']) && ($_GET['lo_type'] === 'pending' || $_GET['lo_type'] === 'recheck' || $_GET['lo_type'] === 'hold'),
          'view_type' => 'show',
          'query_cond' => " AND x.app_status = '3' AND x.approve_by='$sessionid' ",
          'query_fetch' => " ",
          'query_append' => " ",
      ],
      'hold' => [
          'label' => 'Hold',
          'badge_count' => $total_hold,
          'header' => 'Pending Format Control Request List',
          'condition' => isset($_GET['lo_type']) && ($_GET['lo_type'] === 'pending' || $_GET['lo_type'] === 'recheck' || $_GET['lo_type'] === 'hold'),
          'view_type' => 'show',
          'query_cond' => " AND x.app_status = '4' AND x.approve_by='$sessionid' ",
          'query_fetch' => " ",
          'query_append' => " ",

      ],

    ];

    // Get the current tab from the URL
    $current_tab = $_GET['lo_type'] ?? '';
  ?>
 <script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
 <?php if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): ?>
  <title><?php echo $tabs[$current_tab]['header']; ?></title>
 <?php endif; ?>
   <style type="text/css">
      .toggles {
      display: flex;
      flex-direction: column;
      position: absolute;
      background: #efefef;
      min-width: 200px;
      padding: 10px 20px;
      border-radius: 10px;
      right: 0;
      box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
      }
      .table_column_filter{
      right: 0;
      padding: 0;
      box-shadow: unset;
      border: unset;
      top: 60px;
      position: absolute;
      z-index: 9999;
      display: none;
      }
      .table_column_filter.open{
      display:block;
      }
      #listing_tableID th.actv,
      #listing_tableID td.actv {
      display: table-cell;
      }
      /**.table_column_filter */
      .table_column_filter .toggles input {
      margin: 0;
      margin-right: 10px;
      }
      .table_column_filter .toggles span {
      font-size: 12px;
      }
      /*Deenabandhu*/
      .dropdown-filter-dropdown {
      position:relative;
      display:inline-block;
      }
      .dropdown-filter-icon:hover {
      cursor:pointer;
      }
      .checkbox-container {
      max-height: 400px;
      overflow-y: scroll;
      }
      .dropdown-filter-content {
      display: none;
      position: absolute;
      background-color: #f9f9f9;
      min-width: 160px;
      box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
      z-index: 1;
      padding-bottom:5px;
      padding-top:5px;
      padding-right:5px;
      padding-left:5px;
      top: 26px;
      }
      .dropdown-filter-content div {
      margin-top:5px;
      margin-left:5px;
      margin-right:5px;
      margin-bottom:5px;
      }
      .dropdown-filter-content div.dropdown-filter-search {
      margin-bottom:10px;
      margin-top:10px;
      }
      .dropdown-filter-content div.dropdown-filter-sort {
      padding-top:5px;
      padding-bottom:5px;
      }
      .dropdown-filter-content div.dropdown-filter-sort:hover {
      background-color:#e1e5e7;
      cursor:pointer;
      }
      .dropdown-filter-content div.dropdown-filter-sort span {
      margin-right:5px;
      margin-left:5px;
      margin-top:5px;
      margin-bottom:5px;
      color:#000000;
      }
      .pagination > li {
      float:left;
      list-style-type: none;
      cursor: pointer;
      }
     @media (min-width: 320px) and (max-width: 480px){
      #listing_tableID thead{
      position: sticky;
      top: 0px;
      z-index: 999;
      background: #f9f9f9;
      }
       .top-sec {
            margin-top: 30%;
        }
      }
      .side {
        display: flex; 
        justify-content: flex-end;
      }
      th#act {
          width: 7%;
      }
   </style>
   <div id="page-wrapper">
      <section class="top-sec" id="pageContent">
         <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
              <?php if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): ?>
              <h4 class="alert-success my-1 p-1 text-center"><?php echo $tabs[$current_tab]['header']; ?></h4>
              <?php endif; ?>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <div class="panel tabbed-panel panel-info">
                  <div class="panel-heading clearfix p-0">
                    <?php if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): ?>
                      <!-- <h4 class="my-1 p-1 text-center"><?php echo $tabs[$current_tab]['header']; ?></h4> -->
                     <?php endif; ?>
                     <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                        <ul class="nav nav-tabs" id="tab">
                          <?php foreach ($tabs as $key => $tab): ?>
                            <?php if ($tab['condition']): ?>
                              <li class="<?php echo ($current_tab === $key) ? 'active' : ''; ?>">
                                <a href="all_format_control_list.php?lo_type=<?php echo $key; ?>" aria-expanded="true">
                                  <?php echo $tab['label']; ?> 
                                  <span class="badge"><?php echo $tab['badge_count']; ?></span>
                                </a>
                              </li>
                            <?php endif; ?>
                          <?php endforeach; ?>
                        </ul>
                     </div>
                     <div class=" col-lg-4 col-md-4 col-sm-12 col-xs-12 ">
                        <div class="list_icon text-right mr-1">
                          <input type="hidden" name="lo_type" id="lo_type" value="<?php echo $_GET['lo_type']?>">
                          <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf()"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                          <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" onclick="downloadexcel()" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" ></i></a> 
                          <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field" onclick="downloadexcel_selected()" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" ></i></a>
                          <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all History" onclick="downloadexcel_history()" ><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #bc46cb;" ></i></a>
                          <?php if ($current_tab === 'user_all' || $current_tab === 'user_pending' || $current_tab === 'user_approve' || $current_tab === 'user_hold' || $current_tab === 'user_reject' || $current_tab === 'user_recheck'): ?>
                            <a href="add_format_control.php" class="btn btn-primary btn-xs fw-bolder" id="add_audit">REQUEST RAISE</a>
                          <?php endif; ?>
                        </div>
                     </div>
                  </div>
                  <!--...... table.... --> 
                  <div class="panel-body p-0">
                     <div class="tab-content">
                           <div class="panel-heading">
                              <div class="row">
                                 <form class="" name="search" method="get" action="">
                                    <div class="form-row">
                                      <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <div class="input-group date">
                                                <input type="text" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date" onblur="load_data('',0)">                    
                                                 <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <div class="input-group date">
                                                <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0)">
                                                <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                </span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group mb-1">
                                           <select name="frm_n" id="frm_n" class="form-control select2" onchange="load_data('',0)">
                                            <option value="">--FORMAT NAME--</option>
                                              <?php
                                                $sql = "SELECT x.id,x.mstr_type_value FROM master_type_dtls x,master_type y WHERE x.parent_id = y.id AND y.mstr_type='FORMAT CONTROL' ORDER BY mstr_type_value ASC";
                                                $result = mysqli_query($con, $sql);

                                                while ($row = mysqli_fetch_object($result)) {
                                                  echo '<option value="' . $row->id . '">' . $row->mstr_type_value . '</option>';
                                                }
                                              ?>
                                           </select>

                                         </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="deptn" class="form-control select2" id="deptn" onchange="load_data('',0)">
                                                <option value="">--DEPARTMENT TO BE USED--</option>
                                                <?php
                                                  $sql = "SELECT id,dept_name FROM hr_department ORDER BY dept_name ASC";
                                                  $result = mysqli_query($con, $sql);

                                                  while ($row = mysqli_fetch_object($result)) {
                                                    echo '<option value="' . $row->id . '">' . $row->dept_name . '</option>';
                                                  }
                                                ?>
                                                
                                             </select>
                                          </div>
                                        </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <select name="vers_n" id="vers_n" class="form-control select2" onchange="load_data('',0)">
                                              <option value="">--VERSION NAME--</option>
                                              <?php
                                                $sql = "SELECT version_name FROM `raise_format_control` WHERE version_name !=''  GROUP BY version_name ORDER BY version_name ASC";
                                                $result = mysqli_query($con, $sql);

                                                while ($row = mysqli_fetch_object($result)) {
                                                  echo '<option value="' . $row->version_name . '">' . $row->version_name . '</option>';
                                                }
                                              ?>
                                            </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group mb-1">
                                           <select name="createby" id="createby" class="form-control select2" onchange="load_data('',0)">
                                             <option value="">--CREATED BY--</option>
                                             <?php 
                                              $sql="SELECT x.ref_id, x.position, y.id, y.fullname AS name,y.designation, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.status = '1' UNION SELECT x.ref_id, x.position, y.id, y.fullname AS name,y.designation, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.status = '1' ORDER BY name ASC";
                                              $query=mysqli_query($con,$sql);
                                              while($data=mysqli_fetch_object($query)){
                                                if ($data->id == '0') {
                                                    $optionName = "Other";
                                                } else {
                                                    $optionName = $data->name . " (" . $data->dept_name . ", " . $data->designation . ")";
                                                }
                                            ?>
                                            <option value="<?php echo $data->id; ?>" > <?php echo $optionName; ?></option>
                                            <?php } ?>
                                           </select>
                                         </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <select name="status" class="form-control select2"  id="status" onchange="load_data()">
                                              <option value=''>---STATUS---</option>
                                              <option value="'0','2'">Pending</option>
                                              <option value="1">Approved</option>
                                              <option value="3">Recheck</option>
                                              <option value="4">Hold</option>
                                              <option value="6">Reject</option>
                                            </select>
                                          </div>
                                       </div>

                                        <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                          <div class="input-group mb-1 custom-search-form">
                                            <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);">
                                            <span class="input-group-btn">
                                              <button class="btn btn-primary" type="button">
                                                  <i class="fa fa-search"></i>
                                              </button>
                                            </span>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                          <div class="num_rows mb-1">
                                             <!--Show Numbers Of Rows -->
                                             <select class="form-control " name="state" id="maxRows" onChange="load_data()">
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                                <option value="200">200</option>
                                                <option value="5000">Show ALL Rows</option>
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-6 col-md-2 col-sm-12 col-xs-12">
                                       <!-- <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12"> -->
                                          <div class="pull-right">
                                             <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                             <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                             <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                             </span>
                                             <div class="table_column_filter">
                                                <div class="toggles">
                                                   <label>
                                                   <input type="checkbox" value="all" >
                                                   <span>All</span>
                                                   </label>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </form>
                              </div>
                           </div>
                           <div class="panel-body p-0" id="resultDetails">
                              <div class="tab-content">
                                 <div class="tab-pane fade active in" id="tab-info-1">
                                    <div class="table-responsive">
                                       <table class="table table-bordered w-100" id="listing_tableID">
                                          <thead class="bg-dark">
                                           <tr>
                                            <th id="id" class="text-center sorting">SL.NO</th>
                                            <th id="frm_name" class="text-center sorting">Format Name</th>
                                            <th id="dept_usd" class="text-center sorting">Dept to be used</th>
                                            <th id="nfv" class="text-center sorting">No of Version</th>
                                            <th id="v_name" class="text-center sorting">Version Name</th>
                                            <th id="p_by" class="text-center sorting">Created By</th>
                                            <th id="sta" class="text-center sorting">Status</th>
                                            <th id="c_on" class="text-center sorting">Created On</th>
                                            <th id="stg" class="text-center sorting">Stage</th>
                                            <th id="act" class="text-center sorting">Action</th>
                                           </tr>
                                          </thead>
                                          <tbody id="all_data">
                                          <?php 
                                            if (isset($tabs[$current_tab]) && $tabs[$current_tab]['condition']): 
                                              
                                               $allquery = [$current_tab => "SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, total.total_count FROM raise_format_control x JOIN (SELECT r1.format_name, CASE WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id ELSE r_latest.id END AS chosen_id FROM (SELECT format_name, MAX(id) AS latest_id FROM raise_format_control GROUP BY format_name) r1 JOIN raise_format_control r_latest ON r1.latest_id = r_latest.id LEFT JOIN (SELECT format_name, MAX(id) AS id FROM raise_format_control WHERE app_status = 1 GROUP BY format_name) r1_alt ON r1_alt.format_name = r1.format_name AND r1_alt.id < r1.latest_id) ids ON x.id = ids.chosen_id LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' {$tabs[$current_tab]['query_cond']} "];



                                                // SELECT x.*, 
                                                //        a.fullname AS format_cby_name, 
                                                //        a.designation, 
                                                //        b.fullname AS created_by_name, 
                                                //        mt.mstr_type_value, 
                                                //        GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, 
                                                //        total.total_count
                                                // FROM raise_format_control x
                                                // JOIN (
                                                //     SELECT r1.format_name,
                                                //            CASE
                                                //                WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id
                                                //                ELSE r_latest.id
                                                //            END AS chosen_id
                                                //     FROM (
                                                //         SELECT format_name, MAX(id) AS latest_id
                                                //         FROM raise_format_control
                                                //         GROUP BY format_name
                                                //     ) latest
                                                //     JOIN raise_format_control r_latest ON r_latest.id = latest.latest_id
                                                //     LEFT JOIN (
                                                //         SELECT r2.format_name, MAX(r2.id) AS id
                                                //         FROM raise_format_control r2
                                                //         WHERE r2.app_status = 1
                                                //         GROUP BY r2.format_name
                                                //     ) r1_alt ON r1_alt.format_name = latest.format_name AND r1_alt.id < latest.latest_id
                                                // ) ids ON x.id = ids.chosen_id

                                                // LEFT JOIN (
                                                //     SELECT format_name, COUNT(*) AS total_count
                                                //     FROM raise_format_control
                                                //     GROUP BY format_name
                                                // ) total ON x.format_name = total.format_name

                                                // INNER JOIN mstr_emp a ON x.format_cby = a.id
                                                // INNER JOIN mstr_emp b ON x.created_by = b.id
                                                // INNER JOIN master_type_dtls mt ON x.format_name = mt.id
                                                // LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept)

                                                // WHERE x.id != ''
                                                // GROUP BY x.id
                                                // ORDER BY x.id DESC;


                                            endif; 

                                            $lo_type = $_GET['lo_type'] ?? '';
                                            $res = $allquery[$lo_type] ?? $allquery[$current_tab] ?? null;
                                          ?>

                                          </tbody>
                                       </table>
                                       <div id="rows_count"></div>
                                    </div>
                                 </div>
                                
                              </div>
                           </div>
                     </div>
                  </div>
               </div>
            </div>
           </div>
      </section>
   </div>
   <!-- /#page-wrapper -->
 <?php require_once('../new_footer.php'); ?>
   <script>
      //tooltip mouseover PDF / xsl
      $(function () {
         $('[data-toggle="tooltip"]').tooltip()
      });
      // Table column filter dynamic 
      $(document).ready(function () {
        //GET ALL COLUMN NAMES
        let th = $('#listing_tableID th').map(function () {
            return $(this).text();
        }).get();
        // APPEND COLUMN NAMES TO FILTER
        $('.table_column_filter .toggles').append(
            $.map(th, function (ele) {
                return `<label>
                            <input type="checkbox" value="${ele}">
                            <span>${ele}</span>
                        </label>`;
            }).join('')
        );
        // CHECK ALL CHECKBOXES WHEN PAGE LOAD
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
      
        let $form = $('.table_column_filter .toggles :checkbox');
        function toggleColumn(event) {
          let value = event.target.value;
          let status = event.target.checked;
          // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
          if (value == 'all') {
            if (status){
              $('#listing_tableID td, #listing_tableID th').show();
              $('.table_column_filter .toggles :checkbox').prop('checked', true);
            } else {
              $('#listing_tableID td, #listing_tableID th').hide();
              $('.table_column_filter .toggles :checkbox').prop('checked', false);
            }
            $('#listing_tableID td, #listing_tableID th').toggle(status);
          } else {
            $('#listing_tableID td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
          }
        }
        $form.on('change', toggleColumn);
      });
      
      $(".table_filtericon").click("on", function(){
          $(".table_column_filter").toggleClass("open");
      });
      $(document).on('click',function(e){
          // $(".table_column_filter").removeClass("open");
      });     
  </script>
    <script type="text/javascript">

      function downloadexcel_selected() {
        var query = "<?php echo $res; ?>";
        var pg_type = $('#lo_type').val();
        var Date1 = $("#from_date").val();
        var fromDate = convertDateFormat(Date1);
        var Date2 = $("#to_date").val();
        var toDate = convertDateFormat(Date2);
        var frm_n = $('#frm_n').val();
        var vers_n = $('#vers_n').val();
        var dept = $('#deptn').val();
        var createby = $('#createby').val();
        var status = $('#status').val();
        var search_input_all = $('#search_input_all').val().trim();

        var formData = new FormData();
        formData.append('pg_type', pg_type);
        formData.append('fromDate', fromDate);
        formData.append('toDate', toDate);
        formData.append('frm_n', frm_n);
        formData.append('vers_n', vers_n);
        formData.append('dept', dept);
        formData.append('createby', createby);
        formData.append('status', status);
        formData.append('search_input_all', search_input_all);
        formData.append('query', query);

        var xhr = new XMLHttpRequest();
        xhr.open('POST', "<?php echo SITE_URL; ?>/basic/mng_format_control/format_control_excel_all.php", true);
        xhr.responseType = 'blob';

        xhr.onload = function () {
          if (xhr.status === 200) {
            var blob = xhr.response;
            var link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = "Format_Control_all_excel.csv";
            link.click();
          } else {
            alert('Failed to download file. Please try again.');
          }
        };

        xhr.send(formData);
      }
      function downloadexcel() {
        var query = "<?php echo $res; ?>";
        var pg_type = $('#lo_type').val();
        var Date1 = $("#from_date").val();
        var fromDate = convertDateFormat(Date1);
        var Date2 = $("#to_date").val();
        var toDate = convertDateFormat(Date2);
        var frm_n = $('#frm_n').val();
        var vers_n = $('#vers_n').val();
        var dept = $('#deptn').val();
        var createby = $('#createby').val();
        var status = $('#status').val();
        var search_input_all = $('#search_input_all').val().trim();

        var formData = new FormData();
        formData.append('pg_type', pg_type);
        formData.append('fromDate', fromDate);
        formData.append('toDate', toDate);
        formData.append('frm_n', frm_n);
        formData.append('vers_n', vers_n);
        formData.append('dept', dept);
        formData.append('createby', createby);
        formData.append('status', status);
        formData.append('search_input_all', search_input_all);
        formData.append('query', query);

        var xhr = new XMLHttpRequest();
        xhr.open('POST', "<?php echo SITE_URL; ?>/basic/mng_format_control/format_control_excel.php", true);
        xhr.responseType = 'blob';

        xhr.onload = function () {
          if (xhr.status === 200) {
            var blob = xhr.response;
            var link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = "Format_Control_excel.csv";
            link.click();
          } else {
            alert('Failed to download file. Please try again.');
          }
        };

        xhr.send(formData);
      }

      function downloadexcel_history() {
        var query_cond = "<?php echo $tabs[$current_tab]['query_cond']; ?>";
        var pg_type = $('#lo_type').val();
        var Date1 = $("#from_date").val();
        var fromDate = convertDateFormat(Date1);
        var Date2 = $("#to_date").val();
        var toDate = convertDateFormat(Date2);
        var frm_n = $('#frm_n').val();
        var vers_n = $('#vers_n').val();
        var dept = $('#deptn').val();
        var createby = $('#createby').val();
        var status = $('#status').val();
        var search_input_all = $('#search_input_all').val().trim();

        var formData = new FormData();
        formData.append('pg_type', pg_type);
        formData.append('fromDate', fromDate);
        formData.append('toDate', toDate);
        formData.append('frm_n', frm_n);
        formData.append('vers_n', vers_n);
        formData.append('dept', dept);
        formData.append('createby', createby);
        formData.append('status', status);
        formData.append('search_input_all', search_input_all);
        formData.append('query_cond', query_cond);

        var xhr = new XMLHttpRequest();
        xhr.open('POST', "<?php echo SITE_URL; ?>/basic/mng_format_control/format_control_excel_all_history.php", true);
        xhr.responseType = 'blob';

        xhr.onload = function () {
          if (xhr.status === 200) {
            var blob = xhr.response;
            var link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = "Format_control_excel_all_history.csv";
            link.click();
          } else {
            alert('Failed to download file. Please try again.');
          }
        };

        xhr.send(formData);
      }

      function downloadpdf() {
        var query = "<?php echo $res; ?>";
        var pg_type = $('#lo_type').val();
        var Date1 = $("#from_date").val();
        var fromDate = convertDateFormat(Date1);
        var Date2 = $("#to_date").val();
        var toDate = convertDateFormat(Date2);
        var frm_n = $('#frm_n').val();
        var vers_n = $('#vers_n').val();
        var dept = $('#deptn').val();
        var createby = $('#createby').val();
        var status = $('#status').val();
        var search_input_all = $('#search_input_all').val().trim();

        var formData = new FormData();
        formData.append('pg_type', pg_type);
        formData.append('fromDate', fromDate);
        formData.append('toDate', toDate);
        formData.append('frm_n', frm_n);
        formData.append('vers_n', vers_n);
        formData.append('dept', dept);
        formData.append('createby', createby);
        formData.append('status', status);
        formData.append('search_input_all', search_input_all);
        formData.append('query', query);

        var xhr = new XMLHttpRequest();
        xhr.open('POST', "<?php echo SITE_URL; ?>/basic/mng_format_control/format_control_pdf.php", true);
        xhr.responseType = 'blob';

        xhr.onload = function () {
          if (xhr.status === 200) {
            var blob = xhr.response;
            var link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = "Format_Control.pdf";
            link.click();
          } else {
            alert('Failed to download file. Please try again.');
          }
        };

        xhr.send(formData);
      }
     
     $('.date').datetimepicker({
        allowInputToggle: true,
        showClose: true,
        showClear: true,
        showTodayButton: true,
        format:'DD/MM/YYYY',
        icons: {
         time:'fa-sharp fa-solid fa-alarm-clock',
         date:'fa-duotone fa-trash-can',
         up:'fa fa-chevron-up',
         down:'fa fa-chevron-down',
         previous:'fa fa-chevron-left',
         next:'fa fa-chevron-right',
         today:'fa fa-chevron-up',
         clear:'fa fa-trash',
         close:'fa fa-close'
        },
      });

      function convertDateFormat(inputDate) {
        var dateArray = inputDate.split('/');
        var formattedDate = new Date(dateArray[2], dateArray[1] - 1, dateArray[0]);
        if (isNaN(formattedDate.getTime())) {
           return '';
        }
        var year = formattedDate.getFullYear();
        var month = String(formattedDate.getMonth() + 1).padStart(2, '0'); // Months are 0-indexed
        var day = String(formattedDate.getDate()).padStart(2, '0');
        var result = year + '-' + month + '-' + day;
        return result;
      }
   </script>
   
   <script>
       function load_data(current, start) {
        // alert('fghj');
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var query = "<?php echo $res; ?>";
        var pg_type = $('#lo_type').val();
        var Date1 = $("#from_date").val();
        var fromDate = convertDateFormat(Date1);
        var Date2 = $("#to_date").val();
        var toDate = convertDateFormat(Date2);
        var frm_n = $('#frm_n').val();
        var vers_n = $('#vers_n').val();
        var dept = $('#deptn').val();
        var createby = $('#createby').val();
        // var resp_name = $('#empn').val();
        var status = $('#status').val();
        var search_input_all = $('#search_input_all').val().trim();
        

        if (fromDate != '' && toDate != '') {
            query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }
        if (frm_n != '') {
            query += " AND x.format_name ='" + frm_n + "' ";
        }
        if (vers_n != '') {
            query += " AND x.version_name ='" + vers_n + "' ";
        }
        if (dept != '') {
            // query += " AND dept_names LIKE '%" + dept + "%'";
          query += " AND FIND_IN_SET('" + dept + "', x.format_used_dept) > 0";
        }
        if (createby != '') {
            query += " AND x.`created_by` ='" + createby + "' ";
        }
        if (status != '') {
          query += " AND x.app_status IN ("+ status +") ";
        }

        if (search_input_all !== '') {
          var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
          var is_date = false;

          for (var i = 0; i < possible_formats.length; i++) {
            var format = possible_formats[i];
            var date = moment(search_input_all, format, true);
            
            if (date.isValid()) {
              var search_input_all1 = date.format('YYYY-MM-DD');
              query += " AND DATE(x.created_on) = '" + search_input_all1 + "'";
              is_date = true;
              break;
            }
          }
        }

        query += " GROUP BY x.id ";

        if (!is_date && search_input_all !== '') {
          query += " HAVING (mstr_type_value LIKE '%" + search_input_all + "%' " +
                   "OR dept_names LIKE '%" + search_input_all + "%' " +
                   "OR version_name LIKE '%" + search_input_all + "%' " +
                   "OR total_count LIKE '%" + search_input_all + "%' " +
                   "OR created_by_name LIKE '%" + search_input_all + "%')";
        }


         
        var limit = $('#maxRows').val();
        var pgNo = current;
        var tab_ID = $("#lo_type").val();

        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');
        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY x.`id` DESC";
        }
        if (field == 'frm_name') {
            query += " ORDER BY mstr_type_value";
        }
        if (field == 'dept_usd') {
            query += " ORDER BY dept_names";
        }
        if (field == 'nfv') {
            query += " ORDER BY total_count";
        }
        if (field == 'v_name') {
            query += " ORDER BY version_name";
        }
        if (field == 'p_by') {
            query += " ORDER BY created_by_name";
        }
        if (field == 'c_on') {
            query += " ORDER BY x.`created_on`";
        }
        
        if (field == 'id' || field == 'act' || field == 'sta' || field == 'stg') {
            query += " ORDER BY x.`id`";
        }
        var url = (pg_type == 'pending') ? "frm_cntrl_pending_pagination.php" : "frm_cntrl_all_pagination.php"; 
        query += sortby;
        // alert(query);
            $.ajax({
                url:url,
                method:"POST",                   
                data:{query:query,page:pgNo,limit:limit,pageName:'all_control',tab_ID:tab_ID,start:start,pg_type:pg_type},
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },                    
                success:function(data)
                {
                    //console.log(data);
                    var obj = jQuery.parseJSON(data);
                    $('#all_data').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']);
                }
            })
        }
        
        function navPage(current){
          $('li.page-item').removeClass('active');              
          $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
          load_data(current);
        } 
        $(document).ready(function(){
            load_data(); 
            $('#listing_tableID th').addClass('sorting'); 
        });   
        $('#listing_tableID th').on("click", function(){                 
                if ($(this).hasClass("desc")){
                   $('#listing_tableID th').removeClass('desc');
                   $('#listing_tableID th').removeClass('asc');
                    $(this).addClass('asc');
                    
                } else{
                    $('#listing_tableID th').removeClass('desc');
                    $('#listing_tableID th').removeClass('asc');
                    $(this).addClass('desc');      
                }
                load_data(); 
            });      
  </script>

   






