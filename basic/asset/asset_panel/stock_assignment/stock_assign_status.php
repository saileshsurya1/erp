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
        <table class="table table-hover table-bordered" id="appstage" style="margin-bottom: 0px;" width="100%">
           <thead>
             <tr>
             <th>Sl.No.</th>
             <th>Status</th>
             <th>Action By</th>
             <th>Operation Date</th>
             <th>Message</th>
             <th>IP Address</th>
             </tr>
           </thead>
           <tbody>
            </div></div>';
   //$approval_stage_qry = mysqli_query($con, "SELECT x.*,x.id xid,y.id FROM  aset_stock_assign_msg_dtls x,aset_stock_assaignment y WHERE x.stock_assign_id = '$id' AND x.stock_assign_id = y.id ORDER BY x.`id` DESC");

   $approval_stage_qry = mysqli_query($con,"SELECT * FROM  aset_stock_assign_msg_dtls WHERE stock_assign_id = '$id' ORDER BY `id` DESC");


    $i = 1;
  while ($getapproval = mysqli_fetch_object($approval_stage_qry)) {

    if($getapproval->app_status == 0){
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

    /*
    $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$getapproval->approved_by'");
    $empdtlsm = mysqli_fetch_object($empdetailsm);
    */
    $empnm = getemployeedetails($con, $getapproval->approved_by);
    $create = date('d-m-Y H:i:s A', strtotime($getapproval->created_on));
  
    $output.='<tr>
         <td>'.$i++.'</td>
         <td>'.$status.'</td>
         <td>'.$empnm.'</td>
         <td>'.$create.'</td>
         <td>'.$getapproval->message.'</td>
         <td>'.$getapproval->ip_addrs.'</td>
      </tr>';
  }
   $output .='</tbody></table></div></div>';
echo $output;
}
?>
