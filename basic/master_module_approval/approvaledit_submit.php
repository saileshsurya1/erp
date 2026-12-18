<?php
require_once('../config.php');
require_once('../auth.php');
 error_reporting(1);
//  ini_set('display_errors', 1);
//  ini_set('display_startup_errors', 1);
//  error_reporting(E_ALL);
?>
<?php
if (isset($_POST['aprid'])) {
  //print_r($_POST);exit;
  $parent_id = $_POST['aprid'];
  // $financial_status = $_POST['fin_sts'];
  $audit_req = isset($_POST['adr']) ? $_POST['adr'] : "";
  $priority_req = isset($_POST['priority_req']) ? $_POST['priority_req'] : "0";
  $final_stage_req = isset($_POST['stg']) ? $_POST['stg'] : "";
  $financial_status = isset($_POST['fin_sts']) ? $_POST['fin_sts'] : "";
  $cash_range_req = isset($_POST['cash_range_req']) ? $_POST['cash_range_req'] : "0";
  $created_by = $_SESSION['ERP_SESS_ID'];
  $aprvl_message = isset($_POST['aprvl_message']) ? $_POST['aprvl_message'] : "";
 if ($financial_status == '1' && $cash_range_req == '1') {
    $cntminamt = count($_POST['minamt']);
    $dltapmatrix = mysqli_query($con, "UPDATE `module_approval_matrix_details` SET `status` = '0' WHERE  `parent_id` = '$parent_id'");
    if ($dltapmatrix) {
      $dltempdtls = mysqli_query($con, "UPDATE `module_approval_employee_details` SET `status` = '0' WHERE `main_parent_id` = '$parent_id'");
        if ($dltempdtls) {
          $dltjpempdtls = mysqli_query($con, "UPDATE `module_approval_matrix_jp_details` SET `status` = '0' WHERE `main_parent_id` = '$parent_id'");
          if ($dltjpempdtls) {
           $dltspempdtls = mysqli_query($con, "UPDATE `module_approval_matrix_sp_details` SET `status` = '0' WHERE `main_parent_id` = '$parent_id'");
            if ($dltspempdtls) {
              for ($j = 0; $j < $cntminamt; $j++) {
                $minamt = isset($_POST['minamt'][$j]) ? $_POST['minamt'][$j] : "0";
                $maxamt = isset($_POST['maxamt'][$j]) ? $_POST['maxamt'][$j] : "0";
                $ind = $j + 1;
                $stageid = $_POST['cincid'][$j];
                $stagenoarray = $_POST['cashstage_no' . $stageid];
                //print_r($_POST['cashstage_no51']);
                if (empty($_POST['cashstage_no' . $stageid])) {
                  continue;
                } else {
                  $missing = array();
                  for ($i = 1; $i < max($stagenoarray); $i++) {
                    if (!in_array($i, $stagenoarray)) {
                      $missing[] = $i;
                    }
                  }
                  $result = array();
                  foreach (array_count_values($stagenoarray) as $key => $val) {
                    if ($val > 1) $result[] = $val;   //Push the key to the array since the value is more than 1
                    // echo $val;
                  }
                  $arrayp = array_filter($_POST['cashabbr' . $stageid], function ($val) {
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
                  $missingcnt = count($missing);
                  $duplcnt = count($result);
                  if ($missingcnt > 0 || $duplcnt > 0) {
                    $return = 2;
                    $nxtdltapmatrix = mysqli_query($con, "UPDATE `module_approval_matrix_details` SET `status` = '1' WHERE `parent_id` = '$parent_id'");
                    if ($nxtdltapmatrix) {
                      $nxtdltempdtls = mysqli_query($con, "UPDATE `module_approval_employee_details` SET `status` = '1' WHERE `main_parent_id` = '$parent_id'");
                      if($nxtdltempdtls){
                        $nxtdltjpdtls = mysqli_query($con, "UPDATE `module_approval_matrix_jp_details` SET `status` = '1' WHERE `main_parent_id` = '$parent_id'");
                        if($nxtdltjpdtls){
                          $nxtdltspdtls = mysqli_query($con, "UPDATE `module_approval_matrix_sp_details` SET `status` = '1' WHERE `main_parent_id` = '$parent_id'");
                        }
                      }
                    }
                  }
                  //  elseif ($total_duplicatespos > 0) {
                  //   $return = 3;
                  //   $nxtdltapmatrix = mysqli_query($con, "UPDATE `module_approval_matrix_details` SET `status` = '1' WHERE  `parent_id` = '$parent_id'");
                  //   if ($nxtdltapmatrix) {
                  //     $nxtdltempdtls = mysqli_query($con, "UPDATE `module_approval_employee_details` SET `status` = '1' WHERE `main_parent_id` = '$parent_id'");
                  //     if($nxtdltempdtls){
                  //       $nxtdltjpdtls = mysqli_query($con, "UPDATE `module_approval_matrix_jp_details` SET `status` = '1' WHERE `main_parent_id` = '$parent_id'");
                  //       if($nxtdltjpdtls){
                  //         $nxtdltspdtls = mysqli_query($con, "UPDATE `module_approval_matrix_sp_details` SET `status` = '1' WHERE `main_parent_id` = '$parent_id'");
                  //       }
                  //     }
                  //   }
                  // } 
                  else {
                    $updtempdtls = mysqli_query($con, "UPDATE `module_approval_matrix` SET `audit_req`='$audit_req',`priority_req`='$priority_req',`final_stage_req`='$final_stage_req',`financial_status`='$financial_status',`cash_range_req`='$cash_range_req' WHERE id = '$parent_id'");
                    if ($updtempdtls) {
                      $dltapmatrix = mysqli_query($con, "DELETE FROM `module_approval_matrix_details` WHERE  `parent_id` = '$parent_id' AND status = '0'");
                      if ($dltapmatrix) {
                        $dltempdtls = mysqli_query($con, "DELETE FROM `module_approval_employee_details` WHERE `main_parent_id` = '$parent_id' AND status = '0'");
                        if ($dltempdtls) {
                          $dltposjpdtls = mysqli_query($con, "DELETE FROM `module_approval_matrix_jp_details` WHERE `main_parent_id` = '$parent_id' AND status = '0'");
                          if ($dltposjpdtls) {
                            $dltposspdtls = mysqli_query($con, "DELETE FROM `module_approval_matrix_sp_details` WHERE `main_parent_id` = '$parent_id' AND status = '0'");
                            if ($dltposjpdtls) {
                              $return = 1;
                            }
                          }
                        }
                      }
                    }

                    $cntapproval = count($_POST['cashaproval_stage' . $stageid]);
                    $totalSum = 0;
                    for ($z = 0; $z < $cntapproval; $z++) {
                      $ninc = $z + 1;
                      $nstageid = $ind . $ninc;
                      $stage_no = $_POST['cashstage_no' . $stageid][$z];

                      // Get the stage number and cast to integer if needed
                      $total_stage_no = (int) $_POST['cashstage_no' . $stageid][$z];
                      
                      // Store the stage number in the array
                      $stageNumbers[] = $total_stage_no;

                      $cashaproval_stage = isset($_POST['cashaproval_stage' . $stageid][$z]) ? $_POST['cashaproval_stage' . $stageid][$z] : " ";
                      $cashis_fixed = isset($_POST['cashis_fixed' . $stageid][$z]) ? $_POST['cashis_fixed' . $stageid][$z] : " ";
                      $cashabbr = isset($_POST['cashabbr' . $stageid][$z]) ? $_POST['cashabbr' . $stageid][$z] : " ";
                      $cashmessage = isset($_POST['cashmessage' . $stageid][$z]) ? $_POST['cashmessage' . $stageid][$z] : " ";
                      $cashtat = isset($_POST['cashtat' . $stageid][$z]) ? $_POST['cashtat' . $stageid][$z] : " ";

                      $is_parallel = isset($_POST['cashis_parallel' . $stageid][$z]) ? $_POST['cashis_parallel' . $stageid][$z] : 0;
                      if ($is_parallel == '0' || $is_parallel == '1') {
                          $emp_type = $cashabbr;
                      } else if($is_parallel == '2'){
                          $emp_type = 'JP';
                      }else if($is_parallel == '3'){
                        $emp_type = 'SP';
                      }else if($is_parallel == '4'){
                        $emp_type = 'CP';
                      }

                      $created_on = date('Y-m-d H:i:s');
                      $insemp = mysqli_query($con, "INSERT INTO module_approval_matrix_details (parent_id,stage_no,stage,emp_type,empid,remarks,tat,status,min_amt,max_amt,is_fixed,is_parallel,created_on,created_by) VALUES ('$parent_id','$stage_no','$cashaproval_stage','$emp_type','0','$cashmessage','$cashtat','1','$minamt','$maxamt','$cashis_fixed','$is_parallel','$created_on','$created_by')");
                      $dtls_instid = $con->insert_id;
                      if ($insemp) {
                          if($is_parallel == 0 || $is_parallel == 1){
                            //echo $stageid;echo "<br/>";
                            
                              $cashapprvemp = 'cashapprvemp' . $stageid . $ninc; 
                              $cntempdtl = (isset($_POST[$cashapprvemp]) && is_array($_POST[$cashapprvemp])) ? count($_POST[$cashapprvemp]) : 0;
                              for ($k = 0; $k < $cntempdtl; $k++) {
                                  $empnm = mysqli_real_escape_string($con, $_POST[$cashapprvemp][$k]);
                                  $insemp = mysqli_query($con, "INSERT INTO `module_approval_employee_details` (`main_parent_id`,`parent_id`, `stage_id`, `stage_name`, `emp_id` , `status`) VALUES ('$parent_id','$dtls_instid', '$stage_no', '$cashaproval_stage', '$empnm', '1')");
                              }
                          }else if($is_parallel == 2 || $is_parallel == 4){
                              $abbrjp_key = 'cash_abbrjp' . $stageid . $ninc;
                              $apprvemp_key = 'cashapprvemp' . $stageid . $ninc;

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
                              $return = 1;
                          }else if ($is_parallel == 3) {

                            // Handle Sequence Parallel (SP)
                            if (isset($_POST['cashgrp_val']) && is_array($_POST['cashgrp_val'])) {
                                foreach ($_POST['cashgrp_val'] as $groupid => $grp) {

                                    // Groupid should start with current stageid + ninc (ex: 121, 122 for stageid=12, ninc=1)
                                    if (strpos((string)$groupid, (string)($stageid . $ninc)) !== 0) {
                                        continue; // skip groups not belonging to this stage+substage
                                    }

                                    $abbrsqnc_key    = 'cashabbrGrp' . $groupid;
                                    $sqncapprvemp_key = 'cashapprvGrpemp' . $groupid;
                                    $grp_cnt_val     = isset($_POST['cashgrp_cnt_val'][$groupid]) ? $_POST['cashgrp_cnt_val'][$groupid] : 0;

                                    $abbrsqnc    = isset($_POST[$abbrsqnc_key]) ? $_POST[$abbrsqnc_key] : [];
                                    $apprvsqncemp = isset($_POST[$sqncapprvemp_key]) ? $_POST[$sqncapprvemp_key] : [];

                                    if ($grp == '1') { // Abbreviations
                                        foreach ($abbrsqnc as $abbr_val) {
                                            $abbr_val_safe = mysqli_real_escape_string($con, $abbr_val);
                                            mysqli_query($con, "INSERT INTO module_approval_matrix_sp_details (
                                                main_parent_id, parent_id, stage_id, stage_name, group_id, abbr_type, status
                                            ) VALUES (
                                                '$parent_id','$dtls_instid','$stage_no','$cashaproval_stage','$grp_cnt_val',
                                                '$abbr_val_safe','1')");
                                        }
                                    } elseif ($grp == '2') { // Employees
                                        foreach ($apprvsqncemp as $emp_val) {
                                            $emp_val_safe = mysqli_real_escape_string($con, $emp_val);
                                            mysqli_query($con, "INSERT INTO module_approval_matrix_sp_details (
                                                main_parent_id, parent_id, stage_id, stage_name, group_id, abbr_type, emp_id, status
                                            ) VALUES (
                                                '$parent_id','$dtls_instid','$stage_no','$cashaproval_stage','$grp_cnt_val',
                                                'IN','$emp_val_safe','1')");
                                        }
                                    }
                                }
                            }

                            $return = 1;
                          }
                      } else {
                        $return = 0;
                      }
                
                    }
                      $totalSum = count($stageNumbers);
                      $additionStr = implode('+', $stageNumbers);
                  }
                }
              }
            }
          }
          
        }
    }
    $prvs_total_stage = $_POST['prvs_total_stage'];
    $aprvl_remark = "Update $prvs_total_stage No of Stages to $totalSum No of Stages.";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $histry_query = mysqli_query($con, "INSERT INTO module_approval_matrix_history_details (parent_id,aprvl_remark,total_stage, created_by,aprvl_message,created_on,ip_address) VALUES ('$parent_id','$aprvl_remark','$totalSum','$created_by','$aprvl_message','$created_on','$ip_address')");
    echo $return;
  }else {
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
      exit;
    } else if ($total_duplicates > 0) {
      $return = "Duplicate Stage Not Allowed";
      exit;
    } else if ($total_duplicatespos > 0) {
      $return = "Duplicate Position Not Allowed";
      exit;
    } else {
      $dltapmatrix = mysqli_query($con, "DELETE FROM module_approval_matrix_details WHERE parent_id = '$parent_id'");
      if($dltapmatrix){
        $dltempdtls = mysqli_query($con, "DELETE FROM module_approval_employee_details WHERE main_parent_id = '$parent_id'");
        if($dltempdtls){
          $dltposjpdtls = mysqli_query($con, "DELETE FROM module_approval_matrix_jp_details WHERE main_parent_id = '$parent_id'");
          if($dltposjpdtls){
            $dltposspdtls = mysqli_query($con, "DELETE FROM module_approval_matrix_sp_details WHERE main_parent_id = '$parent_id'");
            if($dltposspdtls){
              $dltempdtls = mysqli_query($con, "UPDATE module_approval_matrix SET audit_req='$audit_req',priority_req='$priority_req',final_stage_req='$final_stage_req',financial_status='0',cash_range_req='0' WHERE id = '$parent_id'");
              if($dltempdtls){
                $cntemp = count($_POST['aproval_stage']);
                for ($j = 0; $j < $cntemp; $j++) {
                  $nstageid = $j + 1;
                  $stage_name = $_POST['aproval_stage'][$j];
                  $stage_no = $_POST['stage_no'][$j];
                  $stageid = $_POST['incid'][$j];
                  $abbr = $_POST['abbr'][$j];
                  $message = $_POST['message'][$j];
                  $tat = $_POST['tat'][$j];
                  $time = $_POST['time'][$j];
                  $minamt = isset($_POST['minamt'][$j]) ? $_POST['minamt'][$j] : "0";
                  $maxamt = isset($_POST['maxamt'][$j]) ? $_POST['maxamt'][$j] : "0";
                  $is_fixed = $_POST['is_fixed'][$j];
                  $is_parallel = isset($_POST['is_parallel'][$j]) ? $_POST['is_parallel'][$j] : 0;
                  if ($is_parallel == '0' || $is_parallel == '1') {
                      $emp_type = $abbr;
                  } else if($is_parallel == '2'){
                      $emp_type = 'JP';
                  }else if($is_parallel == '3'){
                    $emp_type = 'SP';
                  }else if($is_parallel == '4'){
                    $emp_type = 'CP';
                  }
                  $created_on = date('Y-m-d H:i:s');
                  if (!isset($stage_no)) {
                    continue;
                  } else {

                    $insemp = mysqli_query($con, "INSERT INTO module_approval_matrix_details (parent_id,stage_no, stage,emp_type,empid,remarks,tat,status,min_amt,max_amt,is_fixed,is_parallel,created_on,created_by) VALUES ('$parent_id','$stage_no','$stage_name','$emp_type','0','$message','$tat','1','0','0','$is_fixed','$is_parallel','$created_on','$created_by')");
                    $dtls_instid = $con->insert_id;
                    if ($insemp) {
                      if($is_parallel == 0 || $is_parallel == 1){
                          $apprvemp = 'apprvemp' . $stageid;
                          $cntempdtl = isset($_POST[$apprvemp]) && is_array($_POST[$apprvemp]) ? count($_POST[$apprvemp]) : 0;
                          for ($k = 0; $k < $cntempdtl; $k++) {
                          $empnm = mysqli_real_escape_string($con, $_POST[$apprvemp][$k]);
                          $insemp = mysqli_query($con, "INSERT INTO module_approval_employee_details (main_parent_id,parent_id, stage_id, stage_name, emp_id , status) VALUES ('$parent_id','$dtls_instid', '$stage_no', '$stage_name', '$empnm','1')");
                          }
                          $return = 1;
                      }else if($is_parallel == 2 || $is_parallel == 4){
                          $abbrjp_key = 'abbrjp' . $stageid;
                          $apprvemp_key = 'apprvemp' . $stageid;
                      
                          if (isset($_POST[$abbrjp_key]) && is_array($_POST[$abbrjp_key])) {
                              $abbrjp = $_POST[$abbrjp_key];
                              // First insert abbrjp values
                              foreach ($abbrjp as $abbr_val) {
                                  $abbr_val_safe = mysqli_real_escape_string($con, $abbr_val);
                                  mysqli_query($con, "INSERT INTO module_approval_matrix_jp_details 
                                      (main_parent_id, parent_id, stage_id, stage_name, abbr_type, status) 
                                      VALUES 
                                      ('$parent_id','$dtls_instid','$stage_no','$stage_name','$abbr_val_safe','1')"
                                  );
                              }
                          }
                      
                          if (isset($_POST[$apprvemp_key]) && is_array($_POST[$apprvemp_key])) {
                              $apprvemp = $_POST[$apprvemp_key];
                              // Then insert apprvemp values
                              foreach ($apprvemp as $emp_val) {
                                  $emp_code = mysqli_real_escape_string($con, $emp_val);
                                  mysqli_query($con, "INSERT INTO module_approval_matrix_jp_details 
                                      (main_parent_id, parent_id, stage_id, stage_name, abbr_type,emp_id, status) 
                                      VALUES 
                                      ('$parent_id','$dtls_instid','$stage_no','$stage_name','IN','$emp_code','1')"
                                  );
                              }
                          }
                          $return = 1;
                      }else if ($is_parallel == 3) {
                            if (isset($_POST['grp']) && is_array($_POST['grp'])) {

                              foreach ($_POST['grp'] as $groupid => $grp) {
                                //Match stage ID correctly (supports multi-digit stages too)
                                if (strpos(strval($groupid), strval($stageid)) !== 0) {
                                    continue; // Skip non-matching group
                                }
                                //$grp_cnt_val = $groupid;
                                $abbrsqnc_key = 'abbrGrp' . $groupid;
                                $sqncapprvemp_key = 'apprvGrpemp' . $groupid;
                                $grp_cnt_val = isset($_POST['grp_cnt_val'][$groupid]) ? $_POST['grp_cnt_val'][$groupid] : 0;

                                $abbrsqnc = isset($_POST[$abbrsqnc_key]) ? $_POST[$abbrsqnc_key] : array();
                                $apprvsqncemp = isset($_POST[$sqncapprvemp_key]) ? $_POST[$sqncapprvemp_key] : array();

                                if ($grp == '1') {
                                    // Position-based group
                                    foreach ($abbrsqnc as $abbr_val) {
                                        $abbr_val_safe = mysqli_real_escape_string($con, $abbr_val);
                                        mysqli_query($con, "INSERT INTO module_approval_matrix_sp_details (
                                            main_parent_id, parent_id, stage_id, stage_name, group_id, abbr_type, status
                                        ) VALUES (
                                            '$parent_id','$dtls_instid','$stage_no','$stage_name','$grp_cnt_val',
                                            '$abbr_val_safe','1')");
                                    }

                                } elseif ($grp == '2') {
                                    // Employee-based group
                                    foreach ($apprvsqncemp as $emp_val) {
                                        $emp_val_safe = mysqli_real_escape_string($con, $emp_val);
                                        mysqli_query($con, "INSERT INTO module_approval_matrix_sp_details (
                                            main_parent_id, parent_id, stage_id, stage_name, group_id, abbr_type, emp_id, status
                                        ) VALUES (
                                            '$parent_id','$dtls_instid','$stage_no','$stage_name','$grp_cnt_val',
                                            'IN','$emp_val_safe','1')");
                                    }
                                }
                              }

                            }
                            $return = 1;
                      }else {
                            $return = 0;
                      }

                    } else {
                      $return = 0;
                    }
                  } 
                }
              }
            }
          }
        }
      }
    }
    $prvs_total_stage = $_POST['prvs_total_stage'];
    $aprvl_remark = "Update $prvs_total_stage No of Stages to $cntemp No of Stages.";
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $histry_query = mysqli_query($con, "INSERT INTO module_approval_matrix_history_details (parent_id,aprvl_remark,total_stage, created_by,aprvl_message,created_on,ip_address) VALUES ('$parent_id','$aprvl_remark','$cntemp','$created_by','$aprvl_message','$created_on','$ip_address')");
    echo $return;
  }
}
?>