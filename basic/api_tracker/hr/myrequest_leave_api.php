<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
include_once('../../approvalmatrixfunction.php');
$data = json_decode(file_get_contents("php://input"));

if( !empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response=array();
    $response2=array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 



            $sqlwrkval="SELECT * FROM hr_leave_app WHERE created_by=$user_id ORDER BY id DESC ";
            $sql_fetchs = mysqli_query($con,$sqlwrkval);
            $cou = mysqli_num_rows($sql_fetchs);
	           if($cou > 0){
	              $ftchatdmonth = mysqli_query($con,"SELECT id, fyear, fmonth FROM hr_attendance_appr_details WHERE (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1");
                  $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
                  $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);
                  
                  if($ftchatdmonthrw>0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth !=NULL )
                  {
                      $month = $ftchatdmonthrs->fyear.'-'.$ftchatdmonthrs->fmonth;
                      //echo $month;
                  $date = new DateTime($month);
                  $date->modify('first day of next month');
              
                 
                      $ldt = $date->format('Y-m-d');
                  }
                  else{
                      $ldt = '2020-12-31';
                  }

              $url = "hr/leave/leave_apply_list_all.php";
              $menuid = getMenuById($con, $url);

              while ($fetch = mysqli_fetch_object($sql_fetchs)) {
                  
                  $sessionid = $user_id;
                  $stat = $fetch->first_approve_status;
                  $stage_no = $fetch->stage;
                  $dt = $fetch->created_on;
                  $datefomat = getdateformat($con); //D-M-Y
                  $dts = date($datefomat, strtotime($dt));
                  $table = "hr_leave_app_history";
                  $fieldname = "lv_id";
                  $refid = $fetch->id;
                  $refcolmn = "app_status";
                  $getfield = "stage_remark";
                  $empid = $fetch->created_by;
                  $deptid = getdeptid($con, $empid);
                  $approver_array = array();
                  $project_id = '';
                  $subproj_id = '';
                  $request_amount ='';
                  $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                  $approver_array[] = $employeeid;
                  
                  
                  
                  
                  //for stage...
                    switch ($stat) {
                      case 0:
                      case 2:
                          $datas = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                          break;
                      case 7:
                          $datas = "Self canceled by $fetch->c_name";
                          break;
                      default:
                          $datas = statuswithother($con, 'hr_leave_app_history', 'lv_id', $fetch->id, $stat, 'action_by');
                          break;
                    }

                  //for status...//for status color...//for stage color...  

                    $st_style = '';
                    $stg_cl = '';
                    switch ($stat) {
                      case '0':
                        $status = 'Raised';
                        $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                        $stg_cl .= '#cf8e09';
                          break;
                      case '6':
                        $status = 'Reject';
                        $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                        $stg_cl .= '#ed063ed6';
                          break;
                      case '7':
                        $status = 'Self Cancel';
                        $st_style .= '--bg-clr: #ff2f004f;--font-clr-white-rglr: #c91d12;--width100';
                        $stg_cl .= '#c91d12';
                          break;
                      case '3':
                        $status = 'Recheck';
                        $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                        $stg_cl .= '#a74402';
                          break;
                      case '4':
                        $status = 'Hold';
                        $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                        $stg_cl .= '#696cff';
                          break;
                      case '1':
                        $status = 'Final Stage';
                        $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                        $stg_cl .= '#419f0f';
                          break;
                      default:
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                        $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                        $stg_cl .= '#696cff';
                    }
                  
                  
                  
                $eid2=$fetch->name;// Here eid means employ's mstr_emp table id.
                                             
                 $qrysql="SELECT mstr_ref_id FROM mstr_emp WHERE id='$eid2'";
                 $qry2 = mysqli_query($con,$qrysql);
                $res2 = mysqli_fetch_object($qry2);
                $a2 = $res2->mstr_ref_id;
                if($a2 == 0){
                
                $ftchfrmsrvc2 = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eid2'");
                $mstrdata2 =mysqli_fetch_object($ftchfrmsrvc2);
                
                } else {
                
                $ftchfrmsrvc2 = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$a2'");
                $mstrdata2 =mysqli_fetch_object($ftchfrmsrvc2);
                }
                $detailsList = array_merge($detailsList,$row);
                    $result3['fullname']= $mstrdata2->fullname;
                    $result3['lname']= $mstrdata2->lname;
                    $result3['id']= $fetch->id;
                    $result3['req_no']= $fetch->req_no;
                    $cdatem = $fetch->created_on;
                    $reqdate= $req_datem = date('Y-m-d', strtotime($cdatem));
                    $result3['reqdate']= $reqdate;
                    $result3['from_date']= $fetch->from_date;
                    $result3['to_date']= $fetch->to_date;
                    $result3['lv_duration']= $fetch->lv_duration;
                    $result3['t_lv_apply']= $fetch->t_lv_apply;
                    $result3['stat']= $stat;
                    $result3['stg_cl']= $stg_cl;
                    $result3['stg_name']=$datas;
                             if($fetch->first_approve_status == '1'){
                              $apprvsts="Approved"; 
                            }else if ($fetch->first_approve_status == '2') {
                              $apprvsts="Rejected";
                            }
                            else if($fetch->first_approve_status == '0' && $fetch->reapply_status == '0' && $fetch->cncl_status == '2'){
                              $apprvsts="Auto Cancelled";
                            }
                            
                            else if($fetch->first_approve_status == '0' && $fetch->reapply_status == '0' && $fetch->cncl_status != '1'){
                              $apprvsts="Pending";
                            }
                            else if($fetch->first_approve_status == '0' && $fetch->reapply_status == '1'){
                              $apprvsts="ReApply";
                            }
                            else if($fetch->first_approve_status == '0' && $fetch->cncl_status == '1'){
                              $apprvsts="Self Cancelled";
                            }
                            else if($fetch->first_approve_status == '1' && $fetch->cncl_status == '1'){
                              $apprvsts="Leave Cancelled";
                            }
                    // $result3['aprv_sts']= $apprvsts;
                    $result3['aprv_sts']= $status;

                    
                      if($stat == 0 || $stat == 3){ 
                        $edit="edit";
                        }else{
                        $edit="disable edit";
                      }
                     
                    $result3['edit_sts']= $edit;
             
                array_push($response2,$result3);

               }
              }
         

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['data_details'] = $response2;

        //$result['query'] = $qrysql;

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