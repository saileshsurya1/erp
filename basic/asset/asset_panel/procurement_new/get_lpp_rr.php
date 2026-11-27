<?php include("../../../config.php");?>

<?php

	if(isset($_POST['mtrl_id_lpp'])) {
		$mtrl_id = $_POST['mtrl_id_lpp'];
		$eqd = mysqli_query($con,"SELECT `prj_matid` FROM `aset_item_creation` WHERE `status`='1' AND `id` = '$mtrl_id'");
   $sql=mysqli_fetch_object($eqd);
   

//$mtrl_fetch = mysqli_query($con,"SELECT MAX(L.created_on)as yy FROM ( SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$mtrl_id' UNION SELECT s.`created_on` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$mtrl_id' ) as L  ORDER BY L.created_on DESC ");
$mtrl_fetch = mysqli_query($con,"SELECT MAX(L.created_on)as yy FROM ( SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$sql->prj_matid' AND x.status = '1' AND y.id = (SELECT MAX(y2.id) FROM prj_cs_approval_msg y2 WHERE y2.rfq_no = x.rfq_no) UNION SELECT s.`created_on` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$sql->prj_matid' ) as L  ORDER BY L.created_on DESC ");
	
if($rw = mysqli_num_rows($mtrl_fetch) > 0){

   $fetchp2=mysqli_fetch_object($mtrl_fetch);
    //echo $fetchp2->yy;
   $rate_ft = mysqli_query($con,"SELECT a.`rate` FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and z.`created_on`='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$sql->prj_matid' AND x.status = '1' AND y.id = (SELECT MAX(y2.id) FROM prj_cs_approval_msg y2 WHERE y2.rfq_no = x.rfq_no) UNION SELECT t.`rate` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` and s.`created_on`='$fetchp2->yy' AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$sql->prj_matid'");

if($rww = mysqli_num_rows($rate_ft) > 0){
   $rt=mysqli_fetch_object($rate_ft);
   echo $rt->rate;
}
}	
}	  	
?>