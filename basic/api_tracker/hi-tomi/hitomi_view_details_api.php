<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';

$data = json_decode(file_get_contents("php://input"));

if( !empty($data->id) && !empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $msg = $data->msg;  
    $id = $data->id; 
    $tab = $data->tab; 
    $response=array();
    $response2=array();
    $response4=array();
    $response5=array();
    $response6=array();
    $response7=array();
    $response8=array();
    $response9=array();
    $response10=array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

                if (!empty($msg)) {
                  $msg = $msg;
                }

              //  $resultsql= "SELECT x.* FROM hi_tomi_details x,hi_tomi_resperson_data a WHERE  x.hi_status IN ('0','4') AND x.`hi_raname` = '$user_id'  ORDER BY hi_id DESC limit 1";
              //   $resultqry = mysqli_query($con,$resultsql);
              //   $fetch = mysqli_fetch_object($resultqry);
                $resultsql = mysqli_query($con, "SELECT x.*,y.h_name,y.id as tools_id,z.fullname,z.id as rsid,a.pname,a.id as prjid,b.spname,b.id spid FROM hi_tomi_details x,`hi_tomi_tools` y, `mstr_emp` z,prj_project a,prj_subproject b WHERE x.`hi_tools`= y.`id` AND x.`hi_pid` = a.`id` AND x.`hi_spid` = b.`id` AND  x.`hi_created_by` = z.`id` AND  x.hi_id = '$id' ");
                $fetch = mysqli_fetch_object($resultsql);

                $result2['view_hitomi_details']= $fetch->hi_key;
                  $phid = $fetch->hi_parentid;
                  $resulth = mysqli_query($con, "SELECT * FROM hi_tomi_details  WHERE hi_id = '$phid' ");
                  $fetchh = mysqli_fetch_object($resulth);
                $result2['parent_task_id']= $fetchh->hi_key;
                $result2['parent_task_id_val']= $fetchh->hi_id;
                $result2['tools_id']= $fetch->tools_id;
                $result2['tools']= $fetch->h_name;
                $result2['description']= $fetch->hi_desc;
                $result2['due_date']= date("d/m/Y", strtotime($fetch->hi_duedate));
                    if ($fetch->no_of_extention > 0) {
                      $lastextdate= date("d/m/Y", strtotime($fetch->latest_extended_date));
                    } else {
                      $lastextdate= "";
                    }
                $result2['last_ext_date']= $lastextdate;
                $result2['no_of_ext']=$fetch->no_of_extention;
                    if ($fetch->no_of_extention > 0) {
                      $duedate = date('Y-m-d', strtotime($fetch->latest_extended_date));
                    } else {
                      $duedate = $fetch->hi_duedate;
                    }
                    $startdate = date('Y-m-d', strtotime($fetch->hi_created_on));
                    $datediff = abs((strtotime($duedate) - strtotime($startdate)));
                    $wdays =  round($datediff / 86400);
                    $no_of_working_days= ($wdays + 1);
                $result2['no_of_working_days']=$no_of_working_days;
                $result2['project_id']=$fetch->prjid;
                $result2['project']=$fetch->pname;
                    $cid = $fetch->hi_raname;
                    $eq = "SELECT * FROM `mstr_emp` WHERE `id`=" . $cid . "";
                    $efq = mysqli_query($con, $eq);
                    $egq = mysqli_fetch_object($efq);
                    if ($egq->mstr_ref_id == 0) {
                      $resultp = mysqli_query($con, "SELECT x.department_id,y.dept_name,z.fullname FROM `hr_employee_service_register` x,hr_department y,mstr_emp z  where x.department_id = y.id AND x.vertical_head = z.id AND x.emp_name = '$cid'");
                    } elseif ($egq->mstr_ref_id != 0) {
                      $name = $egq->fullname;
                      $resultp = mysqli_query($con, "SELECT x.department_id,y.dept_name,z.fullname FROM `hr_employee_service_register` x,hr_department y,mstr_emp z  where x.department_id = y.id AND x.vertical_head = z.id AND x.emp_name = '$name'");
                    }
                    $fetchp = mysqli_fetch_object($resultp);
                    $raisername= $egq->fullname;
                $result2['raiser_name']=$raisername;
                $result2['raiser_id']=$egq->id;
                $result2['sub_prj']=$fetch->spname;
                $result2['sub_prj_id']=$fetch->spid;
                $result2['dept']=$fetchp->dept_name;
                $result2['created_by']=$fetch->fullname;
                $result2['created_by_id']=$fetch->rsid;
                $result2['vertical_head']=$fetchp->fullname;
                $result2['creation_date']=date("d/m/Y h:m:s", strtotime($fetch->hi_created_on));
                $result2['priority']=$fetch->hi_priority;
                      if (!empty($fetch->hi_file)) {
                        $file = $fetch->hi_file;
                        $cmntfiles=explode(',', $file);
                        // foreach (explode(',', $file) as $newfile) {
                        //   $file_ext1 = strtolower(end(explode('.', $newfile)));
                        //   $extensions = array("jpeg", "jpg", "png");
                        //   if (in_array($file_ext1, $extensions) === true) {
                        //   $multipleattch= $newfile; 
                        //       } 
                        //       else {
                        //   $multipleattch= $newfile;
                        //       }
                        //       }
                      }
                      else {
                        $cmntfiles= [];
                      }
                $result2['multiple_attach']=$cmntfiles;
                $result2['last_update_date']=date("d/m/Y h:m:s", strtotime($fetch->hi_lastupdatedt));
                      if (!empty($fetch->hi_srcofhitomi)) {
                        $souceofhitomi= $fetch->hi_srcofhitomi;
                      } else {
                          $souceofhitomi= 'Not Available';
                      }
               $result2['source_of_hitomi']=$souceofhitomi;
                      if ($fetch->hi_status == 0) {
                        $status =  'Pending';
                        $color = "";
                      } else if ($fetch->hi_status == 1) {
                          $status =  'In Progress';
                      } else if ($fetch->hi_status == 2) {
                          $status =  'Completed By Responsible Person';
                      } else if ($fetch->hi_status == 3) {
                          $status =  'Completed By Raiser Person';
                      } else if ($fetch->hi_status == 4) {
                          $status =  'Reopen';
                      } else if ($fetch->hi_status == 5) {
                          $status =  'Hold';
                      }
                $result2['status']=$status;
                array_push($response,$result2);
                $sl = 0;

                $res = "SELECT * FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=" . $id . "";
                $eres = mysqli_query($con, $res);
                while ($resdata = mysqli_fetch_object($eres)) {
                $cpid = $resdata->hir_respersonid;
                $sl++;
                      $eqp = "SELECT * FROM `mstr_emp` WHERE `id`=" . $cpid . "";
                      $efqp = mysqli_query($con, $eqp);
                      $egqp = mysqli_fetch_object($efqp);
                      if ($egqp->mstr_ref_id == 0) {
                        $resultpp = mysqli_query($con, "SELECT x.department_id,y.dept_name,z.fullname,z.designation FROM `hr_employee_service_register` x,hr_department y,mstr_emp z  where x.department_id = y.id AND x.vertical_head = z.id AND  x.emp_name = '$cpid'");
                      } elseif ($egqp->mstr_ref_id != 0) {
                        $name = $egqp->fullname;
                        $resultpp = mysqli_query($con, "SELECT x.department_id,y.dept_name,z.fullname,z.designation FROM `hr_employee_service_register` x,hr_department y,mstr_emp z  where x.department_id = y.id AND x.vertical_head = z.id AND  x.emp_name = '$name'");
                      }
                      $fetchpp = mysqli_fetch_object($resultpp);
                $result3['sl_no']= $sl;
                $result3['responsible_person']= $egqp->fullname;
                $result3['designation']= $egqp->designation;
                $result3['responsible_person_id']= $egqp->id;
                $result3['dept_name']= $fetchpp->dept_name;
                //$result3['designation']= $fetchpp->designation;
                $result3['vertical_head']= $fetchpp->fullname;
                array_push($response2,$result3);
                    }

                $rsll = 0;
                $resultssqry="SELECT * FROM `hi_tomi_details` WHERE hi_parentid = '$id'";
                $resultss = mysqli_query($con,$resultssqry); 
                $numrowss = mysqli_num_rows($resultss);
               if ($numrowss > 0) {
                      while ($rowsr = mysqli_fetch_object($resultss)) {
                        $rsll++;
                          $result4['sub_task']= $rsll;
                                $toolid = $rowsr->hi_tools;
                                $resulttool = mysqli_query($con, "SELECT * FROM `hi_tomi_tools` WHERE id = '$toolid'");
                                $rowtool = mysqli_fetch_object($resulttool);
                                $tools= $rowtool->h_name;
                          $result4['tools']= $tools;
                          $result4['description']= $rowsr->hi_desc;
                                $subpid = $rowsr->hi_pid;
                                $sqlprj = mysqli_query($con, "SELECT * FROM `prj_project`  where id = " . $subpid . " ");
                                $getsprj = mysqli_fetch_object($sqlprj);
                                $pname= $getsprj->pname;
                          $result4['project']= $pname;    
                                $spid = $rowsr->hi_spid;
                                $sqlsubprj = mysqli_query($con, "SELECT * FROM `prj_subproject`  where id = " . $spid . " ");
                                $getsubprj = mysqli_fetch_object($sqlsubprj);
                                $subprj= $getsubprj->spname;
                          $result4['sub_project']= $subprj; 
                                $raid = $rowsr->hi_raname;
                                $eq = "SELECT * FROM `mstr_emp` WHERE `id`=" . $raid . "";
                                $efq = mysqli_query($con, $eq);
                                $egq = mysqli_fetch_object($efq);
                                $assigned_by= $egq->fullname;
                          $result4['assigned_by']= $assigned_by; 
                                $sll = 0;
                                $sub_id = $rowsr->hi_id;
                                $resultpqry= "SELECT * FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=" . $sub_id . "";
                                 $resultp = mysqli_query($con,$resultpqry);
                                while ($fetchp = mysqli_fetch_object($resultp)) {
                                $sll++;
                                $resid = $fetchp->hir_respersonid;
                                $eq = "SELECT * FROM `mstr_emp` WHERE `id`=" . $resid . "";
                                $efq = mysqli_query($con, $eq);
                                $eres = mysqli_fetch_object($efq);
                                $assign_to=$eres->fullname;
                                $result6['sub_task_id']= $rsll; 
                                $result6['assigned_to']= $assign_to; 
                                array_push($response6,$result6);
                                }
                          $cid = $rowsr->hi_created_by;
                          $resultp = mysqli_query($con, "SELECT * FROM  `mstr_emp`  WHERE id='$cid'");
                          $fetchc = mysqli_fetch_object($resultp);
                          $created_by= $fetchc->fullname;
                          $result4['created_by']= $created_by; 
                          $result4['created_on']= $rowsr->hi_created_on; 
                          array_push($response4,$result4);

                  }
              }
                  $rs = 0;
                  $resultrm = mysqli_query($con, "SELECT x.hi_created_by,y.updated_by_name,y.remark,y.updated_on,y.status_type,y.attachment,y.extended_date FROM `hi_tomi_details` x, hi_tomi_status_details y WHERE x.hi_id = y.task_id AND y.task_id = '$id' ");
                  $numrowsrm = mysqli_num_rows($resultrm);
                  if ($numrowsrm > 0) {
                      while ($rowsrm = mysqli_fetch_object($resultrm)) {
                        $rs++;
                        $result7['sl_no']= $rs;
                            if ($rowsrm->status_type == '1') {
                              $status = 'Reopen';
                              $color = 'color:#ffa500';
                            }
                            if ($rowsrm->status_type == '3') {
                                $status = 'Complete';
                                $color = 'color:#008000';
                            }
                            if ($rowsrm->status_type == '4') {
                                $status = 'Reject';
                                $color = 'color:red';
                            }
                            if ($rowsrm->status_type == '5') {
                                $status = 'Hold';
                                $color = 'color:#0000ff';
                            }
                            if ($rowsrm->status_type == '2') {
                              $status = 'Re-schedule';
                              $color = 'color:#eea236';
                          }
                        $result7['status']= $status;
                        $result7['color']= $color;
                            if (!empty($rowsrm->remark)) {
                              $remark= $rowsrm->remark;
                            } else {
                              $remark= 'N/A';
                            }
                        $result7['remark']= $remark;
                            if (!empty($rowsrm->remark)) {
                              $remarks= $rowsrm->remark;
                            } else {
                              $remarks= 'N/A';
                            } 
                            if (!empty($rowsrm->attachment)) {
                              $file = $rowsrm->attachment;
                              $cmntfile=explode(',', $file);
                              // foreach (explode(',', $file) as $newfile) {
                              //   $file_ext1 = strtolower(end(explode('.', $newfile)));
                              //   $extensions = array("jpeg", "jpg", "png");
                              //   if (in_array($file_ext1, $extensions) === true) {
                              //       $filename= $newfile; 
                              //           } else {
                              //       $filename= $newfile;
                              //       }
                              //       }
                                    } else {
                                    $cmntfile= [];
                                    }
                        $result7['file_name']= $cmntfile; 
                        $result7['updated_by']= $rowsrm->updated_by_name;
                        if ($rowsrm->status_type == '2') {  $schdate= date("Y-m-d", strtotime($rowsrm->extended_date)); }else {$schdate= 'NA';}
                        $result7['reschedule_time']= $schdate; 
                        $result7['date_time']= $rowsrm->updated_on;   
                        array_push($response7,$result7);
                      }

                  }
                    $rsl = 0;
                        $resultcm = mysqli_query($con, "SELECT * FROM `hi_tomi_comments` WHERE hc_hid = '$id'");
                        $numrowsc = mysqli_num_rows($resultcm);
                        if ($numrowsc > 0) {
                          while ($rowscm = mysqli_fetch_object($resultcm)) {
                            $rsl++;
                            $result5['sl_no']= $rsl;
                                $hemp = $rowscm->created_by;
                                $resulthe = mysqli_query($con, "SELECT * FROM  `mstr_emp`  WHERE id='$hemp'");
                                $fetchhe = mysqli_fetch_object($resulthe);
                                $created_by= $fetchhe->fullname;
                            $result5['created_by']= $created_by;
                                if (!empty($rowscm->hc_comment)) {
                                  $commitments= $rowscm->hc_comment;
                                } else {
                                  $commitments= 'N/A';
                                }
                            $result5['commitments']= $commitments;
                                  if (!empty($rowscm->hc_file)) {
                                    $file = $rowscm->hc_file;
                                    $multfile=explode(',', $file);
                                    // foreach (explode(',', $file) as $newfile) {
                                    // $file_ext1 = strtolower(end(explode('.', $newfile)));
                                    // $extensions = array("jpeg", "jpg", "png");
                                    // if (in_array($file_ext1, $extensions) === true) {
                                    //  $filename= $newfile;
                                    // } else { 
                                    //   $filename= $newfile; 
                                    // }
                                    // }
                                    } else {
                                      $multfile= [];
                                    }
                              $result5['file_name']= $multfile;
                              $result5['created_on']=$rowscm->created_on;
                              array_push($response5,$result5);
                          }
                        }
                        $rsll = 0;
                            $resultsrqry="SELECT * FROM `hitomi_action_msg` WHERE ha_hid = '$id'";
                            $resultsrsql = mysqli_query($con,$resultsrqry);
                          $numrows = mysqli_num_rows($resultsrsql);
                          if ($numrows > 0) {
                            while ($rowsr = mysqli_fetch_object($resultsrsql)) {
                              $rsll++;
                              $result8['sl_no']= $rsll;
                                  $hemp = $rowsr->ha_created_by;
                                  $resulthe = mysqli_query($con, "SELECT * FROM  `mstr_emp`  WHERE id='$hemp'");
                                  $fetchhe = mysqli_fetch_object($resulthe);
                                  $created_by= $fetchhe->fullname;
                              $result8['created_by']= $created_by;
                              $result8['comments']=$rowsr->ha_action;
                              $result8['created_on']=$rowsr->ha_created_on;
                              array_push($response8,$result8);
                            }
                          }
                         
                          $resulteqry="SELECT * FROM `hi_tomi_comments` WHERE created_by = '$user_id' AND hc_hid =
                          '$id'";
                          $resulte = mysqli_query($con,$resulteqry);
                          $numrowe = mysqli_num_rows($resulte);
                          $res = mysqli_query($con,  "SELECT * FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=" . $id . " AND
                          hir_respersonid ='$user_id'");
                          $numrowr = mysqli_num_rows($res);

                          if ((($numrowr > 0) && (($fetch->hi_status == 0) || ($fetch->hi_status == 1) || ($fetch->hi_status == 4)
                          || ($fetch->hi_status == 5))) || ($user_id == $fetch->hi_raname) || ($user_id == $fetch->hi_created_by)) { 
                          $reschedulebtnshow=$fetch->hi_id; 
                          $reschedulebtnshowsts="active"; 
                          $result9['btnvalreschedule']=$reschedulebtnshow;
                          $result9['reschedulests']=$reschedulebtnshowsts;
                          }else{
                              $reschedulebtnshowsts="In active";
                              $result9['reschedulests']=$reschedulebtnshowsts; 
                          }
                          if (($user_id == $fetch->hi_raname) || ($numrowr > 0) && (($fetch->hi_status == 0) || ($fetch->hi_status == 1) || ($fetch->hi_status == 4) || ($fetch->hi_status == 5))) { 
                              
                            $statusbtnval=1;
                            $statusbtnsts="active";
                            $result9['btnvalstatus']=$statusbtnval;
                            $result9['statussts']=$statusbtnsts;
                          }else{
                              $statusbtnsts="In active"; 
                              $result9['statussts']=$statusbtnsts;
                          } 
                          if ((($numrowr > 0) || ($user_id == $fetch->hi_raname) || ($user_id == $fetch->hi_created_by)) &&
                            (($fetch->hi_status == 0) || ($fetch->hi_status == 1) || ($fetch->hi_status == 4) || ($fetch->hi_status == 5))) { 
                            $subtaskbtnval= $fetch->hi_id; 
                            $subtaskbtnsts="active";
                            $result9['btnvalsubtask']=$subtaskbtnval;
                            $result9['subtasksts']=$subtaskbtnsts;
                          }else{
                              $subtaskbtnsts="In active"; 
                              $result9['subtasksts']=$subtaskbtnsts;
                          } 
                          array_push($response9,$result9);
                        
                                        
                          if (($numrowr > 0) && ($user_id == ($fetch->hi_raname))) { 
                              
                                      if ($fetch->hi_status == '1') {
                                      $result10 = array (
                                              array(
                                                  "stsname" => "Hold",
                                                  "btnval" => "5"
                                              ),
                                              array(
                                                "stsname" => "Completed",
                                                "btnval" => "3"
                                              ),
                                              array(
                                                "stsname" => "Reopen",
                                                "btnval" => "4"
                                              )
                                          );
                                      }  
                                      elseif ($fetch->hi_status == '5') {
                                        $result10 = array (
                                          array(
                                              "stsname" => "In Progress",
                                              "btnval" => "1"
                                          ),
                                          array(
                                            "stsname" => "Completed",
                                            "btnval" => "3"
                                          ),
                                          array(
                                            "stsname" => "Reopen",
                                            "btnval" => "4",
                                          )
                                        );
                                      }  
                                      elseif ($fetch->hi_status == '3') {
                                        $result10 = array (
                                          array(
                                              "stsname" => "In Progress",
                                              "btnval" => "1"
                                          ),
                                          array(
                                            "stsname" => "Hold",
                                            "btnval" => "5"
                                          ),
                                          array(
                                            "stsname" => "Reopen",
                                            "btnval" => "4"
                                          )
                                        );
                                      }  
                                      elseif ($fetch->hi_status == '4') {
                                        $result10 = array (
                                          array(
                                              "stsname" => "In Progress",
                                              "btnval" => "1"
                                          ),
                                          array(
                                            "stsname" => "Hold",
                                            "btnval" => "5"
                                          ),
                                          array(
                                            "stsname" => "Completed",
                                            "btnval" => "3"
                                          )
                                        );
                                      } else{
                                          $result10 = array (
                                              array(
                                                  "stsname" => "In Progress",
                                                  "btnval" => "1"
                                              ),
                                              array(
                                                  "stsname" => "Hold",
                                                  "btnval" => "5"
                                              ),
                                              array(
                                                "stsname" => "Completed",
                                                "btnval" => "3"
                                              ),
                                              array(
                                                "stsname" => "Reopen",
                                                "btnval" => "4"
                                              )
                                          );
                                      }
                                  
                                  } 
                                  elseif ($user_id == ($fetch->hi_raname)) { 
                                      if ($fetch->hi_status == '5') {
                                      
                                        $result10 = array (
                                            array(
                                                "stsname" => "Reopen",
                                                "btnval" => "4"
                                            ),
                                            array(
                                              "stsname" => "Completed",
                                              "btnval" => "3"
                                            )
                                        );
                                      } 
                                      
                                      elseif ($fetch->hi_status == '3') {
                                        $result10 = array (
                                          array(
                                              "stsname" => "Reopen",
                                              "btnval" => "4"
                                          ),
                                          array(
                                            "stsname" => "Hold",
                                            "btnval" => "5"
                                          )
                                      );
                                      
                                      }  
                                      
                                      elseif ($fetch->hi_status == '4') {
                                      
                                        $result10 = array (
                                          array(
                                              "stsname" => "Completed",
                                              "btnval" => "3"
                                          ),
                                          array(
                                            "stsname" => "Hold",
                                            "btnval" => "5"
                                          )
                                      );
                                      }else{
                                            $result10 = array (
                                              array(
                                                  "stsname" => "Completed",
                                                  "btnval" => "3"
                                              ),
                                              array(
                                                  "stsname" => "Reopen",
                                                  "btnval" => "4"
                                              ),
                                              array(
                                                "stsname" => "Hold",
                                                "btnval" => "5"
                                              )
                                            );
                                      }  
                                    
                                  }
                                  else if ($numrowr > 0) { 
                                      
                                      if ($fetch->hi_status == '1') {
                                        $result10 = array (
                                          array(
                                              "stsname" => "Completed",
                                              "btnval" => "2"
                                          ),
                                          array(
                                            "stsname" => "Hold",
                                            "btnval" => "5"
                                          )
                                        );
                                      }
                                      elseif ($fetch->hi_status == '5') {
                                      
                                        $result10 = array (
                                          array(
                                              "stsname" => "Completed",
                                              "btnval" => "2"
                                          ),
                                          array(
                                            "stsname" => "In Progress",
                                            "btnval" => "1"
                                          )
                                        );
                                      }  
                                      elseif ($fetch->hi_status == '3') {
                                        $result10 = array (
                                          array(
                                              "stsname" => "Hold",
                                              "btnval" => "5"
                                          ),
                                          array(
                                            "stsname" => "In Progress",
                                            "btnval" => "1"
                                          )
                                        );
                                      } else{
                                          $result10 = array (
                                              array(
                                                  "stsname" => "Completed",
                                                  "btnval" => "2"
                                              ),
                                              array(
                                                  "stsname" => "Hold",
                                                  "btnval" => "5"
                                              ),
                                              array(
                                                "stsname" => "In Progress",
                                                "btnval" => "1"
                                              )
                                        );
                                      } 
                                  } 
                                  

                           


                



        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['all_details'] = $response;
        $result['responsible_data'] = $response2;
        $result['subtask_details'] = $response4;
        $result['assign_to'] = $response6;
        $result['status_details'] = $response7;
        $result['comment_details'] = $response5;
        $result['action_message'] = $response8;
        $result['button_details'] = $response9;
        $result['status_button_details'] = $result10;
        //$result['query']=$resulteqry;
       

        }else{
                http_response_code(401);
                $result['status'] = "401";
                $result['message'] = "Credential mis Matched.";    
            } 
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>