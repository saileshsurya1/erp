<?php 
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
?>

<?php
if(isset($_POST['parameter']) && ($_POST['parameter']=='stage_modal')){
$output = '';
$id=$_POST['id']; 
$output.='<div class="panel panel-info">
        <table class="table table-hover table-bordered" style="margin-bottom: 0px;" width="100%">
           <thead>
             <tr>
             <th>Sl.No.</th>
             <th>Status</th>
             <th>Action By</th>
             <th>Date & Time</th>
             <th>Message</th>
             <th>IP Address</th>
             </tr>
           </thead>
           <tbody>';
   $approval_stage_qry = mysqli_query($con,"SELECT * FROM  aset_update_poc_msg WHERE poc_id = '$id' ORDER BY `id` DESC");

    $i = 1;
  while ($getapproval = mysqli_fetch_object($approval_stage_qry)) {

    if($getapproval->app_status == 0 && $getapproval->stage_remark ==''){
        $status = 'Raised';
    }elseif($getapproval->app_status == 3){
        $status = 'Recheck';
    }elseif($getapproval->app_status == 4){
        $status = 'Hold';
    }elseif($getapproval->app_status == 6){
        $status = 'Reject';
    }else{
        $status = $getapproval->stage_remark;
    }


    $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$getapproval->approved_by'");
    $empdtlsm = mysqli_fetch_object($empdetailsm);

    if($getapproval->created_on == '0000-00-00 00:00:00'){
    $create = '';
    }else{
        $create = date('d-m-Y H:i:s A', strtotime($getapproval->created_on));;
    }
  
    $output.='<tr>
         <td>'.$i++.'</td>
         <td>'.$status.'</td>
         <td>'.$empdtlsm->fullname.'</td>
         <td>'.$create.'</td>
         <td>'.$getapproval->message.'</td>
         <td>'.$getapproval->ip_addrs.'</td>
      </tr>';
  }
   $output .='</tbody></table></div>';
echo $output;
}
?>
