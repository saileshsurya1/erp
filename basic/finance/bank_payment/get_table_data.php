<?php

require_once('../../config.php');

include_once('../../approvalmatrixfunction.php');
if (session_id() == ""){
      session_start(); 
    }
$sessionid = $_SESSION['ERP_SESS_ID'];



$limit = $_POST['limit'];
$page = 1;
if($_POST['page']){
if($_POST['page'] > 1)
{
  $start = (($_POST['page'] - 1) * $limit);
  $page = $_POST['page'];
}else{
  $start = 0;
}
} else if(isset($_SESSION['pgNum'])){
  if($_POST['start']==0){
    $start = 0;
  }else{
  $start = (($_SESSION['pgNum'] - 1) * $limit);
  $page = $_SESSION['pgNum'];
}
  
}else{
  $start = 0;
}

$response = array();
$query = $_POST['query'];
$pageName = $_POST['pageName'];

$_SESSION['maxRow']=$limit;
$_SESSION['pgNum']=$page;

$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';

$statement = mysqli_query($con, $query);
//$statement->execute(); 
$total_data = mysqli_num_rows($statement);

$statement = mysqli_query($con, $filter_query);
//$statement->execute();

$total_filter_data = mysqli_num_rows($statement);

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
    <td>&#8377; '.$result->gross.'</td>
    <td>&#8377; '.$result->tot_ded.'</td>
    <td>&#8377; '.$result->net_sal.'</td>'; 
    if($result->stage_no=='0' && $result->status_action=='0'){
      $status = 'Request Raised'; $color = 'Orange';
    } else {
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
    $approver = checkbutton($con, $menuid, $stage_no, $status);                            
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
    <td>&#8377; '.$result->gross.'</td>
    <td>&#8377; '.$result->tot_ded.'</td>
    <td>&#8377; '.$result->net_sal.'</td>'; 
    if($result->stage_no=='0' && $result->status_action=='0'){
    	$status = 'Request Raised'; $color = 'Orange';
    } else {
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
  function ftchname($con,$id){
    $ftchname = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$id'");
    $ftchnamers = mysqli_fetch_object($ftchname);
    return $ftchnamers->fullname;
  }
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
        if((isset($fnlapprdt) && $fnlapprdt != '0000-00-00 00:00:00') && (isset($requestdt) && $requestdt !='0000-00-00' )){
              $fnlapprdtt = date('Y-m-d', strtotime($fnlapprdt));
              $origin = new DateTime($fnlapprdtt);
              $target = new DateTime($requestdt);
              $interval = $origin->diff($target);
              $diff1 = $interval->format('%R%a days');
           } else {  $diff1 = '0 days';}
          $output .='<td>'.$diff1.'</td>';
            
        
       if($sitedetails->in_status == '2'){ 
          if($sitedetails->in_app_status == '0'){ $pendWith = 'Pending at '.$a; }
          else if($sitedetails->in_app_status == '2'){ $pendWith = 'Pending at Babita Singh'; }
          else if($sitedetails->in_app_status == '3'){ $pendWith = 'Approved'; }
          else if($sitedetails->in_app_status == '4'){ 
          $nameclrin = ftchname($con,$sitedetails->dept_appr_by_in);
          $pendWith = 'Rejected by '.$nameclrin; }
          else if($sitedetails>in_app_status == '5'){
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
        if((isset($fnlapprdt) && $fnlapprdt != '0000-00-00 00:00:00') && (isset($requestdt) && $requestdt !='0000-00-00' )){
              $fnlapprdtt = date('Y-m-d', strtotime($fnlapprdt));
              $origin = new DateTime($fnlapprdtt);
              $target = new DateTime($requestdt);
              $interval = $origin->diff($target);
              $diff1 = $interval->format('%R%a days');
           } else {  $diff1 = '0 days';}
       $output .='<td>'.$diff1.'</td>';
            
        
      if($sitedetails->out_status == '2'){ 
           if($sitedetails->out_app_status == '0'){ $pendWith = 'Pending at '.$a; }
            else if($sitedetails->out_app_status == '2'){ $pendWith = 'Pending at Babita Singh'; }
            else if($sitedetails->out_app_status == '3'){ $pendWith = 'Approved'; }
           else if($sitedetails->out_app_status == '4'){ 
            $nameclrout = ftchname($con,$sitedetails->dept_appr_by_out);
            $pendWith = 'Rejected by '.$nameclrout; 
          }else if($sitedetails>out_app_status == '5'){ 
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
}else{}

//changes end here 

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
      $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
    }
    else
    {
      $previous_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Previous</a>
      </li>
      ';
    }
    $next_id = $page_array[$count] + 1;
    if($next_id >= $total_links)
    {
      $next_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Next</a>
      </li>
        ';
    }
    else
    {
      $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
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

$response["tbl"] = $output;

//If any page you don't want to show pagination
if($pageName == "PTI Apprv"){$response["pgHtml"] = '';}
else{$response["pgHtml"] = $output1;}
echo json_encode($response);
?>