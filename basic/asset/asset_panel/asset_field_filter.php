<?php
require_once('../../auth.php');
require_once('../../config.php');
date_default_timezone_set("Asia/Calcutta");
include_once('../../approvalmatrixfunction.php');

  if(isset($_POST["intValue"])){
    // echo "<pre>";print_r($_POST); exit;
    $table      = '';
    $tabId      = $_POST["intValue"];
    $fromDate   = $_POST["fromDate"];
    $toDate     = $_POST["toDate"];
    $subtype    = $_POST["subtype"];
    $status     = $_POST['status']; 

    $wherecon="";

    if ($subtype) {
     $wherecon .=" AND y.id = '".$subtype."' ";
        
    }
    if ($status) {
     $wherecon .=" AND x.status = '".$status."' ";

    }
    // if ($fromDate && $toDate) {
    //     $date1 = date("Y-m-d", strtotime($fromDate));
    //     $date2 = date("Y-m-d", strtotime($toDate));
    //     $wherecon .="  AND DATE(x.created_on) BETWEEN '$date1' AND '$date2' ";

    // }


    if ($_POST["fromDate"] && $_POST["toDate"]) {
        $fdate = str_replace('/', '-', $_POST["fromDate"]);
        $tdate = str_replace('/', '-', $_POST["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .="AND date(x.created_on) BETWEEN '$date1' AND '$date2'";

    }
    
    if($tabId == '1'){
         
     $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` ".$wherecon." GROUP BY x.sub_type_id ");
     }
     elseif($tabId == '2'){
       $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '1' ".$wherecon." GROUP BY x.sub_type_id");
       
     }elseif($tabId == '4'){
      $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '6' ".$wherecon." GROUP BY x.sub_type_id");
    
     }
     if($tabId == '0'){
         
     $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '0' ".$wherecon." GROUP BY x.sub_type_id ");
     }
     elseif($tabId == '5'){
       $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '3' ".$wherecon." GROUP BY x.sub_type_id");
       
     }elseif($tabId == '6'){
      $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '4' ".$wherecon." GROUP BY x.sub_type_id");
    
     }
     // elseif($tabId == '6'){
     //  $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status='4' ".$wherecon." ORDER BY `id` DESC");
     // }
    
    $table.='<div id="tab'.$tabId.'" class="tab-pane fade in active">
    <div class="col-12 table-responsive">
        <table class="table table-striped table-bordered table-hover" id="taskTable'.$tabId.'">
            <thead class="bg-dark">
            <tr class="bg-dark">
                <th class="sn">Slno</th>
                 <th class="invoicenum px-2">Sub Type</th>
                 <th class="text-center rwqno px-2">Updated On</th>
                 <th class="text-center rwqno px-2">Updated By</th>
                 <th class="text-center operations px-2">Status</th>
                 <th class="text-center operations px-2">Pending with</th>
                 <th class="text-center operations px-2">Operation</th>
            </tr>
            </thead><tbody>';
    $i = 1;
    $taskType = '';
    while ($row  = mysqli_fetch_object($result)) {

        $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$row->sub_type_id' ORDER BY id DESC LIMIT 1");
        while($fetchStatus = mysqli_fetch_object($latestStatus)) {

//updated by
         $createdby=$fetchStatus->created_by;
         $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
         $empdtlsm = mysqli_fetch_object($empdetailsm);         

//status
         $stage_no  = $fetchStatus->aprvl_stage;
         $stat      = $fetchStatus->status;
         $url       = 'asset/asset_panel/asset_field_appr.php';
         $menuid    = getMenuById($con,$url);// provide menu id
         //$table     = "aset_feild_msg_dtls";//details table name
         $fieldname = "feild_id";// parent id coulmn name in details table
         $refid     = $fetchStatus->id;//parent id of main table
         $refcolmn  = "app_status";
         $getfield  ="stage_remark";//to fetch approved by id from details table
         if ($stat == '0') {
         $status = 'Request Raised';
         $color = 'color:Orange';
        } else {
            $status    =  getstatus($con, "aset_feild_msg_dtls",$fieldname, $refid ,$getfield,$refcolmn); 
            $color = 'color:green';
         }

//pending with
         $empid    = $fetchStatus->created_by; 
        $url      = "asset/asset_panel/asset_field_appr.php";
        $menuid   = getMenuById($con, $url);
        $deptid   = getdeptid($con, $empid);
        $stage_no = $fetchStatus->aprvl_stage;
        $stat     = $fetchStatus->status; 
        if ($stat == 0 || $stat == 2) {
            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
            $color = 'color:Red';
        } else {
            $data = statuswithother($con, 'aset_feild_msg_dtls', 'feild_id', $fetchStatus->id, $stat, 'approved_by');
            $color = 'color:Green';
        }       

    $table .='<tr>
             <td>'.$i++.'</td>
             <td>'.$row->subtypenm.'</td>
             <td>'.$fetchStatus->created_on. '</td>
             <td>'.$empdtlsm->fullname.'</td><td>';
    $table .='<b style="'.$color.'">'.$status.'<td>';
    $table .='<b style="'.$color.'">'. $data.'</td>
             <td class="text-center viewp">
                <a href="asset_field_dtls_view.php?id='.$row->sub_type_id.'" class="btn btn-primary btn-xs fw-bolder">View</a>
             </td>
          </tr>';
        }
    }
    
    $table .='</tbody></table></div></div>';
    echo $table;
}
?>