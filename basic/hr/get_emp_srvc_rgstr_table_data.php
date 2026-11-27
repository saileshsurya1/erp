<?php
require_once('../auth.php');
include_once('../approvalmatrixfunction.php');
?>
<?php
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
$tab = $_POST['tab_ID'];
$_SESSION['maxRow']=$limit;
$_SESSION['pgNum']=$page;

$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);

$output ="";
$output1 ="";

    if ($total_data > 0) {
      $i = $start + 1;
       $sl = 0;
       while ($fetch = mysqli_fetch_object($statement)) {
                $emp_type = $fetch->old_or_new;

                if($emp_type == 'new'){
                  $emp_id = $fetch->ref_id;
                } else{
                  $emp_id = $fetch->sid;
                }

                $emp_name = $fetch->name;
                $emp_DOB = $fetch->date_of_birth;
                $emp_contact_no = $fetch->contact_no;
                $emp_mail_id = $fetch->mail_id;
                $emp_date_of_joining = $fetch->date_of_joining;
                $addnl_lst_wrking_dt = $fetch->addnl_lst_wrking_dt;
                $emp_ctc = $fetch->total_ctc;
                $empcode = $fetch->empcode;

                $result_a = mysqli_query($con,"SELECT jd_no FROM hr_onboarding_cvshortlisting_walkin_merge WHERE id='".$emp_id."'");
                $fetch_a = mysqli_fetch_object($result_a);
                $jd_no = $fetch_a->jd_no;

                $dept_name = $fetch->dept_name;
                $position = $fetch->position;
                $lname = $fetch->lname;
                $uname = $fetch->uname;

            $all_prj_arr[] = array(
              "slno"=>$emp_id,
              "emp_name"=>$emp_name,
              "emp_DOB"=>$emp_DOB,
              "emp_contact_no"=>$emp_contact_no,
              "emp_mail_id"=>$emp_mail_id,
              "emp_date_of_joining"=>$emp_date_of_joining,
              "addnl_lst_wrking_dt"=>$addnl_lst_wrking_dt,
              "emp_ctc"=>$emp_ctc,
              "empcode"=>$empcode,
              "jd_no"=>$jd_no,
              "dept_name"=>$dept_name,
              "position"=>$position,
              "lname"=>$lname,
              "uname"=>$uname,
              "status_all"=>'<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
              "data_all"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
              "action_html_all" => '<a href="viewempsvc_reg.php?id='.$emp_id.'&emp_type='.$emp_type.'" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b><i class="fa-solid fa-eye"></i> VIEW</b></a>'
            );
            $i++;

    }
}
    $ke = $sl = 0;
    $end = $limit * $page;
    if($total_data > 0){
      foreach ($all_prj_arr as $key => $value) {
        $sl++;
        if($ke>=$start && $ke<$end){
          $output .='<tr>
                        <td>'.$sl.'</td>
                        <td>'.$value['emp_name'].'</td>
                        <td>'.$value['emp_DOB'].'</td>
                        <td>'.$value['emp_contact_no'].'</td>
                        <td>'.$value['emp_mail_id'].'</td>
                        <td>'.$value['emp_ctc'].'</td>
                        <td>'.$value['empcode'].'</td>
                        <td>'.$value['jd_no'].'</td>
                        <td>'.$value['dept_name'].'</td>
                        <td>'.$value['position'].'</td>
                        <td>'.$value['lname'].'</td>
                        <td>'.$value['emp_date_of_joining'].'</td>
                        <td>'.$value['addnl_lst_wrking_dt'].'</td>
                        <td style="background-color: #d9edf7;width: 10px;color: #075c87;border: 2px solid #bce8f1;" class="fw-bolder">'.$value['uname'].'</td>
                        <td class="side text-center">'.$value['action_html_all'].'</td>
                    </tr>';
        }
        $ke++;
      }
      if($sl==0){
        $output .= "<tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td><tr>";

      }
    }else{
      $output .= "<tr><td colspan='12' class='text-danger text-center'><b>NO RECORDS FOUND...</b></td><tr>";
    }



//changes end here

$string = "Showing ". $start ." to ". $end ." of ". $sl ." entries";


$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($sl/$limit);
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



