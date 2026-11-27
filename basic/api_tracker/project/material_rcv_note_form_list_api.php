<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
$data = json_decode(file_get_contents("php://input"));

if( !empty($data->rtrn_id) && !empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $pm_id = $data->rtrn_id; 
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response=array();
    $response2=array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 



            $sqlwrkval="SELECT x.*,y.`fullname`,z.`pname`,a.`spname`, z.`id` as prji, a.`id` as spi, b.`vendor_name`, b.`id` as vnid, c.`inventory_name`,d.`sub_bms` FROM `prj_mtrl_rtrn_gdwn` x, `mstr_emp` y, `prj_project` z, `prj_subproject` a, `prj_vendor` b, `prj_inventory` c, `prj_sub_bms` d WHERE x.`id` = $pm_id AND x.`rspn_by_id` = y.`id` AND x.`prj_id` = z.`id` AND x.`sp_id` = a.`id` AND x.`vndr_id` = b.`id` AND x.`godown_id` = c.`id` AND x.`bms` = d.`id` ";

            $sql_fetch = mysqli_query($con,$sqlwrkval);
            $row = mysqli_fetch_assoc($sql_fetch);


               $detailsList = array_merge($detailsList,$row);
               $result3['fullname']=$row['fullname'];
               $result3['rspn_by_id']=$row['rspn_by_id'];
               $result3['date_req']=$row['date_req'];
               $result3['pname']=$row['pname'];
               $result3['prj_id']=$row['prji'];
               $result3['spname']=$row['spname'];
               $result3['spid']=$row['spi'];
               $result3['vendor_name']=$row['vendor_name'];
               $result3['vendor_id']=$row['vnid'];
               $result3['inventory_name']=$row['inventory_name'];
               $result3['inv_id']=$row['godown_id'];
               $result3['vhcl_no']=$row['vhcl_no'];
               $result3['drvr_nm']=$row['drvr_nm'];
               $result3['drvr_no']=$row['drvr_no'];
               $result3['drvr_no']=$row['drvr_no'];
               $result3['pmr_no']=$row['pmr_no'];
               
               $pmr_no=$row['pmr_no'];
            
               array_push($response2,$result3);

   
               


            $sqlfetchmat= "SELECT y.*,z.`material_name` FROM `prj_mtrl_rtrn_gdwn` x, `prj_mtrl_rtrn_gdwn_dtl` y, `prj_material` z WHERE x.`pmr_no` = $pmr_no AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = z.`id` ";
            $sql_fetchm = mysqli_query($con,$sqlfetchmat);
            while ($fetchs = mysqli_fetch_object($sql_fetchm)) {

               $result2['material_name']= $fetchs->material_name;
               $result2['material_id']= $fetchs->mat_id;
                $um = mysqli_query($con,"SELECT uom FROM prj_material WHERE id = $fetchs->mat_id ");
                $ftm = mysqli_fetch_object($um);
                $result2['uom']= $ftm->uom; 
                $result2['returned_qty']= $fetchs->returned_qty; 


               array_push($response,$result2);
           }
         

         


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";

        $result['data_details'] = $response2;
        $result['materialdetails'] = $response;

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