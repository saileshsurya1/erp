<?php 
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
if (session_id() == ""){
      session_start(); 
    }

$sessionid = $_SESSION['ERP_SESS_ID'];
$pageName = $_POST['pageName'];
$tab_ID = $_POST['tab_ID'];
$limit = $_POST['limit'];
$page = 1;

if(isset($_POST['page'])){
if($_POST['page'] > 1)
{
  $start = (($_POST['page'] - 1) * $limit);
  $page = $_POST['page'];
}else{
  $start = 0;
}
} /*else if(isset($_SESSION['pgNum'])){
  if(isset($_POST['start'])==0){
    $start = 0;
  }else{
  $start = (($_SESSION['pgNum'] - 1) * $limit);
  $page = $_SESSION['pgNum'];
}
  
}*/else{
  $start = 0;
}
if(isset($_REQUEST['action'])){
$action = $_REQUEST['action'];
//if ($action=='getUserDetailsVls') {  
  $rows = $_REQUEST['rows'];
  //$rowsdata = explode('|', $rows);
  $limits = $_REQUEST['limit'];
  $limitsdata = explode('|', $limits);
  $limit = $limitsdata[1];
  $start = ($rows - 1)*$limit;
}

$response = array();
$query = $_POST['query'];


$_SESSION['maxRow']=$limit;
$_SESSION['pgNum']=$page;

if($pageName == "pend_cs_rqst" ){

  $filter_query = $query;

}else{
  $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
}



$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);

$filter_statement = mysqli_query($con, $filter_query);


//$statement->execute();


$output ="";
$output1 ="";

//From here changes start as per requirment
if($pageName == "bom_prj" ){

  if($total_data > 0)
  { $i = $start + 1;
    while($result = mysqli_fetch_object($filter_statement))
    { 
      /*-- get project value  --*/
                  $getproj = mysqli_query($con,"SELECT x.`sub_id`, y.`project_name`, y.`unique_id` FROM `prj_bill_material` x, `prj_order` y WHERE x.`id` = '$result->id' AND x.`project_name` = y.`id` ");
               
                  $getde = mysqli_fetch_object($getproj);
                  $subproid = $getde->sub_id;
                  $projid =  $getde->project_name;
               
                  $getpval = mysqli_query($con,"SELECT `project_value`, `unit_cost` from `prj_valuation` WHERE `project_id`='$projid' and `subprj_id`='$subproid'  AND `first_stage_aprrove`='1' AND `second_stage_aprrove`='1'");

                  $getqty = mysqli_query($con,"SELECT `bmqty_allvill`, `allbill_smqty`, `id` from `prj_village_qty` WHERE `project_id`='$projid' AND `subprj_id`='$subproid'AND `first_stage_aprrove`='1' AND `second_stage_aprrove`='1'");
               
                     $countvillage = mysqli_num_rows($getqty);
                  if(mysqli_num_rows($getpval)>0){
                   $respval =mysqli_fetch_object($getpval);
               
                   $project_value = $respval->project_value;
                   $unitvalue = $respval->unit_cost;
               
               
                  
                     if($countvillage>0)
                     {
                     $res = mysqli_fetch_object($getqty);
                     $bmqtyallv = $res->bmqty_allvill;
                     $bmqtyallb = $res->allbill_smqty;
               
                     if($bmqtyallv=="Yes" && $bmqtyallb =="Yes"){
                     $unitvalue = $unitvalue;
               
                      }
                    elseif($bmqtyallv=="Yes" && $bmqtyallb =="No") {
                     
                     $unitvalue= $project_value;
                    }
                    elseif($bmqtyallv=="No" && $bmqtyallb =="Yes"){
                      $unitvalue= $unitvalue;
                    }
                    elseif($bmqtyallv=="No" && $bmqtyallb =="No"){
                     $unitvalue= $project_value;
                    }
                  }
                }
                
               $qr2 = mysqli_query($con,"SELECT `id` FROM `prj_order_add` WHERE `unique_id` = '$getde->unique_id'");
               $ftc2 = mysqli_num_rows($qr2);
               
               if($countvillage==0){
               
                      $unitvalue = $result->award_value/$ftc2;
                      
               }
               
              
               

               $get_totallls=0;

                        $vwb = mysqli_query($con,"SELECT DISTINCT z.*,x.`project_name` FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z WHERE x.`id` = '$result->id' AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id`");
                        while($ftvw = mysqli_fetch_object($vwb)){ 
                          if($result->ptype!='RESCO'){
                            if($countvillage>0)
                             {
                            if($bmqtyallv=="Yes" && $bmqtyallb =="Yes"){
                               $mqty= 1;
                                }
                              elseif($bmqtyallv=="Yes" && $bmqtyallb =="No") {
                                $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty FROM `prj_village_qty_detail` WHERE `prj_vill_id` ='$res->id' AND `bm`='$ftvw->main_bms_id' AND bm_type='Supply'");
                              $res_qty  = mysqli_fetch_object($get_same);
                              $mqty= $res_qty->tot_qty;
                              }
                              elseif($bmqtyallv=="No" && $bmqtyallb =="Yes"){
                                $mqty ='1';
                              }
                              elseif($bmqtyallv=="No" && $bmqtyallb =="No"){
                                $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty FROM `prj_village_qty_detail` WHERE `prj_vill_id` ='$res->id' AND `bm`='$ftvw->main_bms_id' AND `bm_type`='Supply'");
                              $res_qty  = mysqli_fetch_object($get_same);
                              $mqty= $res_qty->tot_qty;
                              
                              }
                            }else{
                              $mqty='1';
                            }
                          }else{
                             if($countvillage>0){ 
                             $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty FROM `prj_village_qty_detail` WHERE `prj_vill_id` ='$res->id' AND `bm`='$ftvw->main_bms_id' AND `bm_type`='Supply'");
                              $res_qty  = mysqli_fetch_object($get_same);
                              $mqty= $res_qty->tot_qty;
                            }
                            else{
                                $mqty='1';
                              }
               
                           }
                           if($result->ptype=='EPC'){
               
                              $getqty = $mqty ;
                            }else{
               
                              $getqty ='1';
               
                            }
               
                           
               
                        }

                        $getlqw = mysqli_query($con,"SELECT  SUM(y.`qty`) as wto_qty FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`project_id`='$projid' AND x.`subprj_id`='$subproid' AND x.`first_stage_aprrove`='1' AND x.`second_stage_aprrove`='1' AND y.`bm_type`='Work' AND x.`id`=y.`prj_vill_id`");
                                 $getlqw_labqyt  = mysqli_fetch_object($getlqw);
                                 
                           
                           
                           $sumtotalm2 = $get_totallls;

                           $resultmat= mysqli_query($con,"SELECT SUM(y.`vendor_rate`) AS totalrate, SUM(y.`vendor_total`) AS totalvndr FROM `prj_bill_material` x, `prj_bom_labour` y WHERE x.`id`='$result->id' AND x.`unique_id` = y.`unique_id`");
                           if(mysqli_num_rows($resultmat)>0){
                           $rowto = mysqli_fetch_object($resultmat); 
                           $sumtotalvrt = $rowto->totalrate;
                           if($result->ptype == 'EPC')
                            {
                           $sumtotalv = $rowto->totalvndr;
                            }else{
                             $sumtotalv = $rowto->totalvndr*$getlqw_labqyt->wto_qty;
                           }

                           $sql_fetchd = mysqli_query($con,"SELECT y.* FROM `prj_bill_material` x, `prj_bom_deduction` y WHERE x.`id`= '$result->id' AND x.`unique_id` = y.`unique_id`");
            $fetchd = mysqli_fetch_object($sql_fetchd);

            if (isset($fetchd->site_transport_amount)) { $stms = $fetchd->site_transport_amount; }else{$stms = '0';}
            if (isset($fetchd->dept_comision_amount)) { $decm = $fetchd->dept_comision_amount; }else{$decm = '0';}
            if (isset($fetchd->tds_it_amount)) { $tds = $fetchd->tds_it_amount; }else{$tds = '0';}
            if (isset($fetchd->gst_amount)) { $gsti = $fetchd->gst_amount; }else{$gsti = '0';}
            if (isset($fetchd->management_exp_amount)) { $mngexp = $fetchd->management_exp_amount; }else{$mngexp = '0';}
            if (isset($fetchd->security_deposit_amount)) { $secdp = $fetchd->security_deposit_amount; }else{$secdp = '0';}
                           
                           
                           $ttlcst = $sumtotalv+$sumtotalm2;

                           //$cntr = ($ttlcst*100)/$unitvalue;

                          
                         
                        if($result->ptype!='RESCO')
                           {
                           $ttldc =$ttlcst+$stms+$decm+$tds+$gsti+$mngexp+$secdp;
                          }else{
               
                           $ttldc = $ttlcst+($fetchd->site_transport_percent/100)*($ttlcst)+($fetchd->dept_comision_percent/100)*($ttlcst)+($fetchd->tds_it_percent/100)*($ttlcst)+($fetchd->gst_percent_other/100)*($ttlcst)+($fetchd->management_exp_percent/100)*($ttlcst)+($fetchd->security_deposit_percent/100)*($ttlcst);
                         }
                           
                $prft = $unitvalue-$ttldc;
                         
                            
                   }
             
               
                  
  
        $output .= '<tr>';
   
        
      $output .= '
      <td>'.$i.'</td>';
      $output .= '<td>'.$result->organisation.'</td>
      <td>'.$result->pname.'</td>
      <td>'.$result->spname.'</td>
      <td>Rs. ' .number_format($unitvalue,2). '</td>
      <td>Rs. '.number_format($ttldc,2) .'</td>
      <td>Rs. '.number_format($prft,2) .'</td> 
      
      <td >'.date("d/m/Y", strtotime($result->created_on)).'</td>
     
    <td >'.$result->fullname.'</td>
  
      
      
      <td class="text-center" nowrap>
      
          <a href="vw_prj_bom.php?id='. $result->id .'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> View</a></td>
         
      </tr>';  
      $i++;
    }
  }
} else if($pageName == "rate_rqst"){
  if($total_data > 0)
    { $i = $start + 1;
      while($result = mysqli_fetch_object($filter_statement))
      { 
          
          
        $get_sub = mysqli_query($con,"SELECT 
                    CASE 
                        WHEN sub_prjct REGEXP '^[0-9]+$' THEN prj_subproject.spname 
                        ELSE sub_prjct 
                    END AS getsub
                FROM pur_rate_request
                LEFT JOIN prj_subproject 
                    ON pur_rate_request.sub_prjct = prj_subproject.id
                WHERE pur_rate_request.sub_prjct = '$result->sub_prjct'");
                
                $getsubres =  mysqli_fetch_object($get_sub);
                
           $get_sup = mysqli_query($con,"SELECT 
                    CASE 
                        WHEN supplier REGEXP '^[0-9]+$' THEN pur_supplier.supplier_name 
                        ELSE supplier 
                    END AS getsup
                FROM pur_rate_request
                LEFT JOIN pur_supplier 
                    ON pur_rate_request.supplier = pur_supplier.id
                WHERE pur_rate_request.supplier = '$result->supplier'");
                
                $getsupres =  mysqli_fetch_object($get_sup);       
        
                                                                 

          $output .= '<tr>';
     
        $output .= '
        <td>'.$i.'</td>';
        $output .= '<td>'.$result->req_no_rr.'</td>       
        
        <td>'.date("d/m/Y", strtotime($result->req_dte_rr)).'</td>
        <td>'.$result->mtrls.'</td>
        
        <td>'.$getsupres->getsup.'</td>
        <td>'.$result->prj_type.'</td>
        <td>'.$result->pname.'</td>
        <td>'.$getsubres->getsub.'</td>
        
        
        <td>'.$result->organisation.'</td>
        <td>Rs.'.number_format($result->final_amount,2).'</td>
        <td>'.$result->fullname.'</td>';
        if ($result->cncl_flag == 1) {
            $stus = "Canceled";
            
            } else {
            
                $stus = $result->current_stage;
            
            }
            $output .= '<td>'.$stus.'</td>
        
        <td class="text-center" nowrap>
        
            <a href="view_rate_rqst.php?id='. $result->id .'" class="btn btn-success btn-xs"><i class="fas fa-eye"></i> View</a></td>
           
        </tr>';  
        $i++;
      }
    }
} else if($pageName == "pend_rate_rqst"){
  if($total_data > 0)
    { $i = $start + 1;
      while($result = mysqli_fetch_object($filter_statement))
      { 

          $output .= '<tr>';
     
        $output .= '
        <td>'.$i.'</td>';
        $output .= '<td>'.$result->req_no_rr.'</td>       
        
        <td>'.date("d/m/Y", strtotime($result->req_dte_rr)).'</td>
        <td>'.$result->mtrls.'</td>
       
        <td>'.$result->supplier.'</td>
        <td>'.$result->prj_type.'</td>
        <td>'.$result->pname.'</td>
        <td>'.$result->sub_prjct.'</td>
        <td>'.$result->organisation.'</td>
        <td>Rs.'.number_format($result->final_amount,2).'</td>
        <td>'.$result->fullname.'</td>';
        if ($result->cncl_flag == 1) {
            $stus = "Canceled";
            
            } else {
            
                $stus = $result->current_stage;
            
            }
            $output .= '<td>'.$stus.'</td>
        
        <td class="text-center" nowrap>
        
            <a href="view_rate_rqst.php?id='. $result->id .'" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> View</a>';

            if($result->cncl_flag != '1' && $result->current_stage == 'Rechecked') {

        $output .= ' <a href="add_rate_rqst.php?id='. $result->id .'" class="btn btn-warning btn-xs" ><i class="fa-solid fa-pencil"></i>  Edit</a>';

       } /*if($result->cncl_flag != '1' && $result->no_of_stgs !=$result->current_no_of_stages && $result->current_stage != 'Revised') {

        $cnfrm = "'Are you sure to Approve?'";

      $output .= ' <a href="javascript:void(0)" class="btn btn-danger btn-xs" onClick="return rr_cncl('. $result->id.')"><i class="fa fa-trash"></i> <b>Cancel</b></a>

                                                     

       <a href="pending_rate_rqst.php?apprv_id='. $result->id.'" class="btn btn-success btn-xs" onClick="return confirm('.$cnfrm.');"><b>Approve</b></a>

        <a href="javascript:void(0)" class="btn btn-info btn-xs" onClick="return rr_cncl('. $result->id.')"><b>Revise</b></a>';

                                                      
     }*/

      $output .= '
           
        </tr>';  
        $i++;
      }
    }
} else if($pageName == "rfq"){
  if($total_data > 0)
    { $i = $start + 1;
      while($result = mysqli_fetch_object($filter_statement))
      { 
        $out = array();
       
        $sprjcts = explode(',',$result->sp_id);
        foreach($sprjcts as $sprjct){
          $sqlp = mysqli_query($con, "SELECT  `spname` FROM `prj_subproject` WHERE status= '1' AND `id` = '$sprjct'");
          $resp = mysqli_fetch_object($sqlp);          
          array_push($out, $resp->spname);
      } 
      $sub_prjct = implode(',',$out);

        
          $output .= '<tr>';
           
        $output .= '
        <td>'.$i.'</td>';
        $output .= '<td>'.$result->rfq_no.'</td>';
        $date = $result->created_on;
        $dt = new DateTime($date); 
        $dt1 = $dt->format('d/m/Y');
        $output .= '<td>'.$dt1.'</td>
        <td>'.$result->prj_type.'</td>
        <td>'.$result->pname.'</td>
        <td>'.$sub_prjct.'</td>
        <td>'.$result->orgnm.'</td>
        <td>'.$result->fullname.'</td>';
        $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$result->rfq_no);
        $cntftch = mysqli_fetch_object($cntqry);
        $output .= '<td>'.$cntftch->num.'</td>
        <td class="text-center" nowrap>';
        $mail_qry = mysqli_query($con, "SELECT x.* FROM `prj_rfq_supl_mail` x,`prj_rfq` y WHERE x.`unique_id`=y.`unique_id` AND y.`rfq_no`=".$result->rfq_no);
          $mailftch = mysqli_fetch_object($mail_qry);
        $fnct  = "getId('".$result->id."', '". $result->rfq_no."', '". $result->unique_id."', '".$mailftch->supl_id."')";
        $url1 = "'resend_mnl_rfq.php?rfq_no=". $result->rfq_no."&uniq_id=". $result->unique_id."', '_blank','width=700,height=500'";
            $output .='<a onClick="window.open('.$url1.')" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-envelope"></i> Resend</a>
            <a href="javascript:void(0)" class="btn btn-info btn-xs" data-toggle="popover" data-placement="left" data-content="" id="datacontent'. $result->id.'" onClick="'.$fnct.'"><i class="fa-solid fa-link"></i> Show Link </a>
            <a href="view_rfq_mnl.php?rfq_no='. $result->rfq_no.'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> View</a></td>
           
        </tr>';  
        $i++;
      }
    }
} else if($pageName == "epc_req"){
  if($total_data > 0)
  { $i = $start + 1;
    while($result = mysqli_fetch_object($filter_statement))
    {

      $sql_fetchs = mysqli_query($con,"SELECT SUM(`total_value`) as tlvlu FROM `prj_requisition_bom` WHERE `unique_id` ='$result->unique_id' AND `status`='1'");
                  $tftch = mysqli_fetch_object($sql_fetchs);
                 
      
        $output .= '<tr>';
        $output .= '
        <td>'.$i.'</td>';
        $output .= '<td>'.$result->reqno.'</td>
        <td>'.date("d/m/Y", strtotime($result->req_date)).'</td>
        <td>'.$result->pname.'</td>
        <td>'.$result->spname.'</td>
        <td>'.$result->organisation.'</td>
        <td>'.$result->sub_bms.'</td>
        <td>Rs.'. number_format($tftch->tlvlu, 2).'</td>
        <td>'.$result->placeby.'</td>
        <td>'.date("d/m/Y h:i A", strtotime($result->created_on)).'</td>  
        <td>'.$result->fullname.'</td>';
      
          $output .= '
        <td class="text-center" nowrap>
        <a href="../../project/panel/view_rfq.php?id='. $result->req_id.'" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> View</a></td>
      </tr>';  
      $i++;
    }
  }
} else if($pageName == "cmc_req"){
  if($total_data > 0)
  { $i = $start + 1;
    while($result = mysqli_fetch_object($filter_statement))
    {
      
        $output .= '<tr>';
        $output .= '
        <td>'.$i.'</td>';
        $output .= '<td>'.$result->cmcpr_no.'</td>
        <td>'.date("d/m/Y", strtotime($result->present_date)).'</td>
        <td>'.$result->pname.'</td>
        <td>'.$result->spname.'</td>
        <td>'.$result->organisation.'</td>
        <td>'.$result->fullname.'</td>
        <td>'.date('d/m/Y', strtotime($result->update_date)).'</td> ';
        if($result->approval == 0) {
            $stus = '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Pending</span>';
          }else if($result->approval == 1){ 
           $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">1st stage Approved</span>';
          } else if($result->approval == 2){ 
            $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">Approved</span>';
          } else{ 
            $stus = '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;">Rejected</span>';
          } 
        $output .= '<td class="text-center">'.$stus.'</td>';
      
          $output .= '
        <td class="text-center" nowrap>
        <a href="view_cmc_rqtn.php?id='. $result->id.'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> View</a></td>
      </tr>';  
      $i++;
    }
  }
} else if($pageName == "resco_req"){
  if($total_data > 0)
  { $i = $start + 1;
    while($result = mysqli_fetch_object($filter_statement))
    {
      
        $output .= '<tr>';
        $output .= '
        <td>'.$i.'</td>';
        $output .= '<td>'.date("d/m/Y", strtotime($result->present_date)).'</td>
        <td>'.$result->rescopr_no.'</td>
        <td>'.$result->pname.'</td>
        <td>'.$result->spname.'</td>
        <td>'.$result->organisation.'</td>
        <td>'.$result->fullname.'</td>';

        
        if($result->approval == '0')

                      {
                        $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">Waiting For 1st stage Approval</span>';
                        

                      }

                      else if($result->approval == '1')

                      {
                        $stus = '<span class="badgereview" style="--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;">Waiting For 2nd stage Approval</span>';
                        

                      }

                      else if($result->approval == '2')

                      {

                        
                        $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">Approved</span>';
                      }

                       else if($result->approval == '3')

                      {
                        $stus = '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;">Rejected</span>';
                        

                      }
        $output .= '<td class="text-center">'.$stus.'</td>
        <td>'.date('d/m/Y', strtotime($result->update_date)).'</td>
        <td>'.$result->apprvBy.'</td>';
      
          $output .= '
        <td class="text-center" nowrap>
        <a href="pr_detaileddata.php?p_id='. $result->id.'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> View</a></td>
      </tr>';  
      $i++;
    }
  }
} else if($pageName == "asset_req"){
  if($total_data > 0)
  { $i = $start + 1;
    while($result = mysqli_fetch_object($filter_statement))
    {
      
        $output .= '<tr>';
        $output .= '
        <td>'.$i.'</td>';
        $output .= '<td>'.date("d/m/Y", strtotime($result->created_on)).'</td>
        <td>'.$result->aset_pr_no.'</td>
        <td>'.$result->pname.'</td>
        <td>'.$result->spname.'</td>
        <td>'.$result->organisation.'</td>
        <td>'.$result->fullname.'</td>';

        
        
      
          $output .= '
        <td class="text-center" nowrap>
        <a href="view_asset_rqtn.php?p_id='. $result->id.'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> View</a></td>
      </tr>';  
      $i++;
    }
  }
}else if($pageName == "mnuf_req"){
  if($total_data > 0)
  { $i = $start + 1;
    while($result = mysqli_fetch_object($filter_statement))
    {
      
        $output .= '<tr>';
        $output .= '
        <td>'.$i.'</td>';
        $output .= '<td>'.date("d/m/Y", strtotime($result->created_at)).'</td>
        <td>'.$result->Stock_Order_No.'</td>
        <td>'.$result->procurement_type.'</td>
        <td>'.$result->pname.'</td>
        <td>'.$result->spname.'</td>
        <td>'.$result->organisation.'</td>
        <td>'.$result->unit_name.'</td>
        <td>Rs.'. number_format($result->Total, 2).'</td>
        <td>'.$result->placeby.'</td>
        <td>'.date("d/m/Y h:i A", strtotime($result->updated_at)).'</td>';
        
        
      
          $output .= '
        <td class="text-center" nowrap>
        <a href="view_mnuf_rqtn.php?p_id='. $result->id.'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> View</a></td>
      </tr>';  
      $i++;
    }
  }
}else if($pageName == "view_quot"){
    if($total_data > 0)
    { $i = $start + 1;
      while($result = mysqli_fetch_object($filter_statement))
      { 

        
                                    
                                   
          $output .= '<tr>';
        $output .= '
        <td>'.$i.'</td>
        <td>'.$result->rfq_no.'</td>
        <td>'.date("d/m/Y", strtotime($result->req_date)).'</td>';
        
        $output .= '<td>'.$result->quote_no.'</td>
        <td>'.$result->prj_type.'</td>
        <td>'.$result->pname.'</td>
        <td>'.$result->orgnm.'</td>
        <td>'.$result->getsup.'</td>
        <td>'.number_format($result->total_sum_all, 2).'</td>
        <td>'.date("d/m/Y h:i A", strtotime($result->created_on)).'</td>';
        
            $output .= '
        
        <td class="text-center" nowrap>
            <a href="view_quote.php?id='. $result->id .'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> <b>View</b></a></td>
            
        </tr>';  
        $i++;
      }
    }
  } else if($pageName == "cs_rqst"){
    $url = "purchase/panel/comparison_statement_rqst.php";   
    $menuid = getMenuById($con, $url);
      if($total_data > 0) {
        $i = $start + 1;

        while($result = mysqli_fetch_object($filter_statement)) {
            $cntqry = mysqli_query($con, "SELECT `id` FROM prj_cs_quotation WHERE `rfq_no` = " . $result->rfq_no);
            $cntftch = mysqli_num_rows($cntqry);
            $cntqry1 = mysqli_query($con, "SELECT `id` FROM prj_cs_approval WHERE `rfq_no` = " . $result->rfq_no);
            $cntftch1 = mysqli_num_rows($cntqry1);

            /*$stage_no = $result->apprval_flag;
            $status = $result->csStatus;
            $approver = checkbutton($con, $menuid, $stage_no, $status);                            
            $approvers_array = explode(",", $approver);                            
          
          if (in_array($sessionid, $approvers_array) && $status != 6 && $status != 1 ) {*/

            $output .= '<tr>';
            $output .= '<td>'.$i.'</td>';
            $output .= '<td>'.$result->rfq_no.'</td>';
            $output .= '<td>'.date("d/m/Y", strtotime($result->created_on)).'</td>';
            $output .= '<td>'.$result->ptype.'</td>';
            $output .= '<td>'.$result->pname.'</td>
            <td>'.$result->spname.'</td>
            <td>'.$result->organisation.'</td>'; 
    
            // Display the count of questions
            $output .= '<td> '.$cntftch.'</td>
            <td>'.$result->fullname.'</td>';
            $output .='<td> '.$result->rfq_status.'</td>';
            if(isset($result->apprval_flag) && $result->apprval_flag !=''){
                if($result->canceled_flag != '0'){



                    $stus = '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;">Canceled</span>';

                  }
                  else if($result->rechecked_flag != '0'){



                    $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">Rechecked</span>';

                  }
                  else if($result->hold_flag != '0'){

                      $stus = '<span class="badgehold" style="--bg-clr: #ffc10766;--font-clr-white-rglr:#6f550a;">Hold</span>';

                    }

               

                  
                    
                 

                   else if($result->apprval_flag == '0'){



                      $stus = '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Initiated</span>';



                    }

                   else{
                      if($result->remark==''){

                        if($result->apprval_flag == '1'){

                          $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">Checked</span>';

                        }

                        else if($result->apprval_flag == '2'){

                          $stus = '<span class="badgereview" style="--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;">Passed</span>';

                        } else{
                          $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">Final Approved</span>';
                        }

                      }else{

                      $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">'. $result->remark .'</span>';
                    }

                      

            
  if($result->created_on=='0000-00-00 00:00:00'){$created_dt='';}else{$created_dt=date('d/m/Y', strtotime($result->created_on));}
  
    

    }

    if(isset($result->rechecked_flag)){

      if($result->canceled_flag == '0' && $result->rechecked_flag == '0'){
     $pendWith = payliststatuswith($con,$menuid,$result->apprval_flag,$result->csStatus,'','','','',$result->raised_by_id);
  } else{
    if($result->canceled_flag == '1'){
      $canceler = array();
      array_push($canceler, $result->canceled_by);
      $cancelBy = getEmpByName($con, $canceler);
      $pendWith = "Canceled by ".$cancelBy[0];
    }else{
    $pendWith = statuswithother($con, 'prj_cs_approval_msg','rfq_no', $result->rfq_no, $result->act_status ,'prsn_id');
  }
  }
  
  $approval_remark = getapprovalremark($con,$menuid,'prj_cs_approval_msg',$result->rfq_no,$result->apprval_flag, 'rfq_no','cs_status','act_status');
    $output .='<td>'.$pendWith.'</td>';
    if($result->csStatus == 1){ 
      $output .='<td></td>';  
    }else{
    $output .='<td>'.$approval_remark.'</td>';
    }
    } 
            $output .= '<td class="text-center"> '.$stus.'</td>';      
            

            if($result->canceled_flag != 1){ $cs_dt = $result->apprvl_flag_dt;}else{ $cs_dt = $result->canceled_dt;}

            $output .= '<td> '.date("d/m/Y", strtotime($cs_dt)).'</td>';

          }
          if(($cntftch == 0 || $cntftch1 == 0) && !isset($result->reopen)){
          $output .='<td colspan="2"></td><td class="text-center"><span class="badgehold" style="--bg-clr: #ffc10766;--font-clr-white-rglr:#6f550a;">Not Initiated Yet</span></td><td>';
        }
            $output .='<td class="text-center">';

            if($cntftch == 0){ 



              $output .= '<a href="rfq_quote_mnl.php?rfq_no='. $result->rfq_no.'" class="btn btn-xs btn-info" >ADD SUPPLIER</a>';



           } else{

             $output .= '<a href="cs_rqst_viewcs.php?rfq_no='. $result->rfq_no.'&prj_id='. $result->prj_id.'" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</a>';

              } 
            $output .= '</td></tr>';
            
            
            $i++;
        //}
      }
    } 
  } else if($pageName == "pend_cs_rqst"){
    $url = "purchase/panel/comparison_statement_rqst.php";   
    $menuid = getMenuById($con, $url);

    $sessionid = $_SESSION['ERP_SESS_ID'];
    
    $maintable = "prj_cs_approval_msg";  

      if($total_data > 0) {
        $i = $start + 1;

         $all_cs_arr = array();

        while($result = mysqli_fetch_object($filter_statement)) {
            $all_action = "";
            $cntqry = mysqli_query($con, "SELECT `id` FROM prj_cs_quotation WHERE `rfq_no` = " . $result->rfq_no);
            $cntftch = mysqli_num_rows($cntqry);           


            $stage_no = $result->apprval_flag;
            $status = $result->csStatus;

            if ($status != 6 && $status != 1 ) {

            $approver = checkbutton($con, $menuid, $stage_no, $status,'','','','',$maintable,'rfq_no',$result->rfq_no,'prsn_id','act_status');                            
            $approvers_array = explode(",", $approver);   


          
          if (in_array($sessionid, $approvers_array) ) {

            

            
            if(isset($result->apprval_flag)){
                if($result->canceled_flag != '0'){



                    $stus = '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;">Canceled</span>';

                  }
                  else if($result->rechecked_flag != '0'){



                    $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">Rechecked</span>';

                  }

                  else if($result->hold_flag != '0'){

                      $stus = '<span class="badgehold" style="--bg-clr: #ffc10766;--font-clr-white-rglr:#6f550a;">Hold</span>';

                    }

                else{

                    if($result->apprval_flag == '0'){



                      $stus = '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Initiated</span>';



                    }

                    else if($result->remark==''){

                    if($result->apprval_flag == '1'){

                      $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">Checked</span>';

                    }

                    else if($result->apprval_flag == '2'){

                      $stus = '<span class="badgereview" style="--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;">Passed</span>';

                    }
                    else{
                          $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">Final Approved</span>';
                        }
                      }

                    else{

                      $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">'. $result->remark .'</span>';

                    }

            
  if($result->created_on=='0000-00-00 00:00:00'){$created_dt='';}else{$created_dt=date('d/m/Y', strtotime($result->created_on));}
  
    

    }

    if(isset($result->rechecked_flag)){

      if($result->canceled_flag == '0' && $result->rechecked_flag == '0'){
     $pendWith = payliststatuswith($con,$menuid,$result->apprval_flag,$result->csStatus,'','','','',$result->raised_by_id);
  } else{
    $pendWith = statuswithother($con, 'prj_cs_approval_msg','rfq_no', $result->rfq_no, $result->act_status ,'prsn_id');
  }
  if($result->csStatus == 1){ 
      $approval_remark = '';  
    }else{
    $approval_remark = getapprovalremark($con,$menuid,'prj_cs_approval_msg',$result->rfq_no,$result->apprval_flag, 'rfq_no','cs_status','act_status');
    }
    }
            
            

            if($result->canceled_flag != 1){ $cs_dt = $result->apprvl_flag_dt;}else{ $cs_dt = $result->canceled_dt;}

           

          }
            

            if($cntftch == 0){ 



              $all_action .= '<a href="rfq_quote_mnl.php?rfq_no='. $result->rfq_no.'" class="btn btn-xs btn-info" >ADD SUPPLIER</a>';



           } else{

             $all_action .= '<a href="cs_rqst_viewcs.php?rfq_no='. $result->rfq_no.'&prj_id='. $result->prj_id.'" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</a>';

              } 
          
             
            array_push($all_cs_arr, array(
              "sl_no"=>$i,
              "rfq_no"=>$result->rfq_no,
              "created_no"=>$result->created_on,
              "prj_type"=>$result->ptype,
              "prj_nm"=>$result->pname,
              "sub_prj"=>$result->spname,
              "org"=>$result->organisation,
              "cs_cnt"=>$cntftch,
              "req_by"=>$result->fullname,
              "rfq_sts"=>$result->rfq_status,
              "pend_with"=>$pendWith, 
              "remark"=>$approval_remark,             
              "status"=>$stus,
              "cs_dt"=>$cs_dt,              
              "action_html"=>$all_action,
          
            ));
            
            
            $i++;
        }
      }
      }
      if(count($all_cs_arr)>0){
        $end = $limit * $page;
        
      foreach ($all_cs_arr as $key => $value) { 

      if($value['sl_no']>=$start && $value['sl_no']<$end){         
        
          $output .='
          <tr>
            <td>'.$value['sl_no'].'</td>
            <td>'.$value['rfq_no'].'</td>
            <td>'.$value['created_no'].'</td>
            <td>'.$value['prj_type'].'</td>
            <td>'.$value['prj_nm'].'</td>
            <td>'.$value['sub_prj'].'</td>
            <td>'.$value['org'].'</td>
            <td>'.$value['cs_cnt'].'</td>
            <td>'.$value['req_by'].'</td>
            <td>'.$value['rfq_sts'].'</td>
            <td>'.$value['pend_with'].'</td>
            <td>'.$value['remark'].'</td>
            <td>'.$value['status'].'</td>
            <td>'.$value['cs_dt'].'</td>
            <td>'.$value['action_html'].'</td>
          </tr>';
       
       } 
      } 
    }else{
      $output .='<tr><td colspan="14"></td></tr>';
    } 
    $total_data = count($all_cs_arr);
    }
  } else if($pageName == "rate_chart"){
  if($total_data > 0)
  { $i = $start + 1;
    while($result = mysqli_fetch_object($filter_statement))
    {

      $yr = $_POST['yr'];
      
        $output .= '<tr>';
        $output .= '
        <td>'.$i.'</td>';
        $output .= '<td><a href="view_rate_chart.php?id='. $result->matid .'&yr='. $yr .'" style="text-decoration:none;" class="fw-bolder text-info">'.$result->material_name.'</a></td>';

        for($mnt=1; $mnt<13; $mnt++){

      $test2 = "SELECT  L.`rate`, L.`created_on` FROM(SELECT a.`rate`, z.`created_on` FROM `prj_cs_approval` x, `prj_cs_approval_msg` y, `prj_cs_quotation` z,`prj_cs_quotation_material` a WHERE x.`rfq_no`=y.`rfq_no` AND z.`quote_no`=y.`quote_no` AND z.`unique_id`=a.`unique_id` AND a.`matid`='$result->matid' AND MONTH(z.`created_on`)='$mnt' AND YEAR(z.`created_on`)='$yr' AND y.`id` IN(SELECT max(`id`) FROM  `prj_cs_approval_msg` GROUP BY `rfq_no`)  UNION SELECT t.`rate`, s.`created_on` FROM `pur_rate_request` s,`pur_rate_request_materials` t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` AND s.`status`='1' and t.`material_id`='$result->matid' AND MONTH(s.`created_on`)='$mnt' and YEAR(s.`created_on`)='$yr' ) AS  L ORDER BY L.`created_on` DESC"; 
        $result2 = mysqli_query($con,$test2);
        if(mysqli_num_rows($result2) > 0){
        $fetchp2=mysqli_fetch_object($result2);
        $output .= '<td>&#8377; '.$fetchp2->rate.'</td>';
      }else{
        $output .= '<td></td>';
      }
      }
        
        
      
          $output .= '</tr>';  
      $i++;
    }
  }
} else if($pageName == "po_flwp"){
    if($total_data > 0)
    { $i = $start + 1;
      while($result = mysqli_fetch_object($filter_statement))
      { 
          $output .= '<tr>';
        $output .= '
        <td>'.$i.'</td>';
        $output .= '<td>'.$result->po_no.'</td>
        <td>'.date("d/m/Y", strtotime($result->apprv_date)).'</td>
        <td>'.$result->organisation.'</td>
        <td>'.$result->pname.'</td>
        <td>'.$result->supplier_name.'</td>
        <td>'.$result->supl_contact.'</td>';

        $all_sum = $result->advnc_amt + $result->intrm_amt + $result->final_amt;

        $pend_sum = $result->total_sum_all - ($result->lc_amnt + $result->chque_amnt);
        if($result->complt_dte != "0000-00-00"){$complt_dte = date("d/m/Y", strtotime($result->complt_dte));}else{$complt_dte='NA';}
       $output .= ' <td>'.$result->total_sum_all.'</td>
                        <td>'.$result->lc_amnt.'</td>
                        <td>'.$result->chque_amnt.'</td>
                        <td>'.$result->crdt_amnt.'</td>
                        <td>'.$all_sum.'</td>
                        <td></td>
                        <td>'.$pend_sum.'</td>
                        
                        <td>'.$complt_dte.'</td>';

        if($result->sname=="Pending") {         
        $stus = '<span class="badgecancelled" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Pending</span>';
      } else if($result->sname=="Completed"){  
             
        $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">Completed</span>';
      } else if($result->sname=="In Progress"){ 
        $stus = '<span class="badgereview" style="--bg-clr: #ffc10766;--font-clr-white-rglr:#6f550a;">In Progress</span>';        
      }else{
        $stus = '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;">'.$result->sname.'</span>';
      }
                    
        $output .= '<td nowrap>
            <a href="dwld_po_accptnc.php?id='.$result->id.'&download_file='.$result->po_attachment.'">'.$result->po_attachment.'</a></td>
        <td class="text-center">'.$stus.'</td>';

        
            $output .= '
        
        <td class="text-center" nowrap>
            <button type="button" class="btn btn-primary" data-toggle="modal" data-id="'.$result->id.'"  data-target="#modalfollowup" onClick="openpomodal('.$result->id.')">Follow Up</button> ';

            $dte  = date('Y-m-d');                     

        
        $res = mysqli_query($con,"SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND x.`department_id`= '10' AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte') UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND x.`department_id`= '10' AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte')");

      while($prfq=mysqli_fetch_object($res)){

$pr_no_ref[] = $prfq->empID;

      }     
$pr_no_ref[] = "315";

//if (in_array($_SESSION['ERP_SESS_ID'], $pr_no_ref))  

     // {

            if($result->po_attachment == '' && ($result->follow_up_status == '3' || $result->follow_up_status =='7')) {



             $output .= '<br /><button type="button" class="mt-1 btn btn-success" data-toggle="modal"  data-id="'.$result->id.'" data-target="#Acceptancemodal" onClick="openpomodal1('.$result->id.')">Acceptance</button>';
}
     

                       //   }

           $output .= ' </td>
            
        </tr>';  
        $i++;
      }
    }
  } else if($pageName == "po_list"){
    if($total_data > 0)
    { $i = $start + 1;
      while($result = mysqli_fetch_object($filter_statement))
      { 
         if( $result->currency == 'INR') { $currencycode = 'Rs.'; $currency = '';} 

          if( $result->currency == 'USD') { $currencycode = '$'; $currency = '(USD)';} 

          if( $result->currency == 'GBP') { $currencycode = '&pound;'; $currency = '(GBP)';}

          if( $result->currency == 'CNY') { $currencycode = '&yen;'; $currency = '(CNY)';} 

          if( $result->currency == 'EURO') { $currencycode = '&euro;'; $currency = '(EURO)';}           

         if( $result->currency == NULL) { $currencycode = 'Rs.'; $currency = '';} 

          $pt =  $result->po_type;

                            if($pt == 'po_order'){

                              $po_type = "Purchase Order";

                            }if($pt == 'job_order'){

                              $po_type = "Job Order";

                            }if($pt == 'asset_purchase_order'){

                              $po_type = "Asset Purchase Order";

                            }
                            if($pt == 'manufacturing_purchase_order'){

                              $po_type = "Manufacturing Purchase order";

                            }

            if( $result->po_acceptance_status == '1') { $poAcctnc = 'Yes';}else{ $poAcctnc = 'No';}

            if($result->follow_up_status == "5" || $result->follow_up_status == "8"){
                            
            $po_qry = mysqli_query($con, "SELECT x.`inv_no` FROM `prj_dispatch` x, `prj_dispatch_initial_po_material` y WHERE x.`unique_id` = y.`unique_id` AND y.`po_no` = '$result->po_no' AND x.`status` = '1' GROUP BY y.`unique_id`");
        $ft_po = mysqli_num_rows($po_qry);
              $po_qry1 = mysqli_query($con, "SELECT z.`inv_no` FROM `prj_dispatch` x, `prj_dispatch_initial_po_material` y, `prj_mrn` z WHERE x.`unique_id` = y.`unique_id` AND y.`po_no` = '$result->po_no' AND z.`mrn_status` = '2' AND z.`status` = '1' AND x.`inv_no`=z.`inv_no` AND x.`suplr_name_id`=z.`suplr_name_id` AND z.`ordr_dt`=x.`ordr_dte` GROUP BY y.`unique_id`");
        $ft_po1 = mysqli_num_rows($po_qry1);
        
        if($ft_po1==$ft_po){$mrnStus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">Completed</span>';}else{$mrnStus = '<span class="badgereview" style="--bg-clr: #ffc10766;--font-clr-white-rglr:#6f550a;">In Progress</span>';}
          
                        } else {$mrnStus = '<span class="badgecancelled" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Pending</span>';}

                        if($result->po_acceptance_status == '1'){
                             
                              $sqlquery=mysqli_query($con,"SELECT x.`id` FROM `chq_rqentry` x, `chq_rqentry_apnd` y WHERE x.`aprvl_status`='3' AND y.`chq_rqentryid`= x.`id` AND y.`pono`= '$result->po_no' ");
                            $ft_po2 = mysqli_num_rows($sqlquery);
                            
                            $sqlquery1=mysqli_query($con,"SELECT x.`id` FROM  `fin_lcr` x, `fin_lcr_po_dtls` y WHERE y.`po_no`= '$result->po_id' AND  x.`status`='1' AND x.`aprv_status`='3' AND y.`status`='1' AND y.`lcr_id`= x.`id`");
                            $ft_po3 = mysqli_num_rows($sqlquery1);
                            
                            $splrqr = mysqli_query($con, "SELECT x.`id` FROM `fin_payment_request` x, `fin_payment_request_supplier` y, `fin_all_pay_request` z WHERE y.`payreq_id`= x.`reqbyid` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND y.`po_num` = '$result->po_no'");
                            
                              $ft_po4 = mysqli_num_rows($splrqr);
                                            
                           $ft_po123 = $ft_po2 + $ft_po3 + $ft_po4; 
                            if($result->lc == "No" && $result->chque_amnt == "0.00" && $result->advnc_amt == "0.00"){
                                
                            }else if($ft_po123>0){$finStus = "Yes";}else{$finStus = "No";}
                          }else{ $finStus = "No";}


          $output .= '<tr>';
        $output .= '
        <td>'.$i.'</td>';
        $output .= '<td>'.$po_type.'</td>
        <td>'.$result->po_no.'</td>
        <td>'.date("d/m/Y", strtotime($result->apprv_date)).'</td>
        <td>'.$result->organisation.'</td>
        <td>'.$currencycode. ' ' .round($result->total_sum_all). ' ' .$currency.'</td>
        <td>'.$result->pname.'</td>
        <td>'.$result->supplier_name.'</td>
        <td>'.$result->fullname.'</td>
        <td>'.date("d/m/Y", strtotime($result->dsptch_dt)).'</td>';

        $typeq = mysqli_query($con,"SELECT `po_term_type` FROM `prj_quotation` WHERE `quote_no` = $result->quote_no");
                        $ftch_type = mysqli_fetch_object($typeq);
                        if($ftch_type->po_term_type=='1') { $poType = "Additional"; } else if($ftch_type->po_term_type=='2'){$poType = "Direct";} else {$poType = "Regular";}
        
            $output .= '
        <td>'.$poType.'</td>
        
        <td>'.$currencycode. ' ' .round($result->lc_amnt). ' ' .$currency.'</td>
        <td>'.$currencycode. ' ' .round($result->chque_amnt). ' ' .$currency.'</td>
        <td>'.$currencycode. ' ' .round($result->crdt_amnt). ' ' .$currency.'</td>
        <td>'.$currencycode. ' ' .round($result->advnc_amt + $result->intrm_amt + $result->final_amt). ' ' .$currency.'</td>
        <td></td>
        <td>'.$currencycode. ' ' .round($result->total_sum_all - ($result->lc_amnt + $result->chque_amnt)). ' ' .$currency.'</td>
        <td>'.$result->complt_dte.'</td>
        <td>'.$poAcctnc.'</td>
        <td class="text-center">'.$mrnStus.'</td>
        <td>'.$finStus.'</td>
        <td class="text-center" nowrap>
            <a href="purchase_order.php?id='. $result->po_id .'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> VIEW</a> <br /><a href="print_po.php?id='. $result->po_id .'" style="text-decoration:none;" class="btn btn-warning btn-xs mt-1"><i class="fa-solid fa-print"></i> PRINT</a></td>
            
        </tr>';  
        $i++;
      }
    }
  } else if($pageName == "pr_tracker"){
    if($total_data > 0)
    { $i = $start + 1;
      while($result = mysqli_fetch_object($filter_statement))
      { 
        $start_dte = new DateTime($result->created_on);
                $end_dte = new DateTime($result->approve_date);
                $interval = $start_dte->diff($end_dte);
                $ageing = $interval->days + 1 ." days";
        //if(isset($result->alias_name)){ $aliasnm = $result->alias_name; } else { $aliasnm = 'No BMS available'; }
        if( $result->project_type == 'EPC' || $result->project_type == 'Office') {  

        $qrt1 = mysqli_query($con,"SELECT SUM(x.`final_qty`) as fnq FROM `prj_requisition_bom` x, `prj_requisition` y WHERE x.`unique_id` = y.`unique_id`AND y.`project_type` in('EPC', 'Office')  AND x.`unique_id` = '$result->uid' ");
      }

      if( $result->project_type == 'CMC') {  
        $qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM `main_pr_req_detail` x, `main_pr_req` y WHERE x.`rel_id` = y.`id` AND x.`rel_id` = '$result->uid' ");
      }

      if( $result->project_type == 'RESCOCMC') {

         $qrt1 = mysqli_query($con,"SELECT SUM(x.`qty`) as fnq FROM resco_pr_req_details x, resco_pr_req y WHERE x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$result->uid' ");

       }
       if( $result->project_type == 'ASSETS') {

         $qrt1 = mysqli_query($con,"SELECT sum(y.`qty`) as `fnq` FROM `aset_pr` x, `aset_pr_detail` y WHERE  x.`aset_pr_no` = '".$result->reqno."' AND x.`id` = y.`last_id` GROUP BY x.`aset_pr_no`");

       }
      $ftc2 = mysqli_fetch_object($qrt1);

       $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a  WHERE  x.`pr_no` = '$result->reqno' AND x.`mrn_id` = a.`id` AND a.mrn_status = '3'");

        if (mysqli_num_rows($qry6) > 0){
          $out1 = array();

          while($fetchs = mysqli_fetch_object($qry6)){

            
            array_push($out1, $fetchs->mrn_id);
          }
          $invs = implode(",", $out1); 
          $qryinvs = 'AND b.`id` NOT IN ('.$invs.')';

          $qry7 = mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as `all_shrt` FROM `prj_shot_mrn_pr` x, `prj_mrn` a  WHERE  x.`pr_no` = '$result->reqno' AND x.`mrn_id` = a.`id`");
          $row2 = mysqli_fetch_object($qry7);
          $tot_shrt1 = $row2->all_shrt; 
        }else{
          $tot_shrt1 = 0;
          $qryinvs = '';
           }  
           $qrt8 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'a.`unique_id` = y.`unique_id`')  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` $qryinvs AND  y.`pr_no` = '$result->reqno'");
           $ftc8 = mysqli_fetch_object($qrt8);
            $tot_recv1 = $ftc8->dsq + $tot_shrt1;
      $qrt2 = mysqli_query($con,"SELECT SUM(y.`qty`)as `dsq` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$result->reqno'") ;            
      $ftc1 = mysqli_fetch_object($qrt2);  
      $qrt3 = mysqli_query($con,"SELECT a.* FROM `prj_quote_material_vitual_table` x, `prj_po_order` a WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '$result->reqno' ORDER BY a.`created_on` DESC");
      $ftc3 = mysqli_fetch_object($qrt3);
      if(isset($ftc3->created_on) && ($ftc1->dsq>=$ftc2->fnq)){
          $po_dt = date('d/m/Y', strtotime($ftc3->created_on));
      }
      else{
          $po_dt = '';
      }

      if($ftc1->dsq==0) {         
        $stus = '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;">Pending</span>';
      } else if($ftc2->fnq > 0 && $tot_recv1>=$ftc2->fnq){  
     //} else if($ftc2->fnq > 0){        
        $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">Completed</span>';
      } else{ 
        $stus = '<span class="badgereview" style="--bg-clr: #ffc10766;--font-clr-white-rglr:#6f550a;">In Progress</span>';        
      }

                    if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){
                      $start_dte = new DateTime($result->approve_date);
                      $end_dte = new DateTime($ftc3->created_on);
                      $interval = $start_dte->diff($end_dte);
                      $ageing1 = $interval->days." days";
                      }else{
                      $to_dte = date('Y-m-d h:i:s');
                      $start_dte = new DateTime($result->approve_date);
                      $end_dte = new DateTime($to_dte);            
                      $interval = $start_dte->diff($end_dte);
                      $ageing1 = $interval->days." days";
                      }
                      $qrt7 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'a.`unique_id` = y.`unique_id`')  AND  y.`pr_no` = '$result->reqno'");
                      $ftc7 = mysqli_fetch_object($qrt7);
                      $qry5 = mysqli_query($con,"SELECT x.`created_on` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`status`='1' AND y.`pr_no` = '$result->reqno' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = x.`inv_no`,'x.`unique_id` = y.`unique_id`')  ORDER BY x.`created_on` DESC LIMIT 1 ");
                      $ftc5 = mysqli_fetch_object($qry5);
                      if(($ftc7->dsq>=$ftc2->fnq) && isset($ftc5->created_on)){

                        $disp_dt = date('d/m/Y',strtotime($ftc5->created_on));

                         } else{
                          $disp_dt = '';
                         }

                         if(($ftc7->dsq>=$ftc2->fnq) && isset($ftc5->created_on)){ 
                          $start_dte = strtotime($ftc3->created_on);
                           $end_dte = strtotime($ftc5->created_on);
                           $sec = $end_dte-$start_dte;
                           $res = ceil($sec/86400);
                           $ageing3 = $res." days";
                            } else if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){
                              $to_dte = date('Y-m-d h:i:s');
                            $start_dte = new DateTime($ftc3->created_on);
                            $end_dte = new DateTime($to_dte);            
                            $interval = $start_dte->diff($end_dte);
                            $ageing3 = $interval->days + 1 ." days";
                            }
                            else{
                          $to_dte = date('Y-m-d h:i:s');
                          $start_dte = new DateTime($result->created_on);
                          $end_dte = new DateTime($to_dte);            
                          $interval = $start_dte->diff($end_dte);
                          $ageing3 = $interval->days + 1 ." days";
                         }


                            $qry4 = mysqli_query($con,"SELECT c.`updt_dt` FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_mrn_updates` c WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'a.`unique_id` = y.`unique_id`')  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND c.`unique_id` = b.`id` AND y.`pr_no` = '$result->reqno'  ORDER BY c.`id` DESC LIMIT 1");
                             $ftc4 = mysqli_fetch_object($qry4);

                             if(($tot_recv1>=$ftc2->fnq) && isset($ftc4->updt_dt)){
                              $recv_dt = date('d/m/Y',strtotime($ftc4->updt_dt));
                            } 
                            else{
                              $recv_dt = '';
                             }

                            if(($tot_recv1>=$ftc2->fnq) && isset($ftc4->updt_dt)){
                              $start_dte = strtotime($ftc5->created_on);
                              $end_dte = strtotime($ftc4->updt_dt);
                              $sec = $end_dte-$start_dte;
                              $res = ceil($sec/86400);
                              $ageing4 = $res." days";
                            } else if(($ftc7->dsq>=$ftc2->fnq) && isset($ftc5->created_on)){
                              $to_dte = date('Y-m-d h:i:s');
                            $start_dte = new DateTime($ftc5->created_on);
                            $end_dte = new DateTime($to_dte);            
                            $interval = $start_dte->diff($end_dte);
                            $ageing4 = $interval->days + 1 ." days";
                             }
                            else if(($ftc1->dsq>=$ftc2->fnq) && isset($ftc3->created_on)){
                              $to_dte = date('Y-m-d h:i:s');
                            $start_dte = new DateTime($ftc3->created_on);
                            $end_dte = new DateTime($to_dte);            
                            $interval = $start_dte->diff($end_dte);
                            $ageing4 = $interval->days + 1 ." days";
                            }
                            else{
                              $to_dte = date('Y-m-d h:i:s');
                              $start_dte = new DateTime($result->created_on);
                              $end_dte = new DateTime($to_dte);            
                              $interval = $start_dte->diff($end_dte);
                              $ageing4 = $interval->days + 1 ." days";
                            }

                            if(($tot_recv1>=$ftc2->fnq) && isset($ftc4->updt_dt)){
                              //if(isset($ftc4->updt_dt)){
                              $start_dte = strtotime($result->created_on);
                               $end_dte = strtotime($ftc4->updt_dt);
                                $sec = $end_dte-$start_dte;
                                 $res = ceil($sec/86400);
                                  $totl_ageing = $res." days";
                                   } else{
                                      $totl_ageing = $ageing4;
                                   }
                                   if($result->project_type == 'EPC'){
                                    $bms = $result->alias_name;
                                   } else{
                                    $bms = 'No BMS Found';
                                   }


          $output .= '<tr>';
        $output .= '
        <td>'.$i.'</td>';
        $output .= '<td>'.$result->reqno.'</td>
        <td>'.date('d/m/Y',strtotime($result->created_on)).'</td>
        <td>'.$result->organisation.'</td>
        
        <td>'.$result->pname.'</td>
        
        <td>'.$result->spname.'</td>
        <td>'.$bms.'</td>
        <td>'.$result->fullname.'</td>
        <td>'.date('d/m/Y',strtotime($result->approve_date)).'</td>';
        $output .= '<td>'.$ageing.'</td><td>'.$po_dt.'</td><td>'.$ageing1.'</td><td>'.$disp_dt.'</td><td>'.$ageing3.'</td><td>'.$recv_dt.'</td><td>'.$ageing4.'</td>';
        
        $output .= '<td class="text-center">'.$stus.'</td>
        <td>'.$totl_ageing.'</td></tr>';

        
        
         
        $i++;
      }
    }
  } 
  //From here changes start as per requirment
  if($pageName == "po_replan_list"){
    if($total_data > 0)
      //echo 'xjkgvhxcjbg'; exit();
    { $i = $start + 1;
      while($result = mysqli_fetch_object($filter_statement))
      {
         if( $result->currency == 'INR') { $currencycode = 'Rs.'; $currency = '';}

          if( $result->currency == 'USD') { $currencycode = '$'; $currency = '(USD)';}

          if( $result->currency == 'GBP') { $currencycode = '&pound;'; $currency = '(GBP)';}

          if( $result->currency == 'CNY') { $currencycode = '&yen;'; $currency = '(CNY)';}

          if( $result->currency == 'EURO') { $currencycode = '&euro;'; $currency = '(EURO)';}

         if( $result->currency == NULL) { $currencycode = 'Rs.'; $currency = '';}

          $pt =  $result->po_type;

            if($pt == 'po_order'){

              $po_type = "Purchase Order";

            }if($pt == 'job_order'){

              $po_type = "Job Order";

            }if($pt == 'asset_purchase_order'){

              $po_type = "Asset Purchase Order";

            }

            if( $result->po_acceptance_status == '1') { $poAcctnc = 'Yes';}else{ $poAcctnc = 'No';}

            if($result->follow_up_status == "5" || $result->follow_up_status == "8"){

              $po_qry = mysqli_query($con, "SELECT x.`inv_no` FROM `prj_dispatch` x, `prj_dispatch_initial_po_material` y WHERE x.`unique_id` = y.`unique_id` AND y.`po_no` = '$result->po_no' AND x.`status` = '1' GROUP BY y.`unique_id`");
              $ft_po = mysqli_num_rows($po_qry);
              $po_qry1 = mysqli_query($con, "SELECT z.`inv_no` FROM `prj_dispatch` x, `prj_dispatch_initial_po_material` y, `prj_mrn` z WHERE x.`unique_id` = y.`unique_id` AND y.`po_no` = '$result->po_no' AND z.`mrn_status` = '2' AND z.`status` = '1' AND x.`inv_no`=z.`inv_no` AND x.`suplr_name_id`=z.`suplr_name_id` AND z.`ordr_dt`=x.`ordr_dte` GROUP BY y.`unique_id`");
              $ft_po1 = mysqli_num_rows($po_qry1);

              if($ft_po1==$ft_po){$mrnStus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">Completed</span>';}else{$mrnStus = '<span class="badgereview" style="--bg-clr: #ffc10766;--font-clr-white-rglr:#6f550a;">In Progress</span>';}

            } else {
              $mrnStus = '<span class="badgecancelled" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Pending</span>';
            }

            if($result->po_acceptance_status == '1'){

                  $sqlquery=mysqli_query($con,"SELECT x.`id` FROM `chq_rqentry` x, `chq_rqentry_apnd` y WHERE x.`aprvl_status`='3' AND y.`chq_rqentryid`= x.`id` AND y.`pono`= '$result->po_no' ");
                $ft_po2 = mysqli_num_rows($sqlquery);

                $sqlquery1=mysqli_query($con,"SELECT x.`id` FROM  `fin_lcr` x, `fin_lcr_po_dtls` y WHERE y.`po_no`= '$result->po_id' AND  x.`status`='1' AND x.`aprv_status`='3' AND y.`status`='1' AND y.`lcr_id`= x.`id`");
                $ft_po3 = mysqli_num_rows($sqlquery1);

                $splrqr = mysqli_query($con, "SELECT x.`id` FROM `fin_payment_request` x, `fin_payment_request_supplier` y, `fin_all_pay_request` z WHERE y.`payreq_id`= x.`reqbyid` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND y.`po_num` = '$result->po_no'");

                  $ft_po4 = mysqli_num_rows($splrqr);

               $ft_po123 = $ft_po2 + $ft_po3 + $ft_po4;
                if($result->lc == "No" && $result->chque_amnt == "0.00" && $result->advnc_amt == "0.00"){

                }else if($ft_po123>0){$finStus = "Yes";}else{$finStus = "No";}
            }else{ $finStus = "No";}


          $output .= '<tr>';
        $output .= '
        <td>'.$i.'</td>';
        $output .= '<td>'.$po_type.'</td>
        <td>'.$result->po_no.'</td>
        <td>'.date("d-m-Y g:i A", strtotime($result->apprv_date)).'</td>
        <td>'.$result->organisation.'</td>
        <td>'.$currencycode. ' ' .round($result->total_sum_all). ' ' .$currency.'</td>
        <td>'.$result->pname.'</td>
        <td>'.$result->supplier_name.'</td>
        <td>'.$result->fullname.'</td>
        <td>'.date("d-m-Y g:i A", strtotime($result->dsptch_dt)).'</td>';

        $typeq = mysqli_query($con,"SELECT `po_term_type` FROM `prj_quotation` WHERE `quote_no` = $result->quote_no");
                        $ftch_type = mysqli_fetch_object($typeq);
                        if($ftch_type->po_term_type=='1') { $poType = "Additional"; } else if($ftch_type->po_term_type=='2'){$poType = "Direct";} else {$poType = "Regular";}

            $output .= '
        <td>'.$poType.'</td>';

        $getamnt = mysqli_query($con,"SELECT * FROM `po_replan_amount` WHERE `po_no` = '$result->po_no' ORDER BY id DESC");
        $ftch_amnt = mysqli_fetch_object($getamnt);
        $url = "purchase/panel/po_replan_approval.php";
        $menuid = getMenuById($con, $url);
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $stat = $ftch_amnt->approval_status;
        $stage_no = $ftch_amnt->approval_stage;
        $table = "po_replan_amount_history";
        $fieldname = "replan_id";
        $refid = $ftch_amnt->id;
        $refcolmn = "approval_status";
        $getfield = "stage_remark";
        $empid = $ftch_amnt->created_by;
        $deptid = getdeptid($con, $empid);

        //for status...
              if ($stat == '0') {
                $status = 'Raised';
              } else {
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
              }
            //for stage...

              if(($stat == '0') || ($stat == '2')){
                $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$deptid,$request_amount,$empid);
              }else{
                $data = statuswithother($con,'po_replan_amount_history','replan_id', $refid, $stat ,'raise_prsn');
              }

                //for status color...
                       $st_style = '';

                          switch ($stat) {
                              case '0':
                                  $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                                  break;
                              case '6':
                                  $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                                  break;
                              case '3':
                                  $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                                  break;
                              case '1':
                                  $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                                  break;
                              default:
                                  $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                          }
                              //for stage color...

                              $stg_cl = '';
                              switch ($stat) {
                                  case '0':
                                      $stg_cl .= 'color:#cf8e09';
                                      break;
                                  case '6':
                                      $stg_cl .= 'color:#ed063ed6';
                                      break;
                                  case '3':
                                      $stg_cl .= 'color:#a74402';
                                      break;
                                  case '1':
                                      $stg_cl .= 'color:#419f0f';
                                      break;
                                  default:
                                      $stg_cl .= 'color:#696cff';
                                      break;
                              }
        $reamount = mysqli_query($con,"SELECT * FROM `po_replan_amount` WHERE `po_no` = '$result->po_no' AND `approval_status` = 1 ORDER BY id DESC LIMIT 1");
        $ftch_reamnt = mysqli_fetch_object($reamount);
        $check = mysqli_fetch_object(mysqli_query($con,"SELECT `approval_status` FROM `po_replan_amount` WHERE `po_no` = '$result->po_no' ORDER BY id DESC LIMIT 1"));
        if(mysqli_num_rows($reamount) > 0){
          $output .= '
          <td>'.$currencycode ." " .($ftch_reamnt->lc_amnt ? $ftch_reamnt->lc_amnt : "0.00").'</td>
          <td>'.$currencycode. " " .($ftch_reamnt->chque_amnt ? $ftch_reamnt->chque_amnt : "0.00").'</td>
          <td>'.$currencycode. " " .($ftch_reamnt->crdt_amnt ? $ftch_reamnt->crdt_amnt : "0.00").'</td>
          <td>'.$currencycode. " " .($ftch_reamnt->advnc_amt + $ftch_reamnt->intrm_amt + $ftch_reamnt->final_amt ? $ftch_reamnt->advnc_amt + $ftch_reamnt->intrm_amt + $ftch_reamnt->final_amt : "0.00").'</td>';
        } else {
          $output .= '<td>'.$currencycode. ' ' .round($result->lc_amnt). ' ' .$currency.'</td>
          <td>'.$currencycode. ' ' .round($result->chque_amnt). ' ' .$currency.'</td>
          <td>'.$currencycode. ' ' .round($result->crdt_amnt). ' ' .$currency.'</td>
          <td>'.$currencycode. ' ' .round($result->advnc_amt + $result->intrm_amt + $result->final_amt). ' ' .$currency.'</td>';
        }
        $cmplt_dt = ($result->complt_dte && $result->complt_dte !== '0000-00-00' && strtotime($result->complt_dte)) ? date("d-m-Y", strtotime($result->complt_dte)): '00-00-0000';
        $output .= '<td></td>
        <td>'.$currencycode. ' ' .round($result->total_sum_all - ($result->lc_amnt + $result->chque_amnt)). ' ' .$currency.'</td>
        
        <td>'.$cmplt_dt.'</td>
        <td>'.$poAcctnc.'</td>
        <td class="text-center">'.$mrnStus.'</td>
        <td>'.$finStus.'</td>';
        $output .= '<td><span class="badgepending" style="'.$st_style.'">'.$status.'</span></td>
        <td><span style="'.$stg_cl .'"><b>' . $data . '</b></span></td>
        <td>';
        if(mysqli_num_rows($getamnt) < 1 || ($check->approval_status == '1') || ($check->approval_status == '6')){
          $output .= '<a href="po_replan_amount_raise.php?id='. $result->po_id .'" style="text-decoration:none;" class="btn btn-warning btn-xs">RAISE</a>';
        } else if(($check->approval_status == '0') ||($check->approval_status == '2') || ($check->approval_status == '3') || ($check->approval_status == '4')){
          $output .= '<button type="button" style="text-decoration:none;" class="btn btn-primary btn-xs">REPLAN</button>';
        }
          $output .= '<a href="po_amount_view.php?id='. $result->po_id .'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> VIEW</a>';
        $output .= '</td></tr>';
        $i++;
      }
    }
  }

  if($pageName == "pending_details" && $tab_ID == "pending_tab"){
    if($total_data > 0)
    { $i = $start + 1;
      while($result = mysqli_fetch_object($filter_statement))
      {
        $reamount = mysqli_query($con,"SELECT *,SUM(crdt_amnt+advnc_amt+intrm_amt+final_amt) AS ttl_cash FROM `po_replan_amount` WHERE `po_no` = '$result->po_no' HAVING ttl_cash IS NOT NULL");
        $ftch_reamnt = mysqli_fetch_object($reamount);
        $url = "purchase/panel/po_replan_approval.php";
            $menuid = getMenuById($con, $url);
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $stat = $result->approval_status;
            $stage_no = $result->approval_stage;
            $table = "po_replan_amount_history";
            $fieldname = "replan_id";
            $refid = $result->id;
            $refcolmn = "approval_status";
            $getfield = "stage_remark";
            $empid = $result->created_by;
            $deptid = getdeptid($con, $empid);
            $approver_array = array();
            $project_id = $subproj_id = $request_amount ='';
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
            $approver_array[] = $employeeid;
            $approver_values = explode(',', $approver_array[0]);

            //for status...
              if ($stat == '0') {
                $status = 'Raised';
              } else {
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
              }
            //for stage...
              if(($stat == '1') && ($stage_no == '0')){
                $data = 'OPEN';
              }
              else if(($stat == '0') || ($stat == '2')){
                $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$deptid,$request_amount,$empid);
              }else{
                $data = statuswithother($con,'po_replan_amount_history','replan_id', $refid, $stat ,'raise_prsn');
              }

                //for status color...
                       $st_style = '';

                          switch ($stat) {
                              case '0':
                                  $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                                  break;
                              case '6':
                                  $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                                  break;
                              case '3':
                                  $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                                  break;
                              case '1':
                                  $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                                  break;
                              default:
                                  $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                          }
                              //for stage color...

                              $stg_cl = '';
                              switch ($stat) {
                                  case '0':
                                      $stg_cl .= 'color:#cf8e09';
                                      break;
                                  case '6':
                                      $stg_cl .= 'color:#ed063ed6';
                                      break;
                                  case '3':
                                      $stg_cl .= 'color:#a74402';
                                      break;
                                  case '1':
                                      $stg_cl .= 'color:#419f0f';
                                      break;
                                  default:
                                      $stg_cl .= 'color:#696cff';
                                      break;
                              }


         if( $result->currency == 'INR') { $currencycode = 'Rs.'; $currency = '';}

          if( $result->currency == 'USD') { $currencycode = '$'; $currency = '(USD)';}

          if( $result->currency == 'GBP') { $currencycode = '&pound;'; $currency = '(GBP)';}

          if( $result->currency == 'CNY') { $currencycode = '&yen;'; $currency = '(CNY)';}

          if( $result->currency == 'EURO') { $currencycode = '&euro;'; $currency = '(EURO)';}

         if( $result->currency == NULL) { $currencycode = 'Rs.'; $currency = '';}

          $pt =  $result->po_type;

            if($pt == 'po_order'){

              $po_type = "Purchase Order";

            }if($pt == 'job_order'){

              $po_type = "Job Order";

            }if($pt == 'asset_purchase_order'){

              $po_type = "Asset Purchase Order";

            }

            if( $result->po_acceptance_status == '1') { $poAcctnc = 'Yes';}else{ $poAcctnc = 'No';}

            if($result->follow_up_status == "5" || $result->follow_up_status == "8"){

              $po_qry = mysqli_query($con, "SELECT x.`inv_no` FROM `prj_dispatch` x, `prj_dispatch_initial_po_material` y WHERE x.`unique_id` = y.`unique_id` AND y.`po_no` = '$result->po_no' AND x.`status` = '1' GROUP BY y.`unique_id`");
              $ft_po = mysqli_num_rows($po_qry);
              $po_qry1 = mysqli_query($con, "SELECT z.`inv_no` FROM `prj_dispatch` x, `prj_dispatch_initial_po_material` y, `prj_mrn` z WHERE x.`unique_id` = y.`unique_id` AND y.`po_no` = '$result->po_no' AND z.`mrn_status` = '2' AND z.`status` = '1' AND x.`inv_no`=z.`inv_no` AND x.`suplr_name_id`=z.`suplr_name_id` AND z.`ordr_dt`=x.`ordr_dte` GROUP BY y.`unique_id`");
              $ft_po1 = mysqli_num_rows($po_qry1);

              if($ft_po1==$ft_po){$mrnStus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">Completed</span>';}else{$mrnStus = '<span class="badgereview" style="--bg-clr: #ffc10766;--font-clr-white-rglr:#6f550a;">In Progress</span>';}

            } else {
              $mrnStus = '<span class="badgecancelled" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Pending</span>';
            }

            if($result->po_acceptance_status == '1'){

                  $sqlquery=mysqli_query($con,"SELECT x.`id` FROM `chq_rqentry` x, `chq_rqentry_apnd` y WHERE x.`aprvl_status`='3' AND y.`chq_rqentryid`= x.`id` AND y.`pono`= '$result->po_no' ");
                $ft_po2 = mysqli_num_rows($sqlquery);

                $sqlquery1=mysqli_query($con,"SELECT x.`id` FROM  `fin_lcr` x, `fin_lcr_po_dtls` y WHERE y.`po_no`= '$result->po_id' AND  x.`status`='1' AND x.`aprv_status`='3' AND y.`status`='1' AND y.`lcr_id`= x.`id`");
                $ft_po3 = mysqli_num_rows($sqlquery1);

                $splrqr = mysqli_query($con, "SELECT x.`id` FROM `fin_payment_request` x, `fin_payment_request_supplier` y, `fin_all_pay_request` z WHERE y.`payreq_id`= x.`reqbyid` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND y.`po_num` = '$result->po_no'");

                  $ft_po4 = mysqli_num_rows($splrqr);

               $ft_po123 = $ft_po2 + $ft_po3 + $ft_po4;
                if($result->lc == "No" && $result->chque_amnt == "0.00" && $result->advnc_amt == "0.00"){

                }else if($ft_po123>0){$finStus = "Yes";}else{$finStus = "No";}
            }else{ $finStus = "No";}
          if (in_array($sessionid, $approver_values) ) {
        $output .= '<tr>
        <td>'.$i.'</td>
        <td>'.$po_type.'</td>
        <td>'.$result->po_no.'</td>
        <td>'.date("d-m-Y g:i A", strtotime($result->apprv_date)).'</td>
        <td>'.$result->organisation.'</td>
        <td>'.$currencycode. ' ' .round($result->total_sum_all). ' ' .$currency.'</td>
        <td>'.$result->pname.'</td>
        <td>'.$result->supplier_name.'</td>
        <td>'.$result->fullname.'</td>
        <td>'.date("d-m-Y g:i A", strtotime($result->dsptch_dt)).'</td>';
        $typeq = mysqli_query($con,"SELECT `po_term_type` FROM `prj_quotation` WHERE `quote_no` = $result->quote_no");
                        $ftch_type = mysqli_fetch_object($typeq);
                        if($ftch_type->po_term_type=='1') { $poType = "Additional"; } else if($ftch_type->po_term_type=='2'){$poType = "Direct";} else {$poType = "Regular";}
        $output .= '
        <td>'.$poType.'</td>
        <td></td>
        <td>'.$currencycode. ' ' .round($result->total_sum_all - ($result->lc_amnt + $result->chque_amnt)). ' ' .$currency.'</td>
        <td>'.$currencycode ." " .($ftch_reamnt->lc_amnt ? $ftch_reamnt->lc_amnt : "0.00").'</td>
        <td>'.$currencycode. " " .($ftch_reamnt->chque_amnt ? $ftch_reamnt->chque_amnt : "0.00").'</td>
        <td>'.$currencycode. " " .($ftch_reamnt->crdt_amnt ? $ftch_reamnt->crdt_amnt : "0.00").'</td>
        <td>'.$currencycode. " " .($ftch_reamnt->advnc_amt ? $ftch_reamnt->advnc_amt : "0.00").'</td>
        <td>'.$currencycode. " " .($ftch_reamnt->intrm_amt ? $ftch_reamnt->intrm_amt : "0.00").'</td>
        <td>'.$currencycode. " " .($ftch_reamnt->final_amt ? $ftch_reamnt->final_amt : "0.00").'</td>
        <td>'.$currencycode. " " .($ftch_reamnt->ttl_cash ? $ftch_reamnt->ttl_cash : "0.00").'</td>
        <td><span class="badgepending" style="'.$st_style.'">'.$status.'</span></td>
        <td><span style="'.$stg_cl .'"><b>' . $data . '</b></span></td>
        <td class="text-center" nowrap>';
          $output .= '<a href="po_replan_approval_view.php?id='. $result->replan_id .'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> VIEW</a>';
          $output .= '</td>
        </tr>';
          }
        $i++;
      }
    }
  }

  if($pageName == "pending_details"){
    if($total_data > 0)
    { $i = $start + 1;
      while($result = mysqli_fetch_object($filter_statement))
      {
        $reamount = mysqli_query($con,"SELECT *,SUM(crdt_amnt+advnc_amt+intrm_amt+final_amt) AS ttl_cash FROM `po_replan_amount` WHERE `po_no` = '$result->po_no' HAVING ttl_cash IS NOT NULL");
        $ftch_reamnt = mysqli_fetch_object($reamount);
        $url = "purchase/panel/po_replan_approval.php";
            $menuid = getMenuById($con, $url);
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $stat = $result->approval_status;
            $stage_no = $result->approval_stage;
            $table = "po_replan_amount_history";
            $fieldname = "replan_id";
            $refid = $result->id;
            $refcolmn = "approval_status";
            $getfield = "stage_remark";
            $empid = $result->created_by;
            $deptid = getdeptid($con, $empid);
            $project_id = $subproj_id = $request_amount ='';
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);

            //for status...
              if ($stat == '0') {
                $status = 'Raised';
              } else {
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
              }
            //for stage...
              if(($stat == '1') && ($stage_no == '0')){
                $data = 'OPEN';
              }
              else if(($stat == '0') || ($stat == '2')){
                $data =  payliststatuswith($con,$menuid,$stage_no,$stat,$project_id,$subproj_id,$deptid,$request_amount,$empid);
              }else{
                $data = statuswithother($con,'po_replan_amount_history','replan_id', $refid, $stat ,'raise_prsn');
              }

                //for status color...
                       $st_style = '';

                          switch ($stat) {
                              case '0':
                                  $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                                  break;
                              case '6':
                                  $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                                  break;
                              case '3':
                                  $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                                  break;
                              case '1':
                                  $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                                  break;
                              default:
                                  $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                          }
                              //for stage color...

                              $stg_cl = '';
                              switch ($stat) {
                                  case '0':
                                      $stg_cl .= 'color:#cf8e09';
                                      break;
                                  case '6':
                                      $stg_cl .= 'color:#ed063ed6';
                                      break;
                                  case '3':
                                      $stg_cl .= 'color:#a74402';
                                      break;
                                  case '1':
                                      $stg_cl .= 'color:#419f0f';
                                      break;
                                  default:
                                      $stg_cl .= 'color:#696cff';
                                      break;
                              }


         if( $result->currency == 'INR') { $currencycode = 'Rs.'; $currency = '';}

          if( $result->currency == 'USD') { $currencycode = '$'; $currency = '(USD)';}

          if( $result->currency == 'GBP') { $currencycode = '&pound;'; $currency = '(GBP)';}

          if( $result->currency == 'CNY') { $currencycode = '&yen;'; $currency = '(CNY)';}

          if( $result->currency == 'EURO') { $currencycode = '&euro;'; $currency = '(EURO)';}

         if( $result->currency == NULL) { $currencycode = 'Rs.'; $currency = '';}

          $pt =  $result->po_type;

            if($pt == 'po_order'){

              $po_type = "Purchase Order";

            }if($pt == 'job_order'){

              $po_type = "Job Order";

            }if($pt == 'asset_purchase_order'){

              $po_type = "Asset Purchase Order";

            }

            if( $result->po_acceptance_status == '1') { $poAcctnc = 'Yes';}else{ $poAcctnc = 'No';}

            if($result->follow_up_status == "5" || $result->follow_up_status == "8"){

              $po_qry = mysqli_query($con, "SELECT x.`inv_no` FROM `prj_dispatch` x, `prj_dispatch_initial_po_material` y WHERE x.`unique_id` = y.`unique_id` AND y.`po_no` = '$result->po_no' AND x.`status` = '1' GROUP BY y.`unique_id`");
              $ft_po = mysqli_num_rows($po_qry);
              $po_qry1 = mysqli_query($con, "SELECT z.`inv_no` FROM `prj_dispatch` x, `prj_dispatch_initial_po_material` y, `prj_mrn` z WHERE x.`unique_id` = y.`unique_id` AND y.`po_no` = '$result->po_no' AND z.`mrn_status` = '2' AND z.`status` = '1' AND x.`inv_no`=z.`inv_no` AND x.`suplr_name_id`=z.`suplr_name_id` AND z.`ordr_dt`=x.`ordr_dte` GROUP BY y.`unique_id`");
              $ft_po1 = mysqli_num_rows($po_qry1);

              if($ft_po1==$ft_po){$mrnStus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">Completed</span>';}else{$mrnStus = '<span class="badgereview" style="--bg-clr: #ffc10766;--font-clr-white-rglr:#6f550a;">In Progress</span>';}

            } else {
              $mrnStus = '<span class="badgecancelled" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Pending</span>';
            }

            if($result->po_acceptance_status == '1'){

                  $sqlquery=mysqli_query($con,"SELECT x.`id` FROM `chq_rqentry` x, `chq_rqentry_apnd` y WHERE x.`aprvl_status`='3' AND y.`chq_rqentryid`= x.`id` AND y.`pono`= '$result->po_no' ");
                $ft_po2 = mysqli_num_rows($sqlquery);

                $sqlquery1=mysqli_query($con,"SELECT x.`id` FROM  `fin_lcr` x, `fin_lcr_po_dtls` y WHERE y.`po_no`= '$result->po_id' AND  x.`status`='1' AND x.`aprv_status`='3' AND y.`status`='1' AND y.`lcr_id`= x.`id`");
                $ft_po3 = mysqli_num_rows($sqlquery1);

                $splrqr = mysqli_query($con, "SELECT x.`id` FROM `fin_payment_request` x, `fin_payment_request_supplier` y, `fin_all_pay_request` z WHERE y.`payreq_id`= x.`reqbyid` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND y.`po_num` = '$result->po_no'");

                  $ft_po4 = mysqli_num_rows($splrqr);

               $ft_po123 = $ft_po2 + $ft_po3 + $ft_po4;
                if($result->lc == "No" && $result->chque_amnt == "0.00" && $result->advnc_amt == "0.00"){

                }else if($ft_po123>0){$finStus = "Yes";}else{$finStus = "No";}
            }else{ $finStus = "No";}
        $output .= '<tr>
        <td>'.$i.'</td>
        <td>'.$po_type.'</td>
        <td>'.$result->po_no.'</td>
        <td>'.date("d-m-Y g:i A", strtotime($result->apprv_date)).'</td>
        <td>'.$result->organisation.'</td>
        <td>'.$currencycode. ' ' .round($result->total_sum_all). ' ' .$currency.'</td>
        <td>'.$result->pname.'</td>
        <td>'.$result->supplier_name.'</td>
        <td>'.$result->fullname.'</td>
        <td>'.date("d-m-Y g:i A", strtotime($result->dsptch_dt)).'</td>';
        $typeq = mysqli_query($con,"SELECT `po_term_type` FROM `prj_quotation` WHERE `quote_no` = $result->quote_no");
                        $ftch_type = mysqli_fetch_object($typeq);
                        if($ftch_type->po_term_type=='1') { $poType = "Additional"; } else if($ftch_type->po_term_type=='2'){$poType = "Direct";} else {$poType = "Regular";}
        $output .= '
        <td>'.$poType.'</td>
        <td></td>
        <td>'.$currencycode. ' ' .round($result->total_sum_all - ($result->lc_amnt + $result->chque_amnt)). ' ' .$currency.'</td>
        <td>'.$currencycode ." " .($ftch_reamnt->lc_amnt ? $ftch_reamnt->lc_amnt : "0.00").'</td>
        <td>'.$currencycode. " " .($ftch_reamnt->chque_amnt ? $ftch_reamnt->chque_amnt : "0.00").'</td>
        <td>'.$currencycode. " " .($ftch_reamnt->crdt_amnt ? $ftch_reamnt->crdt_amnt : "0.00").'</td>
        <td>'.$currencycode. " " .($ftch_reamnt->advnc_amt ? $ftch_reamnt->advnc_amt : "0.00").'</td>
        <td>'.$currencycode. " " .($ftch_reamnt->intrm_amt ? $ftch_reamnt->intrm_amt : "0.00").'</td>
        <td>'.$currencycode. " " .($ftch_reamnt->final_amt ? $ftch_reamnt->final_amt : "0.00").'</td>
        <td>'.$currencycode. " " .($ftch_reamnt->ttl_cash ? $ftch_reamnt->ttl_cash : "0.00").'</td>
        <td><span class="badgepending" style="'.$st_style.'">'.$status.'</span></td>
        <td><span style="'.$stg_cl .'"><b>' . $data . '</b></span></td>
        <td class="text-center" nowrap>';
        if($stat == '3'){
          $output .= '<a href="po_replan_amount_raise.php?id='. $result->po_id .'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-pen-to-square"></i> EDIT</a>';
        } else {
          $output .= '<a href="po_replan_approval_view.php?id='. $result->replan_id .'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> VIEW</a>';
        }
          $output .= '</td>
        }
        </tr>';
        $i++;
      }
    }
  } else if($pageName == "pr_supply_delay"){
    if($total_data > 0)
    { $i = $start + 1;
      while($result = mysqli_fetch_object($filter_statement))
      { 
        $totlRow = 0;

        $qrt2 = mysqli_query($con,"SELECT COUNT(y.`unique_id`) as totlPo, a.`po_no` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a  WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$result->reqno' GROUP BY y.`unique_id`"); 
        
        $totlRow = mysqli_num_rows($qrt2);

               /* while($ftc1 = mysqli_fetch_object($qrt2)){

                    $qrt8 = mysqli_query($con,"SELECT COUNT(t.`id`) as totlInv FROM (SELECT y.`id` FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'')  AND a.`unique_id` = y.`unique_id` AND  y.`pr_no` = '$result->reqno' AND  y.`ref_po_no` = '$ftc1->po_no' GROUP BY y.`unique_id`, IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')) AS t");

                              $ftc8 = mysqli_fetch_object($qrt8);

                                if($ftc8->totlInv>0){

                                                                                          
                                    $totlRow = $totlRow + $ftc8->totlInv;

                                }else{

                                    $totlRow = $totlRow + 1;

                                }                                            

                    }

        $qrt6 = mysqli_query($con,"SELECT  SUM(CAST(z.`total_amount` AS DECIMAL(10,2))) as tolPoAmnt FROM `prj_quote_material_vitual_table` y JOIN  `prj_quotation_material` z ON y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid` JOIN `prj_po_order` a ON y.`unique_id` = a.`unique_id` WHERE a.`status`='1' AND a.`follow_up_status` NOT IN('4', '8') AND y.`pr_no` = '$result->reqno' GROUP BY y.`pr_no`") ;

        $ftc6 = mysqli_fetch_object($qrt6);*/

      if($totlRow>0){

                                                                                          
            $totlRow = $totlRow;

        }else{

            $totlRow = $totlRow + 1;

        }  

        $po_ofrdate = ''; $ageing2 = ''; $ageing3 = ''; $ageing4 = ''; $ageing5 = ''; $ageing6 = '';

        $output .= '<tr>';
        $output .= '<td rowspan="'.$totlRow.'">'.$i.'</td>
        <td rowspan="'.$totlRow.'">'.$result->project_type.'</td>';
        $output .= '<td rowspan="'.$totlRow.'">'.$result->pname.'</td>
        <td rowspan="'.$totlRow.'">'.$result->spname.'</td>
        
        <td rowspan="'.$totlRow.'">'.$result->reqno.'</td>
        <td rowspan="'.$totlRow.'">'.date('d/m/Y',strtotime($result->approve_date)).'</td>';

        if(mysqli_num_rows($qrt2) > 0){ 

        
 

        $qrt3 = mysqli_query($con,"SELECT  a.`po_no`,a.`supl_name`,a.`created_on`,b.`supplier_name` FROM `prj_quote_material_vitual_table` y,`prj_po_order` a ,`prj_supplier` b WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND a.`follow_up_status` NOT IN('4', '8') AND a.`supl_name`=b.`id` AND y.`pr_no` = '$result->reqno' GROUP BY y.`unique_id`") ;

            while($ftc5 = mysqli_fetch_object($qrt3)){ 

              

              $qrt7 = mysqli_query($con,"SELECT y.`ref_po_no`, a.`inv_no`, a.`created_on`, a.`unique_id` FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND  y.`pr_no` = '$result->reqno' AND  y.`ref_po_no` = '$ftc5->po_no' GROUP BY y.`unique_id`,IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')");

        

         if(mysqli_num_rows($qrt7)>0){ 



            while($ftc7 = mysqli_fetch_object($qrt7)){ 


          $po_no = $ftc7->ref_po_no;

            $get_date = mysqli_query($con,"SELECT x.`payreq_id` FROM `fin_payment_request_supplier` x, `fin_all_pay_request` z WHERE x.`po_num` ='$ftc7->ref_po_no' AND x.`payreq_id`=z.`pay_request_id`  ORDER BY  `po_num`  DESC LIMIT 1");

            if(mysqli_num_rows($get_date)>0){

              $ftc_get = mysqli_fetch_object($get_date);

              $get_payreq = $ftc_get->payreq_id;

               

          $ofrdate = mysqli_query($con,"SELECT `created_on` FROM  `fin_payreq_aprvl_msg` WHERE  `payreqid`='$get_payreq' ORDER BY  `created_on`  DESC LIMIT 1");
          
          if(mysqli_num_rows($ofrdate)>0){
              $ofrdates = mysqli_fetch_object($ofrdate);
             $getofrd =$ofrdates->created_on;

          $po_ofrdate = date('d/m/Y',strtotime($ofrdates->created_on));
          }
        }
             
           
        if(isset($ftc7->created_on)){$disp_dt = date('d/m/Y',strtotime($ftc7->created_on));}

        $qry4 = mysqli_query($con,"SELECT c.`updt_dt` FROM `prj_dispatch` a, `prj_mrn` b, `prj_mrn_updates` c WHERE a.`status`='1' AND b.`status` = '1' AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` = b.`ordr_dt` AND c.`unique_id` = b.`id` AND a.`inv_no` = '$ftc7->inv_no' AND a.`unique_id` = '$ftc7->unique_id'  ORDER BY c.`id` DESC LIMIT 0, 1");

               $ftc11 = mysqli_fetch_object($qry4);

                    if(isset($ftc11->updt_dt)){

                        $recv_dt = date('d/m/Y',strtotime($ftc11->updt_dt));

                    } 



                    if(isset($ftc5->created_on)){

                $start_dte = new DateTime($result->approve_date);

                $end_dte = new DateTime($ftc5->created_on);

                $interval = $start_dte->diff($end_dte);

           $ageing1 = $interval->days + 1 ." days"; 

                }else{

            $to_dte = date('Y-m-d h:i:s');

            $start_dte = new DateTime($result->approve_date);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $ageing1 = $interval->days + 1 ." days";

            }

            if(mysqli_num_rows($get_date)>0){

                $start_dtes = new DateTime($ftc5->created_on);
                  $end_dte = new DateTime($getofrd); 
               
               $interval = $end_dte->diff($start_dtes);

                $ageing2 = $interval->days + 1 ." days";

     
              }

              if(isset($ftc7->created_on)){

                $start_dte = new DateTime($ftc5->created_on);

                $end_dte = new DateTime($ftc7->created_on);

                $interval = $start_dte->diff($end_dte);

            $ageing3 = $interval->days + 1 ." days"; 

                }else{

            $to_dte = date('Y-m-d h:i:s');

            $start_dte = new DateTime($ftc5->created_on);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $ageing3 = $interval->days + 1 ." days";

            } 
            if(isset($ftc11->updt_dt)){

                                                $start_dte = new DateTime($ftc7->created_on);

                                                $end_dte = new DateTime($ftc11->updt_dt);

                                                $interval = $start_dte->diff($end_dte);

                                                $ageing4 = $interval->days + 1 ." days"; 

                                               

                                                     }else{

            $to_dte = date('Y-m-d h:i:s');

            $start_dte = new DateTime($ftc7->created_on);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $ageing4 = $interval->days + 1 ." days";

            }

            if(isset($ftc11->updt_dt)){

                                                $start_dte = new DateTime($result->created_on);

                                                $end_dte = new DateTime($ftc11->updt_dt);

                                                 $interval = $start_dte->diff($end_dte);

                                                $ageing5 = $interval->days + 1 ." days";

                                                      }else{



           $to_dte = date('Y-m-d h:i:s');

           $start_dte = new DateTime($result->created_on);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $ageing5 =$interval->days + 1 ." days";

            } 

           if(mysqli_num_rows($get_date)>0 && isset($ftc11->updt_dt)){

                $start_dtes = new DateTime($ftc11->updt_dt);
                  $end_dte = new DateTime($getofrd); 
               
               $interval = $end_dte->diff($start_dtes);

                $ageing6 = $interval->days + 1 ." days";

     
              }

          
         }} else{

          $po_no = $ftc5->po_no;

          $get_date = mysqli_query($con,"SELECT x.`payreq_id` FROM `fin_payment_request_supplier` x, `fin_all_pay_request` z WHERE x.`po_num` ='$ftc5->po_no' AND x.`payreq_id`=z.`pay_request_id`  ORDER BY  `po_num`  DESC LIMIT 1");
          if(mysqli_num_rows($get_date)>0)
               {
              $ftc_get = mysqli_fetch_object($get_date);

              $get_payreq = $ftc_get->payreq_id;

               

          $ofrdate = mysqli_query($con,"SELECT `created_on` FROM  `fin_payreq_aprvl_msg` WHERE  `payreqid`='$get_payreq' ORDER BY  `created_on`  DESC LIMIT 1");
          $ofrdates = mysqli_fetch_object($ofrdate);
           $getofrd =$ofrdates->created_on;
          if($getofrd!=''){
              
            

          $po_ofrdate = date('d/m/Y',strtotime($ofrdates->created_on));
          }

        } 

          $disp_dt = ""; $recv_dt = "";

          if(isset($ftc5->created_on)){

                $start_dte = new DateTime($result->approve_date);

                $end_dte = new DateTime($ftc5->created_on);

                $interval = $start_dte->diff($end_dte);

            $ageing1 = $interval->days + 1 ." days"; 

                }else{

            $to_dte = date('Y-m-d h:i:s');

            $start_dte = new DateTime($result->approve_date);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $ageing1 = $interval->days + 1 ." days";

            } 

          if(isset($ofrdate) && mysqli_num_rows($ofrdate)>0){

               $start_dtes = new DateTime($ftc5->created_on);
                  $end_dte = new DateTime($getofrd); 
               
               $interval = $end_dte->diff($start_dtes);

                $ageing2 = $interval->days + 1 ." days";          

     
              }

          $to_dte = date('Y-m-d h:i:s');

            $start_dte = new DateTime($ftc5->created_on);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

           $ageing3 = $interval->days + 1 ." days";

          $to_dte = date('Y-m-d h:i:s');

            $start_dte = new DateTime($ftc5->created_on);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $ageing4 = $interval->days + 1 ." days";
        
        $to_dte = date('Y-m-d h:i:s');

           $start_dte = new DateTime($result->created_on);

            $end_dte = new DateTime($to_dte);            

            $interval = $start_dte->diff($end_dte);

            $ageing5 = $interval->days + 1 ." days";
             $ageing6 = '';
          }
        
        
        $output .= '<td>'.$po_no.'</td>
        <td>'.$ftc5->supplier_name.'</td>
        <td>'.date('d/m/Y',strtotime($ftc5->created_on)).'</td>
        <td>'.$po_ofrdate.'</td>';
        $output .= '<td>'.$disp_dt.'</td><td>'.$recv_dt.'</td><td>'.$ageing1.'</td><td>'.$ageing2.'</td><td>'.$ageing3.'</td><td>'.$ageing4.'</td><td>'.$ageing5.'</td><td>'.$ageing6.'</td></tr><tr>';
            }
        
       } else{

     $output .= '<td colspan="13">&nbsp;</td>';

 }

        $output .= '</tr>';
        
         
        $i++;
      }
    }
  }
  

//changes end here 
if($total_data > 0) {
$start = $start + 1;
$end = $limit * $page;
$string = "Showing ". $start ." to ". $end ." of ". $total_data ." entries";

$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($total_data/$limit);
$previous_link = '';
$next_link = '';
$page_link = '';

//echo $total_links;

if($total_links > 4)
{
  if($page < 5)
  {
    for($count = 1; $count <= 5; $count++)
    {
      $page_array[] = $count;
    }
    $page_array[] = '...';
    $page_array[] = $total_links;
  }
  else
  {
    $end_limit = $total_links - 5;
    if($page > $end_limit)
    {
      $page_array[] = 1;
      $page_array[] = '...';
      for($count = $end_limit; $count <= $total_links; $count++)
      {
        $page_array[] = $count;
      }
    }
    else
    {
      $page_array[] = 1;
      $page_array[] = '...';
      for($count = $page - 1; $count <= $page + 1; $count++)
      {
        $page_array[] = $count;
      }
      $page_array[] = '...';
      $page_array[] = $total_links;
    }
  }
}
else
{
  for($count = 1; $count <= $total_links; $count++)
  {
    $page_array[] = $count;
  }
}

for($count = 0; $count < count($page_array); $count++)
{ 
  if($page == $page_array[$count])
  {
    $page_link .= '
    <li class="page-item active">
      <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
    </li>
    ';

    $previous_id = $page_array[$count] - 1;
    if($previous_id > 0)
    {
      $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">« Previous</a></li>';
    }
    else
    {
      $previous_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">« Previous</a>
      </li>
      ';
    }
    $next_id = $page_array[$count] + 1;
    if($next_id >= $total_links)
    {
      $next_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Next »</a>
      </li>
        ';
    }
    else
    {
      $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next »</a></li>';
    }
  }
  else
  {
    if($page_array[$count] == '...')
    {
      $page_link .= '
      <li class="page-item disabled">
          <a class="page-link" href="#">...</a>
      </li>
      ';
    }
    else
    {
      $page_link .= '
      <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>
      ';
    }
  }  
}


$output1 .= $previous_link . $page_link . $next_link;
$output1 .= '</ul>
        </nav>
    </div>
</div>';
}

$response["tbl"] = $output;

$response["tTl"] = $total_data;

$response["pgHtml"] = $output1;
echo json_encode($response);
?>