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
 // echo "$tab_ID";exit;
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

//From here changes start as per requirment

//item

 if ($pageName == "insurance_dtls") { 
    if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {

        

        if($tab_ID == 0){

        $qryy = mysqli_query($con,"SELECT x.*,y.*,y.id as yid,z.* FROM aset_stock_assaignment x,aset_stock_entry y,aset_stock_entry_vechile z  WHERE x.asset_no = y.auto_serial AND y.id = z.name_id AND x.status = '1' AND z.name_id = $fetch->name_id");
         
        $qry = mysqli_fetch_object($qryy);

        $url       = 'asset/asset_panel/insurance/insurance_list.php';
        $menuid    = getMenuById($con, $url); // provide menu id
        $stage_no=$fetch->stage;
        $stat = $fetch->appr_status;
        $createddate = $fetch->created_on;
        $created_by=$fetch->updated_by;
        $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");

        $getapproval=mysqli_fetch_object($approval_sqry);
        $parent_id = $getapproval->id;
        $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
        $stage_number = mysqli_num_rows($approval_sqrydtls1);

        if($stage_number==0){
            $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
            $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
            $dtls_emp_type = $getapproval_final->emp_type;
        }else{
            $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");

            $getapproval_emp=mysqli_fetch_object($approval_emp);
            $dtls_emp_type = $getapproval_emp->emp_type;
        }
        $dept_id=getdeptid($con,$created_by);
        $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);

        $appr_arr=explode(",",$approvar);
        $emp_id = $_SESSION['ERP_SESS_ID'];
        if(in_array($emp_id,$appr_arr)){
        
        $empid     = $fetch->updated_by;
        $deptid    = getdeptid($con, $empid);
        $stage_no  = $fetch->stage;
        $stat      = $fetch->appr_status;
        $url       = 'asset/asset_panel/insurance/insurance_list.php';
        $menuid    = getMenuById($con, $url); // provide menu id
        $table     = "aset_update_ins_msg"; // details table name
        $fieldname = "ins_id"; // parent id column name in details table
        $refid     = $fetch->aid; // parent id of main table
        $refcolmn  = "app_status";
        $getfield  = "stage_remark"; // to fetch approved by id from details table

        if ($stat == '0') {
            $status1 = 'Raised';
        } else {
            $status1 = getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn);  
        }

        if ($stat == 0 || $stat == 2 ) {
             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid);
        }else {
            $data = statuswithother($con, 'aset_update_ins_msg', 'ins_id', $fetch->aid, $stat, 'approved_by');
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

            $assaign = $qry->auto_serial;
            $queryan = mysqli_query($con,"SELECT x.*,y.fullname  from aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to = y.id AND x.asset_no = '$assaign' AND x.status = '1' ORDER BY x.id DESC LIMIT 1");
            $fetch_name = mysqli_fetch_object($queryan);
            if(mysqli_num_rows($queryan)>0 )
            {
                $name = $fetch_name->fullname;
            }
            else
            {
                $name = "Not assaigned";
            }

            $valid_upto = '';
            $startdate = date('d-m-Y', strtotime($fetch->valid_date));
            $today = date('Y-m-d');
             $new_date = date('Y-m-d ', strtotime($startdate.' - 30 days'));
            if ($today >= $new_date ) {
                $valid_upto = '<span style="color:#FF0000;">'.$startdate.'</span>'; 
            }else{
                $valid_upto = '<span style="color:#228B22;">'.$startdate.'</span>';  
            }


            $date = $fetch->valid_date;
            $today = date('Y-m-d');
            if ($today > $date) 
            {
                $status = "Inactive"; 
            }
            else
            {
                $status = "Active"; 
            }


        $arr_asset_all[] = array(
            "auto_serial" => $qry->auto_serial,  
            "desc" => $qry->description,  
            "serial_no" => $qry->serial_no, 
            "description" => $name,
            "company" => $qry->ins_comp,  
            "valid" => $valid_upto,
            "status" => $status,
            "status_all" => '<span class= "badgereview" style="'.$st_style.'"><b>'.$status1.'</b></span>',
            "data_all" => '<span style="'.$stg_cl.'"><b>'.$data.'</b></span>',
            "action_html_all" => '<a href="insurance_view.php?id=' . $qry->yid . '&a_id='.$fetch->aid.'">
                <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>',
        );
    }
}else if($tab_ID == 10){

        $qry = mysqli_query($con,"SELECT * FROM aset_update_ins WHERE name_id = $fetch->yid ORDER BY id DESC LIMIT 1");
        $qry1 = mysqli_fetch_object($qry);

        $empid     = $qry1->updated_by;
        $deptid    = getdeptid($con, $empid);
        $stage_no  = $qry1->stage;
        $stat      = $qry1->appr_status;
        $url       = 'asset/asset_panel/insurance/insurance_list.php';
        $menuid    = getMenuById($con, $url); // provide menu id
        $table     = "aset_update_ins_msg"; // details table name
        $fieldname = "ins_id"; // parent id column name in details table
        $refid     = $qry1->id; // parent id of main table

        $refcolmn  = "app_status";
        $getfield  = "stage_remark"; // to fetch approved by id from details table

        if ($stat == '0') {
            $status1 = 'Raised';
        } else if($stat == '1' && $qry1->created_on == 0000-00-00){
            $status1 = 'Approved';  
        } else{
             $status1 = getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
        }

        if ($stat == 0 || $stat == 2 ) {
             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid);
        }else if($stat == '1' && $qry1->created_on == 0000-00-00){
            $data = '';  
        }else {
            $data = statuswithother($con, 'aset_update_ins_msg', 'ins_id', $qry1->id, $stat, 'approved_by');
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

            $assaign = $fetch->auto_serial;
            $queryan = mysqli_query($con,"SELECT x.*,y.fullname  from aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to = y.id AND x.asset_no = '$assaign' AND x.status = '1' ORDER BY x.id DESC LIMIT 1");
            $fetch_name = mysqli_fetch_object($queryan);
            if(mysqli_num_rows($queryan)>0 )
            {
                $name = $fetch_name->fullname;
            }
            else
            {
                $name = "Not assaigned";
            }

            $valid_upto = '';
            $startdate = date('d-m-Y', strtotime($fetch->ins_valid));
            $today = date('Y-m-d');
             $new_date = date('Y-m-d ', strtotime($startdate.' - 30 days'));
            if ($today >= $new_date ) {
                $valid_upto = '<span style="color:#FF0000;">'.$startdate.'</span>'; 
            }else{
                $valid_upto = '<span style="color:#228B22;">'.$startdate.'</span>';  
            }

            $date = $fetch->ins_valid;
            $today = date('Y-m-d');
            
            if ($today > $date) 
            {
                $status = "Inactive";
            }
            else
            {
                $status = "Active"; 
            }

        $action_edit_all = ''; // Initialize the variable
        $action_renew_all = '';

        $assign = mysqli_query($con,"SELECT a.item_name,a.auto_serial,b.asset_no,b.assaign_to FROM aset_stock_entry a,aset_stock_assaignment b WHERE a.auto_serial = b.asset_no AND a.item_name = 15 ");
        $assin = mysqli_fetch_object($assign);
        // $app_status = $fetch->xstatus;
        // $sessionid = $_SESSION['ERP_SESS_ID'];
        // if ($app_status == '0' || $app_status == '3' && $fetch->xreqby == $sessionid) { 
        //     $action_edit_all = '<a href="insurance_edit.php?id='. $fetch->xid .'">  <button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
        // }
        if ($tab_ID == 10 && $sessionid == 55) { 
            $action_html_all = '<a href="insurance_dtls_view.php?id=' . $fetch->yid . '&a_id='.$qry1->id.'">
                <button type="button" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button></a>';
                $action_renew_all = '<a href="insurance_renew.php?id=' . $fetch->yid . '&a_id='.$qry1->id.'">
                <button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-rotate"></i> Renew</button></a>';
        }if($tab_ID == 1 || $tab_ID == 6 || $tab_ID == 3){
           $action_html_all = '<a href="insurance_dtls_view.php?id=' . $fetch->yid . '&a_id='.$qry1->id.'">
                <button type="button" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button></a>'; 
        }if($tab_ID == 3 || $tab_ID == 4){
           $action_html_all = '<a href="insurance_view.php?id=' . $fetch->yid . '&a_id='.$qry1->id.'">
                <button type="button" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button></a>'; 
        }if($tab_ID == 3){
           $action_html_all = '<a href="insurance_view.php?id=' . $fetch->yid . '&a_id='.$qry1->id.'">
                <button type="button" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button></a>'; 
                $action_edit_all = '<a href="insurance_edit.php?id=' . $fetch->yid . '&a_id='.$qry1->id.'">  <button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
        }
                
        if ($tab_ID == 10 && $sessionid == $_SESSION['ERP_SESS_ID']) { 
            $action_html_all = '<a href="insurance_dtls_view.php?id=' . $fetch->yid . '&a_id='.$qry1->id.'">
                <button type="button" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button></a>';
        }

            $create = date('d-m-Y', strtotime($fetch->xdate));

        $arr_asset_all[] = array(
            "auto_serial" => $fetch->auto_serial,  
            "desc" => $fetch->description,  
            "serial_no" => $fetch->serial_no, 
            "description" => $name,
            "company" => $fetch->ins_comp,  
            "valid" => $valid_upto,
            "status" => $status,
            "status_all" => '<span class= "badgereview" style="'.$st_style.'"><b>'.$status1.'</b></span>',
            "data_all" => '<span style="'.$stg_cl.'"><b>'.$data.'</b></span>',
            "action_html_all" => $action_html_all,
            "action_edit_all" => $action_edit_all,
            "action_renew_all" => $action_renew_all,
        );
    }
else{
    $qry = mysqli_query($con,"SELECT * FROM aset_update_ins WHERE name_id = $fetch->yid AND appr_status = $tab_ID ORDER BY id DESC LIMIT 1");
        // echo "SELECT * FROM aset_update_ins WHERE name_id = $fetch->yid";exit;
        $qry1 = mysqli_fetch_object($qry);

        $empid     = $qry1->updated_by;
        $deptid    = getdeptid($con, $empid);
        $stage_no  = $qry1->stage;
        $stat      = $qry1->appr_status;
        $url       = 'asset/asset_panel/insurance/insurance_list.php';
        $menuid    = getMenuById($con, $url); // provide menu id
        $table     = "aset_update_ins_msg"; // details table name
        $fieldname = "ins_id"; // parent id column name in details table
        $refid     = $qry1->id; // parent id of main table

        $refcolmn  = "app_status";
        $getfield  = "stage_remark"; // to fetch approved by id from details table

        if ($stat == '0') {
            $status1 = 'Raised';
        } else {
            $status1 = getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn);  
        }

        if ($stat == 0 || $stat == 2 ) {
             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid);
        }else {
            $data = statuswithother($con, 'aset_update_ins_msg', 'ins_id', $qry1->id, $stat, 'approved_by');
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

            $assaign = $fetch->auto_serial;
            $queryan = mysqli_query($con,"SELECT x.*,y.fullname  from aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to = y.id AND x.asset_no = '$assaign' AND x.status = '1' ORDER BY x.id DESC LIMIT 1");
            $fetch_name = mysqli_fetch_object($queryan);
            if(mysqli_num_rows($queryan)>0 )
            {
                $name = $fetch_name->fullname;
            }
            else
            {
                $name = "Not assaigned";
            }

            $valid_upto = '';
            $startdate = date('d-m-Y', strtotime($fetch->ins_valid));
            $today = date('Y-m-d');
             $new_date = date('Y-m-d ', strtotime($startdate.' - 30 days'));
            if ($today >= $new_date ) {
                $valid_upto = '<span style="color:#FF0000;">'.$startdate.'</span>'; 
            }else{
                $valid_upto = '<span style="color:#228B22;">'.$startdate.'</span>';  
            }

            $date = $qry1->valid_date;
            $today = date('Y-m-d');
            if ($today > $date) 
            {
                $status = "Inactive";
            }
            else
            {
                $status = "Active"; 
            }

        $action_edit_all = ''; // Initialize the variable
        $action_renew_all = '';

        $assign = mysqli_query($con,"SELECT a.item_name,a.auto_serial,b.asset_no,b.assaign_to FROM aset_stock_entry a,aset_stock_assaignment b WHERE a.auto_serial = b.asset_no AND a.item_name = 15 ");
        $assin = mysqli_fetch_object($assign);
        // $app_status = $fetch->xstatus;
        // $sessionid = $_SESSION['ERP_SESS_ID'];
        // if ($app_status == '0' || $app_status == '3' && $fetch->xreqby == $sessionid) { 
        //     $action_edit_all = '<a href="insurance_edit.php?id='. $fetch->xid .'">  <button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
        // }
        if ($tab_ID == 10 && $sessionid == 55) { 
            $action_html_all = '<a href="insurance_dtls_view.php?id=' . $fetch->yid . '&a_id='.$qry1->id.'">
                <button type="button" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button></a>';
                $action_renew_all = '<a href="insurance_renew.php?id=' . $fetch->yid . '&a_id='.$qry1->id.'">
                <button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-rotate"></i> Renew</button></a>';
        }if($tab_ID == 1 || $tab_ID == 6 || $tab_ID == 3){
           $action_html_all = '<a href="insurance_dtls_view.php?id=' . $fetch->yid . '&a_id='.$qry1->id.'">
                <button type="button" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button></a>'; 
        }if($tab_ID == 3 || $tab_ID == 4){
           $action_html_all = '<a href="insurance_view.php?id=' . $fetch->yid . '&a_id='.$qry1->id.'">
                <button type="button" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button></a>'; 
        }if($tab_ID == 3){
           $action_html_all = '<a href="insurance_view.php?id=' . $fetch->yid . '&a_id='.$qry1->id.'">
                <button type="button" class="btn btn-success btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> View</button></a>'; 
                $action_edit_all = '<a href="insurance_edit.php?id=' . $fetch->yid . '&a_id='.$qry1->id.'">  <button type="button" class="btn btn-openid btn-xs mb-1 mr-1"><i class="fa-solid fa-pen-to-square"></i> Edit</button></a>';
        }

            $create = date('d-m-Y', strtotime($fetch->xdate));

        $arr_asset_all[] = array(
            "auto_serial" => $fetch->auto_serial,  
            "desc" => $fetch->description,  
            "serial_no" => $fetch->serial_no, 
            "description" => $name,
            "company" => $fetch->ins_comp,  
            "valid" => $valid_upto,
            "status" => $status,
            "status_all" => '<span class= "badgereview" style="'.$st_style.'"><b>'.$status1.'</b></span>',
            "data_all" => '<span style="'.$stg_cl.'"><b>'.$data.'</b></span>',
            "action_html_all" => $action_html_all,
            "action_edit_all" => $action_edit_all,
            "action_renew_all" => $action_renew_all,
        );
    }
}

   
    $ke = $sl = 0;
    $end = $limit * $page;
    if ($total_data > 0) {
        foreach ($arr_asset_all as $key => $value) {
            $sl++;
            if($ke>=$start && $ke<$end){
                $output .= '<tr>
                <td>' . $sl . '</td>
                <td>' . $value['auto_serial'] . '</td>
                <td>' . $value['desc'] . '</td>
                <td>' . $value['serial_no'] . '</td>
                <td>' . $value['description'] . '</td>
                <td>' . $value['company'] . '</td>
                <td>' . $value['valid'] . '</td>
                <td>' . $value['status'] . '</td>
                <td>'. $value['status_all'] .'</td>
                <td>'. $value['data_all'] .'</td>
                <td class= side>'.$value['action_html_all'].$value['action_edit_all'] .$value['action_renew_all'] .'</td>
                
                </tr>';
            }
            $ke++;
        }

    }
}
}




  
//changes end here

//$end = $limit * $page;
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
