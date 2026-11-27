<?php 
$filename = "procurement_list.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv");
require_once('../../auth.php');
require_once('../../config.php'); 
include_once('../../approvalmatrixfunction.php'); 
?>
<?php 
error_reporting(E_ALL);

// $filename = "stock_entry_list.csv";

$file = fopen($filename,"w");
$lineData = array("Slno","Asset PR No","creation Date","Req By","Req For","Item Details","Cost Center","Location","Status","Pending With","approvaldate");
 fputcsv($file,$lineData);
if(isset($_GET['intValue'])) {
    //echo "<pre>"; print_r($_GET); exit;
    $search = $_GET['select_search'];
    $tabId  = $_GET['intValue'];
    $spname = $_GET['spname'];
    $pname = $_GET['pname'];
    $fromdate = $_GET['fromDate'];
    $todate = $_GET['toDate'];
    $query = $_GET["query"];
     $search_input_all = $_GET['search_input_all'];
     $sortby =  " GROUP BY x.aset_pr_no ORDER BY x.id DESC";
    $table = '';
    $wherecon="";

    if ($_GET['pname']) {
        $dop = str_replace('/', '-', $_GET["pname"]);  
        $date1 = date("Y-m-d", strtotime($dop));
        if ($search ==4) {
        $wherecon .="AND date(x.created_on) = '".$date1."'";
        }
    }
    if ($search ==1) {
     $wherecon .=" AND x.aset_pr_no = '".$spname."' ";
    }else if($search ==9){
      $wherecon .=" AND z.id = '".$spname."' ";
    }else if($search ==8){
      $wherecon .=" AND v.id = '".$spname."' ";
    }else if($search ==7){
      $wherecon .=" AND x.godown = '".$spname."' ";
    }else if($search ==2){
      $wherecon .=" AND x.status= '".$spname."' ";
    }else if($search == 3){
      $wherecon .=" AND w.name= '".$spname."' ";
    }else if($search == 10){
        $wherecon .=" AND a.req_for= '".$spname."' ";
    }   
    
    if ($_GET["fromDate"] && $_GET["toDate"]) {
        $fdate = str_replace('/', '-', $_GET["fromDate"]);
        $tdate = str_replace('/', '-', $_GET["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .=" AND date(x.created_on) BETWEEN '$date1' AND '$date2'";

    }

    if ($search_input_all != '') {
    $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
    $is_date = false;
    foreach ($possible_formats as $format) {
        $date = DateTime::createFromFormat($format, $search_input_all);
        if ($date !== false && !array_sum($date::getLastErrors())) {
            $search_input_all1 = $date->format('Y-m-d');
            $query .= " AND DATE(a.created_on) = '" . $search_input_all1 . "'";
            $is_date = true;
            break;
        }
    }
    if (!$is_date) {
        $query .= " AND (x.`aset_pr_no` LIKE '%" . $search_input_all . "%'||  x.`created_on` LIKE '%" . $search_input_all . "%'||  z.`fullname` LIKE '%" . $search_input_all . "%'||  a.`req_for` LIKE '%" . $search_input_all . "%'||  w.`name` LIKE '%" . $search_input_all . "%'|| v.`pname` LIKE '%" . $search_input_all . "%' || x.`godown` LIKE '%" . $search_input_all . "%'|| x.`status` LIKE '%" . $search_input_all . "%'|| x.`created_on` LIKE '%" . $search_input_all . "%')";
    }
}
    $query.= $wherecon;
    $query.=$sortby;
    $result =mysqli_query($con,$query);

    // if($tabId == '10') {
    // $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' $wherecon ORDER BY id DESC");
    // //echo "SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' $wherecon ORDER BY id DESC";exit;
    // } else if($tabId == '11') {
    // $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'Admin' $wherecon ORDER BY id DESC");
    // }else if($tabId == '0') {
    // $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'Admin' $wherecon AND (status= '0' OR status= '2') ORDER BY id DESC");
    // } else {
    // $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `status` = '$tabId' $wherecon ORDER BY id DESC");
    // }
    
$i=1; 
while($fetch=mysqli_fetch_object($result)) {
  if($tabId == 0){
      $url = 'asset/asset_panel/procurement_list.php';
            $menuid = getMenuById($con,$url);
            $stage_no=$fetch->xstage;
            $stat = $fetch->xstatus;
            $createddate = $fetch->created_on;
            $created_by=$fetch->created_by;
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
  
  $slno =  $i;
  $aset_pr_no = $fetch->aset_pr_no;
  $created_on = $fetch->created_on;

  $id=$fetch->xid;
  $query1 = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id");
  $fetch_name = mysqli_fetch_object( $query1);
  $req_by = $fetch_name->fullname;

  $id=$fetch->xid;
  $query1 = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr_to x, mstr_emp y WHERE x.last_id = '$id' AND x.req_for = y.id");
  $fetch_name = mysqli_fetch_object( $query1);
  $req_for = $fetch_name->fullname;

  $pname = $fetch->pname;
  $godown = $fetch->godown;

  
 $stage_no  = $fetch->stage_no;
  $stat      = $fetch->xstatus;
  $url       = 'asset/asset_panel/procurement_list.php';
  $menuid    = getMenuById($con,$url);// provide menu id
  $table     = "aset_pr_req_to";//details table name
  $fieldname = "pr_id";// parent id coulmn name in details table
  $refid     = $fetch->xid;//parent id of main table
  $refcolmn  = "status";
  $getfield  ="stage_remark";//to fetch approved by id from details table
  if ($stat == '0') {
  $status = 'Request Raised';
  $color = 'color:Orange';
 } else {
     $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
     $color = 'color:green';
  } 

 $empid = $fetch->created_by; 
 $url = "asset/asset_panel/procurement_list.php";
 $menuid = getMenuById($con, $url);
 $deptid = getdeptid($con, $empid);
 $stage_no = $fetch->stage_no;
 $stat = $fetch->xstatus; 
 if ($stat == 0 || $stat == 2) {
     $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
     $color = 'color:Red';
} else {
     $data = statuswithother($con, 'aset_pr_req_to', 'pr_id', $fetch->xid, $stat, 'req_to');
     $color = 'color:Green';
}   

$id = $fetch->xid;
$query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");

$fetch_position = mysqli_fetch_object( $query); 
$date = $fetch_position->date;       

$id = $fetch->xid;
$qry = "SELECT x.*, y.name, z.pr_id, z.amount FROM aset_pr_detail as x LEFT JOIN aset_item_creation as y on x.aset_name = y.id LEFT JOIN aset_pr_req_to as z on x.last_id=z.pr_id WHERE z.pr_id = '$id' GROUP BY x.id DESC";
$query2 = mysqli_query($con, $qry);
$j = 1;
while ($ftch_dtl = mysqli_fetch_object($query2)) {
    $x= $j++ . $ftch_dtl->name ;


$lineData = array($slno, $aset_pr_no, $created_on, $req_by,$req_for, $x, $pname, $godown, $status, $data, $date);

  
fputcsv($file,$lineData);
$i++;
}
}
}else{
$slno =  $i;
  $aset_pr_no = $fetch->aset_pr_no;
  $created_on = $fetch->created_on;

  $id=$fetch->xid;
  $query1 = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id");
  $fetch_name = mysqli_fetch_object( $query1);
  $req_by = $fetch_name->fullname;


  $id=$fetch->xid;
  $query1 = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr_to x, mstr_emp y WHERE x.last_id = '$id' AND x.req_for = y.id");
  $fetch_name = mysqli_fetch_object( $query1);
  $req_for = $fetch_name->fullname;

  $pname = $fetch->pname;
  $godown = $fetch->godown;

  
 $stage_no  = $fetch->stage_no;
  $stat      = $fetch->xstatus;
  $url       = 'asset/asset_panel/procurement_list.php';
  $menuid    = getMenuById($con,$url);// provide menu id
  $table     = "aset_pr_req_to";//details table name
  $fieldname = "pr_id";// parent id coulmn name in details table
  $refid     = $fetch->xid;//parent id of main table
  $refcolmn  = "status";
  $getfield  ="stage_remark";//to fetch approved by id from details table
  if ($stat == '0') {
  $status = 'Request Raised';
  $color = 'color:Orange';
 } else {
     $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
     $color = 'color:green';
  } 

 $empid = $fetch->created_by; 
 $url = "asset/asset_panel/procurement_list.php";
 $menuid = getMenuById($con, $url);
 $deptid = getdeptid($con, $empid);
 $stage_no = $fetch->stage_no;
 $stat = $fetch->xstatus; 
 if ($stat == 0 || $stat == 2) {
     $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
     $color = 'color:Red';
} else {
     $data = statuswithother($con, 'aset_pr_req_to', 'pr_id', $fetch->xid, $stat, 'req_to');
     $color = 'color:Green';
}   

$id = $fetch->xid;
$query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");

$fetch_position = mysqli_fetch_object( $query); 
$date = $fetch_position->date;       



// $id = $fetch->xid;
//     $qry = "SELECT x.*, y.name, z.pr_id, z.amount FROM aset_pr_detail as x LEFT JOIN aset_item_creation as y on x.aset_name = y.id LEFT JOIN aset_pr_req_to as z on x.last_id=z.pr_id WHERE z.pr_id = '$id' GROUP BY x.id DESC";
//     $query2 = mysqli_query($con, $qry);
//     $j = 1;
//     while ($ftch_dtl = mysqli_fetch_object($query2)) {
//         $table .= '<b>'.$j++ . '.</b>' . $abc = $ftch_dtl->name . '<br>';
//     }  


//     $lineData = array($slno,$aset_pr_no,$created_on,$fullname, $table,$pname,$godown,$status,$data,$date);




$id = $fetch->xid;
$qry = "SELECT x.*, y.name, z.pr_id, z.amount FROM aset_pr_detail as x LEFT JOIN aset_item_creation as y on x.aset_name = y.id LEFT JOIN aset_pr_req_to as z on x.last_id=z.pr_id WHERE z.pr_id = '$id' GROUP BY x.id DESC";
$query2 = mysqli_query($con, $qry);
$j = 1;
while ($ftch_dtl = mysqli_fetch_object($query2)) {
    $x= $j++ . $ftch_dtl->name ;


$lineData = array($slno, $aset_pr_no, $created_on, $req_by,$req_for, $x, $pname, $godown, $status, $data, $date);

fputcsv($file,$lineData);
$i++;
}
}
}
}
fclose($file); 
 readfile($filename);
 // deleting file
 unlink($filename);
 exit();
?>