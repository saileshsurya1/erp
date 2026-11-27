<?php 
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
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
             <th>By</th>
             <th>Operation Date</th>
             <th>Message</th>
             <th>IP Address</th>
             </tr>
           </thead>
           <tbody>
            </div></div>';
   $approval_stage_qry = mysqli_query($con, "SELECT a.id as aId,a.created_on,b.id as bId, a.status as entryStatus, b.stage_remark as dtlRemark,b.feild_id as bField, b.created_on as date, b.message as bMsg, b.approved_by as empname, b.ip_addrs FROM aset_feild_entry as a LEFT JOIN aset_feild_msg_dtls as b on a.id = b.feild_id WHERE b.feild_id = '$id' AND b.approved_by!='0' ORDER BY b.id DESC");

    $i = 1;
  while ($getapproval = mysqli_fetch_object($approval_stage_qry)) {

         //$table = "aset_feild_msg_dtls"; //details table name
         $fieldname = "feild_id"; // parent id coulmn name in details table
         $getfield = "stage_remark";
         $refid = $getapproval->bField;  //parent id of main table
         $refcolmn = "app_status";
         $stat = $getapproval->entryStatus;
         if ($stat == '0') {
          $status = 'Request Raised';
          $color = 'color:Orange';
         } else {
          $status =  getstatus($con, 'aset_feild_msg_dtls',$fieldname, $refid ,$getfield,$refcolmn);
          $color = 'color:blue';
         }

        //   $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$getapproval->empname'");
        //   $empdtlsm = mysqli_fetch_object($empdetailsm);
          
          $empdtlsm = getemployeedetails($con, $getapproval->empname);


          $create = date('d-m-Y H:i:s A', strtotime($getapproval->created_on));
  
    $output.='<tr>
         <td>'.$i++.'</td><td>';
    $output .='<b style="'.$color.'">'.$getapproval->dtlRemark.'</td>
         <td>'.$empdtlsm.'</td>
         <td>'.$create.'</td>
         <td>'.$getapproval->bMsg.'</td>
         <td>'.$getapproval->ip_addrs.'</td>
      </tr>';
  }
   $output .='</tbody></table></div></div>';
echo $output;
}
?>
