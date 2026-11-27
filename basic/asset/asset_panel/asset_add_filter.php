<?php
require_once('../../auth.php');
require_once('../../config.php');
date_default_timezone_set("Asia/Calcutta");
include_once('../../approvalmatrixfunction.php');

  if(isset($_POST["intValue"])){
    // print_r($_POST["intValue"]); exit;
    $table      = '';
    $tabId      = $_POST["intValue"];
    $fromDate   = $_POST["fromDate"];
    $toDate     = $_POST["toDate"];
    $asetname   = $_POST["asetname"];
    $subtype    = $_POST["subtype"];
    $itemtype   = $_POST["itemtype"];
    $usertype   = $_POST["usertype"];
    $status     = $_POST["status"]; 

    $wherecon="";
    if ($asetname) {
        $wherecon .=" AND a.name = '".$asetname."' ";
    }
    if ($subtype) {
     $wherecon .=" AND b.id = '".$subtype."' ";
    }
    if ($itemtype) {
     $wherecon .=" AND a.consumable = '".$itemtype."' ";
    }
    if ($usertype) {
     $wherecon .=" AND a.asset_type = '".$usertype."' ";
    }
    if ($status) {
     $wherecon .=" AND a.status = '".$status."' ";
    }
    // if ($fromDate && $toDate) {
    //     $date1 = date("Y-m-d", strtotime($fromDate));
    //     $date2 = date("Y-m-d", strtotime($toDate));
    //     $wherecon .="  AND DATE(a.created_on) BETWEEN '$date1' AND '$date2' ";
    // }


    if ($_POST["fromDate"] && $_POST["toDate"]) {
        $fdate = str_replace('/', '-', $_POST["fromDate"]);
        $tdate = str_replace('/', '-', $_POST["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .="AND date(a.created_on) BETWEEN '$date1' AND '$date2'";
    }
    
    if($tabId == '1'){
         
     $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id ".$wherecon."");
     

     }elseif($tabId == '2') {

     $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status='1' ".$wherecon."");

     }elseif($tabId == '4'){
       $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status='6' ".$wherecon."");
     }elseif($_POST["intValue"] == 3){
       $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status='0' ".$wherecon."");

     }elseif($tabId == '5'){
      $result = mysqli_query($con,"SELECT a.*, b.subtypenm,b.id FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status='3'".$wherecon." ");


     }elseif($tabId == '6'){
      $result = mysqli_query($con,"SELECT a.*, b.subtypenm,b.id FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status='4' ".$wherecon." ");

     }
    
    $table.='<div id="tab'.$tabId.'" class="tab-pane fade in active">
    <div class="col-12 table-responsive">
        <table class="table table-striped table-bordered table-hover" id="taskTable'.$tabId.'">
            <thead class="bg-dark">
            <tr class="bg-dark">
                <th class="sn">Slno</th>
                 <th class="invoicenum px-2">Asset Name</th>
                 <th class="text-center rwqno px-2">UOM</th>
                 <th class="invoicenum px-2">Sub Type</th>
                 <th class="text-center rwqno px-2">Item Type</th>
                 <th class="text-center rwqno px-2">User Type</th>
                 <th class="text-center status px-2">Asset Code</th>
                 <th class="text-center operations px-2">Status</th>
                 <th class="text-center operations px-2">Created On</th>
                 <th class="text-center operations px-2">Pending with</th>
            </tr>
            </thead><tbody>';
    $i = 1;
    $taskType = '';
    while ($row  = mysqli_fetch_object($result)) {
//subtype

         $subtype=$row->sub_type;
         $empdetailsm = mysqli_query($con, "SELECT b.subtypenm,b.id as subtype_id FROM `fin_grouping_subtype` b WHERE b.id=$subtype");
         $empdtlsm = mysqli_fetch_object($empdetailsm);

//status
          $stage_no  = $row->aprvl_stage;
          $stat      = $row->status;
          $url       = 'asset/asset_panel/asset_listing.php';
          $menuid    = getMenuById($con,$url);// provide menu id
          //$table     = "aset_item_msg_dtls";//details table name
          $fieldname = "aset_id";// parent id coulmn name in details table
          $refid     = $row->id;//parent id of main table
          $refcolmn  = "app_status";
          $getfield  ="stage_remark";//to fetch approved by id from details table
          if ($stat == '0') {
          $status = 'Request Raised';
          $color = 'color:Orange';
         } else {
             $status    =  getstatus($con, "aset_item_msg_dtls",$fieldname, $refid ,$getfield,$refcolmn); 
             $color = 'color:green';
          }

//pending with
         $empid = $row->created_by; 
         $url = "asset/asset_panel/asset_listing.php";
         $menuid = getMenuById($con, $url);
         $deptid = getdeptid($con, $empid);
         $stage_no = $row->aprvl_stage;
         $stat = $row->status; 
         //echo "<pre>";print_r($fetch);

         if ($stat == 0 || $stat == 2) {
             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
             $color = 'color:Red';
        } else {
             $data = statuswithother($con, 'aset_item_msg_dtls', 'aset_id', $row->id, $stat, 'approved_by');
             $color = 'color:Green';
        }         

    $table .='<tr>
             <td>'.$i++.'</td>
             <td>'.$row->name.'</td>
             <td>'.$row->UOM.'</td>
             <td>'.$empdtlsm->subtypenm.'</td>
             <td>'.$row->consumable. '</td>
             <td>'.$row->asset_type.'</td>
             <td>'.$row->asset_code .'</td>
             
             <td>';
    $table .='<b style="'.$color.'">'.$status.'
              </td>
              <td>'.$row->created_on.'</td>
             <td>';
    $table .='<b style="'.$color.'">'. $data.'</td>
          </tr>';
        }
    
    $table .='</tbody></table></div></div>';
    echo $table;
}
?>