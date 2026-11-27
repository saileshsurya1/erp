<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
include_once'../../approvalmatrixfunction.php';
 
$data = json_decode(file_get_contents("php://input") );

if(!empty($data->user_id) && !empty($data->auth)){    

    $response2=array();
    
    $user_id = $data->user_id;
    $auth = $data->auth;
    $page_no = $data->page_no;
    
    $start = ($page_no-1) * 10;
    
    $url = "purchase/panel/mngmrn.php";   
    $menuid = getMenuById($con, $url);
    
    $maintable = "prj_mrn_updates";
    $request_amount=''; 

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
          //$resultqry = mysqli_query($con,"SELECT x.*,y.`inventory_name`,z.`supplier_name`, a.`fullname` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `mstr_emp` a WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND a.`id`=x.`rspnb_prsn_id`  ORDER BY x.`id` DESC");
          
          //$resultqry = mysqli_query($con,"SELECT * FROM (SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id` FROM `prj_mrn` x, `prj_inventory` y, `prj_supplier` z, `mstr_emp` a, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND a.`id` = x.`rspnb_prsn_id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND x.`rspnb_prsn_id` <>'0' UNION ALL SELECT x.*, y.`inventory_name`, z.`supplier_name`, 'NA' as fullname, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id` FROM `prj_mrn` x, `prj_inventory` y, `prj_supplier` z,  `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND x.`rspnb_prsn_id` ='0') AS pt WHERE 1 ORDER BY pt.`id` DESC");
          $resultqry = mysqli_query($con,"SELECT * FROM (SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id` FROM `prj_mrn` x JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z JOIN `mstr_emp` a ON x.`suplr_name_id` = z.`id` AND a.`id` = x.`rspnb_prsn_id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` WHERE  x.`status`='1'  AND x.`rspnb_prsn_id` <>'0' UNION ALL SELECT x.*, y.`inventory_name`, z.`supplier_name`, 'NA' as fullname, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id` FROM `prj_mrn` x JOIN `prj_inventory` y  ON x.`godwn_id` = y.`id` JOIN `prj_supplier` z ON  x.`suplr_name_id` = z.`id` JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` WHERE  x.`status`='1' AND  x.`rspnb_prsn_id` ='0') AS pt WHERE 1 ORDER BY pt.`id` DESC LIMIT $start, 10");
            
          $i=1;
          while($fetch=mysqli_fetch_object($resultqry))
              {
                    $results = mysqli_query($con,"SELECT c.`organisation` FROM `prj_mrn` x, `prj_dispatch` a,`prj_organisation` c WHERE x.`suplr_name_id` = ".$fetch->suplr_name_id." AND x.`godwn_id` = ".$fetch->godwn_id." AND a.`inv_no`= '".$fetch->inv_no."' AND a.`ordr_dte` =x.`ordr_dt` AND a.`org_name_id` = c.`id` AND x.`status`='1' AND x.`id`=".$fetch->id);
                    $fetchs = mysqli_fetch_object($results);
                    $pr_no = array();
												$po_no = array();
												$po_qry = mysqli_query($con, "SELECT y.`pr_no`, y.`ref_po_no` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE y.`ref_inv_no` = '$fetch->inv_no' AND x.`suplr_name_id` = '$fetch->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$fetch->unique_id' AND x.`status` = '1' AND y.`dispatched_qty_pr` <> '' GROUP BY y.`pr_no`");
					while ($ft_po = mysqli_fetch_object($po_qry)){
					    array_push($pr_no, $ft_po->pr_no);
					    array_push($po_no, $ft_po->ref_po_no);
					}
					$dept_id=getdeptid($con,$fetch->createdby_id);
					if($fetch->mrn_status == '2'){
         $pendWith = payliststatuswith($con,$menuid,$fetch->apprval_flag,$fetch->final_approve,$fetch->prj_id,$fetch->sp_id,$dept_id,$request_amount,$fetch->createdby_id, $maintable, "unique_id", "updt_by_id", "act_status", "", $fetch->id);
      } else{
        if($fetch->status == '0'){
          $canceler = array();
          array_push($canceler, $fetch->canceled_by);
          $cancelBy = getEmpByName($con, $canceler);
          $pendWith = "Canceled by ".$cancelBy[0];      
        }if($fetch->mrn_status != '0'){  
        $pendWith = statuswithother($con,$maintable,'unique_id',$fetch->id,$fetch->final_approve,"updt_by_id");
      }else{$pendWith ='';}
      }
					$result2['po_no.'] = implode(',', $po_no);
					$result2['pr_no.'] = implode(',', $pr_no);
                    $result2['sl_no.']=$i;
                    $result2['toolsname']=$fetch->supplier_name;
                    $result2['org_name']=$fetchs->organisation;
                    $result2['invoice_no']=$fetch->inv_no;
                    $result2['inventory_name']=$fetch->inventory_name;
                    $result2['arrival_dte']=$fetch->arrival_dte;
                    $result2['dispatch_cntact_no']=$fetch->dispatch_cntact_no;
                    $result2['resp_person_name']=$fetch->fullname;
                                 if($fetch->mrn_status == '0' ){ $mrn_no= 'NA';} else { $mrn_no= $fetch->mrn_no; }
                    $result2['mrn_no']=$mrn_no;
                                 if($fetch->mrn_dte == '0000-00-00'){ $mrndte= 'NA';} else{ $mrndte= $fetch->mrn_dte;}
                       $result2['mrndte']=$mrndte;
                        if($fetch->status == '0'){
                    $mrn_status = 'Canceled';
                  }
                  else if($fetch->mrn_status == '1'){
                    $mrn_status = 'Rechecked';
                  }
                  else if($fetch->hold_flag != '0'){
                      $mrn_status = 'Hold';
                    }
                else{ 
                    if($fetch->mrn_status == '0'){
                      $mrn_status = 'Raised';
                      } 
                      else if($fetch->mrn_status == '3'){
                      $mrn_status = 'Approved';
                      }
                      else if($fetch->remark == ''){
                      $mrn_status = 'Submitted';
                      }
                    else{

                      $mrn_status = '. $fetch->remark .';

                    }
    }
                            
                            if($fetch->mrn_status == '0') {
                                $viewbtn="intial_mrn";
                            }else{
                                $viewbtn="viewmrn";
                            }
                    $result2['view_btn']=$viewbtn;
                            if($fetch->mrn_status == '3') {
                                $printlink="printmrn.php/?id=$fetch->id";
                            }else{
                                $printlink="";
                            }
                    $result2['print_btn']=$printlink;
                       $result2['mrn_status']=$mrn_status;
                       $result2['pend_with']=$pendWith;
                    $result2['id']=$fetch->id;
                    array_push($response2,$result2);


              }
       
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['data_details'] = $response2;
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