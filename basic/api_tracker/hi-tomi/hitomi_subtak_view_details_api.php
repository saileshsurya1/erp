<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';

$data = json_decode(file_get_contents("php://input"));

if( !empty($data->hsid) && !empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $msg = $data->msg;  
    $id = $data->id; 
    $hsid = $data->hsid; 
    $tab = $data->tab; 
    $prj = $data->prj; 
    $response=array();
    $response2=array();
    $response3=array();
    $response4=array();
    $response5=array();
    $response6=array();
    $response7=array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

                $resulths = mysqli_query($con, "SELECT * FROM hi_tomi_details WHERE hi_id = '$hsid' ");
                $fetchs = mysqli_fetch_object($resulths);
                $result7['description']=$fetchs->hi_desc;
                array_push($response7,$result7);

                $hid = $fetchs->hi_tools;
                $eqtool = "SELECT * FROM `hi_tomi_tools` ";
                $efqtool = mysqli_query($con, $eqtool);
                while ($egqtool = mysqli_fetch_object($efqtool)) {
                  $result2['toolsid']=$egqtool->id;
                  $result2['toolsname']=$egqtool->h_name;
                  array_push($response2,$result2);
                }
                $pq = "SELECT * FROM `prj_project`";
                $pfq = mysqli_query($con, $pq);
                while($pgq = mysqli_fetch_object($pfq)){
                  $result3['prjid']=$pgq->id ;
                  $result3['project_name']=$pgq->pname ;
                  array_push($response3,$result3);

                }
                $sql = mysqli_query($con,"SELECT * FROM `prj_subproject`  where pid = ".$prj." Order By `spname` ASC");
                while ($getsprj = mysqli_fetch_object($sql))
                  {
                    $result4['subprjid']=$getsprj->id ;
                    $result4['sub_project_name']=$getsprj->spname ;
                    array_push($response4,$result4);
                  }
                $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                $efq = mysqli_query($con, $eq);
                while($egq = mysqli_fetch_object($efq)){
                  $result5['raiser_id']=$egq->id;
                  $result5['raiser_name']=$egq->fullname ;
                  array_push($response5,$result5);
                }
                $array = array();
                $res = "SELECT * FROM `hi_tomi_resperson_data` WHERE `hir_parentid`=".$hsid."";
                $eres = mysqli_query($con, $res);
                while($resdata = mysqli_fetch_object($eres)){
                $array[] = $resdata->hir_respersonid;

                }
                $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                $efq = mysqli_query($con, $eq);
                while ($egq = mysqli_fetch_object($efq)) {
                  $result6['res_prsn_id']=$eid = $egq->id;
                  $result6['res_prsn_name']=$egq->fullname;
                  array_push($response6,$result6);
                }
               


                



        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['tool_details'] = $response2;
        $result['project_details'] = $response3;
        $result['sub_project_details'] = $response4;
        $result['raiser_details'] = $response5;
        $result['responsible_prsn'] = $response6;
        $result['other_details'] = $response7;

        //$result['query']=$resultpqry;
       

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