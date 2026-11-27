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
        /*$emp_qry = mysqli_query($con,"SELECT `emp_name` FROM `hr_employee_service_register` WHERE `department_id`=10 ");
        while($emp=mysqli_fetch_object($emp_qry)){
            $emp_ar[] = $emp->emp_name;
          }*/
          /*$dte  = date('Y-m-d');                           
                          $emp_qry = mysqli_query($con,"SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND x.`department_id`= '10' AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte') UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND x.`department_id`= '10' AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte')");
                            while($emp=mysqli_fetch_object($emp_qry)){
                                   $emp_ar[] = $emp->empID;
                            }*/
         // $resultqry = mysqli_query($con,"SELECT x.*,y.`inventory_name`,y.`godown_incharge`,y.`godown_mngr`,y.`godown_keeper`,z.`supplier_name`, a.`fullname` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `mstr_emp` a WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND a.`id`=x.`rspnb_prsn_id`  ORDER BY x.`id` DESC");
          
         /* $result3 = 'SELECT * FROM(';
                                       if (in_array($user_id, $emp_ar)) {
                                          
                                        $result3 .= "SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, '1' as view_type FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `mstr_emp` a, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND x.`mrn_status` = '2' AND a.`id` = x.`rspnb_prsn_id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND  x.`rspnb_prsn_id` <> '0' UNION ALL SELECT x.*, y.`inventory_name`, z.`supplier_name`, 'NA' as fullname, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, '1' as view_type FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,  `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND x.`mrn_status` = '2' AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no`  AND  x.`rspnb_prsn_id` = '0' UNION ALL "; 
                                        
                                    } 

                                      $result3 .= "SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, '2' as view_type FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `mstr_emp` a, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND a.`id` = x.`rspnb_prsn_id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND x.`mrn_status` IN ('0','1') AND (((y.`godown_keeper` = '$user_id' OR y.`godown_mngr` = '$user_id' OR y.`godown_incharge` = '$user_id') AND x.`created_on` < '2023-12-16') OR (x.`rspnb_prsn_id` = '$user_id' AND x.`created_on` > '2023-12-16')) AND x.`rspnb_prsn_id` <> '0' UNION ALL SELECT x.*, y.`inventory_name`, z.`supplier_name`, 'NA' as fullname, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, '2' as view_type FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1'  AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND x.`mrn_status` IN ('0','1') AND (((y.`godown_keeper` = '$user_id' OR y.`godown_mngr` = '$user_id' OR y.`godown_incharge` = '$user_id') AND x.`created_on` < '2023-12-16') OR (x.`rspnb_prsn_id` = '$user_id' AND x.`created_on` > '2023-12-16')) AND x.`rspnb_prsn_id` = '0') AS pt WHERE 1 ORDER BY pt.`id` DESC";*/
                                      
                                      $result3 = "SELECT * FROM (SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `mstr_emp` a, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND a.`id` = x.`rspnb_prsn_id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND x.`mrn_status` IN ('0','1') AND (((y.`godown_keeper` = '$user_id' OR y.`godown_mngr` = '$user_id' OR y.`godown_incharge` = '$user_id') AND x.`created_on` < '2023-12-16') OR (x.`rspnb_prsn_id` = '$user_id' AND x.`created_on` > '2023-12-16')) AND x.`rspnb_prsn_id` <> '0' UNION ALL SELECT x.*, y.`inventory_name`, z.`supplier_name`, 'NA' as fullname, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1'  AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND x.`mrn_status` IN ('0','1') AND (((y.`godown_keeper` = '$user_id' OR y.`godown_mngr` = '$user_id' OR y.`godown_incharge` = '$user_id') AND x.`created_on` < '2023-12-16') OR (x.`rspnb_prsn_id` = '$user_id' AND x.`created_on` > '2023-12-16')) AND x.`rspnb_prsn_id` = '0') AS pt WHERE 1 ORDER BY pt.`id` DESC LIMIT $start, 10";
                                      
                                      $resultqry = mysqli_query($con,$result3);
            
          $i=1;
          while($fetch=mysqli_fetch_object($resultqry))
              {
                    //if((($fetch->mrn_status == 0 || $fetch->mrn_status == 1 )  && (($fetch->godown_keeper == $user_id) || ($fetch->godown_mngr == $user_id) || ($fetch->godown_incharge == $user_id))) || (($fetch->mrn_status == 2) && (in_array($user_id,$emp_ar )))){
                        
                        $todte = strtotime('2023-12-16 00:00:00');

/*if((($fetch->mrn_status == 0 || $fetch->mrn_status == 1 )  && ((($fetch->godown_keeper == $_SESSION['ERP_SESS_ID']) || ($fetch->godown_mngr == $_SESSION['ERP_SESS_ID']) || ($fetch->godown_incharge == $_SESSION['ERP_SESS_ID']) && strtotime($fetch->created_on) < $todte) || ($fetch->rspnb_prsn_id == $_SESSION['ERP_SESS_ID'] && strtotime($fetch->created_on) > $todte))) || (($fetch->mrn_status == 2) && (in_array($_SESSION['ERP_SESS_ID'],$emp_ar )))){*/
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
                            $results1 = mysqli_query($con,"SELECT c.`organisation` FROM `prj_mrn` x, `prj_dispatch` a,`prj_po_order` b,`prj_organisation` c WHERE x.`suplr_name_id` = ".$fetch->suplr_name_id." AND x.`godwn_id` = ".$fetch->godwn_id." AND a.`inv_no`= '".$fetch->inv_no."' AND a.`ref_unq_id` =b.`unique_id` AND b.`org_id` = c.`id` AND x.`status`='1' AND x.`id`=".$fetch->id);
                            $fetchs = mysqli_fetch_object($results1);
                            if(isset($fetchs->organisation)){
                                $org_name= $fetchs->organisation;
                            }else{
                                $org_name= "NA";
                            }
                       $result2['org_name']=$org_name;
                       $result2['invoice_no']=$fetch->inv_no;
                       $result2['apndnw_id']=$fetch->id;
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
                       $result2['mrn_status_details']=$mrn_status;
                       $result2['id']=$fetch->id;
                       $result2['unique_id']=$fetch->unique_id;
                       $result2['mrn_status']=$fetch->mrn_status;
                       $result2['pend_with']=$pendWith;
                       $result2['view_type']=$fetch->view_type;
                        array_push($response2,$result2);

                    }

              }
       
        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['data_details'] = $response2;
        //$result['query'] = $sql;

    /*}else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched.";    
    }*/
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>