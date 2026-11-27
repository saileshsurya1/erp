<?php require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();
$result   =array();

 ?>

<?php 

if(isset($_POST['in_no'])) {
  $in_no = $_POST['in_no'];
  $unqid = $_POST['unqid'];
  $orgn_id = $_POST['orgn_id'];
  $gdwn_id = $_POST['gdwn_id'];
}
if(isset($_POST['in_no'])) { 
  $sql_fetchs = mysqli_query($con,"SELECT SUM(y.`mrn_qty_disp`) as mxqty, x.`material_name`,x.`id`, x.`uom` FROM `prj_material` x, `prj_mrn_material_received` y, `prj_mrn` z WHERE z.`inv_no` = '$in_no' AND z.`id` = y.`unique_id` AND y.`mrn_matid` = x.`id`  AND y.`mrn_qty_disp`!=0  GROUP BY y.`mrn_matid` ");
            $i = 1;
	if(mysqli_num_rows($sql_fetchs)>0)
	{


		 while($fetchs = mysqli_fetch_object($sql_fetchs))

			{
			$result['material_id']= $fetchs->id;
			$result['material_name']= $fetchs->material_name;
			$result['uom']= $fetchs->uom;

			$query_chk2="SELECT * FROM `prj_godown_stock` WHERE `godown_id`='$gdwn_id' AND `material_id`='$fetchs->id'  and `org_id`='$orgn_id' and status='1' ";
              $result_chk2=mysqli_query($con , $query_chk2);
              $row_chk2=mysqli_fetch_object($result_chk2);
              $row_chk3 = mysqli_num_rows($result_chk2);


             if($row_chk3>0) {

             	$stock_qty=$row_chk2->stock_qty;

             }else{

             	$stock_qty=0;

             }
            
       		$result['stock_qty']=  $stock_qty;
       		$result['inv_qty']=  $fetchs->mxqty;

			array_push($response,$result);

		    }

		    $response1['status']='success';

		    $response1['material_returnto_supp_list']=$response;

	}else{

		$response1['status'] = 'failed';

		$response1['message'] = 'material list  not found';
	}

}else{


       $response1['status'] = 'failed';

	 $response1['message'] = 'material list  not found';

	}
					

 echo json_encode($response1);

?>