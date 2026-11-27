<?php 
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
function amountCalcultion($con, $unique_id, $invNo){



    $total_amount = 0;



    $qrt12 = mysqli_query($con,"SELECT y.`dispatched_qty` as dsq, y.`modl_id` as matId, y.`po_no` FROM `prj_dispatch_initial_po_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND  a.`unique_id` = '$unique_id' AND y.`ref_inv_no` = '$invNo'");



    while($ftc12 = mysqli_fetch_object($qrt12)){



    $ftch_mat = mysqli_query($con,"SELECT y.* FROM `prj_quotation_material` y, `prj_po_order` z WHERE y.`unique_id` = z.`unique_id` AND y.`matid` = '$ftc12->matId' AND z.`po_no` = '$ftc12->po_no' AND y.`status`='1'");

    $fetchmat = mysqli_fetch_object($ftch_mat);



     $amount = (int)$ftc12->dsq*(int)$fetchmat->rate;

     $gst_amount = ((int)$ftc12->dsq*(int)$fetchmat->rate*(int)$fetchmat->gst_rate)/100;

     $total_amount = $total_amount + ($amount+$gst_amount);

 }

     return round($total_amount);



}
if (session_id() == ""){
      session_start(); 
    }


$sessionid = $_SESSION['ERP_SESS_ID'];
$pageName = $_POST['pageName'];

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

if($pageName == "pend_po_term" || $pageName == "pend_mrn" || $pageName == "pend_po_acceptance"){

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
  if($pageName == "supplier_enq"){
    
      if($total_data > 0) {
        $i = $start + 1;

        while($result = mysqli_fetch_object($filter_statement)) {


            $output .= '<tr>';
            $output .= '<td>'.$i.'</td>';
            
            $output .= '<td>'.date("d/m/Y", strtotime($result->cdate)).'</td>';
            $output .= '<td>'.$result->material_name.'</td>';
            $output .= '<td>'.$result->organisation.'</td>
            <td>'.$result->pname.'</td>
            <td>'.$result->supl_name.'</td>
            <td>'.$result->supl_gst.'</td>
            <td>'.$result->supl_address.'</td>
            <td>'.$result->supl_mail.'</td>
            <td>'.$result->supl_contact.'</td>'; 
            $output .= '</tr>';
            
            
            $i++;
       
      }
    } 
  } else if($pageName == "dispatch"){
    
      if($total_data > 0) {
        $i = $start + 1;

        while($result = mysqli_fetch_object($filter_statement)) {
         
            $fetqry = mysqli_query($con,"SELECT `inv_no`,`invc_dte` FROM `prj_dispatch` WHERE  `status`='1' AND `unique_id`='".$result->unique_id."'");

            while($fetres = mysqli_fetch_object($fetqry)){

              
              $inv_no = $fetres->inv_no." (".date("d/m/Y", strtotime($fetres->invc_dte)).")<br />";
               

            }

            $dte  = date('Y-m-d'); 

            
            

            $result1 = mysqli_query($con,"SELECT `emp_name`,`ref_id` FROM `hr_employee_service_register` WHERE `department_id` IN ('10','6') AND (`addnl_lst_wrking_dt`>'$dte' OR `addnl_lst_wrking_dt` = '0000-00-00' OR `addnl_lst_wrking_dt`!='$dte')");

                          while($prfq=mysqli_fetch_object($result1)){

                            if($prfq->ref_id==0) {
   
               $emp_id = $prfq->emp_name;                          
   
           } else {
   
               $query6 = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `status`='1' AND `mstr_ref_id` = '$prfq->ref_id'");

               if(mysqli_num_rows( $query6)>0){
   
              $exp6 = mysqli_fetch_object($query6);


   
               $emp_id = $exp6->id;
            }
   
           } 

                               $pr_no_ref[] = $emp_id;
                          }   
                          $pr_no_ref[] = "769";
            

            $output .= '<tr>';
            $output .= '<td>'.$i.'</td>';
             $output .= '<td>'.date("d/m/Y", strtotime($result->created_on)).'</td>';
            $output .= '<td>'.date("d/m/Y", strtotime($result->dispatch_date)).'</td>';
            $output .= '<td>'.$inv_no.'</td>';
            $output .= '<td>'.$result->supplier_name.'</td>';
            $output .= '<td>'.$result->organisation.'</td>
            <td>'.$result->pname.'</td>
            <td>'.$result->inventory_name.'</td>'; 
    
            // Display the count of questions
            
            

            $output .= '<td nowrap>            
            <a href="vw_dispatch.php?id='. $result->unique_id .'" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</a>';
           

            if (in_array($_SESSION['ERP_SESS_ID'], $pr_no_ref)) { 

                if($result->arrvl_flag == '0') {

                   $output .=' <a href="dispatch.php?id='. $result->unique_id .'" style="text-decoration:none;" class="btn btn-warning btn-xs mb-1"><i class="fa-solid fa-pencil"></i> Edit</a>';

                 }
               }
           
               
               $output .= '<br/><button type="button" class="btn btn-primary btn-xs" data-toggle="modal" data-id="'.$result->unique_id.'"  data-target="#modalcurrnt_pos" onClick="openpomodal('.$result->unique_id.')"><i class="fa-solid fa-location"></i> Update Location</button> ';
             
            $output .= '</td></tr>';
            
            
            $i++;
       
      }
    } 
  } else if($pageName == "mrn"){
      $url = "purchase/panel/mngmrn.php";   
    $menuid = getMenuById($con, $url);
    $sessionId = $_SESSION['ERP_SESS_ID'];
    $dte  = date('Y-m-d');                           
    $emp_qry = mysqli_query($con,"SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND x.`department_id`IN ('10','6') AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte') UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND x.`department_id`IN ('10','6') AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte')");
          while($emp=mysqli_fetch_object($emp_qry)){
              $emp_ar[] = $emp->empID;
          }
    
      if($total_data > 0) {
        $i = $start + 1;

        while($result = mysqli_fetch_object($filter_statement)) {

              $pr_no = array();
              $po_no = array();
              $po_qry = mysqli_query($con, "SELECT y.`pr_no`, y.`ref_po_no` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE y.`ref_inv_no` = '$result->inv_no' AND x.`suplr_name_id` = '$result->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$result->unique_id' AND x.`status` = '1' AND y.`dispatched_qty_pr` <> '' GROUP BY y.`pr_no`");
                while ($ft_po = mysqli_fetch_object($po_qry)){
                    array_push($pr_no, $ft_po->pr_no);
                    array_push($po_no, $ft_po->ref_po_no);
                } 
                if($result->mrn_status == '0' ){ $mrn_no = 'NA';} else { $mrn_no = $result->mrn_no; } 
                if($result->mrn_dte == '0000-00-00'){ $dt = 'NA';} else{ $dt = date("d/m/Y", strtotime($result->mrn_dte));} 
                /*if ($result->mrn_status == '0'){ $stus = '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">No</span>';} else if($result->mrn_status ==  1) { $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">Recheck</span>';}else if($result->mrn_status ==  2){$stus = '<span class="badgereview" style="--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;">Submitted</span>';} else{ $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">Approved</span>';}*/       

            $output .= '<tr>';
            $output .= '<td>'.$i.'</td>';
            $output .= '<td>'.$result->supplier_name.'</td>';
            $output .= '<td>'.$result->organisation.'</td>';
            $output .= '<td>'.implode("<br />", $po_no).'</td>';
            $output .= '<td>'.implode("<br />", $pr_no).'</td>';
            $output .= '<td>'.$result->inv_no.'</td>';
            $output .= '<td>'.$result->inventory_name.'</td>';
            $output .= '<td>'.date("d/m/Y", strtotime($result->arrival_dte)).'</td>
            <td>'.$result->dispatch_cntact_no.'</td>
            
            <td>'.$mrn_no.'</td>
            <td>'.$dt.'</td>'; 
    
            $dept_id=getdeptid($con,$result->createdby_id);
            $maintable = "prj_mrn_updates";
            $request_amount='';
            
            $approver = checkbutton($con, $menuid,$result->apprval_flag,$result->final_approve,$result->prj_id,$result->sp_id,$dept_id,$request_amount,$maintable,'unique_id',$result->id, 'updt_by_id','act_status',$result->createdby_id);
           
            $approvers_array = explode(",", $approver);
            if(isset($result->apprval_flag) && $result->apprval_flag !=''){
                if($result->status == '0'){
                    $stus = '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;">Canceled</span>';
                  }
                  else if($result->mrn_status == '1'){
                    $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">Rechecked</span>';
                  }
                  else if($result->hold_flag != '0'){
                      $stus = '<span class="badgehold" style="--bg-clr: #ffc10766;--font-clr-white-rglr:#6f550a;">Hold</span>';
                    }
                else{ 
                    if($result->mrn_status == '0'){
                      $stus = '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Raised</span>';
                      } 
                      else if($result->mrn_status == '3'){
                      $stus = '<span class="badgepending" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">Approved</span>';
                      }
                      else if($result->remark == ''){
                      $stus = '<span class="badgepending" style="--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;">Submitted</span>';
                      }
                    else{

                      $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">'. $result->remark .'</span>';

                    }
    }    

      if($result->mrn_status == '2' && $result->hold_flag == '0'){
         $pendWith = payliststatuswith($con,$menuid,$result->apprval_flag,$result->final_approve,$result->prj_id,$result->sp_id,$dept_id,$request_amount,$result->createdby_id, $maintable, "unique_id", "updt_by_id", "act_status", "", $result->id);
      } else{
        if($result->status == '0'){
          $canceler = array();
          array_push($canceler, $result->canceled_by);
          $cancelBy = getEmpByName($con, $canceler);
          $pendWith = "Canceled by ".$cancelBy[0];      
        }if($result->mrn_status != '0'){  
        $pendWith = statuswithother($con,$maintable,'unique_id',$result->id,$result->final_approve,"updt_by_id");
      }else{$pendWith ='';}
      }
  
  
    $output .='<td>'.$pendWith.'</td>';
             $output .= '<td class="text-center" nowrap>'.$stus.'</td>';
            }
            $output .= '<td>'.$result->fullname.'</td>';

            $output .= '<td nowrap class="text-center" > ';

            if((($result->mrn_status == 0 || $result->mrn_status == 1 )  && ((($result->godown_keeper == $_SESSION['ERP_SESS_ID']) || ($result->godown_mngr == $_SESSION['ERP_SESS_ID']) || ($result->godown_incharge == $_SESSION['ERP_SESS_ID']) && strtotime($result->created_on) < $todte) || ($result->rspnb_prsn_id == $_SESSION['ERP_SESS_ID'] && strtotime($result->created_on) > $todte))) || (($result->mrn_status == 2) && (in_array($_SESSION['ERP_SESS_ID'],$approvers_array )))){

              /*$openurl = "'addmrn.php?id=". $result->id ."&u_id=". $result->unique_id ."&mrn_status=". $result->mrn_status."','_blank','width=800,height=500'";
              
              
              
              $output .= '<a onClick="window.open('.$openurl.')" style="text-decoration:none;" class="btn btn-success btn-xs">Update MRN</a>';*/

              $openurl = "'addmrn.php?id=". $result->id ."&u_id=". $result->unique_id ."&mrn_status=". $result->mrn_status."','Update MRN','980','600'";

              $output .= '<a onClick="PopupCenter('.$openurl.')" style="text-decoration:none;" class="btn btn-success btn-xs">Update MRN</a>';
              
              //$output .= '<button type="button" class="btn btn-success" data-toggle="modal" data-id="'.$result->id.'"  data-target="#modalupdatemrn" onClick="openpomodal('.$result->id.')">Update MRN</button>';

            } else{
            if($result->mrn_status == '0') {  

            $output .= '<a href="vw_intial_mrn.php?id='. $result->id .'&u_id='. $result->unique_id .'" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</a>';

            } else{

              $output .= '<a href="viewmrn.php?id='. $result->id .'" style="text-decoration:none;" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</a>';           

            }

            if($result->mrn_status == '3') {
           
               
               $output .= '<br/><a href="printmrn.php?id='. $result->id .'" target="_blank" style="text-decoration:none;" class="btn btn-primary btn-xs"><i class="fa-solid fa-print"></i> Print</button> ';
             }
           }
             
            $output .= '</td></tr>';
            
            
            $i++;
       
      }
    } 
  } else if($pageName == "pend_mrn"){
    $url = "purchase/panel/mngmrn.php";   
    $menuid = getMenuById($con, $url);

    $sessionid = $_SESSION['ERP_SESS_ID'];
    
    $maintable = "prj_mrn_updates";  

      if($total_data > 0) {
        $i = $start + 1;

         $all_mrn_arr = array();

        while($result = mysqli_fetch_object($statement)) {
            
            $all_action = "";

           
                    
            

            $stage_no = $result->apprval_flag;
            $status = $result->final_approve;
            
            
            $dept_id=getdeptid($con,$result->createdby_id);
            $request_amount = '';
            

            



            
            $approver = checkbutton($con, $menuid, $stage_no, $status, $result->prj_id, $result->sp_id, $dept_id, $request_amount, $maintable, 'unique_id', $result->id, 'updt_by_id', 'act_status', $result->createdby_id);                            
            $approvers_array = explode(",", $approver);   


          
          if (in_array($sessionid, $approvers_array) ) {

            $pr_no = array();
              $po_no = array();
              $po_qry = mysqli_query($con, "SELECT y.`pr_no`, y.`ref_po_no` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE y.`ref_inv_no` = '$result->inv_no' AND x.`suplr_name_id` = '$result->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$result->unique_id' AND x.`status` = '1' AND y.`dispatched_qty_pr` <> '' GROUP BY y.`pr_no`");
                while ($ft_po = mysqli_fetch_object($po_qry)){
                    array_push($pr_no, $ft_po->pr_no);
                    array_push($po_no, $ft_po->ref_po_no);
                } 
                if($result->mrn_status == '0' ){ $mrn_no = 'NA';} else { $mrn_no = $result->mrn_no; } 
                if($result->mrn_dte == '0000-00-00'){ $dt = 'NA';} else{ $dt = date("d/m/Y", strtotime($result->mrn_dte));} 

            
            if(isset($result->apprval_flag) && $result->apprval_flag !=''){
                 if($result->hold_flag != '0'){
                      $stus = '<span class="badgehold" style="--bg-clr: #ffc10766;--font-clr-white-rglr:#6f550a;">Hold</span>';
                    }
                else{ 
                     if($result->remark == ''){
                      $stus = '<span class="badgepending" style="--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;">Submitted</span>';
                      }
                    else{

                      $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">'. $result->remark .'</span>';

                    }
    }    

    if($result->mrn_status == '2' && $result->hold_flag == '0'){
     $pendWith = payliststatuswith($con,$menuid,$result->apprval_flag,$result->final_approve,$result->prj_id,$result->sp_id,$dept_id,$request_amount,$result->createdby_id, $maintable, "unique_id", "updt_by_id", "act_status", "", $result->id);

  } else{
    if($result->status == '0'){
      $canceler = array();
      array_push($canceler, $result->canceled_by);
      $cancelBy = getEmpByName($con, $canceler);
      $pendWith = "Canceled by ".$cancelBy[0];      
    }else{
    $pendWith = statuswithother($con,$maintable,'unique_id',$result->id,$result->final_approve,"updt_by_id");
  }
  }
  
  
    
    } 
            
            

            

           

        

          $openurl = "'addmrn.php?id=". $result->id ."&u_id=". $result->unique_id ."&mrn_status=". $result->mrn_status."','Update MRN','980','600'";

              $all_action .= '<a onClick="PopupCenter('.$openurl.')" style="text-decoration:none;" class="btn btn-success btn-xs">Update MRN</a>';

         



            
          
             
            array_push($all_mrn_arr, array(              
              "sl_no"=>$i,
              "supl_name"=>$result->supplier_name,
              "org"=>$result->organisation,
              "pr_no"=>implode("<br />", $pr_no),
              "po_no"=>implode("<br />", $po_no),
              "inv_no"=>$result->inv_no,
              "godown"=>$result->inventory_name,
              "arrival_dte"=>$result->arrival_dte,
              "contact"=>$result->dispatch_cntact_no,
              "mrn_no"=>$mrn_no,
              "mrn_date"=>$dt,
              "pend_with"=>$pendWith,              
              "status"=>$stus,
               "respn_prsn"=>$result->fullname,            
              "action_html"=>$all_action,
          
            ));
            
            
            $i++;
        }
      
      }
      if(count($all_mrn_arr)>0){
          $page = $_POST['rows'];
        $end = $limit * $page;
        $first = ($end) - $limit;
      foreach ($all_mrn_arr as $key => $value) { 
 
        if($key>=$first && $key<$end){ 
     // if($key>=$start && $key<$end){         
        
          $output .='
          <tr>
            <td>'.$value['sl_no'].'</td>
            <td>'.$value['supl_name'].'</td>
            <td>'.$value['org'].'</td>
            <td>'.$value['po_no'].'</td>
            <td>'.$value['pr_no'].'</td>
            <td>'.$value['inv_no'].'</td>
            <td>'.$value['godown'].'</td>
            <td>'.date('d/m/Y', strtotime($value['arrival_dte'])).'</td>
            <td>'.$value['contact'].'</td>
            <td>'.$value['mrn_no'].'</td>
            <td>'.$value['mrn_date'].'</td>
            
            <td>'.$value['pend_with'].'</td>
            <td>'.$value['status'].'</td>
            <td>'.$value['respn_prsn'].'</td>
            <td>'.$value['action_html'].'</td>
          </tr>';
       
       } 
      } 
    }else{
      $output .='<tr><td colspan="15"></td></tr>';
    } 
    $total_data = count($all_mrn_arr);
    }
  } else if($pageName == "short_supply_mrn"){
    $sessionId = $_SESSION['ERP_SESS_ID'];
    $dte  = date('Y-m-d');                           
    $emp_qry = mysqli_query($con,"SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND x.`department_id` IN ('10','6') AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte') UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND x.`department_id` IN ('10','6') AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte')");
          while($emp=mysqli_fetch_object($emp_qry)){
              $emp_ar[] = $emp->empID;
          }
    
      if($total_data > 0) {
        $i = $start + 1;

        while($result = mysqli_fetch_object($filter_statement)) {

              
                
                
                if ($result->status == '0'){ $stus = '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Cancel</span>';} else if($result->status ==  1) { $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">Recheck</span>';}else if($result->status ==  2){$stus = '<span class="badgereview" style="--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;">Pending</span>';} else{ $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">Completed</span>';}       

            $output .= '<tr>';
            $output .= '<td>'.$i.'</td>';
            $output .= '<td>'.$result->id.'</td>';
            $output .= '<td>'.date('d/m/Y', strtotime($result->created_on)).'</td>';
            $output .= '<td>'.$result->mrn_no.'</td>';
            $output .= '<td>'.$result->inv_no.'</td>';
            $output .= '<td>'.$result->supplier_name.'</td>';
            $output .= '<td>'.$result->organisation.'</td>';
            $output .= '<td>'.$result->inventory_name.'</td>';
            
    
            
             $output .= '<td class="text-center" nowrap>'.$stus.'</td>';
           

            $output .= '<td nowrap class="text-center" > ';

           
              $output .= '<button type="button" class="btn btn-primary" data-toggle="modal" data-id="'.$result->id.'"  data-target="#modalsupplyshort" onClick="openpomodal('.$result->id.')"><i class="fa fa-eye"></i> View</button> ';    

              if (($result->status == 1 && ($result->godown_keeper == $_SESSION['ERP_SESS_ID'] || $result->godown_mngr == $_SESSION['ERP_SESS_ID'] || $result->godown_incharge == $_SESSION['ERP_SESS_ID'])) || ($result->status == 2 && in_array($_SESSION['ERP_SESS_ID'], $emp_ar))){

              
              $openurl = "'addsmrn.php?id=". $result->id ."&u_id=". $result->unique_id ."&smrn_status=". $result->status."','Short Supply MRN material Info','980','600'";

              $output .= '<br /><a onClick="PopupCenter('.$openurl.')" style="text-decoration:none;" class="btn btn-success mt-1">Update SMRN</a>'; 
            }     

            
          
             
            $output .= '</td></tr>';
            
            
            $i++;
       
      }
    } 
  } else if($pageName == "short_supply_invoice"){
    $sessionId = $_SESSION['ERP_SESS_ID'];
    $dte  = date('Y-m-d');                           
    $emp_qry = mysqli_query($con,"SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND x.`department_id` IN ('10','6') AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte') UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND x.`department_id` IN ('10','6') AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte')");
          while($emp=mysqli_fetch_object($emp_qry)){
              $emp_ar[] = $emp->empID;
          }

          if($total_data > 0) {
            $i = $start + 1;

            while($result = mysqli_fetch_object($filter_statement)) {

          $sql_fetchm = mysqli_query($con, "SELECT sum(y.`shrt_excs`) as `all_fnl` FROM `prj_mrn_material_received` y WHERE  y.`unique_id` = " . $result->id . " GROUP BY y.`unique_id`");
                    $show1 = mysqli_fetch_object($sql_fetchm);
                    $shrt_nw_qry = mysqli_query($con, "SELECT SUM(x.`shrt_excs`)as`all_shrt` FROM `prj_smrn_material_received` x,`prj_smrn` a  WHERE x.`status`='1' AND x.`unique_id` = a.`unique_id` AND a.`ref_mrn_id` ='" . $result->id . "' GROUP BY  x.`unique_id`");
                    $row1 = mysqli_fetch_object($shrt_nw_qry);
                    $show = false;
                    if (mysqli_affected_rows($con) > 0)
                    {
                      $tot_shrt = $row1->all_shrt;
                      if ($tot_shrt > 0)
                      {
                        $show = true;
                        $stus = '<span class="badgereview" style="--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;">Pending</span>';
                      } else{
                        $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">Completed</span>';
                      }
                    }
                    else
                    {
                      if ($show1->all_fnl > 0)
                      {
                        $show = true;
                        $stus = '<span class="badgereview" style="--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;">Pending</span>';
                      }
                    }
                    if ($show)
                    {      

            $output .= '<tr>';
            $output .= '<td>'.$i.'</td>';
            $output .= '<td>'.$result->mrn_no.'</td>';
            $output .= '<td>'.date('d/m/Y', strtotime($result->mrn_dte)).'</td>';
            $output .= '<td>'.date('d/m/Y', strtotime($result->invc_dte)).'</td>';
            $output .= '<td>'.$result->inv_no.'</td>';
            $output .= '<td>'.$result->supplier_name.'</td>';
            $output .= '<td>'.$result->organisation.'</td>';
            $output .= '<td>'.$result->inventory_name.'</td>';
            
            
    
            
             $output .= '<td class="text-center" nowrap>'.$stus.'</td>';
           

            $output .= '<td nowrap class="text-center" > ';

           
              $output .= '<button type="button" class="btn btn-primary" data-toggle="modal" data-id="'.$result->id.'"  data-target="#modalsupplyshort" onClick="openpomodal('.$result->id.')"><i class="fa fa-eye"></i> View</button> ';     

              /*if (($result->godown_keeper == $_SESSION['ERP_SESS_ID'] || $result->godown_mngr == $_SESSION['ERP_SESS_ID'] || $result->godown_incharge == $_SESSION['ERP_SESS_ID'])){

              
              $openurl = "'addsmrn.php?id=". $result->id ."&u_id=". $result->unique_id ."&smrn_status=". $result->status."','Short Supply Invoice material Info','980','600'";

              $output .= '<br /><a onClick="PopupCenter('.$openurl.')" style="text-decoration:none;" class="btn btn-success mt-1">Update SMRN</a>'; 
            }*/    

            
          
             
            $output .= '</td></tr>';
            
            
            $i++;
          }
       
      }
    } 
  } else if($pageName == "pend_po_term"){
    $url = "purchase/panel/view_po_terms.php";   
    $menuid = getMenuById($con, $url);

    $sessionid = $_SESSION['ERP_SESS_ID'];
    
    $maintable = "prj_po_term_approval_msg";  

      if($total_data > 0) {
        $i = $start + 1;

         $all_po_arr = array();

        while($result = mysqli_fetch_object($filter_statement)) {
            
            $all_action = "";

           
            if( $result->currency == 'INR') { $currencycode = 'Rs.'; $currency = '';} 

          if( $result->currency == 'USD') { $currencycode = '$'; $currency = '(USD)';} 

          if( $result->currency == 'GBP') { $currencycode = '&pound;'; $currency = '(GBP)';}

          if( $result->currency == 'CNY') { $currencycode = '&yen;'; $currency = '(CNY)';} 

          if( $result->currency == 'EURO') { $currencycode = '&euro;'; $currency = '(EURO)';}           

         if( $result->currency == NULL) { $currencycode = 'Rs.'; $currency = '';} 

          $pt =  $result->po_type;
          $bgClr = '';

                            if($pt == 'po_order'){

                              $po_type = "Purchase Order";
                              

                            }if($pt == 'job_order'){

                              $po_type = "Job Order";

                            }if($pt == 'asset_purchase_order'){

                              $po_type = "Asset Purchase Order";
                              $bgClr = '#a7ffeb';

                            }   
                            if($pt == 'manufacturing_purchase_order'){

                              $po_type = "Manufacturing Purchase Order";
                              
                            }
                            if($result->po_term_type=='1') { $bgClr ='#ff6f005e'; }
                            if($result->po_term_type=='2') { $bgClr ='#fff9c4';}
    $qry = mysqli_query($con, "SELECT `po_no` FROM `prj_po_order` WHERE `quote_no` = '$result->quotn_id'");
    if(mysqli_num_rows($qry)>0){
    $fetpo = mysqli_fetch_object($qry);
    $po_no = $fetpo->po_no;
    }else{
      $po_no = '';  
    }
            $maintable = "prj_po_term_approval_msg";

            $stage_no = $result->apprval_flag;
            $status = $result->final_approve;
            $project_id=$result->prj_id;
            $dept_id=getdeptid($con,$result->maker_id);
            $request_amount = '';

            if ($status != 6 && $status != 1 ) {

            $approver = checkbutton($con, $menuid, $stage_no, $status, $project_id, $result->sp_id, $dept_id, $request_amount, $maintable, 'quote_no', $result->id, 'prsn_id', 'act_status', $result->maker_id);                             
            $approvers_array = explode(",", $approver);   


          
          if (in_array($sessionid, $approvers_array) ) {

            

            
            if(isset($result->apprval_flag) && $result->apprval_flag !=''){
                if($result->status == '0'){



                    $stus = '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;">Canceled</span>';

                  }
                  else if($result->recheck_flag != '0'){



                    $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">Rechecked</span>';

                  }
                  else if($result->hold_flag != '0'){

                      $stus = '<span class="badgehold" style="--bg-clr: #ffc10766;--font-clr-white-rglr:#6f550a;">Hold</span>';

                    }

                else{

                  
                    
                 

                    if($result->apprval_flag == '0'){



                      $stus = '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Initiated</span>';



                    }

                    /*else if($result->apprval_flag == '1'){

                      $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">1st Stage Approved</span>';

                    }

                    else if($result->apprval_flag == '2'){

                      $stus = '<span class="badgereview" style="--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;">2nd Stage Approved</span>';

                    }*/
                    else if($result->remark==''){
                      $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">Stage '. $result->apprval_flag .' Approved</span>';
                    
                    }
                    

                    else{

                      $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">'. $result->remark .'</span>';

                    } 

            
  
  
    

    }

    if(isset($result->recheck_flag)){

      if($result->status == '1' && ($result->recheck_flag == '0' && $result->hold_flag == '0') && ($result->final_approve == '0' || $result->final_approve == '2')){
     //$pendWith = payliststatuswith($con,$menuid,$result->apprval_flag,$result->final_approve,'','','','',$result->maker_id);
     $pendWith = payliststatuswith($con,$menuid,$stage_no,$status,$project_id,$result->sp_id,$dept_id,$request_amount,$result->maker_id,$maintable,'quote_no','prsn_id','act_status',"",$result->id);
  } else{
    if($result->status == '0'){
      $canceler = array();
      array_push($canceler, $result->canceled_by);
      $cancelBy = getEmpByName($con, $canceler);
      $pendWith = "Canceled by ".$cancelBy[0];      
    }else{
    $pendWith = statuswithother($con, 'prj_po_term_approval_msg','quote_no', $result->id, $result->final_approve ,'prsn_id');
  }
  }
  
  $approval_remark = getapprovalremark($con,$menuid,'prj_po_term_approval_msg',$result->id,$result->apprval_flag, 'quote_no','po_status','act_status');
    
    } 
            
            

            

           

          }

          $all_action .= '<a href="view_list_terms.php?id='. $result->quotn_id .'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> VIEW</a>';



            
          
             
            array_push($all_po_arr, array(
              "bgClr"=>$bgClr,
              "sl_no"=>$i,
              "org"=>$result->organisation,
              "created_no"=>$result->cdate,
              "prj_type"=>$result->ptrm_type,
              "prj_nm"=>$result->pname,
              "sub_prj"=>$result->spname,
              
              "po_rfrnce"=>$result->rfrnce,
              "req_by"=>$result->fullname,
              "po_amnt"=>$currencycode. ' ' .round($result->total_sum_all). ' ' .$currency,
              "supl_name"=>$result->supplier_name,
              "pend_with"=>$pendWith,
              "approval_remark"=>$approval_remark, 
              "status"=>$stus,
                            
              "action_html"=>$all_action,
          
            ));
            
            
            $i++;
        }
      }
      }
      if(count($all_po_arr)>0){
      $page = $_POST['rows'];  
         
      $end = $limit * $page;
      $first = ($end) - $limit;  
      foreach ($all_po_arr as $key => $value) { 
      $sl_no = $key + 1; 
        
      if($key>=$first && $key<$end){         
        
          $output .='
          <tr style="background:'.$value['bgClr'].'">
            <td>'.$sl_no.'</td>
            <td>'.$value['org'].'</td>
            <td>'.date('d/m/Y', strtotime($value['created_no'])).'</td>
            <td>'.$value['prj_type'].'</td>
            <td>'.$value['prj_nm'].'</td>
            <td>'.$value['sub_prj'].'</td>
            
            <td>'.$value['po_rfrnce'].'</td>
            <td>'.$value['supl_name'].'</td>
            <td>'.$value['po_amnt'].'</td>
            <td>'.$value['req_by'].'</td>           
            <td>'.$value['pend_with'].'</td>
             <td>'.$value['approval_remark'].'</td>
            <td>'.$value['status'].'</td>
            
            <td>'.$value['action_html'].'</td>
          </tr>';
       
       } 
      } 
    }else{
      $output .='<tr><td colspan="14"></td></tr>';
    } 
    $total_data = count($all_po_arr);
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
       $output .= ' <td>'.$result->total_sum_all.'</td>
                        <td>'.$result->lc_amnt.'</td>
                        <td>'.$result->chque_amnt.'</td>
                        <td>'.$result->crdt_amnt.'</td>
                        <td>'.$all_sum.'</td>
                        <td></td>
                        <td>'.$pend_sum.'</td>
                        
                        <td>'.date("d/m/Y", strtotime($result->complt_dte)).'</td>';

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

        
        $res = mysqli_query($con,"SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND x.`department_id`= '10' AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte') UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND x.`department_id` IN ('10','6') AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte')");

      while($prfq=mysqli_fetch_object($res)){

$pr_no_ref[] = $prfq->empID;

      }     
$pr_no_ref[] = "315";

if (in_array($_SESSION['ERP_SESS_ID'], $pr_no_ref))  

      {

            if($result->po_attachment == '' && ($result->follow_up_status == '3' || $result->follow_up_status =='7')) {



             $output .= '<br /><button type="button" class="mt-1 btn btn-success" data-toggle="modal"  data-id="'.$result->id.'" data-target="#Acceptancemodal" onClick="openpomodal1('.$result->id.')">Acceptance</button>';
}
     

                          }

           $output .= ' </td>
            
        </tr>';  
        $i++;
      }
    }
  } else if($pageName == "po_term"){
    $url = "purchase/panel/view_po_terms.php";   
    $menuid = getMenuById($con, $url);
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
          $dept_id=getdeptid($con,$result->maker_id);
          $maintable = "prj_po_term_approval_msg";
        $request_amount='';

                            if($pt == 'po_order'){

                              $po_type = "Purchase Order";
                              $bgClr = '';

                            }if($pt == 'job_order'){

                              $po_type = "Job Order";

                            }if($pt == 'asset_purchase_order'){

                              $po_type = "Asset Purchase Order";
                              $bgClr = '#a7ffeb';

                            }

                            if($pt == 'manufacturing_purchase_order'){

                              $po_type = "Manufacturing Purchase Order";
                              $bgClr = '';
                            } 

      
    $qry = mysqli_query($con, "SELECT `po_no` FROM `prj_po_order` WHERE `quote_no` = '$result->quotn_id'");
    if(mysqli_num_rows($qry)>0){
    $fetpo = mysqli_fetch_object($qry);
    $po_no = $fetpo->po_no;
    }else{
      $po_no = '';  
    }
                       


          $output .= '<tr style="background:'.$bgClr.'">';
        $output .= '
        <td>'.$i.'</td>';
        $output .= '<td>'.$result->organisation.'</td>
        <td>'.date('d/m/Y', strtotime($result->cdate)).'</td>
        <td>'.$result->ptrm_type.'</td> 
        <td>'.$result->pname.'</td>  
        <td>'.$result->spname.'</td>
        <td>'.$po_no.'</td>
        <td>'.$result->rfrnce.'</td>
        <td>'.$result->supplier_name.'</td>
        <td>'.$currencycode. ' ' .round($result->total_sum_all). ' ' .$currency.'</td> 
        <td>'.$result->fullname.'</td>';
        if(isset($result->apprval_flag) && $result->apprval_flag !=''){
                if($result->status == '0'){



                    $stus = '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;">Canceled</span>';

                  }
                  else if($result->recheck_flag != '0'){



                    $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">Rechecked</span>';

                  }
                  else if($result->hold_flag != '0'){

                      $stus = '<span class="badgehold" style="--bg-clr: #ffc10766;--font-clr-white-rglr:#6f550a;">Hold</span>';

                    }

                else{

                  
                    
                 

                    if($result->apprval_flag == '0'){



                      $stus = '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Initiated</span>';



                    }

                    /*else if($result->apprval_flag == '1'){

                      $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">1st Stage Approved</span>';

                    }

                    else if($result->apprval_flag == '2'){

                      $stus = '<span class="badgereview" style="--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;">2nd Stage Approved</span>';

                    }*/

                    else if($result->remark==''){
                      $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">Stage '. $result->apprval_flag .' Approved</span>';
                    
                    }
                    else{

                      $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">'. $result->remark .'</span>';

                    } 

            
  
  
    

    }

    if(isset($result->recheck_flag)){

      if($result->status == '1' && ($result->recheck_flag == '0' && $result->hold_flag == '0') && ($result->final_approve == '0' || $result->final_approve == '2')){
     //$pendWith = payliststatuswith($con,$menuid,$result->apprval_flag,$result->final_approve,'','','','',$result->maker_id);
     $pendWith = payliststatuswith($con,$menuid,$result->apprval_flag,$result->final_approve,$result->prj_id,$result->sp_id,$dept_id,$request_amount,$result->maker_id,$maintable,'quote_no','prsn_id','act_status',$result->id,$result->id);
  } else{
    if($result->status == '0'){
      $canceler = array();
      array_push($canceler, $result->canceled_by);
      $cancelBy = getEmpByName($con, $canceler);
      $pendWith = "Canceled by ".$cancelBy[0];      
    }else{
    $pendWith = statuswithother($con, 'prj_po_term_approval_msg','quote_no', $result->id, $result->final_approve ,'prsn_id');
  }
  }
  
  $approval_remark = getapprovalremark($con,$menuid,'prj_po_term_approval_msg',$result->id,$result->apprval_flag, 'quote_no','po_status','act_status');
    $output .='<td>'.$pendWith.'</td>
    <td>'.$approval_remark.'</td>';
    } 
            $output .= '<td class="text-center"> '.$stus.'</td>';      
            

            

          }
       

        
            $output .= '
            
        <td class="text-center" nowrap>
        <a href="view_list_terms.php?id='. $result->quotn_id .'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> VIEW</a>';
         if( $result->final_approve =='3' && $_SESSION['ERP_SESS_ID'] == $result->maker_id){
    if($result->po_term_type=='2'){ 
$output .= '<br /><a href="addnl_po_terms_mnl_ldgr.php?po_id='.$result->id.'&q_id='.$result->quotn_id.'" style="text-decoration:none;" class="btn btn-warning btn-xs m-1"><i class="fa-solid fa-pencil"></i> EDIT</a>';
     } else if($result->po_term_type=='1'){ 
$output .= '<br /><a href="addnl_po_terms_mnl.php?po_id='.$result->id.'&q_id='.$result->quotn_id.'" style="text-decoration:none;" class="btn btn-warning btn-xs m-1"><i class="fa-solid fa-pencil"></i> EDIT</a>';
      }else{
        $output .= '<br /><a href="po_terms_mnl.php?po_id='. $result->id .'&q_id='. $result->quotn_id .'" class="btn btn-warning btn-xs m-1" ><i class="fa-solid fa-pencil"></i> EDIT</a>';
      } }if($result->final_approve =='1' && $result->po_flag =='0'){
      $output .= '<br /><a href="view_po_terms.php?po_id='. $result->quotn_id .'" class="btn btn-primary btn-xs mt-1" onClick="return confirm(Are you sure to Generate PO?);">GENERATE PO</a>'; 
       }else if($result->final_approve =='1' && $result->po_flag =='1'){
            $output .='<p class="text-success fw-bolder">PO Generated</p>';
            }
            $output .= '</td>
            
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
  } else if($pageName == "invoice_list"){    

          if($total_data > 0) {
            $i = $start + 1;

            while($result = mysqli_fetch_object($filter_statement)) {

          $po_array = array(); 

                            $results1 = mysqli_query($con,"SELECT DISTINCT(`po_no`) FROM `prj_dispatch_initial_po_material` WHERE `ref_inv_no`= '$result->inv_no' AND `unique_id`= '$result->unqId' AND `dispatched_qty` > 0"); 

                            while($fet1=mysqli_fetch_object($results1)){



                                $po_details = mysqli_query($con,"SELECT `id` FROM `prj_po_order` WHERE `status`='1' AND `po_no`='$fet1->po_no'");

                           

                                $pr_ftch= mysqli_fetch_object($po_details);



                                $poIds = '<button type="button" class="btn-link" data-toggle="modal"  data-poid="'.$pr_ftch->id.'" data-target="#poopenmodal" onClick="openpomodal('.$pr_ftch->id.')">'.$fet1->po_no.'</button>';

                                $po_array[] = trim($poIds);

                            }

                            $po_string=implode(",", $po_array);

                            $po_string=trim($po_string);     

            $output .= '<tr>';
            $output .= '<td>'.$i.'</td>';
            $output .= '<td>'.$result->inv_no.'</td>';
            $output .= '<td>'.date('d/m/Y', strtotime($result->invc_dte)).'</td>';
            $output .= '<td>'.amountCalcultion($con, $result->unique_id, $result->inv_no).'</td>';
            $output .= '<td>'.$po_string.'</td>';
            $output .= '<td>'.$result->supplier_name.'</td>';
            $output .= '<td>'.$result->organisation.'</td>';
            $output .= '<td>'.$result->inventory_name.'</td>';
            
            
    
            
            
           

               

                 

            
          
             
            $output .= '</tr>';
            
            
            $i++;
          
       
      }
    } 
  } else if($pageName == "po_acceptance"){
     $getPg = $_POST['getPg'];
    $url = "purchase/panel/pend_po_acceptance.php";   
    $menuid = getMenuById($con, $url);

    $sessionid = $_SESSION['ERP_SESS_ID'];
    
    $maintable = "prj_po_acceptance_approval_msg"; 

    $request_amount = '';

    $deptid = getdeptid($con, $sessionid);
    if($total_data > 0)
    { $i = $start + 1;
      while($result = mysqli_fetch_object($filter_statement))
      { if( $result->currency == 'INR') { $currencycode = 'Rs.'; $currency = '';} 

          if( $result->currency == 'USD') { $currencycode = '$'; $currency = '(USD)';} 

          if( $result->currency == 'GBP') { $currencycode = '&pound;'; $currency = '(GBP)';}

          if( $result->currency == 'CNY') { $currencycode = '&yen;'; $currency = '(CNY)';} 

          if( $result->currency == 'EURO') { $currencycode = '&euro;'; $currency = '(EURO)';}           

         if( $result->currency == NULL) { $currencycode = 'Rs.'; $currency = '';} 
$uploader = array();
          $pt =  $result->po_type;

                            if($pt == 'po_order'){

                              $po_type = "Purchase Order";
                              

                            }if($pt == 'job_order'){

                              $po_type = "Job Order";

                            }if($pt == 'asset_purchase_order'){

                              $po_type = "Asset Purchase Order";
                             

                            }   
                            if($pt == 'manufacturing_purchase_order'){

                              $po_type = "Manufacturing Purchase Order";
                              
                            }

                            $result4 = mysqli_query($con, "SELECT `po_attachment`, `accepted_by`, `po_acptnc_id`, `accepted_on`, `created_by` FROM `prj_po_acptnc` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_po_acptnc` GROUP BY `po_acptnc_id`) AND `po_acptnc_id` = ".$result->po_id);

                            if($result->po_acceptance_status == '6'){



                    $stus = '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;">Rejected</span>';

                  }
                  else if($result->po_acceptance_status == '3'){



                    $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">Rechecked</span>';

                  }
                  else if($result->po_acceptance_status == '4'){

                      $stus = '<span class="badgehold" style="--bg-clr: #ffc10766;--font-clr-white-rglr:#6f550a;">Hold</span>';

                    }

                
                     else if($result->po_acceptance_status == '0' && mysqli_num_rows($result4) > 0){



                      $stus = '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Raised</span>';



                    }
                  
                    
                 

                    else if($result->po_acceptance_status == '11'){



                      $stus = '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Not Raised</span>';



                    }

                    else if($result->po_acceptance_status != '1'){



                      $stus = '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">'.$result->remark.'</span>';



                    }

                    

                    else{

                      $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">Approved</span>';

                    } 

            
    
  
    if(mysqli_num_rows($result4)>0){
$fetch4 = mysqli_fetch_object($result4);
    $accepted_by = $fetch4->accepted_by;
    $accepted_on = date("d/m/Y h:m A", strtotime($fetch4->accepted_on));
    $po_attachment = $fetch4->po_attachment;
    $creater = $fetch4->created_by;
    
    array_push($uploader, $creater);
      $uploader = getEmpByName($con, $uploader);
   } 
       else{
        $accepted_by = '';
    $accepted_on = '';
    $po_attachment = $result->po_attachment;
    $creater = $result->uploaded_by;
       }
$po_acceptance_status = array('3','6','4'); 
$deptid=getdeptid($con,$creater);

      if(((mysqli_num_rows($result4)>0) && !in_array($result->po_acceptance_status,$po_acceptance_status)) || $result->po_acceptance_status == '1'){
     
     $pendWith = payliststatuswith($con,$menuid,$result->apprval_flag,$result->po_acceptance_status,$result->prj_id,$fetch->sp_id,$deptid,$request_amount,$creater,$maintable,'quote_no','prsn_id','act_status',"",$result->po_id);
  } else{
   /* if($result->po_acceptance_status == '6'){
      $canceler = array();
      array_push($canceler, $result->canceled_by);
      $cancelBy = getEmpByName($con, $canceler);
      $pendWith = "Canceled by ".$cancelBy[0];      
    }else{*/
    $pendWith = statuswithother($con, 'prj_po_acceptance_approval_msg','quote_no', $result->po_id, $result->po_acceptance_status ,'prsn_id');
  //}
  }
  
          $output .= '<tr>';
        $output .= '
        <td>'.$i.'</td>';
        $output .= '<td>'.$po_type.'</td> 
        <td>'.$result->po_no.'</td>
        <td>'.date("d/m/Y", strtotime($result->apprv_date)).'</td>
        <td>'.$result->organisation.'</td>
        <td>'.$result->supplier_name.'</td>
        <td>'.$result->pname.'</td>
        <td>'.$result->fullname.'</td>';
        
       $output .= ' <td>'.$result->total_sum_all.'</td>';
       
      
        $output .= ' <td>'.$uploader[0].'</td>';
       $output .= '<td nowrap>
       <a href="po_acceptance_attachment/'.$po_attachment.'" target="blank">'.$po_attachment.'</a></td>
                        <td>'.$accepted_by.'</td>
                        <td>'.$accepted_on.'</td>
                        <td>'.$stus.'</td>
                        <td>'.$pendWith.'</td>';

        $output .= '<td class="text-center" nowrap>';
        if($result->uploaded_by == $sessionid && ($result->po_acceptance_status == '6' || $result->po_acceptance_status == '3')){ 
            $output .= '<a href="view_po_accptnc.php?id='. $result->id .'&getPg='.$getPg.'" style="text-decoration:none;" class="btn btn-warning btn-xs"><i class="fa-solid fa-pencil"></i> Edit</a>'; 
             }
             $output .= '<br /><a href="view_po_accptnc.php?id='. $result->id .'" style="text-decoration:none;" class="btn btn-success btn-xs mt-1"><i class="fa-solid fa-eye"></i> View</a>';
           $output .= ' </td>
        </tr>';  
        $i++;
      }
    }
  }
  else if($pageName == "pend_po_acceptance"){
    $url = "purchase/panel/pend_po_acceptance.php";   
    $menuid = getMenuById($con, $url);

    $sessionid = $_SESSION['ERP_SESS_ID'];
    
    $maintable = "prj_po_acceptance_approval_msg"; 

    $request_amount = '';

    
    if($total_data > 0)
    { //$i = $start + 1;
       $all_po_arr = array();
      while($result = mysqli_fetch_object($filter_statement))
      { 
        $all_action1 = '';
        $all_action = '';
        
        $result4 = mysqli_query($con, "SELECT `po_attachment`, `accepted_by`, `accepted_on`, `created_by` FROM `prj_po_acptnc` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_po_acptnc` GROUP BY `po_acptnc_id`) AND `po_acptnc_id` = ".$result->po_id);
  
    
$fetch4 = mysqli_fetch_object($result4);

        $stage_no = $result->apprval_flag;
        $status = $result->po_acceptance_status;
            
        $project_id=$result->prj_id;
        $dept_id = getdeptid($con,$fetch4->created_by);
        $approver = checkbutton($con, $menuid, $stage_no, $status, $project_id, $result->sp_id, $dept_id, $request_amount, $maintable, 'quote_no', $result->po_id, 'prsn_id', 'act_status', $fetch4->created_by);                           
            $approvers_array = explode(",", $approver);
          
          if (in_array($sessionid, $approvers_array) && ($result->po_acceptance_status == '0' || $result->po_acceptance_status == '2') || ($result->po_acceptance_status == '3' || $result->po_acceptance_status == '4')) {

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

                              $po_type = "Manufacturing Purchase Order";
                              
                            }

                            

                            if($result->po_acceptance_status == '6'){

                    $stus = '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;">Rejected</span>';

                  }
                  else if($result->po_acceptance_status == '3'){

                    $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">Rechecked</span>';

                  }
                  else if($result->po_acceptance_status == '4'){

                      $stus = '<span class="badgehold" style="--bg-clr: #ffc10766;--font-clr-white-rglr:#6f550a;">Hold</span>';

                    }
                
                    else if($result->po_acceptance_status == '0' && mysqli_num_rows($result4) > 0){

                      $stus = '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Raised</span>';

                    }

                    else if($result->po_acceptance_status == '11'){

                      $stus = '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Not Raised</span>';

                    }

                    

                    else{

                      $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">'.$result->remark.'</span>';

                    } 
    $po_acceptance_status = array('3','6','4');                        

     if(((mysqli_num_rows($result4)>0) && !in_array($result->po_acceptance_status,$po_acceptance_status)) || $result->po_acceptance_status == '1'){
     
     $pendWith = payliststatuswith($con,$menuid,$result->apprval_flag,$result->po_acceptance_status,$result->prj_id,'',$dept_id,$request_amount,$fetch4->created_by,$maintable,'quote_no','prsn_id','act_status',"",$result->po_id);
     
      
       
  } else{
      /*if($result->po_acceptance_status == '6'){
        $canceler = array();
        array_push($canceler, $result->canceled_by);
        $cancelBy = getEmpByName($con, $canceler);
        $pendWith = "Canceled by ".$cancelBy[0];      
      }else{*/
      $pendWith = statuswithother($con, 'prj_po_acceptance_approval_msg','quote_no', $result->po_id, $result->po_acceptance_status ,'prsn_id');
    //}
  }
  $all_action1 .= '<a href="po_acceptance_attachment/'. $fetch4->po_attachment .'" style="text-decoration:none;" >'.$fetch4->po_attachment.'</a>';
$all_action .= '<a href="view_po_accptnc.php?id='. $result->po_id .'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> View</a>';
  array_push($all_po_arr, array(
              
              
              "po_type"=>$po_type,
              "po_no"=>$result->po_no,
              "apprv_date"=>$result->apprv_date,
              "org"=>$result->organisation,
              "supplier"=>$result->supplier_name,
              "pname"=>$result->pname,
              "req_by"=>$result->fullname,
              "po_amnt"=>$currencycode. ' ' .round($result->total_sum_all). ' ' .$currency,
              "submt_by"=>$result->creater,
              "atchmnt"=>$all_action1,
              "acpt_by"=>$fetch4->accepted_by,
              "acpt_on"=>$fetch4->accepted_on,
              "pend_with"=>$pendWith,              
              "status"=>$stus,
                            
              "action_html"=>$all_action,
          
            ));

  
  
           
       // $i++;
      }
    }
    if(count($all_po_arr)>0){
        $end = $limit * $page;
        $page = $_POST['rows']; 
      $first = ($end) - $limit;
        
      foreach ($all_po_arr as $key => $value) { 
       $sl_no = $key + 1;
      if($key>=$first && $key<$end){
          $output .='
          <tr>
            <td>'.$sl_no.'</td>
            <td>'.$value['po_type'].'</td>
            <td>'.$value['po_no'].'</td>
            <td>'.date('d/m/Y', strtotime($value['apprv_date'])).'</td>
            <td>'.$value['org'].'</td>
            <td>'.$value['supplier'].'</td>
            <td>'.$value['pname'].'</td>
            <td>'.$value['req_by'].'</td>
            <td>'.$value['po_amnt'].'</td>
            <td>'.$value['submt_by'].'</td>
            <td>'.$value['atchmnt'].'</td>
            <td>'.$value['acpt_by'].'</td> 
            <td>'.date('d/m/Y', strtotime($value['acpt_on'])).'</td>          
            <td>'.$value['pend_with'].'</td>
            <td>'.$value['status'].'</td>
            
            <td>'.$value['action_html'].'</td>
          </tr>';
       
       } 
      } 
    }else{
      $output .='<tr><td colspan="16"></td></tr>';
    } 
    $total_data = count($all_po_arr);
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