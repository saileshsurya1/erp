<?php 
$filename = "Godown List.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv");
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php'); 
?>
 <?php
 if (isset($_GET['tabValue'])){
    $tabId = $_GET["tabValue"];
    $query = $_GET["query"];
    $search_input_all = $_GET['search_input_all'];
    $sortby =  " ORDER BY x.`id` DESC";
    $wherecon = "";
   if ($_GET["godown"] == '') {
    $wherecon .="";
   }else{
    $wherecon .=" AND x.id = '".$_GET["godown"]."' ";
   }
   if ($_GET["godowntype"] == '') {
    $wherecon .="";
   }else{
    $wherecon .=" AND x.godown_type = '".$_GET["godowntype"]."' ";
   }
   if ($_GET["godowncategory"] == '') {
    $wherecon .="";
   }else{
    $wherecon .=" AND x.godown_category = '".$_GET["godowncategory"]."' ";
   }
    if ($_GET["godownincharge"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND x.godown_incharge = '".$_GET["godownincharge"]."' ";
    }
    if ($_GET["godownmanager"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND x.godown_mngr = '".$_GET["godownmanager"]."' ";
    }
    if ($_GET["godownkeeper"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND x.godown_keeper = '".$_GET["godownkeeper"]."' ";
   
    }if ($_GET["createby"] == '') {
        $wherecon .= "";
    }else {
        $wherecon .=" AND x.created_by = '".$_GET["createby"]."' ";
    }
    if ($_GET["status"] == '') {
        $wherecon .= "";
    }else {
        $wherecon .=" AND x.status = '".$_GET["status"]."' ";
    }
    
    if ($_GET["fromDate"] && $_GET["toDate"]) {
        $fdate = str_replace('/', '-', $_GET["fromDate"]);
        $tdate = str_replace('/', '-', $_GET["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .="  AND DATE(x.created_on) BETWEEN '$date1' AND '$date2' ";
        //echo "$wherecon";exit;
    }

    if ($search_input_all != '') {
            $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
            $is_date = false;
            foreach ($possible_formats as $format) {
                $date = DateTime::createFromFormat($format, $search_input_all);
                if ($date !== false && !array_sum($date::getLastErrors())) {
                    $search_input_all1 = $date->format('Y-m-d');
                    $query .= " AND DATE(x.created_on) = '" . $search_input_all1 . "'";
                    $is_date = true;
                    // break;
                }
            }
            if (!$is_date) {
                $query .= " AND (x.inventory_name LIKE '%" . $search_input_all . "%' || a.fullname LIKE '%" . $search_input_all . "%' || b.fullname LIKE '%" . $search_input_all . "%' || c.fullname LIKE '%" . $search_input_all . "%' || y.fullname LIKE '%" . $search_input_all . "%' || z.mstr_type_name LIKE '%" . $search_input_all . "%')";


            }
        }


$query.= $wherecon;
$query.=$sortby;
$result =mysqli_query($con,$query);
     //echo "$query";exit;

    $filename = "Godown List.csv";

$file = fopen($filename,"w");
$lineData = array("sl no.","Godown Name","Godown Type","Godown Category","Godown Incharge","Manager","Storekeeper","Created By","Created On","status","Pending with");
    fputcsv($file,$lineData);

            $sl=1;
            $created_by = $_SESSION['ERP_SESS_ID'];
        $i = 1;
        while($fetch = mysqli_fetch_object($result)){ 
            $id = $fetch->xid;
            $query1 = mysqli_query($con, "SELECT x.*,y.fullname FROM prj_inventory x, mstr_emp y WHERE x.id = '$id' AND x.godown_incharge = y.id");
            $fetch_name = mysqli_fetch_object($query1);
            $godown_in = $fetch_name->fullname;

            $id = $fetch->xid;
            $query = mysqli_query($con, "SELECT x.*,y.fullname FROM prj_inventory x, mstr_emp y WHERE x.id = '$id' AND x.godown_mngr = y.id");

            $fetch_name = mysqli_fetch_object($query);
            $godown_man = $fetch_name->fullname;

            $id = $fetch->xid;
            $query = mysqli_query($con, "SELECT x.*,y.fullname FROM prj_inventory x, mstr_emp y WHERE x.id = '$id' AND x.godown_keeper = y.id");

            $fetch_name = mysqli_fetch_object($query);
            $godown_keep = $fetch_name->fullname;
            $godown_category = '';

            if($fetch->godown_category == '1'){
                $godown_category = "Primary";
            }else if($fetch->godown_category == '2'){
                $godown_category = "Sub Godown";
            }

            if($tabId == '0') {
            $url = 'master/manage_godown/pendinggodown.php';
            $menuid = getMenuById($con,$url);
            $stage_no=$fetch->stage;
            $stat = $fetch->status;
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
                $slno = $i;
                $inventory_name = $fetch->inventory_name;
                // $godown_type=$fetch->godown_type;
                // if($godown_type!=0){
                //     $master_type_dtls_sql=mysqli_query($con,"SELECT id,mstr_type_name FROM master_type_dtls WHERE id='$godown_type'");
                //     $mstr_type_dtls_num=mysqli_num_rows($master_type_dtls_sql);
                //     if($mstr_type_dtls_num>0){
                //         $mstr_type_dtls_row=mysqli_fetch_object($master_type_dtls_sql);
                //         $godown = $mstr_type_dtls_row->mstr_type_name;
                //     } 
                // }else{
                //     $godown =  "EPC";
                // } 
                $qry = mysqli_query($con,"SELECT parent_name,mstr_type_name FROM master_type_dtls WHERE id=$fetch->godown_type AND parent_name='master-godowntype'");
                $qry1 = mysqli_fetch_object($qry);
                $godown =  $qry1->mstr_type_name; 
              
                $godown_in =$godown_in;
                $godown_man = $godown_man;
                $godown_keep = $godown_keep;
                $created  = $fetch->created;
                $created_on  = $fetch->created_on;

                $empid     = $fetch->created_by;
                $deptid    = getdeptid($con, $empid);
                $stage_no  = $fetch->stage;
                $stat      = $fetch->status;
                $request_amount = "";
                $url       = 'master/manage_godown/pendinggodown.php';
                $menuid    = getMenuById($con, $url); // provide menu id
                $table     = "prj_inventory_histry"; // details table name
                $fieldname = "inventory_id"; // parent id column name in details table
                $refid     = $fetch->xid; // parent id of main table
                $getfield_id = 'approved_by'; // History table approve by 
                $refcolmn  = "app_status";
                $tblid = 'id';
                $stage_nm = "stage_no"; //History table Stage name
                $getfield  = "stage_remark"; // to fetch approved by id from details table
                $maintable = "prj_inventory";
                $maintable_status = "status";
                $maintable_stage = "stage";
                $org_id = $fetch->orgn_name;
                $group_id_name = "group_id";
                $prj_id = $fetch->prj_name;
                $sub_prj_id = $fetch->sub_prj_name;

                $where = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                $group_id = getDbResult($con, 'group_id', $table, $where);

                if ($stat == '0') {
                    $status = 'Raised';
                } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);  
                }

                if ($stat == 0 || $stat == 2 ) {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $sub_prj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $refcolmn, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $group_id, $maintable, $maintable_status, $maintable_stage);
                }else {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);

                }

                //   $stage_no  = $fetch->stage;
                //   $stat      = $fetch->status;
                //   $url       = 'master/manage_godown/pendinggodown.php';
                //   $menuid    = getMenuById($con,$url);// provide menu id
                //   $table     = "prj_inventory_histry";//details table name
                //   $fieldname = "inventory_id";// parent id coulmn name in details table
                //   $refid     = $fetch->xid;//parent id of main table
                //   $refcolmn  = "app_status";
                //   $getfield  ="stage_remark";//to fetch approved by id from details table
                //   if ($stat == '0') {
                //   $status = 'Request Raised';
                //   $color = 'color:Orange';
                //  } else {
                //      $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                //      $color = 'color:green';
                //   }
                  
                //  $empid = $fetch->created_by; 
                //  $url = "master/manage_godown/pendinggodown.php";
                //  $menuid = getMenuById($con, $url);
                //  $deptid = getdeptid($con, $empid);
                //  $stage_no = $fetch->stage;
                //  $stat = $fetch->status; 
                //  //echo "<pre>";print_r($fetch);

                //  if ($stat == 0 || $stat == 2) {
                //      $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                //      $color = 'color:Red';
                // } else {
                //      $data = statuswithother($con, 'prj_inventory_histry', 'inventory_id', $fetch->xid, $stat, 'approved_by');
                //      $color = 'color:Green';
                // } 

                $lineData = array($slno,$inventory_name,$godown,$godown_category,$godown_in,$godown_man,$godown_keep,$created,$created_on,$status,$data);
                fputcsv($file,$lineData);
                    $i++;
                }
                }
                else{
                $slno = $i;
                $inventory_name = $fetch->inventory_name;
               
                $qry = mysqli_query($con,"SELECT parent_name,mstr_type_name FROM master_type_dtls WHERE id=$fetch->godown_type AND parent_name='master-godowntype'");
                $qry1 = mysqli_fetch_object($qry);
                $godown =  $qry1->mstr_type_name;

                $godown_in =$godown_in;
                $godown_man = $godown_man;
                $godown_keep = $godown_keep;
                $created  = $fetch->created;
                $created_on  = $fetch->created_on;

                $empid     = $fetch->created_by;
                $deptid    = getdeptid($con, $empid);
                $stage_no  = $fetch->stage;
                $stat      = $fetch->status;
                $request_amount = "";
                $url       = 'master/manage_godown/pendinggodown.php';
                $menuid    = getMenuById($con, $url); // provide menu id
                $table     = "prj_inventory_histry"; // details table name
                $fieldname = "inventory_id"; // parent id column name in details table
                $refid     = $fetch->xid; // parent id of main table
                $getfield_id = 'approved_by'; // History table approve by 
                $refcolmn  = "app_status";
                $tblid = 'id';
                $stage_nm = "stage_no"; //History table Stage name
                $getfield  = "stage_remark"; // to fetch approved by id from details table
                $maintable = "prj_inventory";
                $maintable_status = "status";
                $maintable_stage = "stage";
                $org_id = $fetch->orgn_name;
                $group_id_name = "group_id";
                $prj_id = $fetch->prj_name;
                $sub_prj_id = $fetch->sub_prj_name;

                $where = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                $group_id = getDbResult($con, 'group_id', $table, $where);

                if ($stat == '0') {
                    $status = 'Raised';
                } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);  
                }

                if ($stat == 0 || $stat == 2 ) {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $sub_prj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $refcolmn, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $group_id, $maintable, $maintable_status, $maintable_stage);
                }else {
                    $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);

                }

                //   $stage_no  = $fetch->stage;
                //   $stat      = $fetch->status;
                //   $url       = 'master/manage_godown/pendinggodown.php';
                //   $menuid    = getMenuById($con,$url);// provide menu id
                //   $table     = "prj_inventory_histry";//details table name
                //   $fieldname = "inventory_id";// parent id coulmn name in details table
                //   $refid     = $fetch->xid;//parent id of main table
                //   $refcolmn  = "app_status";
                //   $getfield  ="stage_remark";//to fetch approved by id from details table
                //   if ($stat == '0') {
                //   $status = 'Request Raised';
                //   $color = 'color:Orange';
                //  } else {
                //      $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                //      $color = 'color:green';
                //   }
                  
                //  $empid = $fetch->created_by; 
                //  $url = "master/manage_godown/pendinggodown.php";
                //  $menuid = getMenuById($con, $url);
                //  $deptid = getdeptid($con, $empid);
                //  $stage_no = $fetch->stage;
                //  $stat = $fetch->status; 
                //  //echo "<pre>";print_r($fetch);

                //  if ($stat == 0 || $stat == 2) {
                //      $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                //      $color = 'color:Red';
                // } else {
                //      $data = statuswithother($con, 'prj_inventory_histry', 'inventory_id', $fetch->xid, $stat, 'approved_by');
                //      $color = 'color:Green';
                // } 

                $lineData = array($slno,$inventory_name,$godown,$godown_category,$godown_in,$godown_man,$godown_keep,$created,$created_on,$status,$data);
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