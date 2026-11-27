<?php
require_once('../../auth.php');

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
// echo $query;exit;
$pageName = $_POST['action'];
$pgDtls = $_POST['pgDtls'];
$tab = $_POST['tab_ID'];
$_SESSION['maxRow']=$limit;
$_SESSION['pgNum']=$page;

if($pageName == "pending_tab"){
  $filter_query = $query;
}else{

$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
      // echo 'ok'.$filter_query;

}

$statement = mysqli_query($con, $query);
// $statement->execute();
$total_data = mysqli_num_rows($statement);
      // echo 'ok'.$total_data;

$statement = mysqli_query($con, $filter_query);
// $statement->execute();

$total_filter_data = mysqli_num_rows($statement);
$output ="";
$output1 ="";

//From here changes start as per requirment

if($pageName == "all_tab"){
  if($total_data > 0)
  {

    $i = $start + 1;
    while($fetch = mysqli_fetch_object($statement))
    {
      $qry = mysqli_query($con, "SELECT email, contact FROM hr_call_tracking WHERE contact = '" . $fetch->contact . "' AND email = '" . $fetch->email . "'");
      if (mysqli_num_rows($qry) > 1) {
          $cand_type = 'Exist';
      } else {
          $cand_type = 'New';
      }
      $output .= '<tr>
        <td class="slnocol">'.$i.'</td>
        <td class="jrno">'.date('d-m-Y g:i A', strtotime($fetch->created_on)).'</td>
        <td class="jrtitle">'.$fetch->name.'</td>
        <td class="cand_type">'.$cand_type.'</td>
        <td class="deptcol">'.$fetch->jd_no.'</td>
        <td class="categry">'.$fetch->job_title.'</td>
        <td class="expctc">'.$fetch->experience.'</td>
        <td class="exprnce">';
          $lctn_qry = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=".$fetch->location);
          if(mysqli_num_rows($lctn_qry) > 0){
            $lctn_ftch = mysqli_fetch_object($lctn_qry);
            $output .= $lctn_ftch->lname;
          } else {
            $output .= $fetch->location;
          }
        $output .= '</td>
        <td class="exprnce">'.$fetch->contact.'</td>
        <td class="exprnce">'.$fetch->email.'</td>
        <td class="req_by">'.$fetch->fullname.'</td>';
        $sts_qry = mysqli_query($con, "SELECT `followup_status` FROM `hr_call_tracking_followup` WHERE `follow_up_id` = '$fetch->id' ORDER BY id DESC LIMIT 1");
        if(mysqli_num_rows($sts_qry) > 0){
            $sts_ftch = mysqli_fetch_object($sts_qry);
            // echo '<pre>';print_r($sts_ftch);exit();
            $output .= '<td class="flwp_sts">'.$sts_ftch->followup_status.'</td>';
          } else {
            $output .= '<td class="flwp_sts"></td>';
          }
          $output .= '<td class="oprtns side text-center">
          <a href="call_tracking_view.php?id='.$fetch->id.'">
            <button type="button" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> View</button>
          </a>
          <div style="padding-top:2px;">';
          $output .= '</div>
          </td>
        </tr>';
     $i++ ;
    }
  }
  else{
    $output .= "<tr><td colspan='12' class='text-center text-danger'><b>NO RECORDS FOUND...</b></td><tr>";
  }
}

if($pageName == "followup_tab"){
  if($total_data > 0)
  {

    $i = $start + 1;
    while($fetch = mysqli_fetch_object($statement))
    {
      $qry = mysqli_query($con, "SELECT email, contact FROM hr_call_tracking WHERE contact = '" . $fetch->contact . "' AND email = '" . $fetch->email . "'");
      if (mysqli_num_rows($qry) > 1) {
          $cand_type = 'Exist';
      } else {
          $cand_type = 'New';
      }
      $st_style = '';
      $stat = $fetch->followup_status;
      switch ($stat) {
          case 'Shortlisted':
              $st_style .= '--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100';
              break;
          case 'Hold':
              $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
              break;
          case 'Reject':
              $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
              break;
          default:
              $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
      }

      $output .= '<tr>
        <td class="slnocol">'.$i.'</td>
        <td class="jrno">'.date('d-m-Y g:i A', strtotime($fetch->created_on)).'</td>
        <td class="jrtitle">'.$fetch->name.'</td>
        <td class="cand_type">'.$cand_type.'</td>
        <td class="deptcol">'.$fetch->jd_no.'</td>
        <td class="categry">'.$fetch->job_title.'</td>
        <td class="expctc">'.$fetch->experience.'</td>
        <td class="exprnce">';
          $lctn_qry = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=".$fetch->location);
          if(mysqli_num_rows($lctn_qry) > 0){
            $lctn_ftch = mysqli_fetch_object($lctn_qry);
            $output .= $lctn_ftch->lname;
          } else {
            $output .= $fetch->location;
          }
        $output .= '</td>
        <td class="exprnce">'.$fetch->contact.'</td>
        <td class="exprnce">'.$fetch->email.'</td>
        <td class="req_by">'.$fetch->fullname.'</td>';
        $sts_qry = mysqli_query($con, "SELECT `followup_status` FROM `hr_call_tracking_followup` WHERE `follow_up_id` = '$fetch->id' ORDER BY id DESC LIMIT 1");
        if(mysqli_num_rows($sts_qry) > 0){
            $sts_ftch = mysqli_fetch_object($sts_qry);
            $output .= '<td class="flwp_sts">'.$sts_ftch->followup_status.'</td>';
          } else {
            $output .= '<td class="flwp_sts"></td>';
          }
          $output .= '<td class="oprtns side text-center">
          <a href="call_tracking_view.php?id='.$fetch->id.'">
            <button type="button" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> View</button>
          </a>
          <button id="follow_up"'.$fetch->id.' class="btn btn-danger btn-xs" onClick="openfollowupst('.$fetch->id.')"><strong>Follow Up</strong></button>';
        $output .= '</td>
        </tr>
        <tr>
          <td colspan="14" class="p-0">
            <table class="mt-1 table table-striped table-responsive hide" id="showdetailst_'.$fetch->id.'" border="5" bordercolor="darkred">
              <tbody>
                <tr>
                  <td colspan="6">
                      <button id="cmessage_'.$fetch->id.'" class="btn btn-danger btn-xs pull-right border border-white" onClick="closefollowupst('.$fetch->id.')"><strong><i class="fa-solid fa-xmark"></i></strong></button>';
                    if($fetch->is_shortlisted != 'Shortlisted'){
                    $output .= '<form name="follow_up" method="post" >
                      <input type="hidden" id="call_tracking_id_'.$fetch->id.'" name="followup_id" value="'.$fetch->id.'">
                        <div class="col-lg-12">
                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <label for="remark">Remarks</label>
                              <textarea name="follow_msg" id="follow_msg_'.$fetch->id.'" class="form-control" rows="3" required></textarea>
                            </div>
                          </div>
                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <label for="new_follow_date">New Follow Up Date</label>
                                <input type="date" name="new_follow_date" id="new_follow_date_'.$fetch->id.'" placeholder="YYYY-MM-DD" class="form-control" autocomplete="off" placeholder="Follow Up Date" required>
                            </div>
                          </div>


                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <label for="e_status">Status</label>
                                <select name="status" id="status_'.$fetch->id.'" class="form-control required">
                                  <option value="">--Select--</option>
                                  <option value="Shortlisted">Shortlisted</option>
                                  <option value="Hold">Hold</option>
                                  <option value="Reject">Reject</option>
                                  <option value="Processing">Processing</option>
                                </select>
                            </div>
                          </div>
                          <button type="button" name="sbmtenqry" id="sbmtenqry" onClick="storefollowup('.$fetch->id.')" class="btn btn-success mr-2 pull-right" style="margin-top:5px;">Submit</button>
                        </div>
                    </form>';
                    }
                  $output .= '</td>
                </tr>';
                  $qry_chat = mysqli_query($con, "SELECT * FROM `hr_call_tracking_followup` WHERE `follow_up_id` =". $fetch->id." ORDER BY `id` DESC");
                  if(mysqli_num_rows($qry_chat) > 0)
                  {
                    $output .= '<tr class="bg-dark m-2">
                      <th>Sl No</th>
                      <th>Creation Date</th>
                      <th>Remarks</th>
                      <th>Follow Up Date</th>
                      <th>Status</th>
                      </th>
                    </tr>';
                    $p = 1;
                    while($fch_chat = mysqli_fetch_object($qry_chat))
                    {
                      $output .= '<tr>
                      <td>'.$p.'</td>
                      <td>'.date('d-m-Y g:i A', strtotime($fch_chat->created_on)).'</td>
                      <td >'.$fch_chat->remark.'</td>
                      <td>'.date('d-m-Y g:i A', strtotime($fch_chat->new_followup_dt)).'</td>
                      <td>'.$fch_chat->followup_status.'</td>
                      </tr>';
                      $p++;
                    }
                  }
              $output .= '</tbody>
            </table>
          </td>
        </tr>';
     $i++ ;
    }
  }
  else{
    $output .= "<tr><td colspan='12' class='text-center text-danger'><b>NO RECORDS FOUND...</b></td><tr>";
  }
}

if($pageName == "followup_all_tab"){
  if($total_data > 0)
  {

    $i = $start + 1;
    while($fetch = mysqli_fetch_object($statement))
    {
      $qry = mysqli_query($con, "SELECT email, contact FROM hr_call_tracking WHERE contact = '" . $fetch->contact . "' AND email = '" . $fetch->email . "'");
      if (mysqli_num_rows($qry) > 1) {
          $cand_type = 'Exist';
      } else {
          $cand_type = 'New';
      }
      $st_style = '';
      $stat = $fetch->followup_status;
      switch ($stat) {
          case 'Shortlisted':
              $st_style .= '--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;--width100';
              break;
          case 'Hold':
              $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
              break;
          case 'Reject':
              $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
              break;
          default:
              $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
      }

      $output .= '<tr>
        <td class="slnocol">'.$i.'</td>
        <td class="jrno">'.date('d-m-Y g:i A', strtotime($fetch->created_on)).'</td>
        <td class="jrtitle">'.$fetch->name.'</td>
        <td class="cand_type">'.$cand_type.'</td>
        <td class="deptcol">'.$fetch->jd_no.'</td>
        <td class="categry">'.$fetch->job_title.'</td>
        <td class="expctc">'.$fetch->experience.'</td>
        <td class="exprnce">';
          $lctn_qry = mysqli_query($con, "SELECT `lname` FROM hr_location WHERE status='1' AND id=".$fetch->location);
          if(mysqli_num_rows($lctn_qry) > 0){
            $lctn_ftch = mysqli_fetch_object($lctn_qry);
            $output .= $lctn_ftch->lname;
          } else {
            $output .= $fetch->location;
          }
        $output .= '</td>
        <td class="exprnce">'.$fetch->contact.'</td>
        <td class="exprnce">'.$fetch->email.'</td>
        <td class="req_by">'.$fetch->fullname.'</td>';
        $sts_qry = mysqli_query($con, "SELECT `followup_status` FROM `hr_call_tracking_followup` WHERE `follow_up_id` = '$fetch->id' ORDER BY id DESC LIMIT 1");
        if(mysqli_num_rows($sts_qry) > 0){
            $sts_ftch = mysqli_fetch_object($sts_qry);
            $output .= '<td class="flwp_sts">'.$sts_ftch->followup_status.'</td>';
          } else {
            $output .= '<td class="flwp_sts"></td>';
          }
          $output .= '
          <td class="oprtns side text-center">
          <a href="call_tracking_view.php?id='.$fetch->id.'">
            <button type="button" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> View</button>
          </a>';
        $output .= '</td></tr>';
     $i++ ;
    }
  }
  else{
    $output .= "<tr><td colspan='12' class='text-center text-danger'><b>NO RECORDS FOUND...</b></td><tr>";
  }
}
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
if($pageName == "others"){$response["pgHtml"] = '';}
else{$response["pgHtml"] = $output1;}
echo json_encode($response);
?>

