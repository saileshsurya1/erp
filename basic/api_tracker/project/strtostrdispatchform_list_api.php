<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
include_once('../functions.php');

$data = json_decode(file_get_contents("php://input"));

if( !empty($data->id) && !empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $id = $data->id; 
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response=array();
    $response2=array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 



            $sqlwrkval="SELECT x.*,y.`fullname`, z.`inventory_name` FROM `prj_str_dsptch` x, `mstr_emp` y, `prj_inventory` z WHERE x.`id` = '$id' AND x.`req_by_id` = y.`id` AND x.`frm_str` = z.`id` ";

            $sql_fetch = mysqli_query($con,$sqlwrkval);


           while($row = mysqli_fetch_assoc($sql_fetch)){
               $unqid=$row['unique_id'];
               $detailsList = array_merge($detailsList,$row);
               $req_no=$row['req_no'];
               $req_dt=$row['req_dt'];
               $req_by_id=$row['req_by_id'];
               $fullname=$row['fullname'];
               $to_store=$row['to_str'];
               $orgid=$row['orgn_id'];
               $remark=$row['remark'];
               $sel1 = "SELECT * from prj_organisation WHERE status = '1' and id='$orgid' ";
               $res1 = mysqli_query($con,$sel1); 
               $getunitor1 = mysqli_fetch_object($res1);
               $org= $getunitor1->organisation;
               $fromstoresql="SELECT x.*,y.`inventory_name` FROM `prj_str_dsptch` x, `prj_inventory` y WHERE x.`req_no` = '$req_no' AND x.`frm_str` = y.`id` ";
               $fromstoreqry=mysqli_query($con,$fromstoresql);
               $ftchstr = mysqli_fetch_object($fromstoreqry);
               $frmstrname=$ftchstr->inventory_name;
               $frmstrid=$ftchstr->frm_str;

               $inc = mysqli_query($con,"SELECT x.*,y.`inventory_name` FROM `prj_str_dsptch` x, `prj_inventory` y WHERE x.`req_no` = '$req_no' AND x.`to_str` = y.`id`");
               $ftinc = mysqli_fetch_object($inc); 
               $tostore= $ftinc->inventory_name;
               $tostoreid= $ftinc->to_str;
   
               


            $sqlfetchmat= "SELECT y.*, z.`material_name`,z.`id` as matid FROM `prj_str_mtrl` y, `prj_material` z WHERE y.`unique_id` = '$unqid' AND y.`mtrl_name` = z.`id` ";
            $sql_fetchm = mysqli_query($con,$sqlfetchmat);
            while ($fetchs = mysqli_fetch_object($sql_fetchm)) {

               $result2['material_name']= $fetchs->material_name;
               $result2['material_id']= $fetchs->matid;
               $result2['uom']= $fetchs->uom;
               $query_chk2="SELECT * FROM `prj_godown_stock` WHERE `godown_id`='$frmstrid' AND `material_id`='$fetchs->matid'  and `org_id`='$orgid' and status='1' ";
                  $result_chk2=mysqli_query($con , $query_chk2);
                  $row_chk2=mysqli_fetch_object($result_chk2);

               $godown_stock=get_godown_stock($con,$orgid,$frmstrid,$fetchs->matid);
               $result2['stck_qty']= $godown_stock;
               $result2['reqd_qty']= $fetchs->reqd_qty;

               $pqtsql="SELECT SUM(y.`dsptch_qty`) as dqty FROM `prj_str_ttl` x, `prj_str_ttl_mat` y WHERE x.`row_id` = '$id' AND x.`req_no` = '$req_no' AND x.`unique_id` = y.`unique_id` AND y.`mtrl_name` = '$fetchs->matid' ";
               $pqt = mysqli_query($con,$pqtsql);
               $ftpq = mysqli_fetch_object($pqt);
               $lftqt = $fetchs->reqd_qty - $ftpq->dqty;
               $result2['tot_dispatched']= $ftpq->dqty;
               $result2['pndng_qty']= $lftqt;


               array_push($response,$result2);
           }
         }

         


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['tostore'] = $tostore;
        $result['tostoreid'] = $tostoreid;
        $result['frmstrname'] = $frmstrname;
        $result['frmstrid'] = $frmstrid;
        $result['req_no'] = $req_no;
        $result['req_dt'] = $req_dt;
        $result['fullname'] = $fullname;
        $result['req_by_id'] = $req_by_id;
        $result['org_name'] = $org;
        $result['org_id'] = $orgid;
        $result['remark'] = $remark;
        $result['materialdetails'] = $response;
        //$result['apprv'] = $response2;
        //$result['query'] = $pqtsql;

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