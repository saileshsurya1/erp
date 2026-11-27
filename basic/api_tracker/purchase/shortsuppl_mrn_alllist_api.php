<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input") );

if(!empty($data->user_id) && !empty($data->auth)){    

    $response2=array();
    $response3=array();
    $response4=array();
    
    $user_id = $data->user_id;
    $auth = $data->auth; 

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
       $emp_qry = mysqli_query($con, "SELECT `emp_name` FROM `hr_employee_service_register` WHERE `department_id` IN (6,10)");    
                  while ($emp = mysqli_fetch_object($emp_qry))
                  {
                    $emp_ar[] = $emp->emp_name;
                  }	
      $resultqry = mysqli_query($con, "SELECT x.`id` as mrn_id,x.`mrn_no`, x.`inv_no`, y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.*, c.`organisation` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_smrn` a, `prj_dispatch` b, `prj_organisation` c  WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`ref_mrn_id` = x.`id` AND b.`org_name_id` = c.`id` AND b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` ORDER BY x.`id` DESC");
            
          $i=1;
          while($fetch=mysqli_fetch_object($resultqry))
              {
                if ((($fetch->godown_keeper == $user_id) || ($fetch->godown_mngr == $user_id) || ($fetch->godown_incharge == $user_id)) || (in_array($user_id, $emp_ar)))

									{	

                    $result2['id']= $fetch->mrn_id;
                    $result2['created_on']= $fetch->created_on;
                    $result2['mrn_no']= $fetch->mrn_no;
                    $result2['inv_no']= $fetch->inv_no;
                    $result2['supplier_name']= $fetch->supplier_name;
                    $result2['inventory_name']= $fetch->inventory_name;
                    $result2['organisation']= $fetch->organisation;
                    $result2['smrn_no']= $fetch->id;
                    if($fetch->status ==  0){$status= 'Cancel';} else if($fetch->status ==  1){ $status= 'Recheck';}else if ($fetch->status ==  2){$status= 'Pending';} else{ $status= 'Completed';}
                    $result2['status']= $status;
                    array_push($response2,$result2);
                    $mtrl_nw_qry = mysqli_query($con, "SELECT x.*,y.`material_name` FROM `prj_smrn_material_received` x,`prj_material` y,`prj_smrn` a  WHERE x.`smrn_matid`=y.`id` AND x.`unique_id` = a.`unique_id` AND a.`id` = ".$fetch->id."  AND a.`ref_mrn_id` ='".$fetch->ref_mrn_id."' GROUP BY x.`smrn_matid`") ;
                    while($row2 = mysqli_fetch_object($mtrl_nw_qry)){
                      $mrn_qry=mysqli_query($con, "SELECT SUM(p.`totl`) as k FROM (SELECT x.`smrn_qty_recv` as totl FROM `prj_smrn_material_received` x,`prj_smrn` a WHERE x.unique_id = a.`unique_id` AND x.`smrn_matid`=".$row2->smrn_matid." AND a.`ref_mrn_id` = ".$fetch->ref_mrn_id."  AND a.`status` <> 0 AND a.`id`< ".$fetch->id.") AS p") ;
				              $mrn_qty_qry = mysqli_fetch_object($mrn_qry);	
                        $result3['mrn_id']= $fetch->mrn_id;
                        $result3['material_name']= $row2->material_name;
                        $result3['smrn_uom']= $row2->smrn_uom;
                        $result3['smrn_qty_disp']= $row2->smrn_qty_disp;
                        if($mrn_qty_qry->k == NULL){$prvrcvd= 0;}else{$prvrcvd= $mrn_qty_qry->k;} 
                        $result3['prv_rcv']= $prvrcvd;
                        $pending=$row2->smrn_qty_disp - $mrn_qty_qry->k;
                        $result3['pending']= $pending;
                        $result3['smrn_qty_recv']= $row2->smrn_qty_recv;
                        $pending2=$row2->smrn_qty_disp - ($mrn_qty_qry->k + $row2->smrn_qty_recv);
                        $result3['pending2']= $pending2;      
                        array_push($response3,$result3);  
                    }
                    $unq_qry = mysqli_query($con,"SELECT `unique_id` FROM `prj_smrn` WHERE `id` = ".$fetch->id);
                    $unq=mysqli_fetch_object($unq_qry);			
                    $nm_qry = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `prj_smrn_updates` x,`mstr_emp` y WHERE x.`unique_id`=".$unq->unique_id." AND x.`updt_by_id`=y.`id` ");
                          $j = 1;
                          while($emp_ft=mysqli_fetch_object($nm_qry)) {
                            $result4['slno']= $j;
                            $result4['mrn_id']= $fetch->mrn_id;
                            $result4['updt_dt']= $emp_ft->updt_dt;
                            $str = $emp_ft->up_msg; 
                            $result4['msg']= $str;
                            $result4['fullname']= $emp_ft->fullname;
                            array_push($response4,$result4);
                          }
                  }
            }
       
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['mrn_details'] = $response2;
        $result['mtrl_details'] = $response3;
        $result['apprv'] = $response4;
        //$result['query'] = $sql;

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