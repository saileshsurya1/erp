<?php 
$filename = "stock_entry_list_all.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv");
require_once('../../../auth.php');
require_once('../../../config.php'); 
include_once('../../../approvalmatrixfunction.php'); 
?>
<?php 
error_reporting(E_ALL);

// $filename = "stock_entry_list.csv";

$file = fopen($filename,"w");
$lineData = array("Slno","Asset No.","Serial No.","Item Name","Godown","Warrenty","Name Of Asset","Category","Sub Category","Date Of Purchase","Supplier","Invoice No.","QTY","Amount","Item Sub Type"," Current Location","Used By", "From Date", "Approval status","Pending with","Status");
 fputcsv($file,$lineData);
if(isset($_GET['intValue'])) {
    $search = $_GET['select_search'];
    $tabId  = $_GET['intValue'];
    $spname = $_GET['spname'];
    $pname = $_GET['pname'];
    $fromdate = $_GET['fromDate'];
    $todate = $_GET['toDate'];
    $query = $_GET["query"];
     $search_input_all = $_GET['search_input_all'];
    $sortby =  " GROUP BY x.auto_serial ORDER BY x.`id` DESC";
          $table = '';
          $wherecon="";

      if ($_GET['pname']) {
          $dop = str_replace('/', '-', $_GET["pname"]);  
          $date1 = date("Y-m-d", strtotime($dop));
          if ($search ==4) {
          $wherecon .=" AND Date(x.date_purchase) = '".$date1."' ";
          }else if($search ==10){
              $wherecon .="AND Date(a.created_on) = '".$date1."' ";
          }
      }
      if ($search ==1) {
       $wherecon .=" AND x.auto_serial = '".$spname."' ";
      }else if($search ==2){
        $wherecon .=" AND x.serial_no = '".$spname."' ";
      }else if($search ==3){
        $wherecon .=" AND x.description = '".$spname."' ";
      }else if($search ==5){
        $wherecon .=" AND x.supplier = '".$spname."' ";
      }else if($search ==6){
        $wherecon .=" AND x.inv_no = '".$spname."' ";
      }else if($search ==7){
        $wherecon .=" AND x.qty = '".$spname."' ";
      }else if($search ==8){
        $wherecon .=" AND a.project_site = '".$spname."' ";
      }else if($search ==9){
        $wherecon .=" AND a.assaign_to = '".$spname."' ";
      }else if($search ==12){
        $wherecon .=" AND a.status = '".$spname."' ";
      }else if($search ==11){
        $wherecon .=" AND y.name = '".$spname."' ";
      }else if($search ==13){
        $wherecon .=" AND x.aset_category= '".$spname."' ";
      }else if($search ==14){
        $wherecon .=" AND x.aset_subcatagory= '".$spname."' ";
      }

      if ($_GET["fromDate"] && $_GET["toDate"]) {
          $fdate = str_replace('/', '-', $_GET["fromDate"]);
          $tdate = str_replace('/', '-', $_GET["toDate"]);  
          $date1 = date("Y-m-d", strtotime($fdate));
          $date2 = date("Y-m-d", strtotime($tdate));
          $wherecon .="  AND date(x.created_on) BETWEEN '$date1' AND '$date2' ";
      }

      if (!empty($search_input_all)) {
      $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
      $is_date = false;
      foreach ($possible_formats as $format) {
          $date = DateTime::createFromFormat($format, $search_input_all);
          if ($date !== false && !array_sum($date->getLastErrors())) {
              $search_input_all1 = $date->format('Y-m-d');
              $query .= " AND DATE(a.created_on) = '" . $search_input_all1 . "'";
              $is_date = true;
              break;
          }
      }
      if (!$is_date) {
          $query .= " AND (x.auto_serial LIKE '%" . $search_input_all . "%'|| x.serial_no LIKE '%" . $search_input_all . "%'|| x.description LIKE '%" . $search_input_all . "%'|| x.supplier LIKE '%" . $search_input_all . "%'||  x.inv_no LIKE '%" . $search_input_all . "%'|| x.qty LIKE '%" . $search_input_all . "%' || x.aset_category LIKE '%" . $search_input_all . "%'|| x.aset_subcatagory LIKE '%" . $search_input_all . "%'|| w.subtypenm LIKE '%" . $search_input_all . "%'|| y.name LIKE '%" . $search_input_all . "%')";
      }
  }


    // if ($search_input_all != '') {
    //         $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
    //         $is_date = false;
    //         foreach ($possible_formats as $format) {
    //             $date = DateTime::createFromFormat($format, $search_input_all);
    //             if ($date !== false && !array_sum($date::getLastErrors())) {
    //                 $search_input_all1 = $date->format('Y-m-d');
    //                 $query .= " AND DATE(a.created_on) = '" . $search_input_all1 . "'";
    //                 $is_date = true;
    //                 // break;
    //             }
    //         }
    //         if (!$is_date) {
    //             $query .= " AND (auto_serial LIKE '%" . $search_input_all . "%' || serial_no LIKE '%" . $search_input_all . "%' || description LIKE '%" . $search_input_all . "%' || aset_category LIKE '%" . $search_input_all . "%' || aset_subcatagory LIKE '%" . $search_input_all . "%' || date_purchase LIKE '%" . $search_input_all . "%' || supplier LIKE '%" . $search_input_all . "%' || inv_no LIKE '%" . $search_input_all . "%' || qty LIKE '%" . $search_input_all . "%' || description LIKE '%" . $search_input_all . "%' || godowo LIKE '%" . $search_input_all . "%' || status LIKE '%" . $search_input_all . "%')";
    //         }
    //     }

    // $query.= $wherecon;
    // $query.=$sortby;
    // $result =mysqli_query($con,$query);

    if($tabId == '10') {
    $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.status as xstatus,x.stage as xstage,x.created_by as xcreated, x.description as xdescription,y.name,a.assaign_to,a.status,a.project_site,y.sub_type,w.id,w.subtypenm,z.id,z.organisation,b.* FROM aset_stock_entry as x LEFT JOIN aset_item_creation as y ON x.item_name = y.id LEFT JOIN aset_stock_assaignment as a ON x.auto_serial = a.asset_no LEFT JOIN fin_grouping_subtype as w ON y.sub_type = w.id LEFT JOIN prj_organisation as z ON x.organisation=z.id LEFT JOIN vw_aset_stock_assaignment as b ON x.auto_serial = b.asset_no WHERE x.asset_type = 'User' AND x.item_name=y.id $wherecon GROUP BY x.auto_serial ORDER BY x.id DESC");
    
    } else if($tabId == '11') {
    $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.status as xstatus,x.stage as xstage,x.created_by as xcreated, x.description as xdescription,y.name,a.assaign_to,a.status,a.project_site,y.sub_type,w.id,w.subtypenm,z.id,z.organisation FROM aset_stock_entry as x LEFT JOIN aset_item_creation as y ON x.item_name = y.id LEFT JOIN aset_stock_assaignment as a ON x.auto_serial = a.asset_no LEFT JOIN fin_grouping_subtype as w ON y.sub_type = w.id LEFT JOIN prj_organisation as z ON x.organisation=z.id WHERE x.asset_type = 'Admin' $wherecon GROUP BY x.auto_serial ORDER BY x.id DESC");
    }else if($tabId == '0') {
    $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.status as xstatus,x.stage as xstage,x.created_by as xcreated, x.description as xdescription,y.name,a.assaign_to,a.status,a.project_site,y.sub_type,w.id,w.subtypenm,z.id,z.organisation FROM aset_stock_entry as x LEFT JOIN aset_item_creation as y ON x.item_name = y.id LEFT JOIN aset_stock_assaignment as a ON x.auto_serial = a.asset_no LEFT JOIN fin_grouping_subtype as w ON y.sub_type = w.id LEFT JOIN prj_organisation as z ON x.organisation=z.id WHERE(x.status= '0' OR x.status= '2') $wherecon GROUP BY x.auto_serial ORDER BY x.id DESC");
    } else {
    $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.status as xstatus,x.stage as xstage,x.created_by as xcreated, x.description as xdescription,y.name,a.assaign_to,a.status,a.project_site,y.sub_type,w.id,w.subtypenm,z.id,z.organisation FROM aset_stock_entry as x LEFT JOIN aset_item_creation as y ON x.item_name = y.id LEFT JOIN aset_stock_assaignment as a ON x.auto_serial = a.asset_no LEFT JOIN fin_grouping_subtype as w ON y.sub_type = w.id LEFT JOIN prj_organisation as z ON x.organisation=z.id WHERE x.status = '$tabId' $wherecon GROUP BY x.auto_serial ORDER BY x.id DESC");
    }
    
$i=1; 
while($fetch=mysqli_fetch_object($result)) {
  if($tabId == 0){
      $url = 'asset/asset_panel/stock_entry/stock_list_appr.php';
        $menuid = getMenuById($con,$url);
        $stage_no=$fetch->xstage;

       $stat = $fetch->xstatus;

       $createddate = $fetch->created_on;

       $created_by=$fetch->xcreated;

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
  $asset_no = $fetch->auto_serial;
  $serial_no = $fetch->serial_no;
  $asset_name = $fetch->description;
  $godowo = $fetch->godowo;
  $warrenty = $fetch->warrenty;
  $name = $fetch->name;
  if( $fetch->aset_category != '') {
    $category = $fetch->aset_category;
  } else {
    $category = "";
  }
  if($fetch->aset_subcatagory != '') {
    $subcategory = $fetch->aset_subcatagory;
  } else {
  $subcategory = "";
  }
  $date_purchase = $fetch->date_purchase;
  $supplier = $fetch->supplier;
  $invoice = $fetch->inv_no;
  $qty = $fetch->qty;
  $godown = $fetch->godowo;
  $amount = $fetch->amount;
  
  $serial = $fetch->auto_serial;
  $name = $fetch->item_name;
  $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = '$name' AND x.item_name = y.id ORDER BY y.id DESC LIMIT 1") ;
  
  while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
    $item_type = $fetch_ass_data->name;
  }
  // $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
  // if(mysqli_num_rows($ass_data) > 0) {
  //   while($fetch_ass_data = mysqli_fetch_object($ass_data)) {               
  //     $current = $fetch_ass_data->project_site;
  //     $name = $fetch_ass_data->fullname; 
  //     $date =  $fetch_ass_data->assaign_dt;
  //     $lineData = array($slno,$asset_no,$serial_no,$asset_name,$category,$subcategory,$date_purchase,$supplier,$invoice,$qty,$item_type,$current,$name,$date,"","","assigned");
  //   } 
  //   //fputcsv($file,$lineData);
  // } else {
 $stage_no  = $fetch->xstage;
 $stat      = $fetch->xstatus;
 $url       = 'asset/asset_panel/stock_entry/stock_list_appr.php';
 $menuid    = getMenuById($con,$url);// provide menu id
 $table     = "asset_stock_entry_msg_dtls";//details table name
 $fieldname = "stock_entry_id";// parent id coulmn name in details table
 $refid     = $fetch->xid;//parent id of main table
 $refcolmn  = "app_status";
 $getfield  ="stage_remark";//to fetch approved by id from details table
 if ($stat == '0') {
 $status = 'Request Raised';
 $color = 'color:Orange';
 } else {
    $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
    $color = 'color:green';
 } 

 $empid    = $fetch->created_by; 
 $url      = "asset/asset_panel/stock_entry/stock_list_appr.php";
 $menuid   = getMenuById($con, $url);
 $deptid   = getdeptid($con, $empid);
 $stage_no = $fetch->xstage;
 $stat     = $fetch->xstatus; 
 if ($stat == 0 || $stat == 2) {
     $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
     $color = 'color:Red';
 } else {
     $data = statuswithother($con, 'asset_stock_entry_msg_dtls', 'stock_entry_id', $fetch->xid, $stat, 'approved_by');
     $color = 'color:Green';
 }              
    $lineData = array($slno,$asset_no,$serial_no,$name,$godowo,$warrenty,$asset_name,$category,$subcategory,$date_purchase,$supplier,$invoice,$qty,$amount,$item_type,$godown,"","","$status","$data","Not assigned");
  
fputcsv($file,$lineData);
$i++;
}
}else{
$slno =  $i;
  $asset_no = $fetch->auto_serial;
  $serial_no = $fetch->serial_no;
  $asset_name = $fetch->description;
  $godowo = $fetch->godowo;
  $warrenty = $fetch->warrenty;
  $name = $fetch->name;
  if( $fetch->aset_category != '') {
    $category = $fetch->aset_category;
  } else {
    $category = "";
  }
  if($fetch->aset_subcatagory != '') {
    $subcategory = $fetch->aset_subcatagory;
  } else {
  $subcategory = "";
  }
  $date_purchase = $fetch->date_purchase;
  $supplier = $fetch->supplier;
  $invoice = $fetch->inv_no;
  $qty = $fetch->qty;
  $godown = $fetch->godowo;

  $amount = $fetch->amount;
 
  $serial = $fetch->auto_serial;
  $name = $fetch->item_name;
  $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = '$name' AND x.item_name = y.id ORDER BY y.id DESC LIMIT 1") ;
  
  while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
    $item_type = $fetch_ass_data->name;
  }
  // $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
  // if(mysqli_num_rows($ass_data) > 0) {
  //   while($fetch_ass_data = mysqli_fetch_object($ass_data)) {               
  //     $current = $fetch_ass_data->project_site;
  //     $name = $fetch_ass_data->fullname; 
  //     $date =  $fetch_ass_data->assaign_dt;
  //     $lineData = array($slno,$asset_no,$serial_no,$asset_name,$category,$subcategory,$date_purchase,$supplier,$invoice,$qty,$item_type,$current,$name,$date,"","","assigned");
  //   } 
  //   //fputcsv($file,$lineData);
  // } else {
 $stage_no  = $fetch->xstage;
 $stat      = $fetch->xstatus;
 $url       = 'asset/asset_panel/stock_entry/stock_list_appr.php';
 $menuid    = getMenuById($con,$url);// provide menu id
 $table     = "asset_stock_entry_msg_dtls";//details table name
 $fieldname = "stock_entry_id";// parent id coulmn name in details table
 $refid     = $fetch->xid;//parent id of main table
 $refcolmn  = "app_status";
 $getfield  ="stage_remark";//to fetch approved by id from details table
 if ($stat == '0') {
 $status = 'Request Raised';
 $color = 'color:Orange';
 } else {
    $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
    $color = 'color:green';
 } 

 $empid    = $fetch->xcreated; 
 $url      = "asset/asset_panel/stock_entry/stock_list_appr.php";
 $menuid   = getMenuById($con, $url);
 $deptid   = getdeptid($con, $empid);
 $stage_no = $fetch->xstage;
 $stat     = $fetch->xstatus; 
 if ($stat == 0 || $stat == 2) {
     $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
     $color = 'color:Red';
 } else {
     $data = statuswithother($con, 'asset_stock_entry_msg_dtls', 'stock_entry_id', $fetch->xid, $stat, 'approved_by');
     $color = 'color:Green';
 }     


 $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
  if(mysqli_num_rows($ass_data) > 0) {
    while($fetch_ass_data = mysqli_fetch_object($ass_data)) {               
      $current = $fetch_ass_data->project_site;
      $name = $fetch_ass_data->fullname; 
      $date =  $fetch_ass_data->assaign_dt;
      $lineData = array($slno,$asset_no,$serial_no,$name,$godowo,$warrenty,$asset_name,$category,$subcategory,$date_purchase,$supplier,$invoice,$qty,$amount,$item_type,$current,"$name","$date","$status","$data","assigned");
    }
  }else{   

    $lineData = array($slno,$asset_no,$serial_no,$name,$godowo,$warrenty,$asset_name,$category,$subcategory,$date_purchase,$supplier,$invoice,$qty,$amount,$item_type,$godown,"","","$status","$data","Not assigned");
  }
  
fputcsv($file,$lineData);
$i++;
}
}
}
fclose($file); 
 readfile($filename);
 // deleting file
 unlink($filename);
 exit();
?>