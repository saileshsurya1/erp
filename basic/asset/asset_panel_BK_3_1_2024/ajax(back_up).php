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
				     </tr>
			     </thead>
			     <tbody>
		     		</div></div>';
	$approval_stage_qry = mysqli_query($con, "SELECT * FROM aset_feild_msg_dtls WHERE feild_id='$id' ");
	
    $i = 1;
	while ($getapproval = mysqli_fetch_object($approval_stage_qry)) {

   //$table = "aset_feild_msg_dtls"; //details table name
   $fieldname = "feild_id"; // parent id coulmn name in details table
   $getfield = "stage_remark";
   $refid = $getapproval->feild_id;  //parent id of main table
   $refcolmn = "app_status";
   $stat = $getapproval->status;
   if ($stat == '0') {
    $status = 'Request Raised';
    $color = 'color:Orange';
   } else {
    $status =  getstatus($con, 'aset_feild_msg_dtls',$fieldname, $refid ,$getfield,$refcolmn);
    $color = 'color:blue';
   }

    $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$getapproval->emp_name'");
    $empdtlsm = mysqli_fetch_object($empdetailsm); 
  

		$output.='<tr>
         <td>'.$i++.'</td><td>';
    $output .='<b style="'.$color.'">'.$status.'</td>
         <td>'.$empdtlsm->fullname.'</td>
         <td>'.$getapproval->created_on.'</td>
         <td>'.$getapproval->msg. '</td>
      </tr>';

	}
	 $output .='</tbody></table></div></div>';
echo $output;
}
	
	