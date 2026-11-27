<?php 
    require_once('../../auth.php'); 
    require_once('../../config.php');
    include_once('../../workflownotif.php');
    include_once('../../approvalmatrixfunction.php');

    if(isset($_POST['intValue'])) {
     //echo "<pre>"; print_r($_POST['select_search']); exit;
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
        $wherecon .=" AND date_purchase = '".$date1."' ";
        }else if($search ==10){
            $wherecon .=" AND created_on = '".$date1."' ";
        }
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
      $wherecon .=" AND godowo = '".$spname."' ";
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
        $wherecon .="AND date(created_on) BETWEEN '$date1' AND '$date2'";

    }
    if($tabId == '10') {
        $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' $wherecon ORDER BY id DESC");
        //echo "SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' $wherecon ORDER BY id DESC";exit;
    }else if($tabId == '11') {
        $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'Admin' $wherecon ORDER BY id DESC");
    }else {
        $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `status` = '$tabId' $wherecon ORDER BY id DESC");

    }
      
    $table.='<div id="tab'.$tabId.'" class="tab-pane fade in active">
    <div class="col-12 table-responsive">
        <table class="table table-striped table-bordered table-hover" id="taskTable'.$tabId.'">
            <thead class="bg-dark">
            <tr>
            <th class="sorting">SN</th>
            <th class="text-center sorting">ASSET NO</th>
            <th class="text-center sorting">SERIAL NO</th>
            <th class="text-center sorting">NAME OF ASSET</th>
            <th class="text-center sorting">CATEGORY</th>
            <th class="text-center sorting">SUB CATEGORY</th>
            <th class="text-center sorting">DATE OF PURCHASE</th>
            <th class="text-center sorting">SUPPLIER</th>
            <th class="text-center sorting">INVOICE NO</th>
            <th class="text-center sorting">QTY</th>
            <th class="text-center sorting">ITEM SUBTYPE</th>
            <th class="text-center sorting">CURRENT LOCATION</th>
            <th class="text-center sorting">USED BY</th>
            <th class="text-center sorting">FROM DATE</th>
            <th class="text-center sorting">APPROVAL STATUS</th>
            <th class="text-center sorting">PENDING WITH</th>
            <th class="text-center sorting">STATUS</th>
         </tr>
            </thead><tbody>';
    $i = 1;
    while ($row  = mysqli_fetch_object($result)) {

//status
         $stage_no  = $row->stage;
         $stat      = $row->status;
         $url       = 'asset/asset_panel/stock_list_appr.php';
         $menuid    = getMenuById($con,$url);// provide menu id
         //$table     = "asset_stock_entry_msg_dtls";//details table name
         $fieldname = "stock_entry_id";// parent id coulmn name in details table
         $refid     = $row->id;//parent id of main table
         $refcolmn  = "app_status";
         $getfield  ="stage_remark";//to fetch approved by id from details table
         if ($stat == '0') {
         $status = 'Request Raised';
         $color = 'color:Orange';
         } else {
            $status = getstatus($con, 'asset_stock_entry_msg_dtls',$fieldname, $refid ,$getfield,$refcolmn); 
            $color = 'color:green';
         }

//pending with
         $empid    = $row->created_by; 
         $url      = "asset/asset_panel/stock_list_appr.php";
         $menuid   = getMenuById($con, $url);
         $deptid   = getdeptid($con, $empid);
         $stage_no = $row->stage;
         $stat     = $row->status; 
         if ($stat == 0 || $stat == 2) {
             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
             $color = 'color:Red';
         } else {
             $data = statuswithother($con, ' asset_stock_entry_msg_dtls', 'stock_entry_id', $row->id, $stat, 'approved_by');
             $color = 'color:Green';
         } 

      $serial = $row->item_name;
      $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = '$serial' AND x.item_name = y.id ORDER BY y.id DESC LIMIT 1") ;
      if(mysqli_num_rows($ass_data) > 0) {
        while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
          $fetch_ass_data->name;
        }
      }          

    $table .='<tr>
             <td>'.$i++.'</td>
             <td>'.$row->auto_serial.'</td>
             <td>'.$row->serial_no.'</td>
             <td>'.$row->description.'</td>
             <td>'.$row->aset_category. '</td>
             <td>'.$row->aset_subcatagory.'</td>
             <td>'.$row->date_purchase .'</td>
             <td>'.$row->supplier.'</td>
             <td>'.$row->inv_no.'</td>
             <td>'.$row->qty.'</td>
             <td>'.$fetch_ass_data->name.'</td>
             <td>'.$row->godowo.'</td>
             <td></td>
             <td></td>
             <td>';
    $table .='<b style="'.$color.'">'.$status.'
              </td>
             <td>';
    $table .='<b style="'.$color.'">'. $data.'</td>
              <td>'.'Not'. 'Assigned'.'</td>
          </tr>';
        }
    
    $table .='</tbody></table></div></div>';
    echo $table;
?>
<?php } ?>