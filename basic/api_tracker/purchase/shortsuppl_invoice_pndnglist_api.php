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
        //echo "SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`invc_dte` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`inv_no` = x.`inv_no` AND `mrn_status` = 3 ORDER BY x.`id` DESC";
      $resultqry = mysqli_query($con, "SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`invc_dte` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`suplr_name_id` = x.`suplr_name_id` AND a.`inv_no` = x.`inv_no` AND `mrn_status` = 3 ORDER BY x.`id` DESC");
            
          $i=1;
          while($fetch=mysqli_fetch_object($resultqry))
              {
                if ((($fetch->godown_keeper == $user_id) || ($fetch->godown_mngr == $user_id) || ($fetch->godown_incharge == $user_id)))

									{
                        $sql_fetchm = mysqli_query($con, "SELECT sum(y.`shrt_excs`) as `all_fnl` FROM `prj_mrn_material_received` y WHERE  y.`unique_id` = " . $fetch->id . " GROUP BY y.`unique_id`");
                        $show1 = mysqli_fetch_object($sql_fetchm);
                        $shrt_nw_qry = mysqli_query($con, "SELECT SUM(x.`shrt_excs`)as`all_shrt` FROM `prj_smrn_material_received` x,`prj_smrn` a  WHERE x.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ref_mrn_id` ='" . $fetch->id . "' GROUP BY  x.`unique_id`");
                        $row1 = mysqli_fetch_object($shrt_nw_qry);
                    $show = false;
                      if (mysqli_affected_rows($con) > 0)
                      {
                        $tot_shrt = $row1->all_shrt;
                        if ($tot_shrt > 0)
                        {
                          $show = true;
                        }
                      }
                      else
                      {
                        if ($show1->all_fnl > 0)
                        {
                          $show = true;
                        }
                      }
                      if ($show)
                      {
                        $result2['slno']= $i;
                        $result2['mrn_no']= $fetch->mrn_no;
                            if($fetch->mrn_dte == '0000-00-00'){ $mrndate='NA';} else{ $mrndate=$fetch->mrn_dte;}
                        $result2['mrn_date']= $mrndate;
                        $result2['inv_date']= $fetch->invc_dte;
                        $result2['inv_no']= $fetch->inv_no;
                        $result2['supplier_name']= $fetch->supplier_name;
                        $result2['inventory_name']= $fetch->inventory_name;
                        $result2['status']= "Pending";

                        array_push($response2,$result2);

                        $mtrl_nw_qry = mysqli_query($con, "SELECT x.*,y.`material_name` FROM `prj_smrn_material_received` x,`prj_material` y,`prj_smrn` a  WHERE x.`smrn_matid`=y.`id` AND x.`unique_id` = a.`unique_id` AND a.`ref_mrn_id` ='".$fetch->id."'") ;
                          if(mysqli_affected_rows($con)>0){
                              $unq_qry = mysqli_query($con,"SELECT `unique_id` FROM `prj_smrn` WHERE `ref_mrn_id` = ".$fetch->id);
                              $unq=mysqli_fetch_object($unq_qry);	
                              $nm_qry = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `prj_smrn_updates` x,`mstr_emp` y WHERE x.`unique_id`=".$unq->unique_id." AND x.`updt_by_id`=y.`id` ");
                              $j = 1;
                              while($emp_ft=mysqli_fetch_object($nm_qry)) {
                                  $j++;
                                  $result4['sl_no']= $j;
                                  $result4['sl_id']= $i;
                                  $result4['updt_date']= $emp_ft->updt_dt;
                                  $result4['updt_msg']= $emp_ft->up_msg;
                                  $result4['updt_by']= $emp_ft->up_msg;
                                  $result4['updt_by']= $emp_ft->fullname;
                                  array_push($response4,$result4);
                              }
                              $k = 1;
                              while($row2 = mysqli_fetch_object($mtrl_nw_qry)){
                                $k++;
                                $result3['sl_id']= $i;
                                $result3['material_name']= $row2->material_name;
                                $result3['smrn_uom']= $row2->smrn_uom;
                                $result3['smrn_qty_dispatched']= $row2->smrn_qty_disp;
                                $result3['smrn_qty_prv_rcv']= $row2->smrn_qty_prev_recv;
                                $result3['pending']= $row2->smrn_qty_disp - $row2->smrn_qty_prev_recv;
                                $result3['smrn_qty_recv']= $row2->smrn_qty_recv;
                                $result3['short']= $row2->shrt_excs;      
                                array_push($response3,$result3);  
                                }
                          }else{
                              //echo "SELECT x.*,y.`material_name` FROM `prj_mrn_material_received` x,`prj_material` y WHERE x.`mrn_matid`=y.`id` AND x.`unique_id`=".$fetch->id;
                                $po_qry_in = mysqli_query($con,"SELECT x.*,y.`material_name` FROM `prj_mrn_material_received` x,`prj_material` y WHERE x.`mrn_matid`=y.`id` AND x.`unique_id`=".$fetch->id);
                                if(mysqli_affected_rows($con)>0){
                                  $unq_qry = mysqli_query($con,"SELECT `status`,`unique_id` FROM `prj_smrn` WHERE `ref_mrn_id` = ".$fetch->id);
                                  $unq=mysqli_fetch_object($unq_qry);
                                  echo $unq->unique_id;

                                    $k = 1;
                                    while($row2 = mysqli_fetch_object($po_qry_in)){
                                      $k++;
                                      $result3['sl_id']= $i;
                                      $result3['smrn_status']= $unq->status;
                                      $result3['id']= $fetch->id;
                                      $result3['unique_id']= $unq->unique_id;
                                      $result3['smrn_matid']= $row2->smrn_matid;
                                      $result3['material_name']= $row2->material_name;
                                      $result3['smrn_uom']= $row2->smrn_uom;
                                      $result3['smrn_qty_dispatched']= $row2->smrn_qty_disp;
                                      $result3['smrn_qty_rcv']= $row2->smrn_qty_prev_recv + $row2->smrn_qty_recv;
                                      $result3['smrn_qty_pend']= $row2->smrn_qty_disp - ($row2->smrn_qty_prev_recv + $row2->smrn_qty_recv );
                                      if($row2->smrn_qty_disp - ($row2->smrn_qty_prev_recv + $row2->smrn_qty_recv) == '0'){ $readonly= 'readonly' ;}
                                      $result3['smrn_qty_vrtl']= $readonly;
                                      $result3['short']= $row2->shrt_excs;      
                                      array_push($response3,$result3);  
                                      }
                                }else{
                                    while($fetchs = mysqli_fetch_object($po_qry_in)){
                                      $k++;
                                      $result3['sl_id']= $i;
                                      $result3['id']= $fetch->id;
                                      $result3['apndnw_id']= $fetchs->id;
                                      $result3['smrn_matid']= $fetchs->mrn_matid;
                                      $result3['material_name']= $fetchs->material_name;
                                      $result3['smrn_uom']= $fetchs->mrn_uom;
                                      $result3['smrn_qty_dispatched']= $fetchs->mrn_qty_disp;
                                      $result3['smrn_qty_rcv']= $fetchs->mrn_qty_recv;
                                      $result3['smrn_qty_pend']= $fetchs->mrn_qty_disp - $fetchs->mrn_qty_recv;
                                      if($fetchs->mrn_qty_disp - $fetchs->mrn_qty_recv == '0'){ $readonly= 'readonly' ;}
                                      $result3['smrn_qty_vrtl']= $readonly;
                                      $result3['short']= $fetchs->shrt_excs;      
                                      array_push($response3,$result3);  
                                      }
                                }
                                
                          }
                   $i++; }
                  }
            }
       
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['data_details'] = $response2;
        $result['material_deatils'] = $response3;
        $result['update_details'] = $response4;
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