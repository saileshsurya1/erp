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

              $sql_ftchat = mysqli_query($con,"SELECT a.*,x.`lv_app_req`,x.`unique_id` as uniqueIds,x.`self_cnl_status`,x.`first_approve_status` AS first ,x.`stage` AS cl_stage,x.`created_by`,x.`unique_id` as x_uni,x.id as cnl_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_cancel` x,`hr_leave_app` a,`mstr_emp` z ,`hr_location` y WHERE  x.`lv_app_req`=a.`req_no` AND x.`created_by` = z.`id` AND a.`location`= y.`id` AND x.`created_by` = '$user_id' ORDER BY x.id DESC");
              
              
              $url = "hr/leave/leave_cancel_list_all.php";
              $menuid = getMenuById($con, $url);
              while($fetch_listat = mysqli_fetch_object($sql_ftchat)){
                  $sessionid = $user_id;
                  $stat = $fetch_listat->first;
                  $stage_no = $fetch_listat->cl_stage;
                  $dt = $fetch_listat->created_on;
                  $datefomat = getdateformat($con); //D-M-Y
                  $dts = date($datefomat, strtotime($dt));
                  $table = "hr_leave_cancel_history";
                  $fieldname = "lv_id";
                  $refid = $fetch_listat->cnl_id;
                  $refcolmn = "app_status";
                  $getfield = "stage_remark";
                  $empid = $fetch_listat->created_by;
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
                          $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                          break;
                      case 7:
                          $data = "Self canceled by $fetch_listat->fullname";
                          break;
                      default:
                          $data = statuswithother($con, 'hr_leave_cancel_history', 'lv_id', $fetch_listat->cnl_id, $stat, 'action_by');
                          break;
                    }
    
                  //for status...//for status color...//for stage color...  
    
                    $st_style = '';
                    $stg_cl = '';
                    switch ($stat) {
                      case '0':
                        $status = 'Raised';
                        $stg_cl .= '#cf8e09';
                          break;
                      case '6':
                        $status = 'Reject';
                        $stg_cl .= '#ed063ed6';
                          break;
                      case '7':
                        $status = 'Self Cancel';
                        $stg_cl .= '#c91d12';
                          break;
                      case '3':
                        $status = 'Recheck';
                        $stg_cl .= '#a74402';
                          break;
                      case '4':
                        $status = 'Hold';
                        $stg_cl .= '#696cff';
                          break;
                      case '1':
                        $status = 'Final Stage';
                        $stg_cl .= '#419f0f';
                          break;
                      default:
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                        $stg_cl .= '#696cff';
                    }
                  
                  
                  
              //--------------------------------------------------Fetching full name and location name.
              $eidat=$fetch_listat->name;// Here eid means employ's mstr_emp table id.
              
              $qryat = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eidat'");
              $resat = mysqli_fetch_object($qryat);
              $aat = $resat->mstr_ref_id;
              if($aat == 0){
              
              $ftchfrmsrvcat = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eidat'");
              $mstrdataat =mysqli_fetch_object($ftchfrmsrvcat);
              
              } else {
              
              $ftchfrmsrvcat = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$aat'");
              $mstrdataat =mysqli_fetch_object($ftchfrmsrvcat);
              
              
              }
      
                $detailsList = array_merge($detailsList,$fetch_listat);
                    $result3['fullname']= $mstrdataat->fullname;
                    $result3['lname']= $mstrdataat->lname;
                    $result3['req_no']= $fetch_listat->req_no;
                    $cdate = $fetch_listat->created_on;
                    $reqdate = date('Y-m-d', strtotime($cdate));
                    $result3['reqdate']= $reqdate;
                    $result3['from_date']= $fetch_listat->from_date;
                    $result3['to_date']= $fetch_listat->to_date;
                    $result3['lv_duration']= $fetch_listat->lv_duration;
                    $result3['t_lv_apply']= $fetch_listat->t_lv_apply;
                    $result3['cnl_id']= $fetch_listat->cnl_id;
                    $result3['lv_app_req']= $fetch_listat->lv_app_req;
                    $result3['stage']= $data;
                    $result3['stgstatus']= $status;
                    $result3['colour']= $stg_cl;
                    
                    $result3['unique_id']= $fetch_listat->uniqueIds; //----Sanjaya

                               if($fetch_listat->first == '1'){
                                $apprvsts= "Approved";
                              }
                              elseif ($fetch_listat->first == '2') {
                                $apprvsts= "Rejected";
                              }elseif ($fetch_listat->self_cnl_status == '1') {
                                $apprvsts= "Self Canceled";
                              }
                              
                              elseif($fetch_listat->first == '0' && $fetch_listat->self_cnl_status == '0'){
                                $apprvsts= "Pending";
                              }
                    $result3['aprv_sts']= $apprvsts;
             
                array_push($response2,$result3);

               }
              }
         

        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['data_details'] = $response2;

        //$result['query'] = $sqlwrkval;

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