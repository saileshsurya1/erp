<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if( !empty($data->data_id) && !empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $id = $data->data_id; 
    $response=array();
    $response2=array();
    $module = array();
    $moduleid =array();
    $submodule = array();
    $submoduleid =array();
    $subsubmodule = array();
    $subsubmoduleid =array();
    $nextsubmodule = array();
    $nextsubmoduleid =array();
    
  
    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
        //echo "SELECT * FROM `it_dev_task_create` WHERE `id`='$id'";
       $ftchdtls = mysqli_query($con, "SELECT * FROM `it_dev_task_create` WHERE `id`=".$id );
       $ftchdtlsrs = mysqli_fetch_object($ftchdtls);
       $status = $ftchdtlsrs->status;

       //Request by name....
       $resultrs['req_by']= $data->user_id;
       $resultrs['req_dt']= date('d-m-Y');
        
       //Requirement Type...
        if ($ftchdtlsrs->task_type == 4) {$resultrs['requirementvalue']='4';$resultrs['requirementtype'] = 'Complain'; }
        if ($ftchdtlsrs->task_type == 5) {$resultrs['requirementvalue']='5';$resultrs['requirementtype'] = 'Issue'; }
        if ($ftchdtlsrs->task_type == 2) {$resultrs['requirementvalue']='2';$resultrs['requirementtype'] = 'Modification'; } 
        if ($ftchdtlsrs->task_type == 6) {$resultrs['requirementvalue']='6';$resultrs['requirementtype'] = 'Improvement'; } 
        //Module...
        $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$ftchdtlsrs->modul'");
        $ftchmod = mysqli_fetch_object($getmod);
        $module =  $ftchmod->menu_nme; 
        $resultrs['module']= $module;
        $resultrs['moduleid'] = $ftchdtlsrs->modul;
        //Sub Module...
        $getsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$ftchdtlsrs->sub_modul'");
         $ftchsubmod = mysqli_fetch_object($getsubmod);
            $submodule =  $ftchsubmod->menu_nme; 
        $resultrs['submodule'] = $submodule;
        $resultrs['submoduleid'] = $ftchdtlsrs->sub_modul;
        //Sub-Sub Module...
        $get_arr_cal2 = mysqli_query($con, "SELECT * FROM `master_menu` WHERE id='$ftchdtlsrs->sub_sub_module'");
         $get_arr_cal_res2 = mysqli_fetch_object($get_arr_cal2);
               $subsubmodule= $get_arr_cal_res2->menu_nme;
               $subsubmoduleid= $get_arr_cal_res2->id;
        $resultrs['subsubmodule'] = $subsubmodule;
        $resultrs['subsubmoduleid'] = $subsubmoduleid;
        //Next-Sub Module...
        $get_arr_cal3 = mysqli_query($con, "SELECT * FROM `master_menu` WHERE id='$ftchdtlsrs->next_sub_module'");
            $get_arr_cal_res3 = mysqli_fetch_object($get_arr_cal3);
               $nextsubmodule= $get_arr_cal_res3->next_sub_module;
               $nextsubmoduleid= $get_arr_cal_res3->id;
        $resultrs['nextsubmodule'] = $nextsubmodule;
        $resultrs['nextsubmoduleid'] = $nextsubmoduleid;
       //Fetching task type....
        $resultrs['title'] = $ftchdtlsrs->title;
        $resultrs['description'] = $ftchdtlsrs->description;
        $resultrs['attach'] = $ftchdtlsrs->attachment;
        $resultrs['url'] = $ftchdtlsrs->url;

        array_push($response,$resultrs); 
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['edit_details'] = $response;

    }
    else{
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