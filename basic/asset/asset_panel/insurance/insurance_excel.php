<?php 
$filename = "Insurance list.csv";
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

//$filename = "Maintenance_list.csv";

$file = fopen($filename,"w");
$lineData = array("Slno","Asset No","Item","Serial No","Name","Insurance company","Insurance No.","Renew Date","valid upto","Status","app status","Pending With");
 fputcsv($file,$lineData);
if(isset($_GET['intValue'])) {
   // echo "<pre>"; print_r($_GET); exit;
    $tabId  = $_GET['intValue'];
    $fromdate = $_GET['fromDate'];
    $todate = $_GET['toDate'];
    $assno = $_GET['assno'];
    $item = $_GET['itemname'];
    $serial = $_GET['serial_no'];
    $name = $_GET['name'];
    $insco = $_GET['insco'];
    $status = $_GET['status'];
    $appstatus = $_GET['appstatus'];
    $query = $_GET["query"];
    $search_input_all = $_GET['search_input_all'];
    $formattedDate = date('Y-m-d');
    $sortby =  " GROUP BY a.name_id ORDER BY y.auto_serial DESC";
    $table = '';
    $wherecon="";

    
    if ($_GET["assno"] == '') {
    $wherecon .="";
   }else{
    $wherecon .=" AND y.auto_serial = '".$_GET["assno"]."' ";
   }
   if ($_GET["itemname"] == '') {
    $wherecon .="";
   }
   else{
    $wherecon .=" AND y.id = '".$_GET["itemname"]."' ";
   }
   if ($_GET["serial_no"] == '') {
    $wherecon .="";
   }
   else{
    $wherecon .=" AND y.id = '".$_GET["serial_no"]."' ";
   }
   if ($_GET["name"] == '') {
    $wherecon .="";
   }
   else{
    $wherecon .=" AND x.assaign_to = '".$_GET["name"]."' ";
   }
   if ($_GET["insco"] == '') {
    $wherecon .="";
   }
   else{
    $wherecon .=" AND z.ins_comp = '".$_GET["insco"]."' ";
   }
   if (($_GET["appstatus"] !='') && $_GET["appstatus"] != 0) {
        $wherecon .= " AND a.appr_status = '" . $_GET["appstatus"] . "' AND a.fltr_status = '" . $_GET["appstatus"] . "'";
    }

    if (($_GET["appstatus"] != '') && $_GET["appstatus"] == 0) {
        $wherecon .= " AND a.appr_status = '" . $_GET["appstatus"] . "' AND a.fltr_status = '2'";
    }

   if ($_GET["status"] != '1') {
        $wherecon .="";
    } else{
        $wherecon .= " AND DATE(z.poc_valid) > '".$formattedDate."' ";
    }

    if ($_GET["status"] != '2') {
        $wherecon .="";
    } else{
        $wherecon .= " AND DATE(z.poc_valid) < '".$formattedDate."' ";
    }
    
    if ($_GET["fromDate"] && $_GET["toDate"]) {
        $fdate = str_replace('/', '-', $_GET["fromDate"]);
        $tdate = str_replace('/', '-', $_GET["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .=" AND date(z.ins_valid) BETWEEN '$date1' AND '$date2'";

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
            $query .= " AND (y.auto_serial LIKE '%" . $search_input_all . "%' OR y.description LIKE '%" . $search_input_all . "%' OR y.serial_no LIKE '%" . $search_input_all . "%' OR z.ins_comp LIKE '%" . $search_input_all . "%')";
        }
    }

    $query.= $wherecon;
    $query.=$sortby;
    $result =mysqli_query($con,$query);

  $total_results = mysqli_num_rows($result);
  if($total_results == 0) {
    $Error_message="NO RECORDS FOUND.";
  }   
$i=1; 
while($fetch=mysqli_fetch_object($result)) {
  //echo "<pre>";print_r($fetch); exit;
    if($tabId == '0') {
        // $slno =  $i;
        // $qryy = mysqli_query($con,"SELECT x.*,y.*,y.id as yid,z.* FROM aset_stock_assaignment x,aset_stock_entry y,aset_stock_entry_vechile z  WHERE x.asset_no = y.auto_serial AND y.id = z.name_id AND x.status = '1' AND z.name_id = $fetch->name_id");
         
        // $qry = mysqli_fetch_object($qryy);
        
        $auto_serial = $fetch->auto_serial;
        $description = $fetch->description;
        $serial_no = $fetch->serial_no;
        $ins_comp = $fetch->ins_comp;
        
        $url       = 'asset/asset_panel/insurance/insurance_list.php';
        $menuid    = getMenuById($con, $url); // provide menu id
        $stage_no=$fetch->astage;
        $stat = $fetch->astatus;
        $createddate = $fetch->acreated;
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
        $stage_no  = $fetch->astage;
        $stat      = $fetch->astatus;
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
            $startdate = $fetch->valid_date;
            $today = date('Y-m-d');
             $new_date = date('Y-m-d ', strtotime($startdate.' - 30 days'));
            if ($today >= $new_date ) {
                $valid_upto = $fetch->valid_date; 
            }else{
                $valid_upto = $fetch->valid_date;  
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

            $renew_dt = date('d-m-y ',strtotime($fetch->date));  
            $ins_no = $fetch->ins_no;

    $lineData = array($slno,$auto_serial,$description,$serial_no,$name,$ins_comp,$ins_no,$renew_dt,$valid_upto,$status,$status1,$data);
  
fputcsv($file,$lineData);
$i++;
}
}
else if($tabId == 10){
        $slno =  $i;
       $qry = mysqli_query($con,"SELECT * FROM aset_update_ins WHERE name_id = $fetch->yid ORDER BY id DESC LIMIT 1");
       $qry1 = mysqli_fetch_object($qry);

        $auto_serial = $fetch->auto_serial;
        $description = $fetch->description;
        $serial_no = $fetch->serial_no;
        $ins_comp = $fetch->ins_comp;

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
                $valid_upto = $startdate; 
            }else{
                $valid_upto = $startdate;  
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

            $renew_dt = date('d-m-y ',strtotime($qry1->date));  
            $ins_no = $qry1->ins_no;

    $lineData = array($slno,$auto_serial,$description,$serial_no,$name,$ins_comp,$ins_no,$renew_dt,$valid_upto,$status,$status1,$data);
  
fputcsv($file,$lineData);
$i++;
}
else{
    $slno =  $i;
    // $qry = mysqli_query($con,"SELECT * FROM aset_update_ins WHERE name_id = $fetch->yid AND appr_status = $tabId ORDER BY id DESC LIMIT 1");

    //     // echo "SELECT * FROM aset_update_ins WHERE name_id = $fetch->yid";exit;
    //     $qry1 = mysqli_fetch_object($qry);

        $auto_serial = $fetch->auto_serial;
        $description = $fetch->description;
        $serial_no = $fetch->serial_no;
        $ins_comp = $fetch->ins_comp;

        $empid     = $fetch->updated_by;
        $deptid    = getdeptid($con, $empid);
        $stage_no  = $fetch->astage;
        $stat      = $fetch->astatus;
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
            $startdate = $fetch->valid_date;
            $today = date('Y-m-d');
             $new_date = date('Y-m-d ', strtotime($startdate.' - 30 days'));
            if ($today >= $new_date ) {
                $valid_upto = $fetch->valid_date; 
            }else{
                $valid_upto = $fetch->valid_date;  
            }

            $date = $qry1->valid_date;
            $today = date('Y-m-d');
            if ($today > $date) 
            {
                $status = "Inactive";
                $status1 = '';
                $data = ''; 
            }
            else
            {
                $status = "Active"; 
            }
            $lineData = array($slno,$auto_serial,$description,$serial_no,$name,$ins_comp,$valid_upto,$status,$status1,$data);
  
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