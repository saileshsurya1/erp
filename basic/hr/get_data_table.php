<?php 
require_once('../config.php');
include_once('../approvalmatrixfunction.php');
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
if($pageName == "PTI" || $pageName == "old"){
$url = "hr/increment_allrequest.php?apprv=1";   
$menuid = getMenuById($con, $url);
if($total_data > 0)
{ $i = $start + 1;
  while($result = mysqli_fetch_object($statement))
  { 
    if($result->status_action != 1 && $result->status_action != 6 && $result->status_action != ''){ 
      $output .= '<tr class="text-danger">';
    } else{
      $output .= '<tr>';
    }       
    $output .= '
    <td>'.$i.'</td>';
    $output .= '<td>'.$result->fullname.'</td>
    <td>'.$result->designation.'</td>
    <td>'.$result->dept_name.'</td>
    <td>'.$result->lname.'</td>
    <td>'.$result->consolidated_or_not.'</td>
    <td>'.$result->pf.'</td>
    <td>'.$result->esi.'</td>
    <td>&#8377; '.$result->inc_present_ctc.'</td>
    <td>&#8377; '.$result->basic.'</td>
    <td>&#8377; '.$result->gross.'</td>
    <td>&#8377; '.$result->tot_ded.'</td>
    <td>&#8377; '.$result->net_sal.'</td>'; 
    if($result->stage_no=='0' && $result->status_action=='0'){
      $status = 'Request Raised'; $color = 'Orange';
    } else {
      $color = '';
      $status =  getstatus($con, 'hr_assignment_promotion_archive_history_details','pti_id', $result->id ,'remarks','act_status'); 
    }
    $output .='<td><font color="'.$color.'">'.$status.'</font></td>';
    
    if($result->status_action == '0' || $result->status_action == '2'){
     $pendWith = payliststatuswith($con,$menuid,$result->stage_no,$result->status_action,'','','','',$result->created_by);
  } else{
    $pendWith = statuswithother($con, 'hr_assignment_promotion_archive_history_details','pti_id', $result->id, 'act_status' ,'created_by');
  }
  if($result->created_on=='0000-00-00 00:00:00'){$created_dt='';}else{$created_dt=date('d/m/Y', strtotime($result->created_on));}
  $output .='<td>'.$pendWith.'</td>
  <td>'.date('d/m/Y', strtotime($result->from_dt)).'</td>
  <td>'.$created_dt.'</td>
  <td nowrap>';
    if($result->status_action == '1' || $result->status_action == '' || $result->status_action == '6'){
      $url = "increment_assign_fields.php?assignid=";
      if($result->promo_new_emp_id == 0){$url .= $result->employee_name;} else{$url .= $result->promo_new_emp_id;}
      $url .= "&type=";
      if($result->promo_new_emp_id == 0){
        $url .= 'old';
      } else{
        $url .= 'new';
      }
      if($pageName == "PTI"){
        $output .='<a href="'.$url.'" class="btn btn-success btn-xs">Assign</a> ';
       } } else{
          $output .='<button onClick="showMsg();" class="btn btn-danger btn-xs">Assigned</button> ';
        }
        $url1 = "increment_assign_fields_view.php?viewid=";
        if($result->promo_new_emp_id == 0){$url1 .= $result->employee_name;} else{$url1 .= $result->promo_new_emp_id;}
      $url1 .= "&type=";
      if($result->promo_new_emp_id == 0){
        $url1 .= 'old';
      } else{
        $url1 .= 'new';
      }
        $output .=' <a href="'.$url1.'" class="btn btn-primary btn-xs" title="View Details">View</a></td>
    </tr>';  
    $i++;
  }
}
}else if($pageName == "PTI Apprv"){
$url = "hr/increment_allrequest.php?apprv=1";   
$menuid = getMenuById($con, $url);

if($total_data > 0)
{ $i = $start+1;
  while($result = mysqli_fetch_object($statement))
  { $stage_no = $result->stage_no;
    $status = $result->status_action;
    $approver = checkbutton($con, $menuid, $stage_no, $status, '', '', '', '', 'hr_assignment_promotion_archive_history_details','pti_id', $result->id, 'created_by','act_status');                            
    $approvers_array = explode(",", $approver);                            
    $cntapprvrs = count($approvers_array);
    if (in_array($sessionid, $approvers_array) && $status != 6 && $status != 1 && $status != '') {
      $output .= '<tr class="text-danger">';
    $output .= '
    <td>'.$i.'</td>';  
        
  
    $output .='<td>'.$result->fullname.'</td>
    <td>'.$result->designation.'</td>
    <td>'.$result->dept_name.'</td>
    <td>'.$result->lname.'</td>
    <td>'.$result->consolidated_or_not.'</td>
    <td>'.$result->pf.'</td>
    <td>'.$result->esi.'</td>
    <td>&#8377; '.$result->inc_present_ctc.'</td>
    <td>&#8377; '.$result->basic.'</td>
    <td>&#8377; '.$result->gross.'</td>
    <td>&#8377; '.$result->tot_ded.'</td>
    <td>&#8377; '.$result->net_sal.'</td>'; 
    if($result->stage_no=='0' && $result->status_action=='0'){
      $status = 'Request Raised'; $color = 'Orange';
    } else {
      $color = '';
      $status =  getstatus($con, 'hr_assignment_promotion_archive_history_details','pti_id', $result->id ,'remarks','act_status'); 
    }
    $output .='<td><font color="'.$color.'">'.$status.'</font></td>';
    
    if($result->status_action == '0' || $result->status_action == '2'){
     $pendWith = payliststatuswith($con,$menuid,$result->stage_no,$result->status_action,'','','','',$result->created_by);
  } else{
    $pendWith = statuswithother($con, 'hr_assignment_promotion_archive_history_details','pti_id', $result->id, 'act_status' ,'created_by');
  }
  $output .='<td>'.$pendWith.'</td>
  <td>'.date('d/m/Y', strtotime($result->from_dt)).'</td>
  <td>'.date('d/m/Y', strtotime($result->created_on)).'</td>
  <td nowrap>';
    
      
        
          $output .='<button onClick="showMsg();" class="btn btn-danger btn-xs">Assigned</button> ';
        
        $url1 = "increment_assign_fields_view.php?viewid=";
         if($result->promo_new_emp_id == 0){$url1 .= $result->employee_name;} else{$url1 .= $result->promo_new_emp_id;}
      $url1 .= "&type=";
      if($result->promo_new_emp_id == 0){
        $url1 .= 'old';
      } else{
        $url1 .= 'new';
      }
        $output .=' <a href="'.$url1.'" class="btn btn-primary btn-xs" title="View Details">View</a></td>
    </tr>'; 
    $i++;
    }
  }
}
} else if($pageName == "manualinout"){
 
  $k = $start+1; $b =""; $a="";
  while($sitedetails =mysqli_fetch_object($statement)){  
      if($sitedetails->in_status == '2')
      {
        $output .='<tr>';
        $output .='<td>'.$k.'</td>';
        if($sitedetails->in_status == '2' && $sitedetails->min_entry_time != '0000-00-00 00:00:00'){
        $indttime = $sitedetails->min_entry_time;
        $requestdt = date('Y-m-d', strtotime($indttime)); 
        }else{ $requestdt = '0000-00-00 00:00:00'; }
        $output .='<td>'.$requestdt.'</td>
        <td>'.$sitedetails->fullname.'</td>        
        <td>'.$sitedetails->dept_name.'</td>';
        $a = ftchname($con,$sitedetails->r_authority);
        $output .='<td>'.$a.'</td>
        <td>'.$sitedetails->pdate.'</td>';
        if($sitedetails->in_status == '2'){$b="IN"; $typ="in"; }else if($sitedetails->out_status == '2'){$b="OUT"; $typ="out"; }
        $output .='<td>'.$b.'</td>';
        if($sitedetails->in_status == '2'){
            $outtime = $sitedetails->m_in_time;
        }else{ $outtime = '00:00:00'; }
        $output .='<td>'.$outtime.'</td>';
        //date difference of applied date and final approval date
         $fnlapprdt = $sitedetails->hr_appr_time_in;
        $requestdt = $sitedetails->min_entry_time;
        $cdate = date('Y-m-d h:i:s');
        if((isset($fnlapprdt) && $fnlapprdt != '0000-00-00 00:00:00') && (isset($requestdt) && $requestdt !='0000-00-00 00:00:00' )){
             
              $origin = new DateTime($fnlapprdt);
              $target = new DateTime($requestdt);
              $interval = $origin->diff($target);
              $diff1 = $interval->format('%R%a days');
           } else {  
            
            $origin = new DateTime($cdate);
            $target = new DateTime($requestdt);
            $interval = $origin->diff($target);
            $diff1 = $interval->format('%R%a days');}
          $output .='<td>'.$diff1.'</td>';
            
        
       if($sitedetails->in_status == '2'){ 
          if($sitedetails->in_app_status == '0'){ $pendWith = 'Pending at '.$a; }
          else if($sitedetails->in_app_status == '2'){ $pendWith = 'Pending at Babita Singh'; }
          else if($sitedetails->in_app_status == '3'){ $pendWith = 'Approved'; }
          else if($sitedetails->in_app_status == '4'){ 
          $nameclrin = ftchname($con,$sitedetails->dept_appr_by_in);
          $pendWith = 'Rejected by '.$nameclrin; }
          else if($sitedetails->in_app_status == '5'){
          $nameclrin = ftchname($con,$sitedetails->hr_appr_by_in);
          $pendWith = 'Rejected by '.$nameclrin; }
        } 
        $output .='<td>'.$pendWith.'</td>';
        $url = "viewdetailpunchreport.php?emp_id=".$sitedetails->mstr_emp_id."&datep=".$sitedetails->pdate."&type=".$typ;
        $output .='<td class="text-center"><a href="'.$url.'" style="text-decoration:none;"><button class="btn btn-success btn-xs"><b>VIEW</b></button></a></td>
        </tr>';      
      }
      if($sitedetails->out_status == '2')
      {
          $output .='<tr>';
          if($sitedetails->in_status == '2')
          {
              $j= $k+1;
              $k=$j;
          }
          
        
        
        $output .='<td>'.$k.'</td>';
        if($sitedetails->out_status == '2' && $sitedetails->mout_entry_time != '0000-00-00 00:00:00'){
         $outdttime = $sitedetails->mout_entry_time; 
         $requestdt = date('Y-m-d', strtotime($outdttime)); 
        }else{ $requestdt = '0000-00-00 00:00:00'; }
        $output .='<td>'.$requestdt.'</td>
        <td>'.$sitedetails->fullname.'</td>        
        <td>'.$sitedetails->dept_name.'</td>';
        $a = ftchname($con,$sitedetails->r_authority);
        $output .='<td>'.$a.'</td>
        <td>'.$sitedetails->pdate.'</td>';
         if($sitedetails->out_status == '2'){$b="OUT"; $typ="out"; }
        $output .='<td>'.$b.'</td>';
         if($sitedetails->out_status == '2'){
         $outtime = date('H:i:s', strtotime($sitedetails->m_out_time));
         }else{ $outtime = '00:00:00'; }
        $output .='<td>'.$outtime.'</td>';
        //date difference of applied date and final approval date
         $fnlapprdt = $sitedetails->hr_appr_time_out;
        $requestdt = $sitedetails->mout_entry_time;
        $cdate = date('Y-m-d h:i:s');
       if((isset($fnlapprdt) && $fnlapprdt != '0000-00-00 00:00:00') && (isset($requestdt) && $requestdt !='0000-00-00 00:00:00' )){
             
              $origin = new DateTime($fnlapprdt);
              $target = new DateTime($requestdt);
              $interval = $origin->diff($target);
              $diff1 = $interval->format('%R%a days');
           } else {  
            
            $origin = new DateTime($cdate);
            $target = new DateTime($requestdt);
            $interval = $origin->diff($target);
            $diff1 = $interval->format('%R%a days');}
          $output .='<td>'.$diff1.'</td>';
            
        
      if($sitedetails->out_status == '2'){ 
           if($sitedetails->out_app_status == '0'){ $pendWith = 'Pending at '.$a; }
            else if($sitedetails->out_app_status == '2'){ $pendWith = 'Pending at Babita Singh'; }
            else if($sitedetails->out_app_status == '3'){ $pendWith = 'Approved'; }
           else if($sitedetails->out_app_status == '4'){ 
            $nameclrout = ftchname($con,$sitedetails->dept_appr_by_out);
            $pendWith = 'Rejected by '.$nameclrout; 
          }else if($sitedetails->out_app_status == '5'){ 
            $nameclrout = ftchname($con,$sitedetails->hr_appr_by_out);
            $pendWith = 'Rejected by '.$nameclrout;
             }
        }
        $output .='<td>'.$pendWith.'</td>';
        $url = "viewdetailpunchreport.php?emp_id=".$sitedetails->mstr_emp_id."&datep=".$sitedetails->pdate."&type=".$typ;
        $output .='<td class="text-center"><a href="'.$url.'" style="text-decoration:none;"><button class="btn btn-success btn-xs"><b>VIEW</b></button></a></td>
        </tr>';      
      }
        
      $k++;
    }
} else if($pageName == "emp_attendance"){
  $url = "hr/mng_emp_attendance.php";   
    $menuid = getMenuById($con, $url);
    if($total_data > 0)
    { $i = $start + 1;
      while($result = mysqli_fetch_object($filter_statement))
      { 
          $output .= '<tr>';
        $output .= '
        <td>'.$i.'</td>';
        $output .= '<td>'.$result->fyear.'</td>
        <td>'.$result->fmonth.'</td>
        <td>'.date("d/m/Y", strtotime($result->fdate)).'</td>
        <td>'.$result->lname.'</td>
        <td>'.$result->no_emp.'</td>
        <td>'.$result->duty_no.'</td>
        <td>'.$result->over_time.'</td>

        
       <td>'.$result->shift.'</td>';
                        

        
                    
        
       
                if($result->status == '0'){



                    $stus = '<span class="badgecancelled" style="--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;">Canceled</span>';

                  }
                  else if($result->status_action == '3'){



                    $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">Rechecked</span>';

                  }
                  else if($result->status_action == '6'){

                      $stus = '<span class="badgehold" style="--bg-clr: #ffc10766;--font-clr-white-rglr:#6f550a;">Hold</span>';

                    }

               
                    
                  
                    
                 

                   else if($result->apprval_flag == '0'){



                      $stus = '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Raised</span>';



                    }

                   else{
                      

                      $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">'. $result->remark .'</span>';
                    

                      

            

  
    

    }

    

      if($result->status != '0' && $result->status_action != '3'){
     $pendWith = payliststatuswith($con,$menuid,$result->apprval_flag,$result->status_action,'','','','',$result->created_by);
  } else{
    if($result->status == '0'){
      $canceler = array();
      array_push($canceler, $result->canceled_by);
      $cancelBy = getEmpByName($con, $canceler);
      $pendWith = "Canceled by ".$cancelBy[0];
    }else{
    $pendWith = statuswithother($con, 'hr_emp_attendance_approval_msg','unique_id', $result->unique_id, $result->act_status ,'prsn_id');
  }
  }
  
  $approval_remark = getapprovalremark($con,$menuid,'hr_emp_attendance_approval_msg',$result->unique_id,$result->apprval_flag, 'unique_id','status','act_status');
  if($result->status_action == 1){ 
      $output .='<td></td>';
    }else{
    $output .='<td>'.$pendWith.'</td>';
  }
    $output .='<td>'.$approval_remark.'</td>';
    
           $output .= '<td class="text-center"> '.$stus.'</td>';   

        
            $output .= '
        
        <td class="text-center" nowrap>
            <a class="btn btn-primary" href="emp_attendance_view.php?unique_id='.$result->unique_id.'"><i class="fa-solid fa-eye"></i> VIEW</a> ';
            
            if( $result->apprval_flag =='0' && $_SESSION['ERP_SESS_ID'] == $result->created_by){

        $output .= '<br /><a href="emp_attendance_edit.php?uid='. $result->unique_id .'" class="btn btn-warning btn-xs mt-1" ><i class="fa-solid fa-pencil"></i> EDIT</a>';

            }

           $output .= ' </td>
            
        </tr>';  
        $i++;
      }
    }
  } else if($pageName == "pend_emp_attendance"){
    $url = "hr/mng_emp_attendance.php";   
    $menuid = getMenuById($con, $url);

    $sessionid = $_SESSION['ERP_SESS_ID'];
    
    $maintable = "hr_emp_attendance_approval_msg";  

      if($total_data > 0) {
        $i = $start + 1;

         $all_cs_arr = array();

        while($result = mysqli_fetch_object($filter_statement)) {
            $all_action = "";
                     


            $stage_no = $result->apprval_flag;
            $status = $result->status_action;

           

            $approver = checkbutton($con, $menuid, $stage_no, $status,'','','','',$maintable,'unique_id',$result->unique_id,'prsn_id','act_status');                            
            $approvers_array = explode(",", $approver);   


          
          if (in_array($sessionid, $approvers_array) ) {

            

            
             if($result->status_action == '3'){



                    $stus = '<span class="badgepending" style="--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;">Rechecked</span>';

                  }
                  else if($result->status_action == '6'){

                      $stus = '<span class="badgehold" style="--bg-clr: #ffc10766;--font-clr-white-rglr:#6f550a;">Hold</span>';

                    }

               
                    
                  
                   else if($result->apprval_flag == '0'){



                      $stus = '<span class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;">Raised</span>';



                    }
                    
                 

                   

                   else{
                      

                      $stus = '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">'. $result->remark .'</span>';
                    

                      

            

  
    

    }

     if($result->status != '0' && $result->status_action != '3'){
     $pendWith = payliststatuswith($con,$menuid,$result->apprval_flag,$result->status_action,'','','','',$result->created_by);
  } else{
    
    $pendWith = statuswithother($con, 'hr_emp_attendance_approval_msg','unique_id', $result->unique_id, $result->act_status ,'prsn_id');
  
  }
            
       $approval_remark = getapprovalremark($con,$menuid,'hr_emp_attendance_approval_msg',$result->unique_id,$result->apprval_flag, 'unique_id','status','act_status');     

           
            


             

             $all_action .= '<a class="btn btn-primary" href="emp_attendance_view.php?unique_id='.$result->unique_id.'"><i class="fa-solid fa-eye"></i> View</a>';
          
             
            array_push($all_cs_arr, array(
              "sl_no"=>$i,
              "year"=>$result->fyear,
              "month"=>$result->fmonth,
              "date"=>date("d/m/Y", strtotime($result->fdate)),
              "location"=>$result->lname,
              "no_emp"=>$result->no_emp,
              "duty_no"=>$result->duty_no,
              "over_time"=>$result->over_time,
              "shift"=>$result->shift,
              "pend_with"=>$pendWith, 
              "remark"=>$approval_remark,            
              "status"=>$stus,
              "action_html"=>$all_action,
          
            ));
            
            
            $i++;
        }
      }
      
      if(count($all_cs_arr)>0){
        $end = $limit * $page;
        
      foreach ($all_cs_arr as $key => $value) { 

      if($value['sl_no']>=$start && $value['sl_no']<$end){         
        
          $output .='
          <tr>
            <td>'.$value['sl_no'].'</td>
            <td>'.$value['year'].'</td>
            <td>'.$value['month'].'</td>
            <td>'.$value['date'].'</td>
            <td>'.$value['location'].'</td>
            <td>'.$value['no_emp'].'</td>
            <td>'.$value['duty_no'].'</td>
            <td>'.$value['over_time'].'</td>
            <td>'.$value['shift'].'</td>            
            <td>'.$value['pend_with'].'</td>
            <td>'.$value['remark'].'</td>
            <td>'.$value['status'].'</td>
            <td>'.$value['action_html'].'</td>
          </tr>';
       
       } 
      } 
    }else{
      $output .='<tr><td colspan="13"></td></tr>';
    } 
    $total_data = count($all_cs_arr);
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