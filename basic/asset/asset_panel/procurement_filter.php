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
        if ($search ==4) {
        $wherecon .=" date(x.created_on) = '".$date1."'";
        }
    }
    if ($search ==1) {
     $wherecon .=" x.aset_pr_no = '".$spname."' ";
    }else if($search ==9){
      $wherecon .=" z.id = '".$spname."' ";
    }else if($search ==8){
      $wherecon .=" v.pname = '".$spname."' ";
    }else if($search ==7){
      $wherecon .=" x.godown = '".$spname."' ";
    }else if($search ==2){
      $wherecon .=" x.status= '".$spname."' ";
    }else if($search ==3){
      $wherecon .="y.aset_name= '".$spname."' ";
    } 
    
    if ($_POST["fromDate"] && $_POST["toDate"]) {
        $fdate = str_replace('/', '-', $_POST["fromDate"]);
        $tdate = str_replace('/', '-', $_POST["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .="date(x.created_on) BETWEEN '$date1' AND '$date2'";

    }
    if($_POST['intValue'] == '10') {
        $sql=mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname 
                                   FROM aset_pr as x
                                   LEFT JOIN aset_pr_detail as y on x.id = y.last_id
                                   LEFT JOIN mstr_emp as z on x.req_by = z.id
                                   LEFT JOIN aset_item_creation as w on y.aset_name = w.id
                                   LEFT JOIN prj_project as v on x.project = v.id WHERE $wherecon
                                   GROUP BY x.aset_pr_no
                                   ORDER BY x.id DESC");
    }else if($_POST['intValue'] == '0'){
                           $sessionid = $_SESSION['ERP_SESS_ID'];
                           $url = 'asset/asset_panel/procurement_list.php';
                           $menuid = getMenuById($con,$url);
                           $totl = gettotal_pendingcount($con,'aset_pr','status','stage_no',$menuid,'','created_by','aset_pr_req_to');
                           if($totl[0]>0) {
                                  $peding_stg = " x.`stage_no`= '$totl[1]' AND (x.`status`= '0' OR x.`status`= '2') ";
        $sql=mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname 
                                   FROM aset_pr as x
                                   LEFT JOIN aset_pr_detail as y on x.id = y.last_id
                                   LEFT JOIN mstr_emp as z on x.req_by = z.id
                                   LEFT JOIN aset_item_creation as w on y.aset_name = w.id
                                   LEFT JOIN prj_project as v on x.project = v.id WHERE $wherecon AND ".$peding_stg."
                                   GROUP BY x.aset_pr_no
                                   ORDER BY x.id DESC");
    }
    }else{
        $sql=mysqli_query($con,"SELECT x.*,x.status as xstatus, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.pname 
                                   FROM aset_pr as x
                                   LEFT JOIN aset_pr_detail as y on x.id = y.last_id
                                   LEFT JOIN mstr_emp as z on x.req_by = z.id
                                   LEFT JOIN aset_item_creation as w on y.aset_name = w.id
                                   LEFT JOIN prj_project as v on x.project = v.id WHERE $wherecon AND x.status = '$tabId'
                                   GROUP BY x.aset_pr_no
                                   ORDER BY x.id DESC");
    }
    $table.='<div id="tab'.$tabId.'" class="tab-pane fade in active">
    <div class="col-12 table-responsive">
        <table class="table table-striped table-bordered table-hover" id="taskTable'.$tabId.'">
            <thead class="bg-dark">
            <tr>
            <th class="sorting">SN</th>
           <th class="text-center sorting">Asset PR No</th>
           <th class="text-center sorting">Date</th>
           <th class="text-center sorting"> Placed By</th>
           <th class="text-center sorting">Item Details</th>
           <th class="text-center sorting">Cost Center</th>
           <th class="text-center sorting">Location</th>
           <th class="text-center sorting">Status</th>
           <th class="text-center sorting">Pending With</th>
           <th class="text-center sorting">Sdate</th>
         </tr>
            </thead><tbody>';

    $i = 1;
    while ($row  = mysqli_fetch_object($sql)) {

//status
          $stage_no  = $row->stage_no;
          $stat      = $row->xstatus;
          $url       = 'asset/asset_panel/procurement_list.php';
          $menuid    = getMenuById($con,$url);// provide menu id
          //$table     = "aset_pr_req_to";//details table name
          $fieldname = "pr_id";// parent id coulmn name in details table
          $refid     = $row->xid;//parent id of main table
          $refcolmn  = "status";
          $getfield  ="stage_remark";//to fetch approved by id from details table
          if ($stat == '0') {
          $status = 'Request Raised';
          $color = 'color:Orange';
         } else {
             $status    =  getstatus($con, "aset_pr_req_to",$fieldname, $refid ,$getfield,$refcolmn); 
             $color = 'color:green';
          }

//pending with
         $empid = $row->created_by; 
         $url = "asset/asset_panel/procurement_list.php";
         $menuid = getMenuById($con, $url);
         $deptid = getdeptid($con, $empid);
         $stage_no = $row->stage_no;
         $stat = $row->xstatus; 
         if ($stat == 0 || $stat == 2) {
             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
             $color = 'color:Red';
        } else {
             $data = statuswithother($con, 'aset_pr_req_to','pr_id', $row->xid, $stat, 'req_to');
             $color = 'color:Green';
        } 

        $id = $row->xid;
        $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");

        $fetch_position = mysqli_fetch_object( $query);   

       // $id = $row->xid;
        //  $rqy="SELECT x.*,y.name FROM aset_pr_detail as x LEFT JOIN aset_item_creation as y on x.aset_name = y.id  WHERE x.last_id = '$id' GROUP BY x.id DESC";

        // $query2 = mysqli_query($con, $rqy);
        // $j = 1;
        // while ($ftch_dtl = mysqli_fetch_object($query2)) { 
        //     $x =  '<b>'.$j++ . '.</b>' . $abc = $ftch_dtl->name . '<br>' ;
        // }

   $table .= '<tr>
    <td>'.$i++.'</td>
    <td>'.$row->aset_pr_no.'</td>
    <td>'.$row->created_on.'</td>
    <td>'.$row->fullname.'</td>
    <td>';
    $id = $row->xid;
    $qry = "SELECT x.*, y.name, z.pr_id, z.amount FROM aset_pr_detail as x LEFT JOIN aset_item_creation as y on x.aset_name = y.id LEFT JOIN aset_pr_req_to as z on x.last_id=z.pr_id WHERE z.pr_id = '$id' GROUP BY x.id DESC";
    $query2 = mysqli_query($con, $qry);
    $j = 1;
    while ($ftch_dtl = mysqli_fetch_object($query2)) {
        $table .= '<b>'.$j++ . '.</b>' . $abc = $ftch_dtl->name . '<br>';
    }

    $table .= '</td>
        <td>'.$row->pname.'</td>
        <td>'.$row->godown.'</td>
        <td><b style="'.$color.'">'.$status.'</b></td>
        <td><b style="'.$color.'">'.$data.'</b></td>
        <td>'.$fetch_position->date.'</td>
    </tr>';

        }
    
    $table .='</tbody></table></div></div>';
    echo $table;
?>
<?php } ?>