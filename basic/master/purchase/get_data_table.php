<?php 
require_once('../../config.php');
function createTreeView1($parent, $menu, $unserialize_mnu, $con) {
    $html = ""; 
    if (isset($menu['parents'][$parent])){
        foreach ($menu['parents'][$parent] as $itemId){
            $html.= '<tr>';
            if (isset($menu['parents'][$itemId])) {                
                //$index10 = array_search($menu['items'][$itemId]->id, array_column($unserialize_mnu, 'mnuID')); 
            }
            else
            {  
                $index7 = array_search($itemId, array_column($unserialize_mnu, 'mnuID'));                
               if ($index7>-1) {                    
                    $html.= '<td>'.createOptionView($itemId, $con).'</td>';                    
                } 
              }
            if (isset($menu['parents'][$itemId])) {
                $html.= createTreeView1($itemId, $menu, $unserialize_mnu,$con);
                $html.= '</tr>';
            }
           $i++; 
        }
    }    
    return $html;
}
function createTreeView4($parent, $menu, $unserialize_mnu,$con) {
    $html = "";
    if (isset($menu['parents'][$parent])) {
        foreach ($menu['parents'][$parent] as $itemId) {
            $html.= '<tr>';
            if (isset($menu['parents'][$itemId])) {                
                //$index10 = array_search($menu['items'][$itemId]->id, array_column($unserialize_mnu, 'mnuID')); 
            }
            else
            {                
                $index16 = array_search($itemId, array_column($unserialize_mnu, 'mnuID'));                
                if ($index16>-1) {                    
                    $html.= '<td>'.createOptionView($itemId, $con).'</td>';                    
                }                
            }
            if (isset($menu['parents'][$itemId])) {
                $html.= createTreeView4($itemId, $menu, $unserialize_mnu,$con);  
                $html.= '</tr>';

            }
            
           
        }
    }   
    return $html;
}
function createOptionView($menu, $con)
         {                         
                     $query = mysqli_query($con, "SELECT * FROM `master_menu` WHERE `id`=" . $menu);
                     $sql = mysqli_fetch_object($query);
                     $j = 1;
                     if ($sql->parent_id==0)
                     {
                          $html = $sql->menu_nme.'<span> &nbsp;&gt;&gt;&nbsp; </span>';                         
                     }
                     else
                     {
                         $html = $sql->menu_nme.'<span> &nbsp;&gt;&gt;&nbsp; </span>';         
                     } 

                     if (!$sql->id==0)
                            {  
                            $html1 = createOptionView($sql->parent_id, $con);     
                           $html1 .= $html;
                            }
             return $html1;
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
} else{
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


  $filter_query = $query . ' LIMIT '.$start.', '.$limit.'';




$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);

$filter_statement = mysqli_query($con, $filter_query);


//$statement->execute();


$output ="";
$output1 ="";

//From here changes start as per requirment
  if($pageName == "mstr_supplier"){    
    
    
      if($total_data > 0) {
        $i = $start + 1;

        while($result = mysqli_fetch_object($filter_statement)) {
            $output .= '<tr>';
            $output .= '<td>'.$i.'</td>';
            $output .= '<td>'.$result->supplier_name.'</td>';
            $output .= '<td>'.$result->contact_person.'</td>';  
            $output .= '<td>'.$result->dsgntn.'</td>';
            $output .= '<td>'.$result->supplier_contact.'</td>
            <td>'.str_replace(",","<br />",$result->supplier_mail).'</td>
            <td>'.$result->sup_tin_no.'</td>
            <td>'.$result->supplier_pan.'</td>';
             
            $output .= '<td>'.$result->fullname.'</td>';
            $output .= '<td>'.date('d/m/Y h:i A',strtotime($result->created_on)).'</td>
            <td class="text-center">' . (!empty($result->login_id) ? $result->login_id : 'Not Available') . '</td>';

            $output .= '<td class="text-center" >

            <a href="vw_supplier.php?id='. $result->id .'" style="text-decoration:none;" class="btn btn-success btn-xs"><i class="fa-solid fa-eye"></i> VIEW</a>
            <a href="add_supplier.php?id='. $result->id .'" style="text-decoration:none;" class="btn btn-warning btn-xs"><i class="fa-solid fa-pencil"></i> EDIT</a>';
            
            if($result->status == 1){
                        if (empty($result->login_id) && empty($result->login_pass)) {
                            $output .= '<a href="update_supplier_login_status.php?id=' . $result->id . '&action=generate" class="btn btn-xs mt-1 mr-3" style="background-color: #ff5722; color: white;"><i class="fa fa-pencil"></i> <b>Generate Login/Password</b></a>';
                        } else if (!empty($result->login_id) && !empty($result->login_pass) && $result->login_stat == '0') {
                            $output .= '<a href="update_supplier_login_status.php?id=' . $result->id . '&action=enable" class="btn btn-primary btn-xs  mt-1 mr-3"><i class="fa fa-pencil"></i> <b>Enable Login</b></a>';
                            $output .= '<a href="update_supplier_login_status.php?id=' . $result->id . '&action=reset" class="btn btn-info btn-xs  mt-1 mr-3"><i class="fa fa-key"></i> <b>Reset Password</b></a>';
                        } else if (!empty($result->login_id) && !empty($result->login_pass) && $result->login_stat == '1') {
                            $output .= '<a href="update_supplier_login_status.php?id=' . $result->id . '&action=disable" class="btn btn-danger btn-xs mt-1 mr-3"><i class="fa fa-pencil"></i> <b>Disable Login</b></a>';
                            $output .= '<a href="update_supplier_login_status.php?id=' . $result->id . '&action=reset" class="btn btn-info btn-xs mt-1 mr-3"><i class="fa fa-key"></i> <b>Reset Password</b></a>';
                        }
                    }
             
            $output .= '</td><td nowrap class="text-center" >';
             $get_data=mysqli_query($con,"SELECT pur_supplier.old_id,prj_supplier.id,prj_supplier.sup_status FROM pur_supplier JOIN prj_supplier WHERE pur_supplier.old_id=prj_supplier.id AND pur_supplier.id='$result->id'");
              $collect_dt=mysqli_fetch_object($get_data);
              $get_status=$collect_dt->sup_status;
              if($result->old_id == '0' && $result->supplier_pan == ""){
                $output .= '<button type="button" class="btn btn-primary btn-xs" data-toggle="modal" data-target="#supplierModal" data-id="' . $result->id . '">Linking with Overseas Supplier</button>';
            }else if($result->old_id == '0'|| $get_status=='6') { 
                        $output .= '<a href="../creditor/add_supplier_new.php?old_id='.$result->id.'" class="btn btn-primary btn-xs" role="button">Unexisting Supplier</a>';
                  } else { 
                        $output .= '<button type="button" class="btn btn-info btn-xs">Existing Supplier</button>';

                  }
             $output .= '</td></tr>';
            
            
            $i++;
       
      }
    } 
  } else if($pageName == "mstr_menu"){ 
$session_id = $_REQUEST['empID'];
    $qury_mnu = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");
$res = mysqli_fetch_object($qury_mnu);

$a = $res->mstr_ref_id;
if ($a == 0) {
    $qry1 = mysqli_query($con, "SELECT id,department_id, access_type FROM hr_employee_service_register WHERE emp_name='$session_id'");
    $res1 = mysqli_fetch_object($qry1);
    $dept = $res1->department_id;
    $emp_id = $res1->id;
    $access_type = $res1->access_type;
}
else {
    $qry2 = mysqli_query($con, "SELECT id,department_id, access_type FROM hr_employee_service_register WHERE ref_id='$a'");
    $res2 = mysqli_fetch_object($qry2);
    $dept = $res2->department_id;
    $access_type = $res2->access_type;
    $emp_id = $res2->id;
}
$emplMnu = ':"'.$emp_id.'";';
  $result_mnu = mysqli_query($con, "SELECT `id`, `menu_nme`, `menu_link`, `icon`, `parent_id` FROM `master_menu` WHERE `active_status`='1' AND (`restict_emp` NOT LIKE '%$emplMnu%' /*OR `allow_emp` LIKE '%$emplMnu%'*/) ORDER BY `parent_id`, `position`");
                $menus = array('items' => array(), 'parents' => array());
                while ($fetch = mysqli_fetch_object($result_mnu)) {
                    $menus['items'][$fetch->id] = $fetch;
                    $menus['parents'][$fetch->parent_id][] = $fetch->id;
                } 
                $query6 = mysqli_query($con, "SELECT `mnu_id`,`dept_id`  FROM `master_emp_mnu_access` WHERE `emp_id`=" . $emp_id);
                    if (mysqli_num_rows($query6) > 0) {                         
                        $sql = mysqli_fetch_object($query6);
                        $arr = unserialize($sql->mnu_id);
                        if($arr==''){
                                 $arr = array('');
                              }
                              $query7 = mysqli_query($con, "SELECT `mnu_id` FROM `master_menu_access` WHERE `dept_id`= '0'");
                        $sql7 = mysqli_fetch_object($query7);
                        $arr6 = unserialize($sql7->mnu_id);
                        
        
                        $query10 = mysqli_query($con, "SELECT `mnu_id` FROM `master_menu_access` WHERE `dept_id`=" . $dept . " AND `role`=" . $access_type);
                        $sql10 = mysqli_fetch_object($query10);
                        $arr10 = unserialize($sql10->mnu_id);
                        $arr14 = unserialize($sql->dept_id);
                        if($arr10==''){
                                              $arr10 = array('');
                                          }
                        $arr2 = array();
                        foreach ($arr14 as $key1 => $value1) {
                                  $role1 = $value1['role'];  
                                     foreach ($role1 as $key2 => $value2) {                                                                    
                                      if ($value2['accType'] == 1) { 
                                      $query12 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`=" . $value1['deptID'] . " AND `role`=" . $value2['roleID']);            if(mysqli_num_rows($query12)){ 
                                           $sql12 = mysqli_fetch_object($query12);
                                           $arr15 = unserialize($sql12->mnu_id);
                                           if($arr15==''){
                                              $arr15 = array('');
                                          }
                                           foreach ($arr15 as $key3 => $value3) {                                                
                                            if ($value3['accType'] === 0) { 
                                                unset($arr15[$key3]);                                    
                                            }                                           
                                        } 
                                           $arr2 = array_merge($arr2 , $arr15);                                    
                                      }
                                   }                                
                               } 
                        }
                                
                        $arr14 = unserialize($sql->dept_id);
                        if($arr10==''){
                                              $arr10 = array('');
                                          }  
                               if($arr14==''){
                                 $result = array_merge($arr, $arr6, $arr10);
                               } else{
                                 $result = array_merge($arr, $arr6, $arr10, $arr2);
                               }                               
                               foreach ($result as $key => $value) {
                                if ($value['accType'] === 0) {
                                    unset($result[$key]);                                    
                                }                               
                            } 
                        $output = createTreeView4(0, $menus, $result, $con);
                        
                        // Add numbering
    $counter = 1;
    $output_with_numbers = '';
    $rows = explode('<tr>', $output);
    foreach ($rows as $row) {
        if (trim($row) != '' && strpos($row, '<td>') !== false) {
            $output_with_numbers .= '<tr><td>' . $counter . '</td>' . $row;
            $counter++;
        } else {
            $output_with_numbers .= '<tr>' . $row;
        }
    }
    $output = $output_with_numbers;
                    }
                    else {
                        $query = mysqli_query($con, "SELECT `mnu_id` FROM `master_menu_access` WHERE `dept_id`= '$dept' AND `role` = '$access_type'");
                        $sql = mysqli_fetch_object($query);
                        $arr = unserialize($sql->mnu_id);                        
                        if($arr==''){
                                              $arr = array('');
                                          } 
                        $query6 = mysqli_query($con, "SELECT `mnu_id` FROM `master_menu_access` WHERE `dept_id`= '0'");
                        $sql6 = mysqli_fetch_object($query6);
                        $arr6 = unserialize($sql6->mnu_id);                        
                        $result = array_merge($arr, $arr6);
                              foreach ($result as $key => $value) {
                                if ($value['accType'] === 0) {
                                    unset($result[$key]);                                    
                                }                               
                            }                            
                        $output = createTreeView1(0, $menus, $result, $con);
                        // Add numbering
    $counter = 1;
    $output_with_numbers = '';
    $rows = explode('<tr>', $output);
    foreach ($rows as $row) {
        if (trim($row) != '' && strpos($row, '<td>') !== false) {
            $output_with_numbers .= '<tr><td>' . $counter . '</td>' . $row;
            $counter++;
        } else {
            $output_with_numbers .= '<tr>' . $row;
        }
    }
    $output = $output_with_numbers;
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