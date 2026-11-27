<?php
  require_once('../auth.php');
  require_once('../config.php');
  include_once('../approvalmatrixfunction.php');
?>
<?php 

    if(session_id() == ""){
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
    $pg_type = $_POST['pg_type'];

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
    if ($pageName == "all_control") { 
      $url = "mng_format_control/all_format_control_list.php?lo_type=pending";
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
        $i = $start + 1;
        $sl = 0;
        while ($fetch = mysqli_fetch_object($statement)) {

          //for data fetching...
          $format_name = $fetch->mstr_type_value;
          $dept_names = $fetch->dept_names; 
          $no_of_version = $fetch->total_count; 
          $version_name = $fetch->version_name; 
          $createdby =$fetch->created_by_name;
          $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_on));
          
          $sessionid = $_SESSION['ERP_SESS_ID'];
          $stat = $fetch->app_status;
          $stage_no = $fetch->stage;
          $dt = $fetch->dt;
          $datefomat = getdateformat($con); //D-M-Y
          $dts = date($datefomat, strtotime($dt));
          $table = "raise_format_control_history";
          $fieldname = "rfc_id";
          $refid = $fetch->id;
          $refcolmn = "app_status";
          $getfield = "stage_remark";
          $empid = $fetch->created_by;
          $deptid = getdeptid($con, $empid);
          $approver_array = array();
          $project_id = $fetch->prj_id;
          $subproj_id = $fetch->sp_id;
          $request_amount ='';
          $hstg_nm = "stage_no";
          $dtlsapprovercol = "approve_by";
           
          $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol);
                       
          $approver_array[] = $employeeid;

          // For status...
            $status = ($stat == '0') 
                ? 'Raised' 
                : getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

          // For stage...
            if ($stat == 1) {
                $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->approve_by'"));
                $data = "Approved By $upfetch->fullname";
            } else {
                $data = ($stat == 0 || $stat == 2)
                    ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm)
                    : statuswithother($con, 'raise_format_control_history', 'rfc_id', $fetch->id, $stat, 'approve_by','app_status');
            }

          // Status and Stage color 
            $ColorOptions = [
              '0' => [
                'style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100',
                'stage' => 'color:#cf8e09'
              ],
              '6' => [
                'style' => '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100',
                'stage' => 'color:#ed063ed6'
              ],
              '3' => [
                'style' => '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100',
                'stage' => 'color:#a74402'
              ],
              '1' => [
                'style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100',
                'stage' => 'color:#419f0f'
              ]
            ];

          // Default values
            $default = [
                'style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100',
                'stage' => 'color:#696cff'
            ];

            $colors = $ColorOptions[$stat] ?? $default;
            $st_style = $colors['style'];
            $stg_cl = $colors['stage'];

            

            $output .= '<tr>
                          <td>' . $i++ . '</td>
                          <td>' . $format_name . '</td>
                          <td>' . $dept_names . '</td>
                          <td>' . $no_of_version . '</td>
                          <td>' . $version_name . '</td>
                          <td>' . $createdby . '</td>
                          <td><span class="badgepending" style="'.$st_style.'">'.$status.'</span></td>
                          <td>' . $created_on . '</td>
                          <td><span style="'.$stg_cl .'"><b>' . $data . '</b></span></td>
                          <td class="side">';

                          if ((($stat == '0' && ($fetch->approve_by == NULL || $fetch->approve_by == '' || $fetch->approve_by ==0)) || $stat == '3') && $empid == $sessionid) {

            $output .= '<a href="add_format_control.php?id='.$fetch->id.'&pg_type='.$pg_type.'">
                            <button type="button" class="btn btn-openid btn-xs mb-1 mr-1">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </button>
                        </a>';
                      } 
            $output .='<a href="view_format_control.php?id='.$fetch->id.'&pg_type='.$pg_type.'">
                          <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button>
                        </a>';
                       
              $output .='</td> 
                    </tr>';
      }
      }else{
            $output .= '<tr><td colspan="15" class="text-center">No record found</td></tr>';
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
if($pageName == "PTI Apprv"){$response["pgHtml"] = '';}
else{$response["pgHtml"] = $output1;}
echo json_encode($response);

?>
