<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
?>

<?php
    if (session_id() == ""){
        session_start(); 
        }
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $tabValue = $_POST['tabValue'];
    $tab_ID = $_POST['tab_ID'];
    // echo "$tabValue";exit;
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
    } 
    else if(isset($_SESSION['pgNum'])){

    if($_POST['start']==0){
        $start = 0;
    }else{
    $start = (($_SESSION['pgNum'] - 1) * $limit);
    $page = $_SESSION['pgNum'];
    }
    
    }
    else{
    $start = 0;
    }

    $response = array();
    $query = $_POST['query'];
    $pageName = $_POST['pageName'];

    $_SESSION['maxRow']=$limit;
    $_SESSION['pgNum']=$page;

    //$filter_query = $query . ' LIMIT '.$start.', '.$limit.'';
    $filter_query = $query;
    // echo $filter_query;
    // exit();

    $statement = mysqli_query($con, $query);
    //$statement->execute(); 
    $total_data = mysqli_num_rows($statement);

    //$statement = mysqli_query($con, $filter_query);
    //$statement->execute();

    //$total_filter_data = mysqli_num_rows($statement);

    $output ="";
    $output1 ="";
    
    if ($pageName == "proc_details") { 
        $url = 'asset/asset_panel/procurement_new/procurement_list.php';
        $menuid = getMenuById($con, $url); // provide menu id

        if ($total_data > 0) {
        $i = $start + 1;
            while ($fetch = mysqli_fetch_object($statement)) {
                
                $id = $fetch->xid;
                $query1 = mysqli_query($con, "SELECT x.id,x.req_by,y.fullname,y.id FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id");
                $fetch_name = mysqli_fetch_object($query1);
                $fetch_id = $fetch_name->id;
                $req_by = getAllemployeedetails($con,$fetch_id);
                
                $id = $fetch->xid;
                $query = mysqli_query($con, "SELECT x.id,x.last_id,x.req_for,y.fullname,y.id FROM aset_pr_to x, mstr_emp y WHERE x.last_id = '$id' AND x.req_for = y.id");
                $fetch_name = mysqli_fetch_object($query);
                $fetch_id = $fetch_name->id;
                $req_for = getAllemployeedetails($con,$fetch_id);

                $id = $fetch->xid;
                $qry = "SELECT x.id,x.aset_name,x.last_id, y.name, z.pr_id, z.amount FROM aset_pr_detail as x 
                        LEFT JOIN aset_item_creation as y ON x.aset_name = y.id 
                        LEFT JOIN aset_pr_req_to as z ON x.last_id = z.pr_id 
                        WHERE z.pr_id = '$id' GROUP BY x.id";
                $query2 = mysqli_query($con, $qry);
                $j = 1;
                $item = '';

                while ($ftch_dtl = mysqli_fetch_object($query2)) {
                    $item .= '<b>' . $j++ . '.</b> ' . $ftch_dtl->name . '<br>';
                }

                $create = date('d-m-Y H:i:s A', strtotime($fetch->created_on));
                $id = $fetch->xid;
                $query = mysqli_query($con,"SELECT x.* FROM aset_pr x WHERE x.id = '$id' AND x.status = 1 ORDER BY x.id DESC LIMIT 1");
                $fetch_position = mysqli_fetch_object( $query);


                $query = mysqli_query($con,"SELECT x.id,x.pr_id,x.req_to,x.date,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");
                $fetch_position = mysqli_fetch_object( $query);
                    if($fetch->xstatus == 1){
                    $date = date('d-m-Y',strtotime($fetch_position->date));
                    }else{
                        $date = '';
                    }
                $sessionid = $_SESSION['ERP_SESS_ID'];
                $aset_pr_no = $fetch->aset_pr_no;
                $prj_name = $fetch->pname;
                $sub_prjname = $fetch->spname;
                $location = $fetch->godown;
                $stage_no= $fetch->xstage;
                $stat = $fetch->xstatus;
                $prj_id = $fetch->project;
                $subproj_id = $fetch->sub_prj;
                $created_by= $fetch->xreqby;
                $dept_id= getdeptid($con,$created_by);
                $request_amount = $fetch->amount;
                $rec_id = $fetch->xid;
                $orgn_id = $fetch->organization_id;
                $table = "aset_pr_req_to";  /// history table
                $fieldname = "pr_id"; // parent id column name in details table
                $refid = $fetch->xid; // parent id of main table
                $getfield  = "stage_remark"; /// status remark
                $refcolmn  = "status";  ///// history table status colunm name
                $dtlsapprovercol = "req_to";  //// approver id colunm name in history table
                $hstg_nm = "stage_no";
                $approver_array = array();

                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subproj_id, $dept_id, $request_amount, $created_by, $table, $fieldname, $rec_id, $refcolmn, $hstg_nm, $dtlsapprovercol, $orgn_id);
                // print_r($employeeid);exit();
                //  echo "ss : ".$menuid.'---'.$stage_no.'---'.$stat.'---'.$prj_id.'---'.$subproj_id.'---'.$dept_id.'---'.$request_amount.'---'.$created_by.'---'.$table.'---'.$fieldname.'---'.$hstg_nm.'---'.$dtlsapprovercol.'---'.$orgn_id; exit();

                $approver_array[] = $employeeid;

                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                
                ///// For Status
                    if ($stat == 1) { 
                    // Fetch the latest approver from aset_pr_req_to history table for this PR record
                        $upfetch = mysqli_fetch_object(mysqli_query($con,"SELECT m.fullname FROM aset_pr_req_to h LEFT JOIN mstr_emp m ON h.req_to = m.id WHERE h.pr_id = '$refid' AND h.status = '1' ORDER BY h.id DESC LIMIT 1"));

                        if ($upfetch && !empty($upfetch->fullname)) {
                            $data = "Approved By $upfetch->fullname";
                        } else {
                            $data = "Approved by other"; // fallback if no match
                        }

                    } else {
                        $data = ($stat == 0 || $stat == 2)
                            ? payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subproj_id, $dept_id, $request_amount, $created_by, $table, $fieldname, $dtlsapprovercol, $refcolmn, $refid, $refid, $hstg_nm, $orgn_id)
                            : statuswithother($con, $table, $fieldname, $rec_id, $stat, $dtlsapprovercol, $refcolmn);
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

                        $colors = isset($ColorOptions[$stat]) ? $ColorOptions[$stat] : $default;
        
                        $st_style = $colors['style'];
                        $stg_cl = $colors['stage'];

                        if ($tab_ID == 0){
                            $approver_values = explode(',', $approver_array[0]);
                          //  print_r($approver_values); exit;
                            if (in_array($sessionid, $approver_values) ) {
                                $all_prj_arr[] = array(
                                "slno"=>$i,
                                "asset_pr_no"=>$aset_pr_no,
                                "created_on"=>$create, 
                                "request_by"=>$req_by,
                                "request_for"=>$req_for,
                                "item"=>$item,
                                "prj_name"=>$prj_name,
                                "sub_prj_name"=>$sub_prjname,
                                "location"=> $location,
                                "status"=>'<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
                                "apprv_status"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                                "approved_date"=> $date,
                                "action_html_all" => '
                                                ' . (in_array($stat, ["0","3"]) ? '
                                                    <a href="procurement_edit.php?id=' . $refid . '">
                                                        <button type="button" class="btn btn-warning btn-xs mb-1 mr-1">
                                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                                        </button>
                                                    </a>
                                                ' : '') . '

                                                <a href="procurement_view.php?id=' . $refid . '">
                                                    <button type="button" class="btn btn-success btn-xs mb-1">
                                                        <i class="fa-solid fa-eye"></i> View
                                                    </button>
                                                </a>
                                            ',

                                );
                                $i++;
                            }
                        }else {
                            $all_prj_arr[] = array(
                            "slno"=>$i,
                            "asset_pr_no"=>$aset_pr_no,
                            "created_on"=>$create, 
                            "request_by"=>$req_by,
                            "request_for"=>$req_for,
                            "item"=>$item,
                            "prj_name"=>$prj_name,
                            "sub_prj_name"=>$sub_prjname,
                            "location"=> $location,
                            "status"=>'<span class="badgepending" style="'.$st_style.'">'.$status.'</span>',
                            "apprv_status"=>'<span style="'.$stg_cl .'"><b>' . $data . '</b></span>',
                            "approved_date"=> $date,
                            "action_html_all" => '
                                                ' . (in_array($stat, ["0","3"]) ? '
                                                    <a href="procurement_edit.php?id=' . $refid . '">
                                                        <button type="button" class="btn btn-warning btn-xs mb-1 mr-1">
                                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                                        </button>
                                                    </a>
                                                ' : '') . '

                                                <a href="procurement_view.php?id=' . $refid . '">
                                                    <button type="button" class="btn btn-success btn-xs mb-1">
                                                        <i class="fa-solid fa-eye"></i> View
                                                    </button>
                                                </a>
                                            ',

                            );
                            $i++;
                        }
                }
            }

                    $ke = $sl = 0;
                    $end = $limit * $page;
                    if($total_data > 0){
                        foreach ($all_prj_arr as $key => $value) {
                        $sl++;  
                        if($ke>=$start && $ke<$end){
                            $output .='<tr class="text-center">
                                        <td>'.$sl.'</td>
                                        <td>'.$value['asset_pr_no'].'</td>
                                        <td>'.$value['created_on'].'</td>
                                        <td>'.$value['request_by'].'</td>
                                        <td>'.$value['request_for'].'</td>
                                        <td>'.$value['item'].'</td>
                                        <td>'.$value['prj_name'].'</td>
                                        <td>'.$value['sub_prj_name'].'</td>
                                        <td>'.$value['location'].'</td>
                                        <td>'.$value['status'].'</td>                      
                                        <td >'.$value['apprv_status'].'</td> 
                                        <td >'.$value['approved_date'].'</td>               
                                        <td class="side">'.$value['action_html_all'].'</td>
                                    </tr>';
                        }
                        $ke++;
                        }
                        if($sl==0){
                        $output .='<tr><td colspan="15" style="color:red;"><center>No record found</center></td></tr>';
                        } 
                    }else{
                        $output .='<tr><td colspan="15" style="color:red;"><center>No record found</center></td></tr>';
                    }
                                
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