<?php 
$filename = "procurement_list.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv");
require_once('../../../auth.php');
require_once('../../../config.php'); 
include_once('../../../approvalmatrixfunction.php'); 
?>
<?php 
//error_reporting(E_ALL);

$file = fopen($filename,"w");
$lineData = array("Slno","Asset PR No","creation Date","Req By","Req For","Department","Item Details","UOM","QTY","Rate","LPP","Amount","LPP Amount","Specification","Cost Center","Location","project","subproject","purpose","message","Status","Pending With","approval date");
 fputcsv($file,$lineData);
if(isset($_GET['intValue'])) {
    $tabId  = $_GET['intValue'];
    $fromdate = $_GET['fromDate'];
    $todate = $_GET['toDate'];
    $asetpr = $_GET['asetpr'];
    $reqby = $_GET['reqby'];
    $reqfor = $_GET["reqfor"];
    $item = $_GET['item'];
    $costcent = $_GET['costcent'];
    $loc = $_GET["loc"];
    $subprj = $_GET['subprj'];
    $status = $_GET["status"];
    $query = $_GET["query"];
    $search_input_all = $_GET['search_input_all'];
    $sortby =  " GROUP BY x.aset_pr_no ORDER BY x.`id` DESC";
    $table = '';
    $wherecon="";

    if ($_GET["asetpr"] == '') {
    $wherecon .="";
   }else{
    $wherecon .=" AND x.aset_pr_no = '".$_GET["asetpr"]."' ";
   }
    if ($_GET["reqby"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND x.req_by = '".$_GET["reqby"]."' ";
    }
    if ($_GET["reqfor"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND a.req_for = '".$_GET["reqfor"]."' ";
    }
    if ($_GET["item"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND w.id = '".$_GET["item"]."' ";
   
    }
    if ($_GET["costcent"] == '') {
        $wherecon .= "";
    }else {
        $wherecon .=" AND v.id = '".$_GET["costcent"]."' ";
    }
    if ($_GET["loc"] == '') {
        $wherecon .= "";
    }else {
        $wherecon .=" AND x.godown = '".$_GET["loc"]."' ";
    }
    
    if ($_GET["subprj"] == '') {
        $wherecon .= "";
    }else {
        $wherecon .=" AND d.id = '".$_GET["subprj"]."' ";
    }
    if ($_GET["status"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND x.status = '".$_GET["status"]."' ";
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
        $query .= " AND (
    x.`aset_pr_no` LIKE '%" . $search_input_all . "%' || 
    x.`created_on` LIKE '%" . $search_input_all . "%' || 
    z.`fullname` LIKE '%" . $search_input_all . "%' || 
    w.`name` LIKE '%" . $search_input_all . "%' || 
    b.`spname` LIKE '%" . $search_input_all . "%' || 
    x.`godown` LIKE '%" . $search_input_all . "%' || 
    x.`status` LIKE '%" . $search_input_all . "%' || 
    x.`created_on` LIKE '%" . $search_input_all . "%'
)";

    }
}
    if($tabId == '10') {
        $assetID = array("2","74","316","215","1","55","12","987");
    if (in_array($_SESSION['ERP_SESS_ID'], $assetID)) {
         $created_by= $_SESSION['ERP_SESS_ID'];
    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.stage_no as xstage, x.id as xid,y.*,y.id as yid,y.uom,y.qty,y.rate,y.lpp_amount,y.total_amount,y.total_lpp_amount as ylpp,y.description,z.fullname,z.id,w.name ,v.pname,d.spname,v.id,a.req_for,b.dept_name,c.message,c.amount
        FROM aset_pr as x 
        LEFT JOIN aset_pr_detail as y on x.id = y.last_id 
        LEFT JOIN mstr_emp as z on x.req_by = z.id 
        LEFT JOIN aset_item_creation as w on y.aset_name = w.id 
        LEFT JOIN prj_project as v on x.project = v.id 
        LEFT JOIN prj_subproject as d on x.sub_prj = d.id 
        LEFT JOIN aset_pr_to as a on a.last_id = x.id 
        LEFT JOIN hr_department as b on a.dept = b.id 
        LEFT JOIN aset_pr_req_to as c on x.id = c.pr_id 
        WHERE x.project = v.id $wherecon GROUP BY x.aset_pr_no ORDER BY x.id DESC");
} else { 
    $emp_id = $_SESSION['ERP_SESS_ID'];
    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.stage_no as xstage,x.id as xid,y.*,y.id as yid,y.uom,y.qty,y.rate,y.lpp_amount,y.total_amount,y.total_lpp_amount as ylpp,y.description,z.fullname,z.id,w.name,u.*,v.pname,d.spname,a.req_for,b.dept_name,u.message,u.amount
        FROM aset_pr as x 
        LEFT JOIN aset_pr_detail as y on x.id = y.last_id 
        LEFT JOIN aset_item_creation as w on y.aset_name = w.id 
        LEFT JOIN aset_pr_req_to as u on x.id = u.pr_id 
        LEFT JOIN mstr_emp as z on u.req_to = z.id 
        LEFT JOIN prj_project v on x.project = v.id
        LEFT JOIN prj_subproject as d on x.sub_prj = d.id  
        LEFT JOIN aset_pr_to a on a.req_for = z.id 
        LEFT JOIN hr_department as b on a.dept = b.id 
        WHERE (u.req_to = '$emp_id' OR x.req_by = '$emp_id') $wherecon GROUP BY x.aset_pr_no ORDER BY x.id DESC");
    } 
}else if($tabId == '0') {
    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.stage_no as xstage,x.id as xid,y.*,y.id as yid,y.uom,y.qty,y.rate,y.lpp_amount,y.total_amount,y.total_lpp_amount as ylpp,y.description,z.fullname,z.id,w.name,c.*,v.pname,d.spname,a.req_for,b.dept_name 
        FROM aset_pr as x 
        LEFT JOIN aset_pr_detail as y on x.id = y.last_id 
        LEFT JOIN mstr_emp as z on x.req_by = z.id 
        LEFT JOIN aset_item_creation as w on y.aset_name = w.id 
        LEFT JOIN prj_project as v on x.project = v.id 
        LEFT JOIN prj_subproject as d on x.sub_prj = d.id 
        LEFT JOIN aset_pr_to as a on a.last_id = x.id 
        LEFT JOIN hr_department as b on a.dept = b.id 
        LEFT JOIN aset_pr_req_to as c on x.id = c.pr_id  
        WHERE (x.`status`= '0' OR x.`status`= '2') $wherecon GROUP BY x.aset_pr_no ORDER BY x.id DESC");
    } else {
    $ssesionid = $_SESSION['ERP_SESS_ID'];
    $result = mysqli_query($con,"SELECT x.*,x.status as xstatus, x.stage_no as xstage,x.id as xid,y.*,y.id as yid,y.uom,y.qty,y.rate,y.lpp_amount,y.total_amount,y.total_lpp_amount as ylpp,y.description,z.fullname,z.id,w.name,c.*,v.pname,d.spname,a.req_for,b.dept_name
        FROM aset_pr as x 
        LEFT JOIN aset_pr_detail as y on x.id = y.last_id  
        LEFT JOIN mstr_emp as z on x.req_by = z.id 
        LEFT JOIN aset_item_creation as w on y.aset_name = w.id 
        LEFT JOIN prj_project as v on x.project = v.id
        LEFT JOIN prj_subproject as d on x.sub_prj = d.id 
        LEFT JOIN aset_pr_to as a on a.last_id = x.id 
        LEFT JOIN hr_department as b on a.dept = b.id 
        LEFT JOIN aset_pr_req_to as c on x.id = c.pr_id  
        WHERE x.status='$tabId' AND x.req_by = $ssesionid $wherecon GROUP BY x.aset_pr_no ORDER BY x.id DESC");
    }
    
$i=1; 
while($fetch=mysqli_fetch_object($result)) {
  if($tabId == 0){
      $url = 'asset/asset_panel/procurement_new/procurement_list.php';
            $menuid = getMenuById($con,$url);
            $stage_no=$fetch->xstage;
            $stat = $fetch->xstatus;
            $createddate = $fetch->created_on;
            $created_by=$fetch->req_by;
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
  $created_on = date('d-m-Y H:i:s A', strtotime($fetch->created_on));

  $id=$fetch->xid;
  $query1 = mysqli_query($con,"SELECT x.id,x.req_by,y.fullname FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id");
  $fetch_name = mysqli_fetch_object( $query1);
  $req_by = $fetch_name->fullname;

  $id=$fetch->xid;
  $query1 = mysqli_query($con,"SELECT x.id,x.last_id,x.req_for,y.fullname FROM aset_pr_to x, mstr_emp y WHERE x.last_id = '$id' AND x.req_for = y.id");
  $fetch_name = mysqli_fetch_object( $query1);
  $req_for = $fetch_name->fullname;
  
  $departm = $fetch->dept_name;
  $uom = $fetch->uom;
  $qty = $fetch->qty;
  $rate = $fetch->rate;
  $lpp_amount = $fetch->lpp_amount;
  $amount = $fetch->amount;
  $total_lpp_amount = $fetch->total_lpp_amount;
  $description = $fetch->description;
  $pname = $fetch->pname;
  $spname = $fetch->spname;
  $purpose = $fetch->purpose;
  $message = $fetch->message;

  $godown = $fetch->godown;

  
 $stage_no  = $fetch->stage_no;
  $stat      = $fetch->xstatus;
  $url       = 'asset/asset_panel/procurement_new/procurement_list.php';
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

    $url = "asset/asset_panel/procurement_new/procurement_list.php";
    $menuid = getMenuById($con, $url);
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

$id = $fetch->xid;
$query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");

$fetch_position = mysqli_fetch_object( $query); 
$date = $fetch_position->date;       

$id = $fetch->xid;
$qry = "SELECT x.*, y.name, z.pr_id, z.amount 
        FROM aset_pr_detail as x 
        LEFT JOIN aset_item_creation as y on x.aset_name = y.id 
        LEFT JOIN aset_pr_req_to as z on x.last_id=z.pr_id 
        WHERE z.pr_id = '$id' 
        GROUP BY x.id";

$query2 = mysqli_query($con, $qry);
//$j = 1;
$x = ""; 

while ($ftch_dtl = mysqli_fetch_object($query2)) {
    $x .=  $ftch_dtl->name . ',';
}

$x = rtrim($x, ',');


$lineData = array($slno, $aset_pr_no, $created_on, $req_by,$req_for, $departm,$x,$uom,$qty,$rate,$lpp_amount,$amount,$total_lpp_amount,$description, $pname, $godown,$pname,$spname,$purpose,$message, $status, $data, $date);

  
fputcsv($file,$lineData);
$i++;
}
}else{
$slno =  $i;
  $aset_pr_no = $fetch->aset_pr_no;
  $created_on = date('d-m-Y H:i:s A', strtotime($fetch->created_on));

  $id=$fetch->xid;
  $query1 = mysqli_query($con,"SELECT x.id,x.req_by,y.fullname FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id");
  $fetch_name = mysqli_fetch_object( $query1);
  $req_by = $fetch_name->fullname;


  $id=$fetch->xid;
  $query1 = mysqli_query($con,"SELECT x.id,x.last_id,x.req_for,y.fullname FROM aset_pr_to x, mstr_emp y WHERE x.last_id = '$id' AND x.req_for = y.id");
  $fetch_name = mysqli_fetch_object( $query1);
  $req_for = $fetch_name->fullname;

  $departm = $fetch->dept_name;
  $uom = $fetch->uom;
  $qty = $fetch->qty;
  $rate = $fetch->rate;
  $lpp_amount = $fetch->lpp_amount;
  $amount = $fetch->amount;
  $total_lpp_amount = $fetch->total_lpp_amount;
  $description = $fetch->description;
  $pname = $fetch->pname;
  $spname = $fetch->spname;
  $purpose = $fetch->purpose;
  $message = $fetch->message;
  $godown = $fetch->godown;

  
 $stage_no  = $fetch->stage_no;
  $stat      = $fetch->xstatus;
  $url       = 'asset/asset_panel/procurement_new/procurement_list.php';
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

    $url = "asset/asset_panel/procurement_new/procurement_list.php";
    $menuid = getMenuById($con, $url);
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

$query = mysqli_query($con,"SELECT x.id,x.pr_id,x.req_to,x.date,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");
$fetch_position = mysqli_fetch_object( $query);
if($fetch->xstatus == 1){
$date = date('d-m-Y',strtotime($fetch_position->date));
}else{
    $date = '';
}         

$id = $fetch->xid;
$qry = "SELECT x.*, y.name, z.pr_id, z.amount 
        FROM aset_pr_detail as x 
        LEFT JOIN aset_item_creation as y on x.aset_name = y.id 
        LEFT JOIN aset_pr_req_to as z on x.last_id=z.pr_id 
        WHERE z.pr_id = '$id' 
        GROUP BY x.id";

$query2 = mysqli_query($con, $qry);
//$j = 1;
$x = ""; 

while ($ftch_dtl = mysqli_fetch_object($query2)) {
    $x .=  $ftch_dtl->name . ',';
}

$x = rtrim($x, ',');


$lineData = array($slno, $aset_pr_no, $created_on, $req_by,$req_for, $departm,$x,$uom,$qty,$rate,$lpp_amount,$amount,$total_lpp_amount,$description, $pname, $godown,$pname,$spname,$purpose,$message, $status, $data, $date);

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