<?php
require_once('../../auth.php');
require_once('../../config.php');
date_default_timezone_set("Asia/Calcutta");
include_once('../../approvalmatrixfunction.php');

  if(isset($_POST["intValue"])){
     //print_r($_POST['intValue']); exit;
    $table      = '';
    $tabId      = $_POST["intValue"];
    $asetname   = $_POST["asetname"];
    $uom        = $_POST["uom"];
    $hsn        = $_POST["hsn"];
    $subtype    = $_POST["subtype"];
    $itemtype   = $_POST["itemtype"];
    $usertype   = $_POST["usertype"];
    $status     = $_POST['status']; 

    $wherecon="";
    if ($asetname) {
        $wherecon .=" AND a.name = '".$asetname."' ";
    }
    if ($uom) {
     $wherecon .=" AND a.UOM = '".$uom."' ";
    }
    if ($hsn) {
     $wherecon .=" AND a.hsn = '".$hsn."' ";
    }
    if ($subtype) {
     $wherecon .=" AND b.subtypenm = '".$subtype."' ";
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
    
    if($tabId == '1'){
         
     $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id ".$wherecon." ORDER BY `id` DESC");

     
     }elseif($tabId == '2') {

     $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status='1' ".$wherecon." ORDER BY `id` DESC");
     

    }elseif($tabId == '3'){
       $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status='1' ".$wherecon." ORDER BY `id` DESC");
       
     }elseif($tabId == '4'){
       $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status='1' ".$wherecon." ORDER BY `id` DESC");
     
     }elseif($tabId == '5'){
      $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status='1' ".$wherecon." ORDER BY `id` DESC");
     }
    
    $table.='<div id="tab'.$tabId.'" class="tab-pane fade in active">
    <div class="col-12 table-responsive">
        <table class="table table-striped table-bordered table-hover" id="taskTable'.$tabId.'">
            <thead class="bg-dark">
            <tr class="bg-dark">
                <th class="sn">Slno</th>
                 <th class="invoicenum px-2">Asset Name</th>
                 <th class="text-center rwqno px-2">UOM</th>
                 <th class="text-center pi px-2">HSN</th>
                 <th class="invoicenum px-2">Sub Type</th>
                 <th class="text-center rwqno px-2">Item Type</th>
                 <th class="text-center rwqno px-2">User Type</th>
                 <th class="text-center status px-2">Asset Code</th>
                 <th class="text-center operations px-2">Status</th>
                 <th class="text-center operations px-2">Pending with</th>
                 <th class="text-center operations px-2">Operation</th>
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
          $fieldname = "aset_id"; // parent id coulmn name in details table
          $getfield = "stage_remark";
          $refid = $row->id;  //parent id of main table
          $refcolmn = "app_status";
          $stat = $row->status;
       if ($stat == '0') {
           $status = 'Request Raised';
           $color = 'color:Orange';
       } else {
           $status =  getstatus($con, 'aset_item_msg_dtls',$fieldname, $refid ,$getfield,$refcolmn);
           $color = 'color:blue';
       }

//pending with
        $empid = $row->created_by; 
         $url = "asset/asset_panel/asset_listing.php";
         $menuid = getMenuById($con, $url);
         $deptid = getdeptid($con, $empid);
         $stage_no = $row->stage;
         $stat = $row->status; 
         if ($stat == 0 || $stat == 2) {
             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
             $color = 'color:Red';
         } else {
             $data = statuswithother($con, 'aset_item_msg_dtls', 'aset_id', $row->id, $stat, 'emp_name');
             $color = 'color:Green';
         }          

    $table .='<tr>
             <td>'.$i++.'</td>
             <td>'.$row->name.'</td>
             <td>'.$row->UOM.'</td>
             <td>'.$row->hsn.'</td>
             <td>'.$empdtlsm->subtypenm.'</td>
             <td>'.$row->consumable. '</td>
             <td>'.$row->asset_type.'</td>
             <td>'.$row->asset_code .'</td>
             <td>';
                   
                
    $table .='<b style="'.$color.'">'.$status.'
              </td>
             <td>';
    $table .='<b style="'.$color.'">'. $data.'</td>
             <td class="text-center viewp">
                <a href="hr_wfh_view.php?id='.$row->id.'" class="btn btn-primary btn-xs fw-bolder">View</a>
             </td>
          </tr>';
        }
    
    $table .='</tbody></table></div></div>';
    echo $table;
}
?>