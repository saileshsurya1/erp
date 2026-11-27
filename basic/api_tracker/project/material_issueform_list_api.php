<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../functions.php');

$data = json_decode(file_get_contents("php://input"));

if( !empty($data->req_id) && !empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $reqid = $data->req_id; 
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response=array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 



            $sqlwrkval="SELECT x.`req_no`, y.*,z.`id` as spi,z.`spname`,a.`id` as vnid,a.`vendor_name`, b.`id` as invid,b.`inventory_name`,x.`orgn_id`,x.`bms` from `prj_material_rqst` x, `prj_project` y, `prj_subproject` z, `prj_vendor` a, `prj_inventory` b WHERE x.`id` = $reqid AND x.`prj_id` = y.`id` AND x.`sp_id` = z.`id` AND x.`vndr_id` = a.`id` AND x.`godown` = b.`id` AND  x.`status` = '1' ";

            $sql_fetch = mysqli_query($con,$sqlwrkval);


           while($row = mysqli_fetch_assoc($sql_fetch)){
               $detailsList = array_merge($detailsList,$row);
               $pname=$row['pname'];
               $prj_id=$row['id'];
               $spname=$row['spname'];
               $orgid=$row['orgn_id'];
               $spid=$row['spi'];
               $bms_id=$row['bms'];
               $vendor_name=$row['vendor_name'];
               $vendor_id=$row['vnid'];
               $sel1 = "SELECT * from prj_organisation WHERE status = '1' and id='$orgid' ";
               $res1 = mysqli_query($con,$sel1); 
               $getunitor1 = mysqli_fetch_object($res1);
               $org= $getunitor1->organisation;
               $orgn_id=$getunitor1->id;
               $sltemp = mysqli_query($con,"SELECT emp_cre_id FROM hr_assign_department WHERE empname_id = $user_id ");
               $ftchcd = mysqli_fetch_object($sltemp); 
               $resp_prsn_code=$ftchcd->emp_cre_id;
               $inventory_name=$row['inventory_name'];
               $gdwn_id=$row['invid'];
               
               $req=$row['req_no'];


   
               


            $sqlfetchmat= "SELECT x.`reqd_qty`, y.`material_name`, y.`uom`, y.`id` FROM `prj_mtrl_all_rqst` x, `prj_material` y, `prj_material_rqst` z WHERE z.`req_no` = '$req' AND z.`unique_id` = x.`unique_id` AND x.`mat_id` = y.`id` ORDER BY y.`material_name` ASC ";
            $sql_fetchm = mysqli_query($con,$sqlfetchmat);
            while ($fetchs = mysqli_fetch_object($sql_fetchm)) {

               $result2['material_name']= $fetchs->material_name;
               $result2['material_id']= $fetchs->id;
               $result2['uom']= $fetchs->uom;

               $dspq = mysqli_query($con,"SELECT SUM(y.`mrn_qty_recv`) as smdq FROM `prj_mrn` x,  `prj_mrn_material_received` y WHERE x.`godwn_id` = '$gdwn_id' AND x.`unique_id` = y.`unique_id` AND y.`mrn_matid` = '$fetchs->id' ");
               $ftsq = mysqli_fetch_object($dspq);
               $dspq1 = mysqli_query($con,"SELECT SUM(y.`quantity`) as smdq1 FROM `prj_material_inventory` x, `prj_mtrl_inv_dtls` y WHERE x.`material_name` = '$fetchs->id' AND x.`unique_id` = y.`unique_id` AND y.`inventory_name` = '$gdwn_id'");
               $ftsq1 = mysqli_fetch_object($dspq1);
                $qry_isu = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isdqt FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`godown` = '$gdwn_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetchs->id'  AND x.`first_stage_aprrove`!='3'");
                $ftc_isu = mysqli_fetch_object($qry_isu);

                 $ttlrcv = ($ftsq->smdq+$ftsq1->smdq1)-$ftc_isu->isdqt;
                 //echo $ttlrcv;
                 $query_chk2="SELECT * FROM `prj_godown_stock` WHERE `godown_id`='$gdwn_id' AND `material_id`='$fetchs->id'  and `org_id`='$orgn_id' and status='1' ";
                $result_chk2=mysqli_query($con , $query_chk2);
                $row_chk2=mysqli_fetch_object($result_chk2);
                $godown_stock=get_godown_stock($con,$orgn_id,$gdwn_id,$fetchs->id);
                $godown_stck= ($godown_stock)?$godown_stock:0;
                $result2['stock_godown']= $godown_stck;
                $result2['reqd_qty']= $fetchs->reqd_qty;

                $qry_isu = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isdqt FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`godown` = '$gdwn_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetchs->id' AND y.`reqno` = '$req' AND x.`first_stage_aprrove`!='3' ");
                    $ftc_isu = mysqli_fetch_object($qry_isu); 
                if(isset($ftc_isu->isdqt)){ $aissue_qty= $ftc_isu->isdqt; }else{$aissue_qty= '0';}
                $result2['aissue_qty']= $aissue_qty;

                if(isset($fetchs->reqd_qty)){$rqd = $fetchs->reqd_qty;}else{$rqd = 0;}
                if(isset($ftc_isu->isdqt)){$alisu = $ftc_isu->isdqt;}else{$alisu = 0;}
                $blnc_qty = $rqd-$alisu; 

                $result2['pend_qty']= $blnc_qty;

               array_push($response,$result2);
           }
         }

         


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['resp_prsn_code'] = $resp_prsn_code;
        $result['pname'] = $pname;
        $result['prj_id'] = $prj_id;
        $result['spname'] = $spname;
        $result['spid'] = $spid;
        $result['bms_id'] = $bms_id;
        $result['vendor_name'] = $vendor_name;
        $result['vendor_id'] = $vendor_id;
        $result['org_name'] = $org;
        $result['orgn_id'] = $orgn_id;
        $result['inventory_name'] = $inventory_name;
        $result['gdwn_id'] = $gdwn_id;
        $result['req'] = $req;
        $result['materialdetails'] = $response;

        //$result['query'] = $mtrqry;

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