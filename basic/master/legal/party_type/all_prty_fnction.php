<?php 
require_once('../../../config.php'); 
//echo "SELECT DISTINCT x.*, y.fullname as raiser FROM `leg_party_type` x, `mstr_emp` y WHERE x.`created_by`= y.`id` AND x.`status`='".$status."' ORDER BY x.`id` ASC ";
function checkprtycountAll($con,$sessionid,$status){
	$apprvdcount = mysqli_query($con, "SELECT DISTINCT x.*, y.fullname as raiser FROM `leg_party_type` x, `mstr_emp` y WHERE x.`created_by`= y.`id` AND x.`status`='".$status."' ORDER BY x.`id` ASC ");
    $apprvcount = mysqli_num_rows($apprvdcount);
    return $apprvcount;
}
?>