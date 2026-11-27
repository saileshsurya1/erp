<?php 
    require_once('../../auth.php'); 
    require_once('../../config.php');
    include_once('../../workflownotif.php');
    include_once('../../approvalmatrixfunction.php');

    if(isset($_POST['intValue'])) {
     //echo "<pre>"; print_r($_POST); exit;
    $search = $_POST['select_search'];
    $tabId  = $_POST['intValue'];
    $spname = $_POST['spname'];
    $pname = $_POST['pname'];
    $fromdate = $_POST['fromDate'];
    $todate = $_POST['toDate'];
    $table = '';
    $wherecon="";

    if ($_POST['pname']) {
        $dop = str_replace('/', '-', $_POST["pname"]);  
        $date1 = date("Y-m-d", strtotime($dop));
        if ($search ==1) {
        $wherecon .="AND date(x.created_on) = '".$date1."'";
        }
    }
    if ($search ==2) {
     $wherecon .="AND x.asset_req_no = '".$spname."' ";
    }else if($search ==3){
      $wherecon .="AND x.req_by = '".$spname."' ";
    }else if($search ==4){
      $wherecon .="AND x.status= '".$spname."' ";
    } 
    
    if ($_POST["fromDate"] && $_POST["toDate"]) {
        $fdate = str_replace('/', '-', $_POST["fromDate"]);
        $tdate = str_replace('/', '-', $_POST["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .="AND date(x.created_on) BETWEEN '$date1' AND '$date2'";

    }
    if($_POST['intValue'] == '10') {
        $sql=mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'User' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
      
       }else if($_POST['intValue'] == '11'){
          $sql=mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'Admin' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");

          }else if($_POST['intValue'] == '0'){
                           $sessionid = $_SESSION['ERP_SESS_ID'];
                           $url = 'asset/asset_panel/maintenance_list.php';
                           $menuid = getMenuById($con,$url);
                           $totl = gettotal_pendingcount($con,'aset_req_details','status','stage_no',$menuid,'','req_by','aset_req_to');
                           if($totl[0]>0) {
                                  $peding_stg = " x.`stage_no`= '$totl[1]' AND (x.`status`= '0' OR x.`status`= '2') ";
        $sql = mysqli_query($con,"SELECT x.*,x.id as xid,x.status as xstatus,x.stage_no as xstage,x.date as xdate ,y.*,z.fullname  FROM aset_req_details x, aset_req_to y , mstr_emp z WHERE ".$peding_stg." AND x.id = y.req_id AND x.req_by = z.id $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
    }
    }else{
        $sql = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND x.status='$tabId' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
    }
    $table.='<div id="tab'.$tabId.'" class="tab-pane fade in active">
    <div class="col-12 table-responsive">
        <table class="table table-striped table-bordered table-hover" id="taskTable'.$tabId.'">
            <thead class="bg-dark">
            <tr>
            <th class="sorting">Slno</th>
           <th class="text-center sorting">Date</th>
           <th class="text-center sorting"> Req NO</th>
           <th class="text-center sorting">Req By</th>
           <th class="text-center sorting">Status</th>
           <th class="text-center sorting">Pending with</th>
           <th class="text-center sorting">Operation</th>
         </tr>
            </thead><tbody>';

    $i = 1;
    while ($row  = mysqli_fetch_object($sql)) {

//status
          $stage_no  = $row->xstage;
          $stat      = $row->xstatus;
          $url       = 'asset/asset_panel/maintenance_list.php';
          $menuid    = getMenuById($con,$url);// provide menu id
          $fieldname = "req_id";// parent id coulmn name in details table
          $refid     = $row->xid;//parent id of main table
          $refcolmn  = "status";
          $getfield  ="stage_remark";//to fetch approved by id from details table
          if ($stat == '0') {
          $status = 'Request Raised';
          $color = 'color:Orange';
         } else {
             $status    =  getstatus($con, "aset_req_to",$fieldname, $refid ,$getfield,$refcolmn); 
             $color = 'color:green';
          }

//pending with
         $empid = $row->req_by;
         $url = "asset/asset_panel/maintenance_list.php";
         $menuid = getMenuById($con, $url);
         $deptid = getdeptid($con, $empid);
         $stage_no = $row->xstage;
         $stat = $row->xstatus; 

         if ($stat == 0 || $stat == 2) {
             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid);
             $color = 'color:Red';
        } else {
             $data = statuswithother($con, 'aset_req_to', 'req_id', $row->xid, $stat, 'req_by');
             $color = 'color:Green';
        } 

        $id = $row->xid;
        $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_req_details x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id ORDER BY x.id DESC LIMIT 1");

        $fetch_position = mysqli_fetch_object( $query);          

    $table .='<tr>
             <td>'.$i++.'</td>
             <td>'.$row->xdate.'</td>
             <td>'.$row->asset_req_no.'</td>
             <td>'.$row->fullname.'</td>
             <td>';
    $table .='<b style="'.$color.'">'.$status.'
              </td>
             <td>';
    $table .='<b style="'.$color.'">'. $data.'</td>
              <td class="text-center viewp">
                <a href="maintenance_list.php?id='.$row->id.'" class="btn btn-primary btn-xs fw-bolder">View</a>
             </td>
          </tr>';
        }
    
    $table .='</tbody></table></div></div>';
    echo $table;
?>
<?php } ?>