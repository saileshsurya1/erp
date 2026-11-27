<?php
require_once('../config.php');

$sql_dtls2 = "SELECT * FROM coll_cmc_billprint";
$res2=mysqli_query($con,$sql_dtls2);
$num2=mysqli_num_rows($res2);
if($num2>0){
while($row2=mysqli_fetch_object($res2)){
		$view_id=$row2->id;
		$unique_id=$row2->unique_id;
		$view_id=$row2->id;
		$unique_id=$row2->unique_id;
		$prj_id=$row2->project_id;
		$sub_prj_id=$row2->sp_id;
		$bill_frm=$row2->billing_from;
		$a  = 1;
		$ress = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM prj_order_details y,prj_order_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE y.sp_name = '$sub_prj_id' AND y.sid='$bill_frm' AND y.unique_id=z.unique_id AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");
		$count = mysqli_num_rows($ress);
		if($count > 0){
		$res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM prj_order_details y,prj_order_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE y.sp_name = '$sub_prj_id'  AND y.sid='$bill_frm' AND y.unique_id=z.unique_id AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");

		}else{
		$res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename,d.id AS distid,b.id AS blockid,g.id AS gpid,v.id AS vllgid FROM main_prj_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE  z.project_id = '$prj_id' AND z.subprj_id = '$sub_prj_id' AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");

		}
	while($fetch = mysqli_fetch_object($res)){
		
		$sql_amt_details = mysqli_query($con,"SELECT x.unique_id,y.* FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.unique_id=y.unique_id AND x.id='$view_id' AND x.unique_id='$unique_id' AND habitate='$fetch->habitatname' AND y.dist='$fetch->distid' AND y.block='$fetch->blockid' AND y.gp='$fetch->gpid' AND y.village='$fetch->vllgid'");
		if(mysqli_num_rows($sql_amt_details)>0){
			$amt_fetch=mysqli_fetch_object($sql_amt_details);

			$updt_amt_dtl_query=mysqli_query($con,"UPDATE coll_cmc_amt_details SET uniq_no='$a' WHERE id='$amt_fetch->id'");

		}
		$a++;

	}
}
echo "Success";exit;	
}
?>