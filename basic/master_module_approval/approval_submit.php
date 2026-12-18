<?php
require_once('../config.php');
require_once('../auth.php');
error_reporting(0);
?>
<?php
if (isset($_POST['module'])) {
  $module = $_POST['module'];
  $sub_module = $_POST['sub_module'];
  if ($_POST['4s_sub_module'] != '' && $_POST['3s_sub_module'] != '' && $_POST['s_sub_module'] != '' && $_POST['sub_module'] != '' && $_POST['module'] != '') {
    $menu_id = $_POST['4s_sub_module'];
    $main_parent_id = $_POST['module'];
    $parent_module_id = $_POST['3s_sub_module'];
  } else if ($_POST['4s_sub_module'] == '' && $_POST['3s_sub_module'] != '' && $_POST['s_sub_module'] != '' && $_POST['sub_module'] != '' && $_POST['module'] != '') {
    $menu_id = $_POST['3s_sub_module'];
    $main_parent_id = $_POST['module'];
    $parent_module_id = $_POST['s_sub_module'];
  } else if ($_POST['4s_sub_module'] == '' && $_POST['3s_sub_module'] != '' && $_POST['s_sub_module'] != '' && $_POST['sub_module'] != '' && $_POST['module'] != '') {
    $menu_id = $_POST['3s_sub_module'];
    $main_parent_id = $_POST['module'];
    $parent_module_id = $_POST['s_sub_module'];
  } else if ($_POST['4s_sub_module'] == '' && $_POST['3s_sub_module'] == '' && $_POST['s_sub_module'] != '' && $_POST['sub_module'] != '' && $_POST['module'] != '') {
    $menu_id = $_POST['s_sub_module'];
    $main_parent_id = $_POST['module'];
    $parent_module_id = $_POST['sub_module'];
  } else if ($_POST['4s_sub_module'] == '' && $_POST['3s_sub_module'] == '' && $_POST['s_sub_module'] == '' && $_POST['sub_module'] != '' && $_POST['module'] != '') {
    $menu_id = $_POST['sub_module'];
    $main_parent_id = $_POST['module'];
    $parent_module_id = $_POST['module'];
  }
  $audit_req = isset($_POST['adr']) ? $_POST['adr'] : "";
  $priority_req = isset($_POST['priority_req']) ? $_POST['priority_req'] : "0";
  $final_stage_req = isset($_POST['stg']) ? $_POST['stg'] : "";
  $financial_status = isset($_POST['fin_sts']) ? $_POST['fin_sts'] : "";
  $cash_range_req = isset($_POST['cash_range_req']) ? $_POST['cash_range_req'] : "0";
  $aprvl_message = isset($_POST['aprvl_message']) ? $_POST['aprvl_message'] : "";
  $created_by = $_SESSION['ERP_SESS_ID'];
  $created_on = date('Y-m-d H:i:s');
  $resultsr = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menu_id' ");
  if ((mysqli_num_rows($resultsr)) > 0) {
    echo "Already exit for this section";
  } else {
    if ($financial_status == 0) {
      $stagenoarray = $_POST['stage_no'];
      $dupstage = array_count_values($_POST['stage_no']);
      $total_duplicates = 0;
      foreach ($dupstage as $key => $count) {
        if ($count > 1) {
          $total_duplicates = $total_duplicates + 1;
        }
      }
    $arrayp = array_filter($_POST['abbr'], function ($val) {
        return trim($val) !== '' && $val !== 'IN';
    });
    foreach (array_keys($arrayp, 'IN') as $keyp) {
      unset($arrayp[$keyp]);
    }
      $duppos = array_count_values($arrayp);
      $total_duplicatespos = 0;
      foreach ($duppos as $keypos => $countpos) {
        if ($countpos > 1) {
          $total_duplicatespos = $total_duplicatespos + 1;
        }
      }
      $missing = array(); 
      for ($i = 1; $i < max($stagenoarray); $i++) {
        if (!in_array($i, $stagenoarray)) {
          $missing[] = $i;
        }
      }
      
      $missingcnt = count($missing);
      if ($missingcnt > 0) {
        $return = "The stage number is not in a sequence";
      }
      else if ($total_duplicates > 0) {
        $return = "Duplicate Stage Not Allowed";
      }
      else if ($total_duplicatespos > 0) {
        $return = "Duplicate Position Not Allowed";
      }else {
        $query = mysqli_query($con, "INSERT INTO module_approval_matrix
        (main_menu_id, parent_menu_id, menu_id, audit_req, priority_req, final_stage_req, financial_status,
         cash_range_req, created_by, created_on, status)
        VALUES
        ('$main_parent_id','$parent_module_id','$menu_id','$audit_req','$priority_req','$final_stage_req',
         '$financial_status','$cash_range_req','$created_by','$created_on','1')");

          $parent_id = $con->insert_id;


          $cntemp = count($_POST['aproval_stage']);
          $aprvl_remark = "Create $cntemp No of Stages.";
          $ip_address = $_SERVER['REMOTE_ADDR'];

          mysqli_query($con, "INSERT INTO module_approval_matrix_history_details
              (parent_id, aprvl_remark, total_stage, created_by, aprvl_message, created_on, ip_address)
              VALUES
              ('$parent_id', '$aprvl_remark', '$cntemp', '$created_by', '$aprvl_message', '$created_on', '$ip_address')");




          for ($j = 0; $j < $cntemp; $j++) {

              $stage_name = $_POST['aproval_stage'][$j];
              $stage_no   = $_POST['stage_no'][$j];
              $stageid    = $_POST['incid'][$j];
              $abbr       = $_POST['abbr'][$j];
              $message    = $_POST['message'][$j];
              $tat        = $_POST['tat'][$j];

              $minamt = isset($_POST['minamt'][$j]) ? $_POST['minamt'][$j] : "0";
              $maxamt = isset($_POST['maxamt'][$j]) ? $_POST['maxamt'][$j] : "0";

              $is_fixed    = $_POST['is_fixed'][$j];
              $is_parallel = isset($_POST['is_parallel'][$j]) ? $_POST['is_parallel'][$j] : 0;

              if ($is_parallel == '2') {
                  $emp_type = 'JP';
              } elseif ($is_parallel == '3') {
                  $emp_type = 'SP';
              } elseif ($is_parallel == '4') {
                  $emp_type = 'CP';
              } else {
                  $emp_type = $abbr;
              }

              $insemp_stage = mysqli_query($con, "INSERT INTO module_approval_matrix_details
                  (parent_id, stage_no, stage, emp_type, empid, remarks, tat, status,
                  min_amt, max_amt, is_fixed, is_parallel, created_on, created_by)
                  VALUES
                  ('$parent_id','$stage_no','$stage_name','$emp_type','0','$message','$tat','1',
                  '$minamt','$maxamt','$is_fixed','$is_parallel','$created_on','$created_by')");

              $dtls_instid = $con->insert_id;

              if ($insemp_stage && ($is_parallel == 0 || $is_parallel == 1)) {

                  $empField = "apprvemp" . $stageid;

                  if (isset($_POST[$empField])) {
                      foreach ($_POST[$empField] as $eid) {
                          mysqli_query($con, "INSERT INTO module_approval_employee_details
                              (main_parent_id, parent_id, stage_id, stage_name, emp_id, status)
                              VALUES
                              ('$parent_id','$dtls_instid','$stage_no','$stage_name','$eid','1')");
                      }
                  }
              }

              elseif ($insemp_stage && ($is_parallel == 2 || $is_parallel == 4)) {

                  $abbr_key = "abbrjp" . $stageid;
                  $emp_key  = "apprvemp" . $stageid;

                  if (isset($_POST[$abbr_key])) {
                      foreach ($_POST[$abbr_key] as $val) {
                          mysqli_query($con, "INSERT INTO module_approval_matrix_jp_details
                              (main_parent_id, parent_id, stage_id, stage_name, group_id, abbr_type, status)
                              VALUES
                              ('$parent_id','$dtls_instid','$stage_no','$stage_name','0','$val','1')");
                      }
                  }

                  if (isset($_POST[$emp_key])) {
                      foreach ($_POST[$emp_key] as $emp) {
                          mysqli_query($con, "INSERT INTO module_approval_matrix_jp_details
                              (main_parent_id, parent_id, stage_id, stage_name, group_id, abbr_type, emp_id, status)
                              VALUES
                              ('$parent_id','$dtls_instid','$stage_no','$stage_name','0','IN','$emp','1')");
                      }
                  }
              }


              elseif ($insemp_stage && $is_parallel == 3) {

                  if (isset($_POST['grp'])) {

                      foreach ($_POST['grp'] as $groupid => $grp) {

                          if (strpos(strval($groupid), strval($stageid)) !== 0) {
                              continue;
                          }

                          $group_no = $_POST['grp_cnt_val'][$groupid];

                          $abbrKey = "abbrGrp" . $groupid;
                          $empKey  = "apprvGrpemp" . $groupid;

                          if ($grp == '1' && isset($_POST[$abbrKey])) {
                              foreach ($_POST[$abbrKey] as $val) {
                                  mysqli_query($con, "INSERT INTO module_approval_matrix_sp_details
                                      (main_parent_id, parent_id, stage_id, stage_name, group_id, abbr_type, status)
                                      VALUES
                                      ('$parent_id','$dtls_instid','$stage_no','$stage_name','$group_no','$val','1')");
                              }
                          }

                          if ($grp == '2' && isset($_POST[$empKey])) {
                              foreach ($_POST[$empKey] as $eid) {
                                  mysqli_query($con, "INSERT INTO module_approval_matrix_sp_details
                                      (main_parent_id, parent_id, stage_id, stage_name, group_id, abbr_type, emp_id, status)
                                      VALUES
                                      ('$parent_id','$dtls_instid','$stage_no','$stage_name','$group_no','IN','$eid','1')");
                              }
                          }
                      }
                  }
              }
          }
          echo 1;
    }
  }else if ($financial_status == 1) {
      $stg_val = 0;
      $query = mysqli_query($con, "INSERT INTO module_approval_matrix (main_menu_id,parent_menu_id,menu_id,audit_req, priority_req, final_stage_req, financial_status, cash_range_req,created_by, created_on, status) VALUES ('$main_parent_id','$parent_module_id','$menu_id','$audit_req','$priority_req','$final_stage_req','$financial_status','$cash_range_req','$created_by','$created_on','1')");
      $parent_id = $con->insert_id;
      $cntminamt = count($_POST['minamt']);                                                    
      for ($j = 0; $j < $cntminamt; $j++) {
        $minamt = isset($_POST['minamt'][$j]) ? $_POST['minamt'][$j] : "0";
        $maxamt = isset($_POST['maxamt'][$j]) ? $_POST['maxamt'][$j] : "0";
        $ind = $j + 1;                                                             

        $stagenoarray = $_POST['cashstage_no' . $ind];
        // print_r($stagenoarray);
        $totalCount = count($stagenoarray, COUNT_RECURSIVE);
        $stg_val += $totalCount;
        $missing = array();
        $result = array();
        $resultpos = array();
        for ($i = 1; $i < max($stagenoarray); $i++) {
          if (!in_array($i, $stagenoarray)) {
            $missing[] = $i;
          }
        }
        foreach (array_count_values($stagenoarray) as $key => $val) {
          if ($val > 1) $result[] = $val;   //Push the key to the array since the value is more than 1
          // echo $val;
        }

       $posarray = array_filter($_POST['cashabbr' . $ind], function ($val) {
           return trim($val) !== '' && $val !== 'IN';
       });
       foreach (array_count_values($posarray) as $keypos => $valpos) {
        if ($valpos > 1) $resultpos[] = $valpos;   //Push the key to the array since the value is more than 1
        // echo $val;
      }

        $missingcnt = count($missing);
        $duplcnt = count($result);
        $duplposcnt = count($resultpos);
        if ($missingcnt > 0 || $duplcnt > 0) {
          $return = 2;
          $querydlt = mysqli_query($con, "DELETE FROM `module_approval_matrix` WHERE id = '$parent_id'");
          $querydlt1 = mysqli_query($con, "DELETE FROM `module_approval_matrix_details` WHERE parent_id = '$parent_id'");
          $querydlt2 = mysqli_query($con, "DELETE FROM `module_approval_employee_details` WHERE main_parent_id = '$parent_id'");
          break;
        } elseif($duplposcnt > 0){
          $return = 3;
          $querydlt = mysqli_query($con, "DELETE FROM `module_approval_matrix` WHERE id = '$parent_id'");
          $querydlt1 = mysqli_query($con, "DELETE FROM `module_approval_matrix_details` WHERE parent_id = '$parent_id'");
          $querydlt2 = mysqli_query($con, "DELETE FROM `module_approval_employee_details` WHERE main_parent_id = '$parent_id'");
          break;
        } else {
          $cntapproval = count($_POST['cashaproval_stage' . $ind]);
          for ($z = 0; $z < $cntapproval; $z++) {
            // print_r($_POST['cashstage_no'.$ninc]);
            $ninc = $z + 1; //03.04.2023 -
            $stageid = $ind . $ninc; //03.04.2023 -
            $stage_no = $_POST['cashstage_no' . $ind][$z];
            $cashaproval_stage = isset($_POST['cashaproval_stage' . $ind][$z]) ? $_POST['cashaproval_stage' . $ind][$z] : " ";
            $cashis_fixed = isset($_POST['cashis_fixed' . $ind][$z]) ? $_POST['cashis_fixed' . $ind][$z] : " ";
            $cashabbr = isset($_POST['cashabbr' . $ind][$z]) ? $_POST['cashabbr' . $ind][$z] : " ";
            $cashapprvemp = isset($_POST['cashapprvemp' . $ind][$z]) ? $_POST['cashapprvemp' . $ind][$z] : " ";
            $cashmessage = isset($_POST['cashmessage' . $ind][$z]) ? $_POST['cashmessage' . $ind][$z] : " ";
            $cashtat = isset($_POST['cashtat' . $ind][$z]) ? $_POST['cashtat' . $ind][$z] : " ";
            
            // if (!empty($_POST['cashis_parallel' . $ind][$z])) {
            //   $is_parallel = $_POST['cashis_parallel' . $ind][$z];
            // } else {
            //   $is_parallel = 0;
            // }
            $is_parallel = isset($_POST['cashis_parallel' . $ind][$z]) ? $_POST['cashis_parallel' . $ind][$z] : 0;
            if ($is_parallel == '2') {
                $emp_type = 'JP';
            } elseif ($is_parallel == '3') {
                $emp_type = 'SP';
            } elseif ($is_parallel == '4') {
                $emp_type = 'CP';
            } else {
                $emp_type = $cashabbr;
            }

            if($is_parallel == 0 || $is_parallel == 1){
                $insemp = mysqli_query($con, "INSERT INTO module_approval_matrix_details (parent_id, stage_no,stage,emp_type,empid,remarks,tat,status,min_amt,max_amt,is_fixed,is_parallel,created_on,created_by) VALUES ('$parent_id','$stage_no','$cashaproval_stage','$emp_type','0','$cashmessage','$cashtat','1','$minamt','$maxamt','$cashis_fixed','$is_parallel','$created_on','$created_by')");
                $dtls_instid = $con->insert_id;
                if ($insemp) {
                    $cashapprvemp = 'cashapprvemp' . $ind . $ninc; //03.04.2023 -
                    $cntempdtl = (isset($_POST[$cashapprvemp]) && is_array($_POST[$cashapprvemp])) ? count($_POST[$cashapprvemp]) : 0; // Total employee counts per stage
                    for ($k = 0; $k < $cntempdtl; $k++) {
                        $empnm = mysqli_real_escape_string($con, $_POST[$cashapprvemp][$k]);
                        $insemp = mysqli_query($con, "INSERT INTO `module_approval_employee_details` (`main_parent_id`,`parent_id`, `stage_id`, `stage_name`, `emp_id` , `status`) VALUES ('$parent_id','$dtls_instid', '$stage_no', '$cashaproval_stage', '$empnm', '1')");
                    }
                }
                $return = 1;
            }else if($is_parallel == 2 || $is_parallel == 4){
                $insemp = mysqli_query($con, "INSERT INTO module_approval_matrix_details (parent_id, stage_no,stage,emp_type,empid,remarks,tat,status,min_amt,max_amt,is_fixed,is_parallel,created_on,created_by) VALUES ('$parent_id','$stage_no','$cashaproval_stage','$emp_type','0','$cashmessage','$cashtat','1','$minamt','$maxamt','$cashis_fixed','$is_parallel','$created_on','$created_by')");
                $dtls_instid = $con->insert_id;
                if ($insemp) {
                    $abbrjp_key = 'cash_abbrjp' . $ind . $ninc;
                    $apprvemp_key = 'cashapprvemp' . $ind . $ninc;

                    if (isset($_POST[$abbrjp_key]) && is_array($_POST[$abbrjp_key])) {
                        $abbrjp = $_POST[$abbrjp_key];
                        // Insert abbrjp values
                        foreach ($abbrjp as $abbr_val) {
                            $abbr_val_safe = mysqli_real_escape_string($con, $abbr_val);
                            mysqli_query($con, "INSERT INTO module_approval_matrix_jp_details (
                                main_parent_id, parent_id, stage_id, stage_name, abbr_type, status
                            ) VALUES (
                                '$parent_id', '$dtls_instid', '$stage_no', '$cashaproval_stage', '$abbr_val_safe', '1'
                            )");
                        }
                    }

                    if (isset($_POST[$apprvemp_key]) && is_array($_POST[$apprvemp_key])) {
                        $apprvemp = $_POST[$apprvemp_key];
                        // Insert apprvemp values
                        foreach ($apprvemp as $emp_val) {
                            $emp_code = mysqli_real_escape_string($con, $emp_val);
                            mysqli_query($con, "INSERT INTO module_approval_matrix_jp_details (
                                main_parent_id, parent_id, stage_id, stage_name, abbr_type, emp_id, status
                            ) VALUES (
                                '$parent_id', '$dtls_instid', '$stage_no', '$cashaproval_stage', 'IN', '$emp_code', '1'
                            )");
                        }
                    }
                }
                $return = 1;
            }else{
                $return = 0;
            }


          }
        }
      }
      $aprvl_remark = "Create $stg_val No of Stages.";
      $ip_address = $_SERVER['REMOTE_ADDR'];
      $histry_query = mysqli_query($con, "INSERT INTO module_approval_matrix_history_details (parent_id,aprvl_remark,total_stage, created_by,aprvl_message,created_on,ip_address) VALUES ('$parent_id','$aprvl_remark','$stg_val','$created_by','$aprvl_message','$created_on','$ip_address')");
      echo $return;
    }
  }
}
?>
