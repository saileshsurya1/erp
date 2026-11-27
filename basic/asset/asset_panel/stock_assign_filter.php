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
        $wherecon .=" AND y.date_purchase = '".$date1."' ";
        }
        // else if($search ==10){
        //     $wherecon .=" AND x.created_on = '".$date1."' ";
        // }
    }
    if ($search ==1) {
     $wherecon .=" AND auto_serial = '".$spname."' ";
    }else if($search ==2){
      $wherecon .=" AND serial_no = '".$spname."' ";
    }else if($search ==3){
      $wherecon .=" AND description = '".$spname."' ";
    }else if($search ==5){
      $wherecon .=" AND supplier = '".$spname."' ";
    }else if($search ==6){
      $wherecon .=" AND inv_no = '".$spname."' ";
    }else if($search ==7){
      $wherecon .=" AND qty = '".$spname."' ";
    }else if($search ==8){
      $wherecon .=" AND x.project_site = '".$spname."' ";
    }else if($search ==9){
      $wherecon .=" AND x.fullname = '".$spname."' ";
    }else if($search ==13){
      $wherecon .=" AND aset_category= '".$spname."' ";
    }else if($search ==14){
      $wherecon .=" AND aset_subcatagory= '".$spname."' ";
    }else if($search ==16){
      $wherecon .=" AND status= '".$spname."' ";
    } 
    
    if ($_POST["fromDate"] && $_POST["toDate"]) {
        $fdate = str_replace('/', '-', $_POST["fromDate"]);
        $tdate = str_replace('/', '-', $_POST["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .="AND date(x.assaign_dt) BETWEEN '$date1' AND '$date2'";

    }
    if($tabId == '11') {
        $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  y, vw_aset_stock_assaignment x WHERE  y.auto_serial = x.asset_no $wherecon GROUP BY y.auto_serial ORDER BY y.id DESC");
    }else {
        $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  y, vw_aset_stock_assaignment x WHERE  y.auto_serial = x.asset_no AND x.status='$tabId' $wherecon GROUP BY y.auto_serial ORDER BY y.id DESC");
    }

      
    $table.='<div id="tab'.$tabId.'" class="tab-pane fade in active">
    <div class="col-12 table-responsive">
        <table class="table table-striped table-bordered table-hover" id="taskTable'.$tabId.'">
            <thead class="bg-dark">
            <tr>
            <th class="sorting">SN NO</th>
               <th class="text-center sorting">ASSET NO</th>
               <th class="text-center sorting">SERIAL NO</th>
               <th class="text-center sorting">NAME OF ASSET</th>
               <th class="text-center sorting">DATE OF PURCHASE</th>
               <th class="text-center sorting">CURRENT LOCATION</th>
               <th class="text-center sorting">USED BY</th>
               <th class="text-center sorting">FROM DATE</th>
               <th class="text-center sorting">STATUS</th>
               <th class="text-center sorting">PENDING WITH</th>
               <th class="text-center sorting">OPERATION</th>
         </tr>
            </thead><tbody>';
    $i = 1;
    while ($row  = mysqli_fetch_object($result)) {

//status
      $serial = $row->auto_serial;
       $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no  ORDER BY y.id DESC LIMIT 1") ;

       $co = mysqli_num_rows($ass_data);
       if(mysqli_num_rows($ass_data) > 0) {
         while($fetch_data = mysqli_fetch_object($ass_data)) {
        
      $serial = $row->auto_serial;
      $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
       
       if (mysqli_num_rows($ass_data) > 0) {
           while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {


           $stage_no  = $fetch_ass_data->stage;
           $stat      = $fetch_ass_data->status; 
           $url       = 'asset/asset_panel/stock_assign.php';
           $menuid    = getMenuById($con,$url);// provide menu id
           //$table     = "aset_stock_assign_msg_dtls";//details table name
           $fieldname = "stock_assign_id";// parent id coulmn name in details table
           $refid     = $fetch_ass_data->id;//parent id of main table
           $refcolmn  = "app_status";
           $getfield  ="stage_remark";//to fetch approved by id from details table
           if ($stat == '0') {
           $status = 'Request Raised';
           $color = 'color:Orange';
           } else {
              $status    =  getstatus($con, 'aset_stock_assign_msg_dtls',$fieldname, $refid ,$getfield,$refcolmn); 
              $color = 'color:green';
           }
         $empid    = $fetch_ass_data->created_by; 
         $url      = "asset/asset_panel/stock_assign.php";
         $menuid   = getMenuById($con, $url);
         $deptid   = getdeptid($con, $empid);
         $stage_no = $fetch_ass_data->stage; 
         $stat     = $fetch_ass_data->status; 
         if ($stat == 0 || $stat == 2) {
             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
             $color = 'color:Red';
         } else {
             $data = statuswithother($con, ' aset_stock_assign_msg_dtls', 'stock_assign_id', $fetch_ass_data->id, $stat, 'emp_name');
             $color = 'color:Green';
         }

    $table .='<tr>
             <td>'.$i++.'</td>
             <td>'.$row->auto_serial.'</td>
             <td>'.$row->serial_no.'</td>
             <td>'.$row->description.'</td>
             
             <td>'.$row->date_purchase .'</td>
            
             <td>'.$fetch_ass_data->project_site.'</td>
             <td>'.$fetch_data->fullname.'</td>
             <td>'.$fetch_ass_data->assaign_dt.'</td>
             <td>';
    $table .='<b style="'.$color.'">'.$status.'
              </td>
              <td>';
    $table .='<b style="'.$color.'">'. $data.'</td>
             <td class="text-center viewp">
                <a href="manage_stock_assign_view.php?id='.$row->id.'" class="btn btn-primary btn-xs fw-bolder">View</a>
             </td>
          </tr>';
        }
    }
}
}
}

    $table .='</tbody></table></div></div>';
    echo $table; 

?>
<?php } ?>